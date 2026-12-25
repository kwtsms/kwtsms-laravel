@extends('kwtsms::admin.layout')

@section('title', __('kwtsms::kwtsms.help'))

@section('content')
<h1 class="kwt-page-title">{{ __('kwtsms::kwtsms.help') }}</h1>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.quick_start_guide') }}</div>
    <ol style="padding-inline-start:20px;line-height:2;font-size:14px;">
        <li>{!! __('kwtsms::admin.add_your_api_username_and_password_to', ['file' => '<code dir="ltr">.env</code>', 'user' => '<code dir="ltr">KWTSMS_USERNAME</code>', 'pass' => '<code dir="ltr">KWTSMS_PASSWORD</code>']) !!}</li>
        <li>{!! __('kwtsms::admin.set_your_sender_id_code', ['code' => '<code dir="ltr">KWTSMS_SENDER=YourName</code>']) !!}</li>
        <li>{!! __('kwtsms::admin.open_page_and_click_button', ['page' => '<a href="'.route('kwtsms.settings').'">'.e(__('kwtsms::kwtsms.settings')).'</a>', 'button' => e(__('kwtsms::kwtsms.test_connection'))]) !!}</li>
        <li>{!! __('kwtsms::admin.create_the_texts_of_your_events_in', ['page' => '<a href="'.route('kwtsms.templates.index').'">'.e(__('kwtsms::kwtsms.templates')).'</a>']) !!}</li>
        <li>{!! __('kwtsms::admin.turn_events_on_or_off_in_page', ['page' => '<a href="'.route('kwtsms.integrations').'">'.e(__('kwtsms::kwtsms.integrations')).'</a>']) !!}</li>
        <li>{{ __('kwtsms::admin.use_the_notification_channel_in_your_laravel') }}</li>
    </ol>
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.sending_sms_in_code') }}</div>

{{-- Inline colours use theme tokens (light and dark). --}}
    <p style="font-size:13px;color:var(--kwt-muted);margin-bottom:12px;">{{ __('kwtsms::admin.using_the_notification_channel') }}</p>
    <pre class="kwt-code" dir="ltr">// In your Notification class:
public function via($notifiable): array
{
    return ['kwtsms'];
}

public function toKwtSms($notifiable): KwtSmsMessage
{
    return (new KwtSmsMessage)
        ->content('Your message text here')
        ->sender('MYSENDER');
}</pre>

    <p style="font-size:13px;color:var(--kwt-muted);margin:16px 0 12px;">{{ __('kwtsms::admin.using_smssender_directly') }}</p>
    <pre class="kwt-code" dir="ltr">use KwtSMS\Laravel\Services\SmsSender;

$sender = app(SmsSender::class);
$sender->send('965XXXXXXXX', 'Hello from kwtSMS!');</pre>
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.template_variables') }}</div>
    <p style="font-size:13px;color:var(--kwt-muted);margin-bottom:12px;">
        {!! __('kwtsms::admin.write_code_in_the_template_text_and', ['code' => '<code dir="ltr">{'.'{variable_name}'.'}</code>']) !!}
    </p>
    <pre class="kwt-code" dir="ltr">// Template body: "Dear @{{name}}, your order @{{order_id}} is confirmed."
// Rendered with data: ['name' => 'Ahmed', 'order_id' => '#1234']

