@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Data Departemen</h3>

  @php
    $createRoute = Route::has('departments.create') ? 'departments.create' : (Route::has('admin.departments.create') ? 'admin.departments.create' : null);
  @endphp

  @if($createRoute)
    <a href="{{ route($createRoute) }}" class="btn btn-primary mb-3">Tambah Departemen</a>
  @endif

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <table class="table">
    <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
    <tbody>
      @forelse($departments as $d)
        <tr>
          <td>{{ $loop->iteration + (method_exists($departments,'currentPage') ? ($departments->currentPage()-1)*$departments->perPage() : 0) }}</td>
          <td>{{ $d->name }}</td>
          <td>{{ $d->description }}</td>
          <td>
            @php
              $editRoute = Route::has('departments.edit') ? 'departments.edit' : (Route::has('admin.departments.edit') ? 'admin.departments.edit' : null);
              $destroyRoute = Route::has('departments.destroy') ? 'departments.destroy' : (Route::has('admin.departments.destroy') ? 'admin.departments.destroy' : null);
            @endphp

            @if($editRoute)
              <a href="{{ route($editRoute, $d) }}" class="btn btn-sm btn-warning">Edit</a>
            @endif

            @if($destroyRoute)
              <form action="{{ route($destroyRoute, $d) }}" method="POST" style="display:inline-block">
                @csrf @method('DELETE')
                <button onclick="return confirm('Hapus departemen?')" class="btn btn-sm btn-danger">Hapus</button>
              </form>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="4">No departments found.</td></tr>
      @endforelse
    </tbody>
  </table>

  @if(method_exists($departments,'links')) {{ $departments->links() }} @endif
</div>
@endsection
