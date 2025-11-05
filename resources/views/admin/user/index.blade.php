@extends('layouts/app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center
        justify-content-xl-between ">
            <div class="mb-1 mr-2">
                <a href="{{ route('user.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Data</a>
            </div>
            
            <div>
                <a href="{{ route('user.excel') }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-2"></i>    
                Excel</a>
            
                <a href="{{ route('user.pdf') }}" class="btn btn-sm btn-danger" target='__blank'>
                <i class="fas fa-file-pdf mr-2"></i>    
                PDF</a>
            </div>

        </div>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="card-body">
            <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Jabatan</th>
                                            <th>Status</th>
                                            <th>
                                                <i class="fas  fa-cog"></i>
                                            </th>
                                            
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        @foreach ($user as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>
                                                <span class="badge badge-info badge-pill">{{ $item->email}}
                                                </span>
                                            </td>
                                                <td class="text-center"> 
                                                    @if ($item->jabatan == 'admin')
                                                <span class="badge badge-primary">
                                                    {{ $item->jabatan }}
                                                </span>
                                                    @else
                                                <span class="badge badge-light">
                                                    {{ $item->jabatan }}
                                                </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                               @if ($item->is_tugas == false)
                                                 <span class="badge badge-danger">
                                                    Belum Ditugaskan
                                                </span>
                                                @else
                                                <span class="badge badge-success">
                                                    Sudah Ditugaskan
                                                </span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('user.edit', $item->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{ $item->id }}"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        @include('admin.user.modal', ['item' => $item])
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
        </div>
    </div>

</div> <!-- end container-fluid -->
@endsection
