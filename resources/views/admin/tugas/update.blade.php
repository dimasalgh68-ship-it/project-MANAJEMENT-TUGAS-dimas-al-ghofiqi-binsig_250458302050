@extends('layouts/app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center
        justify-content-xl-between ">
            <div class="mb-1 mr-2">
                <h5><i class="fas fa-edit"></i> Edit Data Tugas</h5>
            </div>
            <div class="mb-1 mr-2">
                <a href="{{ route('tugas.index') }}" class="btn btn-sm btn-warning">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali</a>
            </div>
        </div>
             <div class="card-body bg-warning">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('tugas.update', $tugas->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label for="user_nama">*Nama User:</label>
                            <input type="text" name="user_nama" id="user_nama" class="form-control" value="{{ $tugas->user->nama }}" disabled>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="tugas">*Tugas:</label>
                            <textarea name="tugas" id="tugas" class="form-control" required>{{ $tugas->tugas }}</textarea>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="tanggal_mulai">*Tanggal Mulai:</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="{{ $tugas->tanggal_mulai }}" required>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="tanggal_selesai">*Tanggal Selesai:</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="{{ $tugas->tanggal_selesai }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-warning border-b">
                        <i class="fas fa-edit mr-2"></i>Update</button>
                </form>
             </div>

    </div>
 </div> <!-- end container-fluid -->
@endsection
