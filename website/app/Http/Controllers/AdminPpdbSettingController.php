<?php

namespace App\Http\Controllers;

use App\Models\PpdbSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminPpdbSettingController extends Controller
{
    public function edit(): View
    {
        return view('pages.admin-ppdb-settings', ['setting' => PpdbSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'academic_year' => ['required', 'string', 'max:20'],
            'head_title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'quota' => ['required', 'integer', 'min:0', 'max:100000'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'registration_fee' => ['required', 'integer', 'min:0', 'max:100000000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        PpdbSetting::query()->updateOrCreate(['id' => 1], $data);

        return back()->with('status', 'Pengaturan PPDB berhasil disimpan.');
    }
}
