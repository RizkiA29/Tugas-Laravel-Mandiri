@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit Departemen</h3>

  @php
    $indexRoute = Route::has('departments.index') ? 'departments.index' : (Route::has('admin.departments.index') ? 'admin.departments.index' : null);
    $updateRoute = Route::has('departments.update') ? 'departments.update' : (Route::has('admin.departments.update') ? 'admin.departments.update' : null);
  @endphp

  @if($indexRoute)
    <a href="{{ route($indexRoute) }}" class="btn btn-secondary mb-3">Kembali</a>
  @endif

  @if($errors->any()) <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div> @endif

  <form action="{{ $updateRoute ? route($updateRoute, $department) : '#' }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name', $department->name) }}"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description', $department->description) }}</textarea></div>
    <button class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
