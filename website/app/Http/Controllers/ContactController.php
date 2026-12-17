<?php

namespace App\Http\Controllers;

use App\Models\ContactSetting;
use Illuminate\Database\QueryException;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        try {
            $contact = ContactSetting::query()->first();
        } catch (QueryException) {
            // Keep the public page available while a fresh deployment is waiting
            // for the contact_settings migration to run.
            $contact = null;
        }

        $contact ??= new ContactSetting([
            'phone' => '0281-634567',
            'whatsapp' => '08120000111',
            'email' => 'info@topkids.sch.id',
            'website' => 'www.topkids.sch.id',
            'address' => 'Jl. Raya Baturaden RT.02 RW.05, Perumahan Citra Pesona, Kabupaten Banyumas',
            'hours' => 'Senin - Jumat, 07:30 - 15:30 WIB',
            'maps_url' => 'https://maps.google.com/?q=TOPKIDS+Islamic+School',
            'instagram' => '@topkids.islamicschool',
            'facebook' => 'TOPKIDS Islamic School Official',
            'youtube' => 'TOPKIDS Islamic School',
        ]);

        return view('pages.contact', compact('contact'));
    }
}
