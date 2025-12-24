@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Edit Jabatan</h3>
  <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary mb-3">Kembali</a>
  <form action="{{ route('admin.positions.update', $position) }}" method="POST">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name',$position->name) }}"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description',$position->description) }}</textarea></div>
    <button class="btn btn-primary">Update</button>
  </form>
</div>
@endsection
