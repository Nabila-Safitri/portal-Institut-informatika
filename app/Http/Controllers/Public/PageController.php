<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function visionMission(): View
    {
        $settings = Setting::query()->pluck('value', 'key');

        $missionItems = collect(preg_split('/\r\n|\r|\n/', (string) ($settings['mission_items'] ?? '')))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values();

        return view('public.visi-misi', compact('settings', 'missionItems'));
    }
}
