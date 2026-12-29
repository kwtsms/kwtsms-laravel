<?php

namespace KwtSMS\Laravel\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use KwtSMS\Laravel\Http\Requests\Admin\IntegrationsUpdateRequest;
use KwtSMS\Laravel\Models\KwtSmsSetting;
use KwtSMS\Laravel\Services\SmsSender;

class IntegrationsController extends Controller
{
    public function index(): View
    {
        // Never saved: every event is on.
        $integrations = KwtSmsSetting::get('integrations') ?? array_fill_keys(SmsSender::TOGGLE_EVENTS, true);

        return view('kwtsms::admin.integrations', compact('integrations'));
    }

    public function update(IntegrationsUpdateRequest $request): RedirectResponse
    {
        $integrations = $request->validated()['integrations'] ?? [];
        KwtSmsSetting::set('integrations', $integrations);

        return redirect()->route('kwtsms.integrations')->with('success', __('kwtsms::kwtsms.integrations_saved'));
    }
}
