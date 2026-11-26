{{-- $p: existing PartnerProject or null; --}}
@php $v = fn($key, $default = null) => old($key, $p?->{$key} ?? $default); @endphp
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
    <div class="form-group">
        <label class="form-label">{{ __('Project Name') }} <span style="color: red;">*</span></label>
        <input type="text" name="name" class="form-control" required value="{{ $v('name') }}" placeholder="{{ __('e.g. Nizam') }}">
        @error('name')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('Partner Percent') }} (%) <span style="color: red;">*</span></label>
        <input type="number" step="0.01" min="0" max="100" name="partner_percent" id="partner_percent" class="form-control" required value="{{ $v('partner_percent', 30) }}" oninput="document.getElementById('company_percent_view').textContent = (100 - (parseFloat(this.value) || 0)).toFixed(2)">
        <small style="color: var(--text-secondary);">{{ __('Company Percent') }}: <strong id="company_percent_view">{{ number_format(100 - (float) $v('partner_percent', 30), 2) }}</strong>%</small>
        @error('partner_percent')<span style="color: var(--red); font-size: 0.85rem; display: block;">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('Agreed Amount') }} <span style="color: red;">*</span></label>
        <input type="number" step="0.01" min="0" name="agreed_amount" class="form-control" required value="{{ $v('agreed_amount', 0) }}">
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('Start Date') }}</label>
        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $p?->start_date?->toDateString()) }}">
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('Company Charity') }} (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="company_charity_percent" class="form-control" value="{{ $v('company_charity_percent', 0) }}">
    </div>
    <div class="form-group">
        <label class="form-label">{{ __('Partner Charity') }} (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="partner_charity_percent" class="form-control" value="{{ $v('partner_charity_percent', 0) }}">
    </div>
</div>
<div class="form-group">
    <label class="form-label">{{ __('Contract') }}</label>
    <textarea name="contract_text" class="form-control" rows="6">{{ $v('contract_text') }}</textarea>
</div>
