@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Data Jabatan</h3>
  <a href="{{ route('admin.positions.create') }}" class="btn btn-primary mb-3">Tambah Jabatan</a>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  <table class="table">
    <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($positions as $p)
      <tr>
        <td>{{ $loop->iteration + ($positions->currentPage()-1)*$positions->perPage() }}</td>
        <td>{{ $p->name }}</td>
        <td>{{ $p->description }}</td>
        <td>
          <a href="{{ route('admin.positions.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('admin.positions.destroy', $p) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')
            <button onclick="return confirm('Hapus jabatan?')" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $positions->links() }}
</div>
@endsection
