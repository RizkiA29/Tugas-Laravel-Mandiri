@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah Pegawai</h3>
  <a href="{{ route('employees.index') }}" class="btn btn-secondary mb-3">Kembali</a>
  @if($errors->any()) <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div> @endif
  <form action="{{ route('employees.store') }}" method="POST">
    @csrf
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name') }}"></div>
    <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" value="{{ old('email') }}"></div>
    <div class="mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone') }}"></div>
    <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control">{{ old('address') }}</textarea></div>
    <div class="mb-3"><label class="form-label">Jabatan</label>
      <select name="position_id" class="form-select">
        <option value="">-- Pilih Jabatan --</option>
        @foreach($positions as $p)<option value="{{ $p->id }}" {{ old('position_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>@endforeach
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Departemen</label>
      <select name="department_id" class="form-select">
        <option value="">-- Pilih Departemen --</option>
        @foreach($departments as $d)<option value="{{ $d->id }}" {{ old('department_id')==$d->id?'selected':'' }}>{{ $d->name }}</option>@endforeach
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Hire Date</label><input type="date" name="hire_date" class="form-control" value="{{ old('hire_date') }}"></div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
