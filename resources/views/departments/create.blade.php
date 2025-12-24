@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah Departemen</h3>

  @php
    $indexRoute = Route::has('departments.index') ? 'departments.index' : (Route::has('admin.departments.index') ? 'admin.departments.index' : null);
    $storeRoute = Route::has('departments.store') ? 'departments.store' : (Route::has('admin.departments.store') ? 'admin.departments.store' : null);
  @endphp

  @if($indexRoute)
    <a href="{{ route($indexRoute) }}" class="btn btn-secondary mb-3">Kembali</a>
  @endif

  @if($errors->any()) <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div> @endif

  <form action="{{ $storeRoute ? route($storeRoute) : '#' }}" method="POST">
    @csrf
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name') }}"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
