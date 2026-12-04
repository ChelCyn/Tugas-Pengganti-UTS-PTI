@extends('layouts.app')
@section('content')
<div class="mb-4">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-sub">Ringkasan penjualan dan master data</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <div class="stat-label">Pendapatan</div>
        <div class="stat-figure key">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
        <div class="stat-note">Dari pesanan berstatus selesai</div>
    </div></div></div>
    @foreach ($stats as $label => $n)
    <div class="col-6 col-md-3 col-lg-2"><div class="card h-100"><div class="card-body">
        <div class="stat-label">{{ $label }}</div>
        <div class="stat-figure">{{ $n }}</div>
    </div></div></div>
    @endforeach
</div>
<div class="card">
    <div class="card-head">
        <h2 class="card-title">Pesanan terbaru</h2>
        <a href="{{ route('orders.index') }}">Lihat semua</a>
    </div>
    <div class="table-responsive"><table class="table mb-0 align-middle">
        <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th class="text-end">Total</th><th>Status</th></tr></thead><tbody>
        @forelse ($latest as $o)
        <tr><td>{{ $o->code }}</td><td>{{ $o->order_date->format('d/m/Y') }}</td><td>{{ $o->customer->name }}</td>
            <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td><span class="status status-{{ strtolower($o->status) }}">{{ $o->status }}</span></td></tr>
        @empty <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan</td></tr>
        @endforelse
    </tbody></table></div>
</div>
@endsection
