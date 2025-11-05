@extends('layouts/app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center
        justify-content-xl-between ">
            <div class="mb-1 mr-2">
                <a href="{{ route('tugas.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Data</a>
            </div>

            <div>
                <a href="{{ route('tugas.excel') }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel mr-2"></i>
                Excel</a>

                <a href="{{ route('tugas.pdf') }}" class="btn btn-sm btn-danger" target='__blank'>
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
            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Nama User</th>
                                            <th>Tugas</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th>
                                                <i class="fas  fa-cog"></i>
                                            </th>
                                            
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                        @foreach ($tugas as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->nama ?? 'N/A' }}</td>
                                            <td>{{ $item->tugas }}</td>
                                            <td class="text-center">
                                                <span class="badge badge-info">
                                                    {{ $item->tanggal_mulai }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-info">
                                                    {{ $item->tanggal_selesai }}
                                                </span>
                                            </td>
                                            <td>
                                                <!-- button -->
                                                <a href="{{ route('tugas.edit', $item->id) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                                <a href="{{ route('tugas.show', $item->id) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                                <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalTugasDestroy{{ $item->id }}"><i class="fas fa-trash"></i></button>
                                            </td>
                                            </td>
                                        </tr>
                                        @include('admin.tugas.modal', ['item' => $item])
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
        </div>
    </div>

@endsection
