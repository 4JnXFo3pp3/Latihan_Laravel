@extends('layouts.app')

@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h4 class="page-title">{{ $judul }}</h4>
            <div class="ml-auto text-right">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $judul }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">{{ $judul }}</h5>
                <a href="{{ route('user.create') }}" class="btn btn-sm btn-primary">Tambah</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th style="width:60px">No</th>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th style="width:160px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($index as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->email }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->role }}</td>
                            <td>{{ (int) $row->status }}</td>
                            <td>
                                <a href="{{ route('user.edit', $row->id) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="{{ route('user.destroy', $row->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus user ini?')">
                                    @method('delete')
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection