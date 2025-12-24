@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah Jabatan</h3>
  <a href="{{ route('admin.positions.index') }}" class="btn btn-secondary mb-3">Kembali</a>
  @if($errors->any()) <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div> @endif
  <form action="{{ route('admin.positions.store') }}" method="POST">@csrf
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name') }}"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
