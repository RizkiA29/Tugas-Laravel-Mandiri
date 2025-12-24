@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Tambah Presensi</h3>
  <a href="{{ route('staff.attendance.index') }}" class="btn btn-secondary mb-3">Kembali</a>
  <form action="{{ route('staff.attendance.store') }}" method="POST">@csrf
    <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ old('date') }}"></div>
    <div class="mb-3"><label class="form-label">Check In (HH:MM)</label><input name="check_in" class="form-control" value="{{ old('check_in') }}"></div>
    <div class="mb-3"><label class="form-label">Check Out (HH:MM)</label><input name="check_out" class="form-control" value="{{ old('check_out') }}"></div>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
@endsection
