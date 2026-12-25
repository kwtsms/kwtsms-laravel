<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark"><!-- Follow device light or dark mode. -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>kwtSMS Admin @hasSection('title') - @yield('title') @endif</title>
    <style>
        /* Colour tokens + dark mode via prefers-color-scheme, no hard-coded colours below. */
        :root {
            color-scheme: light dark;
            --kwt-orange: #FFA200; /* brand, same in both modes */
            --kwt-blue: #79CCF2;
            --kwt-text: #434345;
            --kwt-bg: #FFFFFF;
            --kwt-page: #F3F4F6;
            --kwt-border: #E5E7EB;
            --kwt-muted: #6B7280;
            --kwt-faint: #9CA3AF;
            --kwt-light: #F9FAFB;
            --kwt-hover: #E5E7EB;
            --kwt-success: #10B981;
            --kwt-error: #EF4444;
            --kwt-warning: #F59E0B;
            /* saturated fills carrying white text: same in both modes */
            --kwt-success-fill: #10B981;
            --kwt-error-fill: #EF4444;
            --kwt-on-accent: #fff; /* Text on orange/blue fills: white in light, dark in dark mode for contrast. */
            --kwt-orange-hover: #E69100;
            --kwt-blue-hover: #5BB8E0;
            --kwt-green-bg: #D1FAE5;
            --kwt-green-text: #065F46;
            --kwt-green-border: #6EE7B7;
            --kwt-red-bg: #FEE2E2;
            --kwt-red-text: #991B1B;
            --kwt-red-border: #FCA5A5;
            --kwt-red-hover-text: #7F1D1D;
            --kwt-amber-bg: #FEF3C7;
            --kwt-amber-text: #92400E;
            --kwt-blue-bg: #DBEAFE;
            --kwt-blue-text: #1E40AF;
            --kwt-orange-soft: #FFF7ED;
            --kwt-orange-soft-text: #C2410C;
            --kwt-toggle-off: #D1D5DB;
            --kwt-code-bg: #1F2937;
            --kwt-code-text: #E5E7EB;
            --kwt-shadow: rgba(0, 0, 0, 0.08);
            --kwt-ring: rgba(255, 162, 0, 0.1);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --kwt-text: #E5E7EB;
                --kwt-bg: #1A1D23;
                --kwt-page: #111318;
                --kwt-border: #2E333D;
                --kwt-muted: #9CA3AF;
                --kwt-faint: #8B93A1;
                --kwt-light: #22262E;
                --kwt-hover: #2E333D;
                --kwt-success: #34D399;
                --kwt-error: #F87171;
                --kwt-warning: #FBBF24;
                --kwt-green-bg: #13291C;
                --kwt-green-text: #8EE0A6;
                --kwt-green-border: #1F5A37;
                --kwt-red-bg: #3D1D1D;
                --kwt-red-text: #FFB4B4;
                --kwt-red-border: #7F2D2D;
                --kwt-red-hover-text: #FFD6D6;
                --kwt-amber-bg: #33270F;
                --kwt-amber-text: #FCD34D;
                --kwt-blue-bg: #172554;
                --kwt-blue-text: #BFDBFE;
                --kwt-orange-soft: #3A2608;
                --kwt-orange-soft-text: #FDBA74;
                --kwt-toggle-off: #4B5563;
                --kwt-on-accent: #111318;
                --kwt-code-bg: #0D0F13;
                --kwt-code-text: #E5E7EB;
                --kwt-shadow: rgba(0, 0, 0, 0.5);
                --kwt-ring: rgba(255, 162, 0, 0.25);
            }
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--kwt-page);
            color: var(--kwt-text);
            font-size: 14px;
            line-height: 1.5;
        }

        a {
            color: var(--kwt-orange);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Top bar */
        .kwt-topbar {
            background: var(--kwt-bg);
            border-bottom: 3px solid var(--kwt-orange);
            padding: 0 24px;
            display: flex;
            align-items: center;
            height: 56px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 4px var(--kwt-shadow);
        }

        .kwt-logo {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--kwt-orange);
            letter-spacing: -0.5px;
            margin-right: 8px;
        }

        .kwt-logo span {
            color: var(--kwt-blue);
        }

        .kwt-topbar-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
        }

        .kwt-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .kwt-badge-green {
            background: var(--kwt-green-bg);
            color: var(--kwt-green-text);
        }

        .kwt-badge-red {
            background: var(--kwt-red-bg);
            color: var(--kwt-red-text);
        }

        .kwt-badge-yellow {
            background: var(--kwt-amber-bg);
            color: var(--kwt-amber-text);
        }

        .kwt-badge-blue {
            background: var(--kwt-blue-bg);
            color: var(--kwt-blue-text);
        }

        .kwt-badge-orange {
            background: var(--kwt-orange-soft);
            color: var(--kwt-orange-soft-text);
        }

        /* Layout */
        .kwt-wrapper {
            display: flex;
            min-height: calc(100vh - 56px);
        }

        /* Sidebar */
        .kwt-sidebar {
            width: 220px;
            background: var(--kwt-bg);
            border-right: 1px solid var(--kwt-border);
            padding: 20px 0;
            flex-shrink: 0;
            position: sticky;
            top: 56px;
            height: calc(100vh - 56px);
            overflow-y: auto;
        }

        .kwt-nav {
            list-style: none;
        }

        .kwt-nav-item a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: var(--kwt-text);
            font-size: 14px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.15s;
        }

        [dir="rtl"] .kwt-nav-item a {
            border-left: none;
            border-right: 3px solid transparent;
        }

        .kwt-nav-item a:hover {
            background: var(--kwt-light);
            color: var(--kwt-orange);
            text-decoration: none;
        }

        .kwt-nav-item a.active {
            background: var(--kwt-orange-soft);
            color: var(--kwt-orange);
            border-left-color: var(--kwt-orange);
            font-weight: 600;
        }

        [dir="rtl"] .kwt-nav-item a.active {
            border-left-color: transparent;
            border-right-color: var(--kwt-orange);
        }

        .kwt-nav-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Main content */
        .kwt-main {
            flex: 1;
            padding: 28px;
            max-width: 1100px;
        }

        .kwt-page-title {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--kwt-text);
            margin-bottom: 20px;
        }

        /* Cards */
        .kwt-card {
            background: var(--kwt-bg);
            border: 1px solid var(--kwt-border);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .kwt-card-title {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--kwt-text);
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--kwt-border);
        }

        /* Grid */
        .kwt-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .kwt-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        @media (max-width: 768px) {
            .kwt-grid-3,
            .kwt-grid-2 {
                grid-template-columns: 1fr;
            }

            .kwt-wrapper {
                flex-direction: column;
            }

            .kwt-main {
                min-width: 0;
            }

            .kwt-topbar {
                height: auto;
                min-height: 56px;
                flex-wrap: wrap;
                position: static;
            }

            .kwt-sidebar {
                width: 100%;
                height: auto;
                padding: 0;
                position: static;
                border-right: 0;
                overflow-x: auto;
            }

            .kwt-nav {
                display: flex;
            }

            .kwt-nav-item a {
                white-space: nowrap;
            }
        }

        /* Stat cards */
        .kwt-stat-card {
            background: var(--kwt-bg);
            border: 1px solid var(--kwt-border);
            border-radius: 8px;
            padding: 18px 20px;
            text-align: center;
        }

        .kwt-stat-value {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--kwt-orange);
            line-height: 1;
            margin-bottom: 6px;
        }

        .kwt-stat-label {
            font-size: 12px;
            color: var(--kwt-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Flash messages */
        .kwt-flash {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
        }

        .kwt-flash-success {
            background: var(--kwt-green-bg);
            color: var(--kwt-green-text);
            border: 1px solid var(--kwt-green-border);
        }

        .kwt-flash-error {
            background: var(--kwt-red-bg);
            color: var(--kwt-red-text);
            border: 1px solid var(--kwt-red-border);
        }

        /* Forms */
        .kwt-form-group {
            margin-bottom: 16px;
        }

        .kwt-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--kwt-text);
            margin-bottom: 6px;
        }

        .kwt-input,
        .kwt-select,
        .kwt-textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--kwt-border);
            border-radius: 6px;
            font-size: 14px;
            color: var(--kwt-text);
            background: var(--kwt-bg);
            outline: none;
            transition: border-color 0.15s;
            font-family: inherit;
        }

        .kwt-input:focus,
        .kwt-select:focus,
        .kwt-textarea:focus {
            border-color: var(--kwt-orange);
            box-shadow: 0 0 0 3px var(--kwt-ring);
        }

        .kwt-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .kwt-help-text {
            font-size: 12px;
            color: var(--kwt-muted);
            margin-top: 4px;
        }

        .kwt-error-text {
            font-size: 12px;
            color: var(--kwt-error);
            margin-top: 4px;
        }

        /* Buttons */
        .kwt-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
            font-family: inherit;
            text-decoration: none;
        }

        .kwt-btn:hover {
            text-decoration: none;
        }

        /* Text on orange/blue fills uses --kwt-on-accent. */
        .kwt-btn-primary {
            background: var(--kwt-orange);
            color: var(--kwt-on-accent);
        }

        .kwt-btn-primary:hover {
            background: var(--kwt-orange-hover);
            color: var(--kwt-on-accent);
        }

        .kwt-btn-secondary {
            background: var(--kwt-light);
            color: var(--kwt-text);
            border: 1px solid var(--kwt-border);
        }

        .kwt-btn-secondary:hover {
            background: var(--kwt-hover);
        }

        .kwt-btn-danger {
            background: var(--kwt-red-bg);
            color: var(--kwt-red-text);
            border: 1px solid var(--kwt-red-border);
        }

        .kwt-btn-danger:hover {
            background: var(--kwt-red-border);
            color: var(--kwt-red-hover-text);
        }

        .kwt-btn-blue {
            background: var(--kwt-blue);
            color: var(--kwt-on-accent);
        }

        .kwt-btn-blue:hover {
            background: var(--kwt-blue-hover);
            color: var(--kwt-on-accent);
        }

        .kwt-btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }

        /* Tables */
        .kwt-table-wrap {
            overflow-x: auto;
        }

        .kwt-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .kwt-table th {
            background: var(--kwt-light);
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--kwt-muted);
            border-bottom: 1px solid var(--kwt-border);
            white-space: nowrap;
        }

        [dir="rtl"] .kwt-table th {
            text-align: right;
        }

        .kwt-table td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--kwt-border);
            vertical-align: middle;
        }

        .kwt-table tr:last-child td {
            border-bottom: none;
        }

        .kwt-table tr:hover td {
            background: var(--kwt-light);
        }

        /* Status badges */
        .kwt-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 600;
        }

        .kwt-status-sent {
            background: var(--kwt-green-bg);
            color: var(--kwt-green-text);
        }

        .kwt-status-failed {
            background: var(--kwt-red-bg);
            color: var(--kwt-red-text);
        }

        .kwt-status-pending {
            background: var(--kwt-amber-bg);
            color: var(--kwt-amber-text);
        }

        .kwt-status-test {
            background: var(--kwt-blue-bg);
            color: var(--kwt-blue-text);
        }

        /* Toggle switch */
        .kwt-toggle-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--kwt-border);
        }

        .kwt-toggle-wrap:last-child {
            border-bottom: none;
        }

        .kwt-toggle-info {
            flex: 1;
        }

        .kwt-toggle-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--kwt-text);
        }

        .kwt-toggle-desc {
            font-size: 12px;
            color: var(--kwt-muted);
            margin-top: 2px;
        }

        .kwt-toggle {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .kwt-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .kwt-toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--kwt-toggle-off);
            border-radius: 24px;
            transition: 0.2s;
        }

        .kwt-toggle-slider:before {
            position: absolute;
            content: '';
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background: white; /* toggle knob, same in both modes */
            border-radius: 50%;
            transition: 0.2s;
        }

        .kwt-toggle input:checked + .kwt-toggle-slider {
            background: var(--kwt-orange);
        }

        .kwt-toggle input:checked + .kwt-toggle-slider:before {
            transform: translateX(20px);
        }

        /* Actions row */
        .kwt-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .kwt-actions-right {
            margin-left: auto;
        }

        /* Pagination */
        .kwt-pagination {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-top: 16px;
        }

        .kwt-pagination a,
        .kwt-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 6px;
            font-size: 13px;
            border: 1px solid var(--kwt-border);
            color: var(--kwt-text);
            background: var(--kwt-bg);
        }

        .kwt-pagination a:hover {
            background: var(--kwt-light);
            text-decoration: none;
        }

        .kwt-pagination span.current {
            background: var(--kwt-orange);
            color: var(--kwt-on-accent);
            border-color: var(--kwt-orange);
            font-weight: 600;
        }

        /* Code/pre */
        .kwt-code {
            background: var(--kwt-code-bg);
            color: var(--kwt-code-text);
            border-radius: 6px;
            padding: 14px 16px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            overflow-x: auto;
            line-height: 1.6;
        }

        /* Footer */
        .kwt-footer {
            text-align: center;
            padding: 16px;
            font-size: 12px;
            color: var(--kwt-muted);
            border-top: 1px solid var(--kwt-border);
            margin-top: 40px;
        }

        /* Detail row */
        .kwt-detail-row {
            display: flex;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--kwt-border);
            font-size: 13px;
        }

        .kwt-detail-row:last-child {
            border-bottom: none;
        }

        .kwt-detail-key {
            font-weight: 600;
            color: var(--kwt-muted);
            min-width: 160px;
            flex-shrink: 0;
        }

        .kwt-detail-value {
            color: var(--kwt-text);
            word-break: break-all;
        }

        /* Empty state */
        .kwt-empty {
            text-align: center;
            padding: 40px 20px;
            color: var(--kwt-muted);
        }

        .kwt-empty-icon {
            font-size: 36px;
            margin-bottom: 8px;
        }

        /* Char counter */
        .kwt-char-counter {
            font-size: 12px;
            color: var(--kwt-muted);
            text-align: right;
            margin-top: 4px;
        }

        .kwt-char-counter.warning {
            color: var(--kwt-warning);
        }

        .kwt-char-counter.danger {
            color: var(--kwt-error);
        }

        /* Inline form row */
        .kwt-form-row {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }

        .kwt-form-row .kwt-form-group {
            flex: 1;
            margin-bottom: 0;
        }
    </style>
    <script>window.kwtSmsConfig = { connectUrl: '{{ route("kwtsms.settings.connect") }}' };</script>
