@extends('kwtsms::admin.layout')

@section('title', __('kwtsms::kwtsms.admin_alerts'))

@section('content')
<h1 class="kwt-page-title">{{ __('kwtsms::kwtsms.admin_alerts') }}</h1>

<form method="POST" action="{{ route('kwtsms.alerts.update') }}">
    @csrf

    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.alert_notifications') }}</div>
{{-- Inline colours use theme tokens (light and dark). --}}
        <p style="font-size:13px;color:var(--kwt-muted);margin-bottom:16px;">
            {{ __('kwtsms::admin.these_alerts_go_to_the_admin_phone') }}
            @if(!empty($adminPhone))
                {{ __('kwtsms::admin.current_number') }} <strong dir="ltr">****{{ substr($adminPhone, -4) }}</strong>
            @else
                <strong style="color:var(--kwt-error);">{{ __('kwtsms::admin.no_admin_phone_number_configured') }}</strong>
                <a href="{{ route('kwtsms.settings') }}">{{ __('kwtsms::admin.configure_in_settings') }}</a>
            @endif
        </p>

        @php
            $alertOptions = [
                'low_balance' => [
                    'label' => __('kwtsms::admin.low_balance_alert'),
                    'desc' => __('kwtsms::admin.alert_when_balance_drops_below_the_configured'),
                ],
                'send_failure' => [
                    'label' => __('kwtsms::admin.send_failure_alert'),
                    'desc' => __('kwtsms::admin.alert_when_an_sms_fails_to_send'),
                ],
                'daily_summary' => [
                    'label' => __('kwtsms::admin.daily_summary'),
                    'desc' => __('kwtsms::admin.daily_report_of_sms_sent_failed_and'),
                ],
                'api_error' => [
                    'label' => __('kwtsms::admin.api_error_alert'),
                    'desc' => __('kwtsms::admin.alert_on_api_connection_errors_or_unexpected'),
                ],
                'user_registered' => [
                    'label' => __('kwtsms::admin.new_user_alert'),
                    'desc' => __('kwtsms::admin.alert_when_a_new_user_registers'),
                ],
                'password_reset' => [
                    'label' => __('kwtsms::admin.password_reset_alert'),
                    'desc' => __('kwtsms::admin.alert_when_a_user_resets_a_password'),
                ],
                'otp_flood' => [
                    'label' => __('kwtsms::admin.otp_flood_alert'),
                    'desc' => __('kwtsms::admin.alert_when_otp_rate_limits_are_triggered'),
                ],
            ];
        @endphp

        @foreach($alertOptions as $key => $option)
            <div class="kwt-toggle-wrap">
                <div class="kwt-toggle-info">
                    <div class="kwt-toggle-label">{{ $option['label'] }}</div>
                    <div class="kwt-toggle-desc">{{ $option['desc'] }}</div>
                </div>
                <label class="kwt-toggle">
                    <input
                        type="checkbox"
                        name="alerts[{{ $key }}]"
                        value="1"
                        {{ !empty($alerts[$key]) ? 'checked' : '' }}
                    >
                    <span class="kwt-toggle-slider"></span>
                </label>
            </div>
        @endforeach
    </div>

    <button type="submit" class="kwt-btn kwt-btn-primary">{{ __('kwtsms::kwtsms.save') }}</button>
    <a href="{{ route('kwtsms.settings') }}" class="kwt-btn kwt-btn-secondary" style="margin-left:8px;">{{ __('kwtsms::admin.configure_phone') }}</a>
</form>
@endsection
