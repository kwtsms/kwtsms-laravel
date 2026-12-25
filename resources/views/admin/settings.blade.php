@extends('kwtsms::admin.layout')

@section('title', __('kwtsms::kwtsms.settings'))

@section('content')
<h1 class="kwt-page-title">{{ __('kwtsms::kwtsms.settings') }}</h1>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.api_credentials') }}</div>
{{-- Inline colours use theme tokens (light and dark). --}}
    <p style="font-size:13px;color:var(--kwt-muted);margin-bottom:16px;">
        {!! __('kwtsms::admin.set_user_and_pass_in_your_file', ['file' => '<code dir="ltr">.env</code>', 'user' => '<code dir="ltr">KWTSMS_USERNAME</code>', 'pass' => '<code dir="ltr">KWTSMS_PASSWORD</code>']) !!}
    </p>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.username') }}</span>
        <span class="kwt-detail-value">
            @if(!empty(config('kwtsms.username')))
                <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::admin.set') }}</span>
            @else
                <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::admin.not_set') }}</span>
            @endif
        </span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.password') }}</span>
        <span class="kwt-detail-value">
            @if(!empty(config('kwtsms.password')))
                <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::admin.set') }}</span>
                <code style="margin-left:8px;font-size:12px;">********</code>
            @else
                <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::admin.not_set') }}</span>
            @endif
        </span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.sender_id') }}</span>
        <span class="kwt-detail-value">{{ config('kwtsms.sender', 'Not Set') }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.api_url') }}</span>
        <span class="kwt-detail-value"><bdi dir="ltr">{{ config('kwtsms.api_base_url') }}</bdi></span>
    </div>
    <div style="margin-top:16px;">
        <button type="button" onclick="testConnection(this)" class="kwt-btn kwt-btn-blue" id="connect-btn">
            {{ __('kwtsms::kwtsms.test_connection') }}
        </button>
        <span id="connect-result" style="display:none;margin-left:12px;font-size:13px;font-weight:600;"></span>
    </div>
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.gateway_flags') }}</div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.sms_enabled') }}</span>
        <span class="kwt-detail-value">
            @if(config('kwtsms.enabled', true))
                <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::kwtsms.enabled') }}</span>
            @else
                <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::kwtsms.disabled') }}</span>
            @endif
            <span class="kwt-help-text" style="display:inline;margin-left:8px;">{!! __('kwtsms::admin.set_with_code', ['code' => '<code dir="ltr">KWTSMS_ENABLED</code>']) !!}</span>
        </span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.test_mode') }}</span>
        <span class="kwt-detail-value">
            @if(config('kwtsms.test_mode', false))
                <span class="kwt-badge kwt-badge-yellow">{{ __('kwtsms::admin.on') }}</span>
            @else
                <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::admin.off') }}</span>
            @endif
            <span class="kwt-help-text" style="display:inline;margin-left:8px;">{!! __('kwtsms::admin.set_with_code', ['code' => '<code dir="ltr">KWTSMS_TEST_MODE</code>']) !!}</span>
        </span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.timeout') }}</span>
        <span class="kwt-detail-value">{{ config('kwtsms.timeout', 30) }}s</span>
    </div>
</div>

<form method="POST" action="{{ route('kwtsms.settings.update') }}">
    @csrf
    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.notification_settings') }}</div>

        <div class="kwt-form-group">
            <label class="kwt-label" for="admin_phone">{{ __('kwtsms::admin.admin_phone_number') }}</label>
            <input
                type="text"
                id="admin_phone"
                name="admin_phone"
                class="kwt-input"
                value="{{ old('admin_phone', $adminPhone) }}"
                placeholder="e.g. 96500000000"
                maxlength="30"
            >
            <div class="kwt-help-text">{{ __('kwtsms::admin.used_for_lowbalance_alerts_and_admin_notifications') }}</div>
            @error('admin_phone')
                <div class="kwt-error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="kwt-form-group">
            <label class="kwt-label" for="low_balance_threshold">{{ __('kwtsms::admin.low_balance_threshold_credits') }}</label>
            <input
                type="number"
                id="low_balance_threshold"
                name="low_balance_threshold"
                class="kwt-input"
                style="max-width:180px;"
                value="{{ old('low_balance_threshold', $lowBalanceThreshold) }}"
                min="0"
                step="1"
            >
            <div class="kwt-help-text">{{ __('kwtsms::admin.alert_will_be_sent_when_balance_falls') }}</div>
            @error('low_balance_threshold')
                <div class="kwt-error-text">{{ $message }}</div>
            @enderror
        </div>

        @if(!empty($senderids) && is_array($senderids))
        <div class="kwt-form-group">
            <label class="kwt-label">{{ __('kwtsms::admin.registered_sender_ids') }}</label>
            <div>
                @foreach($senderids as $sid)
                    <span class="kwt-badge kwt-badge-blue" style="margin-right:4px;">{{ $sid }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <button type="submit" class="kwt-btn kwt-btn-primary">{{ __('kwtsms::kwtsms.save') }}</button>
    </div>

    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.rate_limiting') }}</div>
        <p style="font-size:13px;color:var(--kwt-muted);margin-bottom:16px;">
            {{ __('kwtsms::admin.the_limits_count_per_hour_and_apply') }}
        </p>

        <div class="kwt-form-group">
            <label class="kwt-label" for="rate_limit_per_phone">{{ __('kwtsms::admin.max_sms_per_phone_number_per_hour') }}</label>
            <input
                type="number"
                id="rate_limit_per_phone"
                name="rate_limit_per_phone"
                class="kwt-input"
                style="max-width:120px;"
                value="{{ old('rate_limit_per_phone', $rateLimitPerPhone) }}"
                min="1"
                max="100"
                step="1"
            >
            <div class="kwt-help-text">{{ __('kwtsms::admin.blocks_repeated_otp_requests_to_the_same') }}</div>
            @error('rate_limit_per_phone')
                <div class="kwt-error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="kwt-form-group">
            <label class="kwt-label" for="rate_limit_per_ip">{{ __('kwtsms::admin.max_sms_per_ip_address_per_hour') }}</label>
            <input
                type="number"
                id="rate_limit_per_ip"
                name="rate_limit_per_ip"
                class="kwt-input"
                style="max-width:120px;"
                value="{{ old('rate_limit_per_ip', $rateLimitPerIp) }}"
                min="1"
                max="500"
                step="1"
            >
            <div class="kwt-help-text">{{ __('kwtsms::admin.blocks_a_single_ip_from_triggering_mass') }}</div>
            @error('rate_limit_per_ip')
                <div class="kwt-error-text">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="kwt-btn kwt-btn-primary">{{ __('kwtsms::kwtsms.save') }}</button>
    </div>
</form>
@endsection
