@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Data Departemen</h3>
  <a href="{{ route('admin.departments.create') }}" class="btn btn-primary mb-3">Tambah Departemen</a>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  <table class="table">
    <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($departments as $d)
      <tr>
        <td>{{ $loop->iteration + ($departments->currentPage()-1)*$departments->perPage() }}</td>
        <td>{{ $d->name }}</td>
        <td>{{ $d->description }}</td>
        <td>
          <a href="{{ route('admin.departments.edit', $d) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('admin.departments.destroy', $d) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')
            <button onclick="return confirm('Hapus departemen?')" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $departments->links() }}
</div>
@endsection
