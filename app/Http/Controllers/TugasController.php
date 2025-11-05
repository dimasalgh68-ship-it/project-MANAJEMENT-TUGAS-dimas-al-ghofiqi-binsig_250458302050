<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tugas;
use App\Exports\TugasExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class TugasController extends Controller
{
  

    public function index()
    {
        $data = [
            'title'          => 'Data Tugas',
            'menuAdminTugas' => 'active',
            'tugas'          => Tugas::with('user')->get(),
        ];
        return view('admin.tugas.index', $data);
    }

    public function show($id)
    {
        $tugas = Tugas::with('user')->findOrFail($id);
        $data = [
            'title'          => 'Detail Tugas',
            'menuAdminTugas' => 'active',
            'tugas'          => $tugas,
        ];
        return view('admin.tugas.show', $data);
    }

    public function create()
    {
        $users = User::where('jabatan', 'karyawan')
                     ->where('is_tugas', false)
                     ->get();
        $data = [
            'title'          => 'Tambah Data Tugas',
            'menuAdminTugas' => 'active',
            'users'          => $users,
        ];
        return view('admin.tugas.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'tugas'          => 'required',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        $user = User::findOrFail($request->user_id);

        // Validasi: user sudah punya tugas aktif
        if ($user->is_tugas) {
            return back()->withErrors(['user_id' => 'User ini sudah memiliki tugas aktif.'])->withInput();
        }

        // Update status user
        $user->update(['is_tugas' => 1]);

        // Simpan tugas baru
        Tugas::create($request->only(['user_id', 'tugas', 'tanggal_mulai', 'tanggal_selesai']));

        return redirect()->route('tugas.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tugas = Tugas::with('user')->findOrFail($id);
        $users = User::where('jabatan', 'karyawan')->get();

        return view('admin.tugas.edit', compact('tugas','users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'tugas'          => 'required',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $tugas = Tugas::findOrFail($id);

        // Jika user diganti
        if ($tugas->user_id != $request->user_id) {
            // Reset user lama
            optional($tugas->user)->update(['is_tugas' => 0]);

            $userBaru = User::findOrFail($request->user_id);

            if ($userBaru->is_tugas) {
                return back()->withErrors(['user_id' => 'User ini sudah memiliki tugas aktif.'])->withInput();
            }

            $userBaru->update(['is_tugas' => 1]);
        }

        $tugas->update($request->only(['user_id', 'tugas', 'tanggal_mulai', 'tanggal_selesai']));

        return redirect()->route('tugas.index')->with('success', 'Data berhasil di-update!');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);

        // Reset status user yang terkait
        optional($tugas->user)->update(['is_tugas' => 0]);

        $tugas->delete();

        return redirect()->route('tugas.index')->with('success', 'Data berhasil dihapus!');
    }

    public function excel()
    {
        $filename = now()->format('d-m-Y_H.i.s');
        return Excel::download(new TugasExport, 'DataTugas_'.$filename.'.xlsx');
    }

    public function pdf()
    {
        $filename = now()->format('d-m-Y_H.i.s');
        $data = [
            'tugas'   => Tugas::with('user')->get(),
            'tanggal' => now()->format('d-m-Y'),
            'jam'     => now()->format('H.i.s'),
        ];
        $pdf = Pdf::loadView('admin.tugas.pdf', $data);
        return $pdf->download('DataTugas_'.$filename.'.pdf');
    }
}
