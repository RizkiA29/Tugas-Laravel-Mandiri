@extends('layouts.app')
@section('content')
<div class="container">
  <h3>Dashboard</h3>
  @if(\Illuminate\Support\Facades\Schema::hasTable('departments') && \Illuminate\Support\Facades\Schema::hasTable('employees'))
    <canvas id="deptChart" width="400" height="200"></canvas>
  @else
    <div class="alert alert-warning">
      Tabel database belum dibuat. Jalankan <code>php artisan migrate</code> untuk membuat tabel yang diperlukan.
    </div>
  @endif
</div>
@endsection

@push('script')
@if(\Illuminate\Support\Facades\Schema::hasTable('departments') && \Illuminate\Support\Facades\Schema::hasTable('employees'))
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = {!! json_encode(\App\Models\Department::pluck('name')) !!};
const data = {!! json_encode(\App\Models\Employee::select('department_id',\DB::raw('count(*) as total'))->groupBy('department_id')->pluck('total')) !!};

const ctx = document.getElementById('deptChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: { labels: labels, datasets: [{ label: 'Jumlah Pegawai per Departemen', data: data }] }
});
</script>
@endif
@endpush
