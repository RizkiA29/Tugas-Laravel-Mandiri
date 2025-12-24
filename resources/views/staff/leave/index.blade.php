@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Pengajuan Cuti</h3>
  <a href="{{ route('staff.leave.create') }}" class="btn btn-primary mb-3">Ajukan Cuti</a>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
  <table class="table">
    <thead><tr><th>#</th><th>Periode</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($leaves as $l)
      <tr>
        <td>{{ $loop->iteration + ($leaves->currentPage()-1)*$leaves->perPage() }}</td>
        <td>{{ $l->start_date->format('Y-m-d') }} - {{ $l->end_date->format('Y-m-d') }}</td>
        <td>{{ $l->reason }}</td>
        <td>{{ $l->status }}</td>
        <td>
          <form action="{{ route('staff.leave.destroy', $l) }}" method="POST" style="display:inline-block">@csrf @method('DELETE')
            <button onclick="return confirm('Hapus pengajuan?')" class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  {{ $leaves->links() }}
</div>
@endsection
