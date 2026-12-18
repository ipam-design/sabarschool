<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AdminApplicantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'jenjang' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:80'],
        ]);

        $applicants = $this->query($filters)
            ->orderByDesc('ppdb_accounts.created_at')
            ->paginate(5)
            ->withQueryString();

        $levels = DB::table('ppdb_students')->whereNotNull('jenjang')->distinct()->orderBy('jenjang')->pluck('jenjang');
        $statuses = DB::table('ppdb_students')->whereNotNull('status_pendaftaran')->distinct()->orderBy('status_pendaftaran')->pluck('status_pendaftaran');

        return view('pages.admin-applicants', compact('applicants', 'levels', 'statuses', 'filters'));
    }

    public function export(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'jenjang' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:80'],
        ]);

        $rows = $this->query($filters)->orderByDesc('ppdb_accounts.created_at')->get();
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, ['Nomor Akun', 'No. Pendaftaran', 'Nama Lengkap', 'Jenjang', 'Tanggal Daftar', 'Status Pendaftaran']);
        foreach ($rows as $row) {
            fputcsv($stream, [$row->nomor_akun, $row->no_pendaftaran, $row->nama_lengkap, $row->jenjang, optional($row->created_at)->format('Y-m-d H:i:s'), $row->status_pendaftaran]);
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="data-calon-'.now()->format('Ymd-His').'.csv"',
        ]);
    }

    public function show(int $id): View
    {
        $student = DB::table('ppdb_students')->where('id', $id)->first();
        abort_if($student === null, 404);

        $account = DB::table('ppdb_accounts')->where('id', $student->ppdb_account_id)->first();
        $registration = DB::table('ppdb_registrations')->where('ppdb_student_id', $student->id)->first();

        return view('pages.admin-applicant-show', compact('student', 'account', 'registration'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $exists = DB::table('ppdb_students')->where('id', $id)->exists();
        abort_unless($exists, 404);

        $data = $request->validate([
            'status_pendaftaran' => ['required', 'in:draft,menunggu_verifikasi,diterima,ditolak'],
        ]);

        DB::table('ppdb_students')->where('id', $id)->update([
            'status_pendaftaran' => $data['status_pendaftaran'],
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.applicants.show', $id)
            ->with('status', 'Status pendaftaran berhasil diperbarui menjadi '.$this->statusLabel($data['status_pendaftaran']).'.');
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'draft' => 'Draft',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            default => ucfirst($status),
        };
    }

    private function query(array $filters)
    {
        return DB::table('ppdb_accounts')
            ->join('ppdb_students', 'ppdb_students.ppdb_account_id', '=', 'ppdb_accounts.id')
            ->select([
                'ppdb_students.id',
                'ppdb_accounts.nomor_akun',
                'ppdb_students.no_pendaftaran',
                'ppdb_students.nama_lengkap',
                'ppdb_students.jenjang',
                'ppdb_accounts.created_at',
                'ppdb_students.status_pendaftaran',
            ])
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('ppdb_students.nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('ppdb_students.no_pendaftaran', 'like', "%{$search}%")
                        ->orWhere('ppdb_accounts.nomor_akun', 'like', "%{$search}%");
                });
            })
            ->when($filters['jenjang'] ?? null, fn ($query, $value) => $query->where('ppdb_students.jenjang', $value))
            ->when($filters['status'] ?? null, fn ($query, $value) => $query->where('ppdb_students.status_pendaftaran', $value));
    }
}
