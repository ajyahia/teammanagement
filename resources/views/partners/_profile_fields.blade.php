{{-- $user, $fields: list of [name, label, type, required] --}}
@foreach($fields as [$name, $label, $type, $required])
    <div class="form-group">
        <label class="form-label">{{ $label }} @if($required)<span style="color: red;">*</span>@endif</label>
        <input type="{{ $type }}" name="{{ $name }}" class="form-control" value="{{ old($name, $user->{$name}) }}" @if($required) required @endif @if($name === 'username') autocomplete="username" @endif>
        @error($name)<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
    </div>
@endforeach

<h4 style="margin: 32px 0 6px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.08);">{{ __('Change Password') }}</h4>
<p style="margin: 0 0 16px; color: var(--text-secondary); font-size: 0.85rem;">{{ __('Leave empty to keep the current password') }}</p>
<div class="form-group">
    <label class="form-label">{{ __('Current Password') }}</label>
    <input type="password" name="current_password" class="form-control" autocomplete="current-password">
    @error('current_password')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label class="form-label">{{ __('New Password') }}</label>
    <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password">
    @error('password')<span style="color: var(--red); font-size: 0.85rem;">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label class="form-label">{{ __('Confirm New Password') }}</label>
    <input type="password" name="password_confirmation" class="form-control" minlength="6" autocomplete="new-password">
</div>
