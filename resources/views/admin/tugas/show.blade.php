@extends('layouts/app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center
        justify-content-xl-between ">
            <div class="mb-0 mr-2">
                <h5><i class="fas fa-eye"></i> Detail Tugas</h5>
            </div>
            <div class="mb-1 mr-2">
                <a href="{{ route('tugas.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali</a>
                <a href="{{ route('tugas.edit', $tugas->id) }}" class="btn btn-sm btn-warning">
                <i class="fas fa-edit mr-2"></i>
                Edit</a>
                <form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">
                        <i class="fas fa-trash mr-2"></i>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
             <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="user_nama">Nama User:</label>
                        <p class="form-control-plaintext">{{ $tugas->user->nama }}</p>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="tugas">Tugas:</label>
                        <p class="form-control-plaintext">{{ $tugas->tugas }}</p>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="tanggal_mulai">Tanggal Mulai:</label>
                        <p class="form-control-plaintext">{{ $tugas->tanggal_mulai }}</p>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label for="tanggal_selesai">Tanggal Selesai:</label>
                        <p class="form-control-plaintext">{{ $tugas->tanggal_selesai }}</p>
                    </div>
                </div>
             </div>
    </div>
 </div> <!-- end container-fluid -->
@endsection
