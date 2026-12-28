<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminResources;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Setting\UpdateSettingsRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesAdminResources;

    public function edit(): View
    {
        $settings = Setting::query()
            ->orderBy('group')
            ->orderBy('key')
            ->get();

        $grouped = $settings->groupBy('group');

        return view('admin.settings.edit', compact('settings', 'grouped'));
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        foreach ($request->validated()['settings'] as $key => $value) {
            Setting::query()->where('key', $key)->update(['value' => $value]);
        }

        if ($request->hasFile('welcome_leader_photo')) {
            $path = $this->storeImage($request->file('welcome_leader_photo'), 'settings');

            Setting::query()->where('key', 'welcome_leader_photo')->update(['value' => $path]);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Pengaturan situs berhasil disimpan.');
    }
}
