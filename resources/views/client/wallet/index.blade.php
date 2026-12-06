@extends('layouts.app')

@section('title', __('Account Balance'))
@section('page_header', __('Account Balance'))

@section('sidebar_menu')
    @include('layouts.sidebar_client')
@endsection

@section('content')
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 24px;">
        <div class="card" style="padding: 24px; border-top: 4px solid #8b5cf6;">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.95rem;">{{ __('Available Balance') }}</p>
                    <h3 style="margin: 0; color: #8b5cf6; font-family: var(--font-title); font-size: 1.8rem;">{{ number_format($walletBalance, 2) }}</h3>
                </div>
                <div style="width: 50px; height: 50px; background: rgba(139, 92, 246, 0.12); color: #8b5cf6; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    <i class="ri-wallet-3-line"></i>
                </div>
            </div>
        </div>

        <div class="card" style="padding: 24px; border-top: 4px solid var(--green);">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.95rem;">{{ __('Total Deposits') }}</p>
                    <h3 style="margin: 0; color: var(--green); font-family: var(--font-title); font-size: 1.8rem;">{{ number_format($totalDeposits, 2) }}</h3>
                </div>
                <div style="width: 50px; height: 50px; background: rgba(80, 205, 137, 0.1); color: var(--green); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    <i class="ri-arrow-down-circle-line"></i>
                </div>
            </div>
        </div>

        <div class="card" style="padding: 24px; border-top: 4px solid var(--orange);">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <p style="color: var(--text-secondary); margin: 0 0 5px; font-size: 0.95rem;">{{ __('Total Deducted') }}</p>
                    <h3 style="margin: 0; color: var(--orange); font-family: var(--font-title); font-size: 1.8rem;">{{ number_format($totalDeductions, 2) }}</h3>
                </div>
                <div style="width: 50px; height: 50px; background: rgba(255, 152, 0, 0.1); color: var(--orange); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                    <i class="ri-arrow-up-circle-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <h4 style="margin-top: 0; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
            {{ __('Balance Transaction History') }}
        </h4>

        @if($client->walletTransactions->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Description') }}</th>
                            <th style="text-align: right;">{{ __('Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($client->walletTransactions as $tx)
                            <tr>
                                <td style="color: var(--text-secondary); font-size: 0.95rem;">
                                    {{ $tx->transaction_date->format('Y-m-d') }}
                                </td>
                                <td>
                                    @if($tx->type === 'deposit')
                                        <span class="badge badge-present"><i class="ri-arrow-down-line"></i> {{ __('Deposit') }}</span>
                                    @elseif($tx->type === 'deduction')
                                        <span class="badge badge-vacation"><i class="ri-arrow-up-line"></i> {{ __('Deduction') }}</span>
                                    @else
                                        <span class="badge badge-absent"><i class="ri-refund-2-line"></i> {{ __('Refund') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $tx->description }}</div>
                                    @if($tx->notes)
                                        <div style="font-size: 0.8rem; color: var(--text-secondary);">{{ $tx->notes }}</div>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 700; color: {{ $tx->type === 'deposit' ? 'var(--green)' : 'var(--red)' }};">
                                    {{ $tx->type === 'deposit' ? '+' : '-' }} {{ number_format($tx->amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 36px;">
                <i class="ri-wallet-3-line" style="font-size: 3rem; color: var(--text-secondary); display: block; margin-bottom: 10px;"></i>
                <p style="color: var(--text-secondary); margin: 0;">{{ __('No balance transactions recorded yet.') }}</p>
            </div>
        @endif
    </div>
@endsection
