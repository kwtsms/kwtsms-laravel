@extends('kwtsms::admin.layout')

@section('title', 'Log #' . $log->id)

@section('content')
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
    <a href="{{ route('kwtsms.logs.index') }}" class="kwt-btn kwt-btn-sm kwt-btn-secondary">&larr; {{ __('kwtsms::admin.back') }}</a>
    <h1 class="kwt-page-title" style="margin-bottom:0;">Log #{{ $log->id }}</h1>
    <span class="kwt-status kwt-status-{{ $log->status }}">{{ ucfirst($log->status) }}</span>
    @if($log->is_test)
        <span class="kwt-status kwt-status-test">{{ __('kwtsms::admin.test') }}</span>
    @endif
</div>

<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.message_details') }}</div>

    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.recipient') }}</span>
        <span class="kwt-detail-value">{{ $log->recipient }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.sender_id') }}</span>
        <span class="kwt-detail-value">{{ $log->sender_id ?? '-' }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.message') }}</span>
        <span class="kwt-detail-value" style="white-space:pre-wrap;">{{ $log->message }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.event_type') }}</span>
        <span class="kwt-detail-value">{{ $log->event_type ?? '-' }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.message_id') }}</span>
        <span class="kwt-detail-value">{{ $log->message_id ?? '-' }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.numbers_sent') }}</span>
        <span class="kwt-detail-value">{{ $log->numbers_sent ?? 0 }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.points_charged') }}</span>
        <span class="kwt-detail-value">{{ $log->points_charged > 0 ? number_format($log->points_charged, 4) : '0' }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.balance_after') }}</span>
        <span class="kwt-detail-value">{{ $log->balance_after !== null ? number_format($log->balance_after, 2) : '-' }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.is_test') }}</span>
        <span class="kwt-detail-value">{{ $log->is_test ? __('kwtsms::admin.yes') : __('kwtsms::admin.no') }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.sent_at') }}</span>
        <span class="kwt-detail-value">{{ $log->sent_at?->format('Y-m-d H:i:s') ?? '-' }}</span>
    </div>
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.created_at') }}</span>
        <span class="kwt-detail-value">{{ $log->created_at?->format('Y-m-d H:i:s') }}</span>
    </div>
    @if($log->error_code)
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.error_code') }}</span>
{{-- Inline colours use theme tokens (light and dark). --}}
        <span class="kwt-detail-value" style="color:var(--kwt-error);">{{ $log->error_code }}</span>
    </div>
    @endif
    @if($log->error_message)
    <div class="kwt-detail-row">
        <span class="kwt-detail-key">{{ __('kwtsms::admin.error_message') }}</span>
        <span class="kwt-detail-value" style="color:var(--kwt-error);">{{ $log->error_message }}</span>
    </div>
    @endif
</div>

@if(!empty($log->api_request))
<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.api_request') }}</div>
    @php
        $requestData = $log->api_request;
        // Mask sensitive fields
        if (is_array($requestData)) {
            if (isset($requestData['password'])) {
                $requestData['password'] = '***masked***';
            }
            if (isset($requestData['username'])) {
                $requestData['username'] = '***masked***';
            }
        }
    @endphp
    <pre class="kwt-code">{{ json_encode($requestData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
</div>
@endif

@if(!empty($log->api_response))
<div class="kwt-card">
    <div class="kwt-card-title">{{ __('kwtsms::admin.api_response') }}</div>
    <pre class="kwt-code">{{ json_encode($log->api_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
</div>
@endif
@endsection
