@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit Departemen</h3>
  <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary mb-3">Kembali</a>
  <form action="{{ route('admin.departments.update', $department) }}" method="POST">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$department->name) }}"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description',$department->description) }}</textarea></div>
    <button class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
