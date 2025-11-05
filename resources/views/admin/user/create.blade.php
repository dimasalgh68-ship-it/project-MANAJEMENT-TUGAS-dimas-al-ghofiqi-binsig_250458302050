@extends('layouts/app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center
        justify-content-xl-between ">
            <div class="mb-1 mr-2">
                <h5><i class="fas fa-plus"></i> Tambah Data User</h5>
            </div>
            <div class="mb-1 mr-2">
                <a href="{{ route('user.index') }}" class="btn btn-sm btn-warning">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali</a>
            </div>
        </div>
             <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('user.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label for="nama">*Nama:</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
                            @error('nama')
                            <small class="text-danger">
                                 {{ $message }}
                            </small>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-2">
                            <label for="email">*Email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                            <small class="text-danger">
                                 {{ $message }}
                            </small>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="jabatan">*Jabatan:</label>
                            <select class="form-control" id="jabatan" name="jabatan" required>
                                <option value="" disabled {{ old('jabatan') ? '' : 'selected' }}>Pilih Jabatan</option>
                                <option value="admin" {{ old('jabatan') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="karyawan" {{ old('jabatan') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                            </select>
                            @error('jabatan')
                            <small class="text-danger">
                                 {{ $message }}
                            </small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="password">*Password:</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            @error('password')
                            <small class="text-danger">
                                 {{ $message }}
                            </small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="password_confirmation">*Konfirmasi Password:</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            @error('password_confirmation')
                            <small class="text-danger">
                                 {{ $message }}
                            </small>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan</button>
                </form>
             </div>

    </div>
 </div> <!-- end container-fluid -->
@endsection
