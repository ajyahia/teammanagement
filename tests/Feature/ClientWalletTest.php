<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ClientWalletTransaction;
use App\Models\Project;
use App\Models\ProjectCycle;
use App\Models\ProjectPayment;
use App\Models\Service;
use App\Models\User;
use App\Services\ClientWalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientWalletTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Client $client;
    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->client = Client::create([
            'name' => 'Ahmed Client',
            'email' => 'ahmed@example.com',
            'phone' => '01000000000',
            'password' => bcrypt('secret123'),
        ]);
        $this->service = Service::create([
            'name' => 'Monthly Marketing',
            'default_price' => 2000,
        ]);
    }

    public function test_admin_can_deposit_and_refund_client_wallet(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.clients.wallet.deposit', $this->client), [
                'amount' => 5000,
                'transaction_date' => '2026-12-01',
                'description' => 'Advance deposit',
            ])
            ->assertRedirect();

        $this->assertEquals(5000.0, $this->client->fresh()->wallet_balance);

        // Refund exceeding balance should fail
        $this->actingAs($this->admin)
            ->post(route('admin.clients.wallet.refund', $this->client), [
                'amount' => 6000,
                'transaction_date' => '2026-12-02',
            ])
            ->assertSessionHasErrors('wallet');

        $this->assertEquals(5000.0, $this->client->fresh()->wallet_balance);

        // Valid refund
        $this->actingAs($this->admin)
            ->post(route('admin.clients.wallet.refund', $this->client), [
                'amount' => 1000,
                'transaction_date' => '2026-12-02',
                'description' => 'Partial refund',
            ])
            ->assertRedirect();

        $this->assertEquals(4000.0, $this->client->fresh()->wallet_balance);
    }

    public function test_creating_project_auto_deducts_from_wallet_including_partial(): void
    {
        app(ClientWalletService::class)->deposit($this->client, 1500, '2026-12-01', 'Deposit');

        $this->actingAs($this->admin)
            ->post(route('admin.projects.store'), [
                'client_id' => $this->client->id,
                'service_id' => $this->service->id,
                'agreed_price' => 2500,
                'paid_amount' => 0,
                'paid_at' => '2026-12-05',
                'status' => 'in_progress',
                'billing_type' => 'one_time',
                'deduct_from_wallet' => '1',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::firstOrFail();
        $this->assertEquals(1500.0, $project->total_paid);
        $this->assertEquals(1000.0, $project->due_amount);
        $this->assertEquals(0.0, $this->client->fresh()->wallet_balance);
        $this->assertTrue($project->payments()->first()->from_wallet);
    }

    public function test_generate_all_monthly_cycles_auto_deducts_from_wallet(): void
    {
        app(ClientWalletService::class)->deposit($this->client, 3500, '2026-12-01', 'Retainer');

        $project = Project::create([
            'client_id' => $this->client->id,
            'service_id' => $this->service->id,
            'agreed_price' => 2000,
            'paid_amount' => 0,
            'billing_type' => 'monthly',
            'subscription_status' => 'active',
            'status' => 'in_progress',
        ]);

        // First cycle generated -> fully paid from balance (remaining balance: 1500)
        $this->actingAs($this->admin)
            ->post(route('admin.projects.cycles.generate_all'))
            ->assertRedirect();

        $cycle1 = $project->cycles()->firstOrFail();
        $this->assertTrue($cycle1->is_paid);
        $this->assertEquals(2000.0, $cycle1->total_paid);
        $this->assertEquals(0.0, $cycle1->due_amount);
        $this->assertEquals(1500.0, $this->client->fresh()->wallet_balance);

        // Second cycle added manually with auto-deduct -> partially paid (1500 paid, 500 due, balance 0)
        $this->actingAs($this->admin)
            ->post(route('admin.projects.cycles.store', $project), [
                'billing_date' => '2027-01-01',
                'amount' => 2000,
                'deduct_from_wallet' => '1',
            ])
            ->assertRedirect();

        $cycle2 = $project->cycles()->whereDate('billing_date', '2027-01-01')->firstOrFail();
        $this->assertFalse($cycle2->is_paid);
        $this->assertEquals('partial', $cycle2->payment_status);
        $this->assertEquals(1500.0, $cycle2->total_paid);
        $this->assertEquals(500.0, $cycle2->due_amount);
        $this->assertEquals(0.0, $this->client->fresh()->wallet_balance);
    }

    public function test_manual_partial_deduction_on_pending_installment_splits_cleanly(): void
    {
        app(ClientWalletService::class)->deposit($this->client, 600, '2026-12-01', 'Deposit');

        $project = Project::create([
            'client_id' => $this->client->id,
            'service_id' => $this->service->id,
            'agreed_price' => 1000,
            'paid_amount' => 0,
            'billing_type' => 'one_time',
            'status' => 'in_progress',
        ]);

        $installment = $project->payments()->create([
            'title' => 'Installment 1',
            'amount' => 1000,
            'due_date' => '2026-12-15',
            'status' => 'pending',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.projects.payments.wallet.deduct', $installment))
            ->assertRedirect();

        $installment->refresh();
        $this->assertEquals('pending', $installment->status);
        $this->assertEquals(400.0, (float) $installment->amount);
        $this->assertEquals(600.0, $project->fresh()->total_paid);
        $this->assertEquals(400.0, $project->fresh()->due_amount);
        $this->assertEquals(0.0, $this->client->fresh()->wallet_balance);
    }

    public function test_deleting_wallet_funded_payment_restores_client_balance(): void
    {
        $wallet = app(ClientWalletService::class);
        $wallet->deposit($this->client, 2000, '2026-12-01', 'Deposit');

        $project = Project::create([
            'client_id' => $this->client->id,
            'service_id' => $this->service->id,
            'agreed_price' => 1200,
            'paid_amount' => 0,
            'billing_type' => 'one_time',
            'status' => 'in_progress',
        ]);

        $payment = $wallet->deductForProject($project);
        $this->assertNotNull($payment);
        $this->assertEquals(800.0, $this->client->fresh()->wallet_balance);

        $this->actingAs($this->admin)
            ->delete(route('admin.projects.payments.destroy', $payment))
            ->assertRedirect();

        $this->assertEquals(2000.0, $this->client->fresh()->wallet_balance);
        $this->assertEquals(0.0, $project->fresh()->total_paid);
    }

    public function test_treasury_does_not_double_count_wallet_deductions(): void
    {
        $wallet = app(ClientWalletService::class);
        $wallet->deposit($this->client, 5000, '2026-12-01', 'Advance');

        $project = Project::create([
            'client_id' => $this->client->id,
            'service_id' => $this->service->id,
            'agreed_price' => 2000,
            'paid_amount' => 0,
            'billing_type' => 'one_time',
            'status' => 'in_progress',
        ]);

        $wallet->deductForProject($project);

        $response = $this->actingAs($this->admin)->get(route('admin.treasury.index'));
        $response->assertOk();
        $response->assertViewHas('totalIn', 5000.0);
        $response->assertViewHas('totalOut', 0.0);
        $response->assertViewHas('currentBalance', 5000.0);
    }

    public function test_client_portal_shows_wallet_balance_and_history(): void
    {
        app(ClientWalletService::class)->deposit($this->client, 3000, '2026-12-01', 'My Advance');

        $this->actingAs($this->client, 'client')
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertViewHas('walletBalance', 3000.0);

        $this->actingAs($this->client, 'client')
            ->get(route('client.wallet.index'))
            ->assertOk()
            ->assertSee('3,000.00')
            ->assertSee('My Advance');
    }
}
