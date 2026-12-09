@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-gray-800 fw-bold">Data Mahasiswa</h1>
            <p class="text-muted">Kelola data mahasiswa, NIM, dan program studi.</p>
        </div>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-user-plus me-2"></i> Tambah Mahasiswa Baru
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase fs-7">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Jurusan</th>
                            <th>Alamat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa as $index => $m)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="fw-bold">{{ $m->nim }}</span></td>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->email }}</td>
                            <td>{{ $m->jurusan }}</td>
                            <td></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="#" class="btn btn-sm btn-info text-white" title="Detail"><i class="fas fa-eye"></i></a>
                                    <a href="#" class="btn btn-sm btn-warning text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection