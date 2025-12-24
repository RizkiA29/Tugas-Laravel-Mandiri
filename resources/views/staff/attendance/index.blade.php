@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Presensi Saya</h3>
  <a href="{{ route('staff.attendance.create') }}" class="btn btn-primary mb-3">Tambah Presensi</a>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  <table class="table">
    <thead><tr><th>#</th><th>Tanggal</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($attendances as $a)
      <tr>
        <td>{{ $loop->iteration + ($attendances->currentPage()-1)*$attendances->perPage() }}</td>
        <td>{{ $a->date->format('Y-m-d') }}</td>
        <td>{{ $a->check_in }}</td>
        <td>{{ $a->check_out }}</td>
        <td>{{ $a->status }}</td>
        <td>
          <form action="{{ route('staff.attendance.destroy', $a) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')
            <button onclick="return confirm('Hapus presensi?')" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $attendances->links() }}
</div>
@endsection