</head>
<body>

    <div class="kwt-topbar">
        <span class="kwt-logo">kwt<span>SMS</span></span>
        <div class="kwt-topbar-badges">
            @if(config('kwtsms.enabled', true))
                <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::admin.enabled') }}</span>
            @else
                <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::admin.disabled') }}</span>
            @endif
            @if(config('kwtsms.test_mode', false))
                <span class="kwt-badge kwt-badge-yellow">{{ __('kwtsms::admin.test_mode') }}</span>
            @endif
            @if(!empty(config('kwtsms.username')) && !empty(config('kwtsms.password')))
                <span class="kwt-badge kwt-badge-green">{{ __('kwtsms::admin.configured') }}</span>
            @else
                <span class="kwt-badge kwt-badge-red">{{ __('kwtsms::admin.not_configured') }}</span>
            @endif
        </div>
    </div>

    <div class="kwt-wrapper">
        <nav class="kwt-sidebar">
            <ul class="kwt-nav">
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.dashboard') }}" class="{{ request()->routeIs('kwtsms.dashboard') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        {{ __('kwtsms::kwtsms.dashboard') }}
                    </a>
                </li>
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.settings') }}" class="{{ request()->routeIs('kwtsms.settings*') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ __('kwtsms::kwtsms.settings') }}
                    </a>
                </li>
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.templates.index') }}" class="{{ request()->routeIs('kwtsms.templates*') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        {{ __('kwtsms::kwtsms.templates') }}
                    </a>
                </li>
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.integrations') }}" class="{{ request()->routeIs('kwtsms.integrations*') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        {{ __('kwtsms::kwtsms.integrations') }}
                    </a>
                </li>
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.logs.index') }}" class="{{ request()->routeIs('kwtsms.logs*') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        {{ __('kwtsms::kwtsms.logs') }}
                    </a>
                </li>
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.alerts') }}" class="{{ request()->routeIs('kwtsms.alerts*') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        {{ __('kwtsms::kwtsms.admin_alerts') }}
                    </a>
                </li>
                <li class="kwt-nav-item">
                    <a href="{{ route('kwtsms.help') }}" class="{{ request()->routeIs('kwtsms.help*') ? 'active' : '' }}">
                        <svg class="kwt-nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ __('kwtsms::kwtsms.help') }}
                    </a>
                </li>
            </ul>
        </nav>

        <main class="kwt-main">
            @if(session('success'))
                <div class="kwt-flash kwt-flash-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="kwt-flash kwt-flash-error">{{ session('error') }}</div>
            @endif

            @yield('content')

            <div class="kwt-footer">
                kwtSMS Laravel Package &middot; <a href="{{ route('kwtsms.help') }}">{{ __('kwtsms::admin.help') }}</a>
            </div>
        </main>
    </div>

    <script>
        // On a phone the menu is one scrolling row: show the current page in it.
        (function () {
            var item = document.querySelector('.kwt-nav-item a.active');
            if (item && window.innerWidth <= 768) item.scrollIntoView({ block: 'nearest', inline: 'center' });
        })();

        // CSRF token helper for AJAX
        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        }

        // Confirm dialog helper
        function confirmAction(message, form) {
            if (confirm(message || @json(__('kwtsms::admin.are_you_sure')))) {
                form.submit();
            }
            return false;
        }

        // Character counter for SMS body textarea
        function initCharCounter(textareaId, counterId) {
            var textarea = document.getElementById(textareaId);
            var counter = document.getElementById(counterId);
            if (!textarea || !counter) { return; }

            function update() {
                var text = textarea.value;
                // Same count as the gateway: 160 or 70 for one page, 153 or 67 for each page of a longer text.
                var gsm = /^[@\u00a3$\u00a5\u00e8\u00e9\u00f9\u00ec\u00f2\u00c7\n\u00d8\u00f8\r\u00c5\u00e5\u0394_\u03a6\u0393\u039b\u03a9\u03a0\u03a8\u03a3\u0398\u039e\u00c6\u00e6\u00df\u00c9 !"#\u00a4%&'()*+,\-.\/0-9:;<=>?\u00a1A-Z\u00c4\u00d6\u00d1\u00dc\u00a7a-z\u00e4\u00f6\u00f1\u00fc\u00e0{}\[\]\\~^|\u20ac]*$/.test(text);
                var len = gsm ? text.length + (text.match(/[{}\[\]\\~^|\u20ac]/g) || []).length : text.length;
                var smsCount = len <= (gsm ? 160 : 70) ? 1 : Math.ceil(len / (gsm ? 153 : 67));
                counter.textContent = @json(__('kwtsms::admin.chars_characters_pages_sms')).replace(':chars', len).replace(':pages', smsCount);
                counter.className = 'kwt-char-counter';
                if (smsCount > 2) { counter.className += ' danger'; }
                else if (smsCount > 1) { counter.className += ' warning'; }
            }

            textarea.addEventListener('input', update);
            update();
        }

        // Connect/test connection button
        function testConnection(btn) {
            btn.disabled = true;
            btn.textContent = @json(__('kwtsms::admin.connecting'));

            fetch('{{ route("kwtsms.settings.connect") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({}),
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                btn.disabled = false;
                if (data.success) {
                    btn.textContent = @json(__('kwtsms::kwtsms.connected'));
                    btn.style.background = 'var(--kwt-success-fill)';
                    var info = document.getElementById('connect-result');
                    if (info) {
                        info.textContent = @json(__('kwtsms::kwtsms.balance')) + ': ' + (data.balance !== undefined ? data.balance : '-');
                        info.style.display = 'inline';
                    }
                } else {
                    btn.textContent = @json(__('kwtsms::admin.failed'));
                    btn.style.background = 'var(--kwt-error-fill)';
                    var info2 = document.getElementById('connect-result');
                    if (info2) {
                        info2.textContent = data.message || @json(__('kwtsms::admin.connection_failed'));
                        info2.style.display = 'inline';
                        info2.style.color = 'var(--kwt-error)';
                    }
                }
            })
            .catch(function() {
                btn.disabled = false;
                btn.textContent = @json(__('kwtsms::admin.error'));
                btn.style.background = 'var(--kwt-error-fill)';
            });
        }
    </script>

</body>
</html>
