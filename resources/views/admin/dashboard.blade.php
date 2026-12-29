@extends('kwtsms::admin.layout')

@section('title', __('kwtsms::kwtsms.dashboard'))

@section('content')
<h1 class="kwt-page-title">{{ __('kwtsms::kwtsms.dashboard') }}</h1>

<div class="kwt-grid-3" style="margin-bottom:20px;">
    <div class="kwt-stat-card">
        <div class="kwt-stat-value">
            {{ $balance !== null ? number_format((float)$balance, 1) : '-' }}
        </div>
        <div class="kwt-stat-label">{{ __('kwtsms::kwtsms.balance') }} ({{ __('kwtsms::kwtsms.credits') }})</div>
    </div>
    <div class="kwt-stat-card">
        <div class="kwt-stat-value">{{ number_format($totalSent7Days) }}</div>
        <div class="kwt-stat-label">{{ __('kwtsms::admin.sent_last_7_days') }}</div>
    </div>
    <div class="kwt-stat-card">
        <div class="kwt-stat-value">{{ number_format($totalSent30Days) }}</div>
        <div class="kwt-stat-label">{{ __('kwtsms::admin.sent_last_30_days') }}</div>
    </div>
</div>

<div class="kwt-grid-2" style="margin-bottom:20px;">
    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.gateway_status') }}</div>
        <div class="kwt-detail-row">
            <span class="kwt-detail-key">{{ __('kwtsms::admin.status') }}</span>
            <span class="kwt-detail-value">
                @if($isConfigured)
                    <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::kwtsms.connected') }}</span>
                @else
                    <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::kwtsms.not_connected') }}</span>
                @endif
            </span>
        </div>
        <div class="kwt-detail-row">
            <span class="kwt-detail-key">{{ __('kwtsms::admin.sms_sending') }}</span>
            <span class="kwt-detail-value">
                @if($isEnabled)
                    <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::kwtsms.enabled') }}</span>
                @else
                    <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::kwtsms.disabled') }}</span>
                @endif
            </span>
        </div>
        <div class="kwt-detail-row">
            <span class="kwt-detail-key">{{ __('kwtsms::admin.mode') }}</span>
            <span class="kwt-detail-value">
                @if($isTestMode)
                    <span class="kwt-badge kwt-badge-yellow">{{ __('kwtsms::kwtsms.test_mode') }}</span>
                @else
                    <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::admin.live') }}</span>
                @endif
            </span>
        </div>
        <div class="kwt-detail-row">
            <span class="kwt-detail-key">{{ __('kwtsms::admin.sender_id') }}</span>
            <span class="kwt-detail-value">{{ config('kwtsms.sender', '-') }}</span>
        </div>
        @if($lastSync)
        <div class="kwt-detail-row">
            <span class="kwt-detail-key">{{ __('kwtsms::admin.last_sync') }}</span>
            <span class="kwt-detail-value">{{ $lastSync }}</span>
        </div>
        @endif
        @if(!empty($senderids) && is_array($senderids))
        <div class="kwt-detail-row">
            <span class="kwt-detail-key">{{ __('kwtsms::admin.sender_ids') }}</span>
            <span class="kwt-detail-value">
                @foreach($senderids as $sid)
                    <span class="kwt-badge kwt-badge-blue" style="margin-right:4px;">{{ $sid }}</span>
                @endforeach
            </span>
        </div>
        @endif
    </div>

    <div class="kwt-card">
        <div class="kwt-card-title">{{ __('kwtsms::admin.quick_actions') }}</div>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('kwtsms.settings') }}" class="kwt-btn kwt-btn-secondary">
                {{ __('kwtsms::admin.configure_api_credentials') }}
            </a>
            <a href="{{ route('kwtsms.templates.create') }}" class="kwt-btn kwt-btn-secondary">
                {{ __('kwtsms::admin.create_sms_template') }}
            </a>
            <a href="{{ route('kwtsms.logs.index') }}" class="kwt-btn kwt-btn-secondary">
                {{ __('kwtsms::admin.view_logs') }}
            </a>
            @if(!$isConfigured)
                <div class="kwt-flash kwt-flash-error" style="margin:0;">
                    API credentials not configured. <a href="{{ route('kwtsms.settings') }}">{{ __('kwtsms::admin.go_to_settings') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="kwt-card">
    <div class="kwt-card-title" style="display:flex;align-items:center;justify-content:space-between;">
        <span>{{ __('kwtsms::admin.recent_logs') }}</span>
        <a href="{{ route('kwtsms.logs.index') }}" class="kwt-btn kwt-btn-sm kwt-btn-secondary">{{ __('kwtsms::admin.view_all') }}</a>
    </div>
    @if($recentLogs->isEmpty())
        <div class="kwt-empty">
            <div class="kwt-empty-icon">&#128203;</div>
            <div>{{ __('kwtsms::admin.no_messages_sent_yet') }}</div>
        </div>
    @else
        <div class="kwt-table-wrap">
            <table class="kwt-table">
                <thead>
                    <tr>
                        <th>{{ __('kwtsms::admin.recipient') }}</th>
                        <th>{{ __('kwtsms::admin.sender') }}</th>
                        <th>{{ __('kwtsms::admin.status') }}</th>
                        <th>{{ __('kwtsms::admin.event') }}</th>
                        <th>{{ __('kwtsms::admin.date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentLogs as $log)
                        <tr>
                            <td>{{ $log->recipient }}</td>
                            <td>{{ $log->sender_id ?? '-' }}</td>
                            <td>
                                <span class="kwt-status kwt-status-{{ $log->status }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                                @if($log->is_test)
                                    <span class="kwt-status kwt-status-test" style="margin-left:4px;">{{ __('kwtsms::admin.test') }}</span>
                                @endif
                            </td>
                            <td>{{ $log->event_type ?? '-' }}</td>
                            <td>{{ $log->created_at?->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
