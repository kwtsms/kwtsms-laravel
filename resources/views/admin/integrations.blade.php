@extends('kwtsms::admin.layout')

@section('title', __('kwtsms::kwtsms.integrations'))

@section('content')
<h1 class="kwt-page-title">{{ __('kwtsms::kwtsms.integrations') }}</h1>

<form method="POST" action="{{ route('kwtsms.integrations.update') }}">
    @csrf

    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.ecommerce_events') }}</div>

        @php
            $ecommerceEvents = [
                'order_placed' => ['label' => __('kwtsms::admin.order_placed'), 'desc' => __('kwtsms::admin.send_sms_when_a_new_order_is')],
                'order_confirmed' => ['label' => __('kwtsms::admin.order_confirmed'), 'desc' => __('kwtsms::admin.send_sms_when_an_order_is_confirmed')],
                'order_shipped' => ['label' => __('kwtsms::admin.order_shipped'), 'desc' => __('kwtsms::admin.send_sms_when_an_order_is_shipped')],
                'order_delivered' => ['label' => __('kwtsms::admin.order_delivered'), 'desc' => __('kwtsms::admin.send_sms_when_an_order_is_delivered')],
                'order_cancelled' => ['label' => __('kwtsms::admin.order_cancelled'), 'desc' => __('kwtsms::admin.send_sms_when_an_order_is_cancelled')],
                'order_status_changed' => ['label' => __('kwtsms::admin.order_status_changed'), 'desc' => __('kwtsms::admin.send_sms_on_any_order_status_change')],
            ];
        @endphp

        @foreach($ecommerceEvents as $key => $event)
            <div class="kwt-toggle-wrap">
                <div class="kwt-toggle-info">
                    <div class="kwt-toggle-label">{{ $event['label'] }}</div>
                    <div class="kwt-toggle-desc">{{ $event['desc'] }}</div>
                </div>
                <label class="kwt-toggle">
                    <input
                        type="checkbox"
                        name="integrations[{{ $key }}]"
                        value="1"
                        {{ !empty($integrations[$key]) ? 'checked' : '' }}
                    >
                    <span class="kwt-toggle-slider"></span>
                </label>
            </div>
        @endforeach
    </div>

    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.authentication_events') }}</div>

        @php
            $authEvents = [
                'otp' => ['label' => __('kwtsms::admin.otp_verification_code'), 'desc' => __('kwtsms::admin.send_otp_codes_via_sms')],
                'password_reset' => ['label' => __('kwtsms::admin.password_reset'), 'desc' => __('kwtsms::admin.send_sms_when_a_password_reset_is')],
                'login_alert' => ['label' => __('kwtsms::admin.login_alert'), 'desc' => __('kwtsms::admin.notify_users_of_new_logins')],
                'account_created' => ['label' => __('kwtsms::admin.account_created'), 'desc' => __('kwtsms::admin.send_welcome_sms_on_registration')],
            ];
        @endphp

        @foreach($authEvents as $key => $event)
            <div class="kwt-toggle-wrap">
                <div class="kwt-toggle-info">
                    <div class="kwt-toggle-label">{{ $event['label'] }}</div>
                    <div class="kwt-toggle-desc">{{ $event['desc'] }}</div>
                </div>
                <label class="kwt-toggle">
                    <input
                        type="checkbox"
                        name="integrations[{{ $key }}]"
                        value="1"
                        {{ !empty($integrations[$key]) ? 'checked' : '' }}
                    >
                    <span class="kwt-toggle-slider"></span>
                </label>
            </div>
        @endforeach
    </div>

    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.custom_events') }}</div>
{{-- Inline colours use theme tokens (light and dark). --}}
        <p style="font-size:13px;color:var(--kwt-muted);margin-bottom:12px;">
            {{ __('kwtsms::admin.send_these_events_from_your_code') }}
            <code dir="ltr">app(SmsSender::class)->sendForEvent('payment_received', $phone, $data)</code>
        </p>
        @php
            $customEvents = [
                'custom_notification' => ['label' => __('kwtsms::admin.custom_notification'), 'desc' => __('kwtsms::admin.generic_notification_event')],
                'appointment_reminder' => ['label' => __('kwtsms::admin.appointment_reminder'), 'desc' => __('kwtsms::admin.appointmentbooking_reminder')],
                'payment_received' => ['label' => __('kwtsms::admin.payment_received'), 'desc' => __('kwtsms::admin.notify_on_payment_receipt')],
            ];
        @endphp

        @foreach($customEvents as $key => $event)
            <div class="kwt-toggle-wrap">
                <div class="kwt-toggle-info">
                    <div class="kwt-toggle-label">{{ $event['label'] }}</div>
                    <div class="kwt-toggle-desc">{{ $event['desc'] }}</div>
                </div>
                <label class="kwt-toggle">
                    <input
                        type="checkbox"
                        name="integrations[{{ $key }}]"
                        value="1"
                        {{ !empty($integrations[$key]) ? 'checked' : '' }}
                    >
                    <span class="kwt-toggle-slider"></span>
                </label>
            </div>
        @endforeach
    </div>

    <button type="submit" class="kwt-btn kwt-btn-primary">{{ __('kwtsms::kwtsms.save') }}</button>
</form>
@endsection
