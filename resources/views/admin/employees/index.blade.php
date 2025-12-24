@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Data Pegawai</h3>
  <a href="{{ route('employees.create') }}" class="btn btn-primary mb-3">Tambah Pegawai</a>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  <table class="table table-striped">
    <thead>
      <tr><th>#</th><th>Nama</th><th>Email</th><th>Jabatan</th><th>Departemen</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @foreach($employees as $e)
      <tr>
        <td>{{ $loop->iteration + ($employees->currentPage()-1)*$employees->perPage() }}</td>
        <td>{{ $e->name }}</td>
        <td>{{ $e->email }}</td>
        <td>{{ $e->position->name ?? '-' }}</td>
        <td>{{ $e->department->name ?? '-' }}</td>
        <td>
          <a href="{{ route('employees.edit', $e) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('employees.destroy', $e) }}" method="POST" style="display:inline-block">
            @csrf @method('DELETE')
            <button onclick="return confirm('Hapus pegawai?')" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
