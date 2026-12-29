@extends('kwtsms::admin.layout')

@section('title', $template ? __('kwtsms::admin.edit_template') : __('kwtsms::admin.create_template'))

@section('content')
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
    <a href="{{ route('kwtsms.templates.index') }}" class="kwt-btn kwt-btn-sm kwt-btn-secondary">&larr; {{ __('kwtsms::admin.back') }}</a>
    <h1 class="kwt-page-title" style="margin-bottom:0;">
        {{ $template ? __('kwtsms::admin.edit_template') : __('kwtsms::admin.create_template') }}
    </h1>
</div>

<div class="kwt-card">
    <form
        method="POST"
        action="{{ $template ? route('kwtsms.templates.update', $template) : route('kwtsms.templates.store') }}"
    >
        @csrf
        @if($template)
            @method('PUT')
        @endif

        <div class="kwt-form-group">
            <label class="kwt-label" for="name">{{ __('kwtsms::admin.template_name') }}</label>
            <input
                type="text"
                id="name"
                name="name"
                class="kwt-input"
                value="{{ old('name', $template?->name) }}"
                required
                maxlength="100"
                placeholder="e.g. Order Confirmation EN"
            >
            @error('name')
                <div class="kwt-error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="kwt-form-row">
            <div class="kwt-form-group">
                <label class="kwt-label" for="event_type">{{ __('kwtsms::admin.event_type') }}</label>
                <input
                    type="text"
                    id="event_type"
                    name="event_type"
                    class="kwt-input"
                    value="{{ old('event_type', $template?->event_type) }}"
                    required
                    maxlength="60"
                    placeholder="e.g. order_placed"
                >
                <div class="kwt-help-text">{{ __('kwtsms::admin.use_snakecase_eg_orderplaced_otp_passwordreset') }}</div>
                @error('event_type')
                    <div class="kwt-error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="kwt-form-group" style="max-width:160px;">
                <label class="kwt-label" for="locale">{{ __('kwtsms::admin.locale') }}</label>
                <select id="locale" name="locale" class="kwt-select">
                    <option value="en" {{ old('locale', $template?->locale) === 'en' ? 'selected' : '' }}>{{ __('kwtsms::admin.english_en') }}</option>
                    <option value="ar" {{ old('locale', $template?->locale) === 'ar' ? 'selected' : '' }}>{{ __('kwtsms::admin.arabic_ar') }}</option>
                </select>
                @error('locale')
                    <div class="kwt-error-text">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="kwt-form-group">
            <label class="kwt-label" for="body">{{ __('kwtsms::admin.message_body') }}</label>
            <textarea
                id="body"
                name="body"
                class="kwt-textarea"
                rows="5"
                required
                placeholder="e.g. Your order @{{order_number}} has been placed."
            >{{ old('body', $template?->body) }}</textarea>
            <div id="body-counter" class="kwt-char-counter"></div>
            <div class="kwt-help-text">{!! __('kwtsms::admin.write_a_variable_as_code', ['code' => '<code dir="ltr">{'.'{order_number}'.'}</code>']) !!}</div>
            @error('body')
                <div class="kwt-error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="kwt-form-group">
            <label class="kwt-toggle" style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    style="width:auto;height:auto;opacity:1;position:static;"
                    {{ old('is_active', $template?->is_active ?? true) ? 'checked' : '' }}
                >
                <span class="kwt-label" style="margin-bottom:0;cursor:pointer;">{{ __('kwtsms::admin.active') }}</span>
            </label>
            <div class="kwt-help-text" style="margin-top:4px;">{{ __('kwtsms::admin.inactive_templates_will_not_be_used_for') }}</div>
        </div>

        <div class="kwt-actions">
            <button type="submit" class="kwt-btn kwt-btn-primary">
                {{ $template ? __('kwtsms::kwtsms.save') : __('kwtsms::kwtsms.create') }}
            </button>
            <a href="{{ route('kwtsms.templates.index') }}" class="kwt-btn kwt-btn-secondary">{{ __('kwtsms::kwtsms.cancel') }}</a>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        initCharCounter('body', 'body-counter');
    });
</script>
@endsection
