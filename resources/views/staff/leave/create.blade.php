@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Ajukan Cuti</h3>
  <a href="{{ route('staff.leave.index') }}" class="btn btn-secondary mb-3">Kembali</a>
  <form action="{{ route('staff.leave.store') }}" method="POST">@csrf
    <div class="mb-3"><label class="form-label">Start Date</label><input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}"></div>
    <div class="mb-3"><label class="form-label">End Date</label><input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}"></div>
    <div class="mb-3"><label class="form-label">Alasan</label><textarea name="reason" class="form-control">{{ old('reason') }}</textarea></div>
    <button class="btn btn-primary">Ajukan</button>
  </form>
</div>
@endsection
