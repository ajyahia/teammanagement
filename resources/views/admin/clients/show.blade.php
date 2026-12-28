@extends('layouts.app')

@section('title', __('Client Profile') . ' - ' . $client->name)
@section('page_header', __('Client Profile'))

@section('sidebar_menu')
    @include('layouts.sidebar_admin')
@endsection

@section('content')
    @if($errors->has('wallet'))
        <div class="card" style="padding: 12px 16px; margin-bottom: 16px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #ef4444;">
            <i class="ri-error-warning-line"></i> {{ $errors->first('wallet') }}
        </div>
    @endif

    <!-- Client Details & Stats -->
    <div style="display: grid; grid-template-columns: 1fr 3fr; gap: 20px; margin-bottom: 24px;">
        <!-- Profile Info -->
        <div class="card" style="padding: 24px; text-align: center;">
            <div style="width: 80px; height: 80px; background: rgba(0, 158, 253, 0.1); color: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; margin: 0 auto 15px;">
                {{ mb_strtoupper(mb_substr($client->name, 0, 1)) }}
            </div>
            <h3 style="margin: 0 0 5px; font-family: var(--font-title); font-weight: 700;">{{ $client->name }}</h3>
            <p style="color: var(--text-secondary); margin: 0 0 15px; font-size: 0.9rem;">{{ $client->company ?: __('Individual') }}</p>
            
            <div style="text-align: start; font-size: 0.9rem; margin-top: 20px;">
                <div style="margin-bottom: 10px;">
                    <i class="ri-phone-fill" style="color: var(--text-secondary); margin-inline-end: 6px; width: 20px;"></i>
                    {{ $client->phone ?: '-' }}
                </div>
                <div style="margin-bottom: 10px;">
                    <i class="ri-mail-fill" style="color: var(--text-secondary); margin-inline-end: 6px; width: 20px;"></i>
                    {{ $client->email ?: '-' }}
                </div>
                @if($client->username)
                    <div style="margin-bottom: 10px;">
                        <i class="ri-user-3-fill" style="color: var(--color-primary-light); margin-inline-end: 6px; width: 20px;"></i>
                        <code style="color: var(--color-primary-light);">{{ '@' . $client->username }}</code>
                    </div>
                @endif
            </div>
            
            <div style="margin-top: 20px; text-align: start; padding-top: 16px; border-top: 1px solid var(--border-color);">
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin: 0 0 6px;"><strong>{{ __('Client Portal Account') }}</strong></p>
                @if($client->username && $client->password)
                    <span class="badge badge-present"><i class="ri-shield-check-line"></i> {{ __('Active Account') }}</span>
                @else
                    <span class="badge badge-absent"><i class="ri-close-line"></i> {{ __('Inactive (No Password)') }}</span>
                @endif
                <div style="margin-top: 8px; font-size: 0.78rem; color: var(--text-secondary); word-break: break-all;">
                    <a href="{{ url('/client/login') }}" target="_blank" style="color: var(--color-primary-light); text-decoration: none;">
                        <i class="ri-external-link-line"></i> {{ url('/client/login') }}
                    </a>
                </div>
                <div style="margin-top: 12px;">
                    <button class="btn btn-secondary" style="width: 100%; font-size: 0.85rem;" onclick="document.getElementById('passwordModal').style.display = 'flex'">
                        <i class="ri-key-fill"></i> {{ __('Update Portal Account') }}
                    </button>
                </div>
                <div style="margin-top: 10px;">
                    <a href="{{ route('admin.clients.edit', $client->id) }}" class="btn btn-primary" style="width: 100%; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; gap: 5px;">
                        <i class="ri-edit-2-fill"></i> {{ __('Edit Client Details') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Financial Stats -->
        <div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px;">
                <div class="card" style="padding: 20px; border-left: 4px solid var(--color-primary);">
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.9rem;">{{ __('Total Projects') }}</p>
                    <h3 style="margin: 0; color: var(--text-primary); font-family: var(--font-title);">{{ $totalProjects }}</h3>
                </div>
                <div class="card" style="padding: 20px; border-left: 4px solid var(--green);">
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.9rem;">{{ __('Total Paid') }}</p>
                    <h3 style="margin: 0; color: var(--green); font-family: var(--font-title);">{{ number_format($totalPaid, 2) }}</h3>
                </div>
                <div class="card" style="padding: 20px; border-left: 4px solid var(--red);">
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.9rem;">{{ __('Total Due') }}</p>
                    <h3 style="margin: 0; color: var(--red); font-family: var(--font-title);">{{ number_format($totalDue, 2) }}</h3>
                </div>
                <div class="card" style="padding: 20px; border-left: 4px solid #8b5cf6;">
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.9rem;">{{ __('Account Balance') }}</p>
                    <h3 style="margin: 0; color: #8b5cf6; font-family: var(--font-title);">{{ number_format($walletBalance, 2) }}</h3>
                </div>
            </div>

            <!-- Client Account Balance / Wallet Section -->
            <div class="card" style="padding: 20px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                    <div>
                        <h4 style="margin: 0; font-family: var(--font-title); display: flex; align-items: center; gap: 8px;">
                            <i class="ri-wallet-3-line" style="color: #8b5cf6;"></i>
                            {{ __('Client Account Balance (Wallet)') }}
                        </h4>
                        <p style="color: var(--text-secondary); font-size: 0.85rem; margin: 4px 0 0;">
                            {{ __('Record advance payments from this client and deduct them automatically or manually for services and monthly subscriptions.') }}
                        </p>
                    </div>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button type="button" class="btn btn-primary" style="font-size: 0.85rem;" onclick="document.getElementById('depositModal').style.display = 'flex'">
                            <i class="ri-add-circle-line"></i> {{ __('Add Deposit') }}
                        </button>
                        @if($walletBalance > 0)
                            <button type="button" class="btn btn-secondary" style="font-size: 0.85rem;" onclick="document.getElementById('refundModal').style.display = 'flex'">
                                <i class="ri-refund-2-line"></i> {{ __('Record Refund') }}
                            </button>
                        @endif
                    </div>
                </div>

                @if($client->walletTransactions->count() > 0)
                    <div class="table-responsive" style="border: 1px solid var(--border-color); border-radius: var(--radius-md);">
                        <table class="data-table" style="margin: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th style="padding: 10px 14px;">{{ __('Date') }}</th>
                                    <th style="padding: 10px 14px;">{{ __('Type') }}</th>
                                    <th style="padding: 10px 14px;">{{ __('Description') }}</th>
                                    <th style="padding: 10px 14px; text-align: right;">{{ __('Amount') }}</th>
                                    <th style="padding: 10px 14px; text-align: center; width: 70px;">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client->walletTransactions as $tx)
                                    <tr>
                                        <td style="padding: 10px 14px; color: var(--text-secondary); font-size: 0.9rem;">
                                            {{ $tx->transaction_date->format('Y-m-d') }}
                                        </td>
                                        <td style="padding: 10px 14px;">
                                            @if($tx->type === 'deposit')
                                                <span class="badge badge-present"><i class="ri-arrow-down-line"></i> {{ __('Deposit') }}</span>
                                            @elseif($tx->type === 'deduction')
                                                <span class="badge badge-vacation"><i class="ri-arrow-up-line"></i> {{ __('Deduction') }}</span>
                                            @else
                                                <span class="badge badge-absent"><i class="ri-refund-2-line"></i> {{ __('Refund') }}</span>
                                            @endif
                                        </td>
                                        <td style="padding: 10px 14px; font-size: 0.9rem;">
                                            <div>{{ $tx->description }}</div>
                                            @if($tx->notes)
                                                <div style="font-size: 0.8rem; color: var(--text-secondary);">{{ $tx->notes }}</div>
                                            @endif
                                        </td>
                                        <td style="padding: 10px 14px; text-align: right; font-weight: 700; color: {{ $tx->type === 'deposit' ? 'var(--green)' : 'var(--red)' }};">
                                            {{ $tx->type === 'deposit' ? '+' : '-' }} {{ number_format($tx->amount, 2) }}
                                        </td>
                                        <td style="padding: 10px 14px; text-align: center;">
                                            <form id="delete-wallet-tx-{{ $tx->id }}" action="{{ route('admin.clients.wallet.destroy', $tx->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-icon" title="{{ __('Delete Transaction') }}" onclick="showGlobalConfirmPopup('delete-wallet-tx-{{ $tx->id }}', '{{ __('Are you sure you want to delete this wallet transaction?') }}')">
                                                    <i class="ri-delete-bin-fill"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="text-align: center; padding: 20px; color: var(--text-secondary); background: var(--bg-hover); border-radius: var(--radius-md); font-size: 0.9rem;">
                        {{ __('No balance transactions recorded yet.') }}
                    </div>
                @endif
            </div>

            <!-- Notes -->
            @if($client->notes)
                <div class="card" style="padding: 20px;">
                    <h4 style="margin: 0 0 10px; font-family: var(--font-title);">{{ __('Client Notes') }}</h4>
                    <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 0; line-height: 1.6;">{{ $client->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h3 style="margin: 0; font-family: var(--font-title); font-weight: 700;">{{ __('Projects') }}</h3>
    </div>
    
    @forelse($client->projects as $project)
        <div class="card" style="margin-bottom: 20px; padding: 0;">
            <div style="padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h4 style="margin: 0 0 5px; font-family: var(--font-title); color: var(--color-primary-light);">
                        <i class="ri-briefcase-4-fill" style="margin-right: 5px;"></i> {{ $project->service->name }}
                        @if($project->billing_type === 'monthly')
                            <span class="badge badge-vacation" style="margin-left: 10px; font-size: 0.75rem;">{{ __('Monthly Sub') }}</span>
                            @if($project->subscription_status === 'active')
                                <span class="badge badge-present" style="font-size: 0.75rem;">{{ __('Active') }}</span>
                            @else
                                <span class="badge badge-absent" style="font-size: 0.75rem;">{{ __('Stopped') }}</span>
                            @endif
                        @else
                            <span class="badge badge-secondary" style="margin-left: 10px; font-size: 0.75rem;">{{ __('One Time') }}</span>
                        @endif
                        <div style="margin-inline-start: 10px; display: inline-flex; gap: 5px;">
                            @if($walletBalance > 0 && $project->due_amount > 0 && !in_array($project->billing_type, ['monthly', 'yearly']))
                                <form action="{{ route('admin.projects.wallet.deduct', $project->id) }}" method="POST" style="margin: 0; display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-icon" style="background: rgba(139, 92, 246, 0.12); color: #8b5cf6; border: 1px solid rgba(139, 92, 246, 0.3); display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: var(--radius-sm); cursor: pointer;" title="{{ __('Pay from Client Balance') }}">
                                        <i class="ri-wallet-3-fill"></i>
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('admin.projects.edit', $project->id) }}#payments" class="btn-icon btn-success" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: var(--radius-sm); text-decoration: none;" title="{{ __('Manage Payments / Installments') }}">
                                <i class="ri-money-dollar-circle-fill"></i>
                            </a>
                            <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn-icon btn-secondary" style="display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: var(--radius-sm); text-decoration: none;" title="{{ __('Edit Project') }}">
                                <i class="ri-edit-2-line" style="font-size: 1rem;"></i>
                            </a>
                        </div>
                    </h4>
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">
                        {{ __('Status:') }} 
                        @php
                            $statusColor = match($project->status) {
                                'completed' => 'var(--green)',
                                'in_progress' => 'var(--orange)',
                                'cancelled' => 'var(--red)',
                                default => 'var(--text-secondary)'
                            };
                        @endphp
                        <strong style="color: {{ $statusColor }}">{{ __(ucfirst(str_replace('_', ' ', $project->status))) }}</strong>
                        | {{ __('Total Billed:') }} <strong>{{ number_format($project->total_revenue, 2) }}</strong>
                        @if(in_array($project->billing_type, ['monthly', 'yearly']))
                            <span style="font-size: 0.75rem; color: var(--text-secondary);">({{ $project->cycles->count() }} {{ __('Months') }})</span>
                        @endif
                        | <span style="color: var(--green);">{{ __('Paid:') }} <strong>{{ number_format($project->total_paid, 2) }}</strong></span>
                        | <span style="color: var(--orange);">{{ __('Due:') }} <strong>{{ number_format($project->due_amount, 2) }}</strong></span>
                        <br><br>
                        {{ __('Assigned Employees:') }} 
                        @if($project->employees->count() > 0)
                            @foreach($project->employees as $emp)
                                <span class="badge badge-present" style="font-size: 0.75rem; padding: 2px 6px;">{{ $emp->name }}</span>
                            @endforeach
                        @else
                            <span class="badge badge-absent" style="font-size: 0.75rem; padding: 2px 6px;">{{ __('Unassigned') }}</span>
                        @endif
                    </span>
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="text-align: center; padding: 40px;">
            <i class="ri-briefcase-4-line" style="font-size: 3rem; color: var(--text-secondary); margin-bottom: 10px; display: block;"></i>
            <p style="color: var(--text-secondary); margin: 0;">{{ __('This client has no projects yet.') }}</p>
        </div>
    @endforelse



    <!-- Add Deposit Modal -->
    <div id="depositModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal" style="text-align: start; max-width: 440px;">
            <h4 class="modal-title" style="margin-bottom: 16px;">
                <i class="ri-wallet-3-line" style="color: #8b5cf6;"></i> {{ __('Add Deposit to Client Balance') }}
            </h4>
            <form method="POST" action="{{ route('admin.clients.wallet.deposit', $client->id) }}">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Amount') }} <span style="color: red;">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="amount" class="form-control" required placeholder="0.00">
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Date') }} <span style="color: red;">*</span></label>
                    <input type="date" name="transaction_date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Description') }}</label>
                    <input type="text" name="description" class="form-control" placeholder="{{ __('e.g. Advance payment, Retainer deposit') }}">
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Notes') }}</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('depositModal').style.display = 'none'">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Save Deposit') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Record Refund Modal -->
    <div id="refundModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal" style="text-align: start; max-width: 440px;">
            <h4 class="modal-title" style="margin-bottom: 16px;">
                <i class="ri-refund-2-line" style="color: var(--red);"></i> {{ __('Record Balance Refund') }}
            </h4>
            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 14px;">
                {{ __('Available Balance:') }} <strong>{{ number_format($walletBalance, 2) }}</strong>
            </p>
            <form method="POST" action="{{ route('admin.clients.wallet.refund', $client->id) }}">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Amount') }} <span style="color: red;">*</span></label>
                    <input type="number" step="0.01" min="0.01" max="{{ $walletBalance }}" name="amount" class="form-control" required placeholder="0.00">
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Date') }} <span style="color: red;">*</span></label>
                    <input type="date" name="transaction_date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Description') }}</label>
                    <input type="text" name="description" class="form-control" placeholder="{{ __('e.g. Refund remaining balance') }}">
                </div>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Notes') }}</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('refundModal').style.display = 'none'">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('Save Refund') }}</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Set Portal Account Modal -->
    <div id="passwordModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal" style="text-align: start; max-width: 420px;">
            <h4 class="modal-title" style="margin-bottom: 16px;">{{ __('Update Portal Account') }}</h4>
            <form method="POST" action="{{ route('admin.clients.password', $client->id) }}">
                @csrf
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 15px;">
                    {{ __('Set username and password for the client to log into their portal.') }}
                </p>
                <div class="form-group" style="margin-bottom: 12px;">
                    <label class="form-label">{{ __('Username') }}</label>
                    <input type="text" name="username" class="form-control" value="{{ $client->username }}" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('New Password') }} <span style="color: red;">*</span></label>
                    <input type="password" name="password" class="form-control" minlength="6" required autocomplete="new-password">
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('passwordModal').style.display = 'none'">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                </div>
            </form>
        </div>
    </div>


@endsection
