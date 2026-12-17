<?php

namespace App\Http\Controllers;

use App\Models\ContactSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminContactController extends Controller
{
    public function edit(): View
    {
        $contact = ContactSetting::query()->first() ?? new ContactSetting([
            'phone' => '0281-634567',
            'whatsapp' => '08120000111',
            'email' => 'info@topkids.sch.id',
            'website' => 'www.topkids.sch.id',
            'address' => 'Jl. Contoh No. 1, Sokaraja, Kabupaten Banyumas, Jawa Tengah 53181',
            'hours' => 'Senin - Jumat, 07:30 - 15:30 WIB',
            'maps_url' => 'https://maps.google.com/?q=TOPKIDS+Islamic+School',
            'instagram' => '@topkids.islamicschool',
            'facebook' => 'TOPKIDS Islamic School Official',
            'youtube' => 'TOPKIDS Islamic School',
        ]);

        return view('pages.admin-contact', compact('contact'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'hours' => ['nullable', 'string', 'max:255'],
            'maps_url' => ['nullable', 'url', 'max:1000'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'youtube' => ['nullable', 'string', 'max:255'],
        ]);

        ContactSetting::query()->updateOrCreate(['id' => 1], $data);

        return back()->with('status', 'Informasi kontak sekolah berhasil disimpan.');
    }
}