$sender->send('965XXXXXXXX', 'Dear Ahmed, your order #1234 is confirmed.');</pre>
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.environment_variables') }}</div>
    <div class="kwt-table-wrap">
        <table class="kwt-table">
            <thead>
                <tr>
                    <th>{{ __('kwtsms::admin.variable') }}</th>
                    <th>{{ __('kwtsms::admin.default') }}</th>
                    <th>{{ __('kwtsms::admin.description') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>KWTSMS_USERNAME</code></td>
                    <td>-</td>
                    <td>{{ __('kwtsms::admin.your_kwtsms_api_username') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_PASSWORD</code></td>
                    <td>-</td>
                    <td>{{ __('kwtsms::admin.your_kwtsms_api_password') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_SENDER</code></td>
                    <td>KWT-SMS</td>
                    <td>{{ __('kwtsms::admin.default_sender_id') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_ENABLED</code></td>
                    <td>true</td>
                    <td>{{ __('kwtsms::admin.enabledisable_all_sms_sending') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_TEST_MODE</code></td>
                    <td>false</td>
                    <td>{{ __('kwtsms::admin.test_mode_messages_queued_but_not_delivered') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_API_URL</code></td>
                    <td><bdi dir="ltr">https://www.kwtsms.com/API/</bdi></td>
                    <td>{{ __('kwtsms::admin.api_base_url') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_TIMEOUT</code></td>
                    <td>30</td>
                    <td>{{ __('kwtsms::admin.http_timeout_in_seconds') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_ADMIN_PREFIX</code></td>
                    <td>kwtsms</td>
                    <td>{{ __('kwtsms::admin.admin_panel_url_prefix') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_LOG_RETENTION</code></td>
                    <td>90</td>
                    <td>{{ __('kwtsms::admin.days_to_keep_sms_logs_deleted_daily') }}</td>
                </tr>
                <tr>
                    <td><code>KWTSMS_DEBUG</code></td>
                    <td>false</td>
                    <td>{{ __('kwtsms::admin.enable_debug_logging') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.api_error_codes') }}</div>
    <div class="kwt-table-wrap">
        <table class="kwt-table">
            <thead>
                <tr>
                    <th>{{ __('kwtsms::admin.code') }}</th>
                    <th>{{ __('kwtsms::admin.meaning') }}</th>
                    <th>{{ __('kwtsms::admin.action') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>ERR003</code></td>
                    <td>{{ __('kwtsms::admin.wrong_api_username_or_password') }}</td>
                    <td>{{ __('kwtsms::admin.check_kwtsmsusername_and_kwtsmspassword') }}</td>
                </tr>
                <tr>
                    <td><code>ERR006</code></td>
                    <td>{{ __('kwtsms::admin.no_valid_phone_number') }}</td>
                    <td>{{ __('kwtsms::admin.use_the_international_format_without_or_00') }}</td>
                </tr>
                <tr>
                    <td><code>ERR008</code></td>
                    <td>{{ __('kwtsms::admin.this_sender_id_is_not_allowed') }}</td>
                    <td>{{ __('kwtsms::admin.use_a_sender_id_registered_on_your') }}</td>
                </tr>
                <tr>
                    <td><code>ERR009</code></td>
                    <td>{{ __('kwtsms::admin.the_message_is_empty') }}</td>
                    <td>{{ __('kwtsms::admin.write_a_message_text') }}</td>
                </tr>
                <tr>
                    <td><code>ERR010</code></td>
                    <td>{{ __('kwtsms::admin.no_credits_left') }}</td>
                    <td>{{ __('kwtsms::admin.recharge_your_kwtsms_account') }}</td>
                </tr>
                <tr>
                    <td><code>ERR011</code></td>
                    <td>{{ __('kwtsms::admin.not_enough_credits_for_this_message') }}</td>
                    <td>{{ __('kwtsms::admin.recharge_your_kwtsms_account') }}</td>
                </tr>
                <tr>
                    <td><code>ERR012</code></td>
                    <td>{{ __('kwtsms::admin.message_too_long') }}</td>
                    <td>{{ __('kwtsms::admin.use_7_sms_pages_or_less') }}</td>
                </tr>
                <tr>
                    <td><code>ERR024</code></td>
                    <td>{{ __('kwtsms::admin.your_server_ip_is_not_allowed') }}</td>
                    <td>{{ __('kwtsms::admin.add_the_ip_in_the_api_settings') }}</td>
                </tr>
                <tr>
                    <td><code>ERR025</code></td>
                    <td>{{ __('kwtsms::admin.wrong_phone_number') }}</td>
                    <td>{{ __('kwtsms::admin.check_the_number_and_its_country_code') }}</td>
                </tr>
                <tr>
                    <td><code>ERR026</code></td>
                    <td>{{ __('kwtsms::admin.country_not_active_on_your_account') }}</td>
                    <td>{{ __('kwtsms::admin.ask_kwtsms_support_to_activate_the_country') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.support') }}</div>
    <div style="font-size:14px;line-height:1.8;">
        <p>{{ __('kwtsms::admin.for_kwtsms_api_support_visit_the_official') }}</p>
        <p>{{ __('kwtsms::admin.for_package_issues_check_the_package_documentation') }}</p>
        <p>{!! __('kwtsms::admin.package_code', ['code' => '<code dir="ltr">kwtsms/laravel-kwtsms</code>']) !!}</p>
    </div>
</div>
@endsection
