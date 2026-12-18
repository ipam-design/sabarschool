<?php

namespace App\Http\Controllers;

use App\Models\PpdbDocument;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDocumentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:all,complete,incomplete'],
        ]);

        $documents = PpdbDocument::query()
            ->with(['registration:id,registration_code,student_name,document_folder', 'student:id,nama_lengkap'])
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->whereHas('registration', function ($query) use ($search): void {
                    $query->where('registration_code', 'like', "%{$search}%")
                        ->orWhere('student_name', 'like', "%{$search}%");
                });
            })
            ->when(($filters['status'] ?? 'all') !== 'all', function ($query) use ($filters): void {
                $query->where('is_verified', ($filters['status'] ?? '') === 'complete');
            })
            ->latest()
            ->get()
            ->groupBy('ppdb_registration_id')
            ->map(function ($items) {
                $registration = $items->first()->registration;
                return (object) [
                    'folder' => '/' . trim($registration?->document_folder ?: 'uploads/'.($registration?->registration_code ?: 'unknown'), '/') . '/',
                    'name' => $registration?->student_name ?: $items->first()->student?->nama_lengkap ?: '—',
                    'documents' => $items,
                    'complete' => $items->every(fn ($document) => $document->is_verified),
                    'registration_code' => $registration?->registration_code,
                ];
            })->values();

        // The wireframe is folder-oriented, therefore paginate grouped folders.
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 5;
        $folders = new \Illuminate\Pagination\LengthAwarePaginator(
            $documents->forPage($page, $perPage)->values(),
            $documents->count(), $perPage, $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('pages.admin-documents', compact('folders', 'filters'));
    }
}
