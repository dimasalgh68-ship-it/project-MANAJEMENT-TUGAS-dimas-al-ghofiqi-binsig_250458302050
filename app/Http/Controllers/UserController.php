<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    { 
      $data = array(
        'title'            => 'Data User',
        'menuAdminUser'    => 'active',
        'user'             =>user::orderBy
        ('jabatan','asc')->get(),
      );
      return view('admin/user/index',$data);
    }

      public function create()
    {
        return view('admin.user.create');
    }
    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'jabatan' => 'required|in:admin,karyawan',
            'password' => 'required|string|min:8|confirmed',
        ],[
            'nama.required' => 'Nama Tidak Boleh Kosong',
            'email.required' => 'Email Tidak Boleh Kosong',
            'jabatan.required' => 'Jabatan Harus Dipilih',
            'password.required' =>'Password Tidak Boleh Kosong',
            'password.confirmed' => 'Password Tidak sama',
            'password.min' => 'Password Minimal 8 Karakter',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'password' => Hash::make($request->password),
            'is_tugas' => false,
        ]);

        return redirect()->route('user.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'jabatan' => 'required|in:admin,karyawan',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama Tidak Boleh Kosong',
            'email.required' => 'Email Tidak Boleh Kosong',
            'jabatan.required' => 'Jabatan Harus Dipilih',
            'password.min' => 'Password Minimal 8 Karakter',
            'password.confirmed' => 'Password Tidak Sama',
        ]);

        $user = User::findOrFail($id);
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->jabatan = $request->jabatan;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('user.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.index')->with('success', 'Data berhasil dihapus');
    }
    public function excel(){
        $filename = now()->format('d-m-Y_H.i.s');
        return Excel::download(new UsersExport, 'Datausers_'.$filename.'.xlsx');
    }

    public function pdf(){
        $filename = now()->format('d-m-Y_H.i.s');
        $data =array(
            'user'  => user::get(),
            'tanggal'  => now()->format('d-m-Y'),
            'jam'      => now()->format('H.i.s'),
        );
        $pdf = Pdf::loadView('admin.user.pdf', $data);
        return $pdf->download('Datausers_'.$filename.'.pdf');
}
}