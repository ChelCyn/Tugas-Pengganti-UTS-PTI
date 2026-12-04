@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Pesanan</h4>
    <a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Pesanan Baru</a></div>
<form class="mb-3" method="GET"><select name="status" class="form-select w-auto" onchange="this.form.submit()">
    <option value="">Semua status</option>@foreach (\App\Models\Order::STATUSES as $s)<option @selected(request('status') == $s)>{{ $s }}</option>@endforeach</select></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Item</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse ($orders as $o)
    <tr><td>{{ $o->code }}</td><td>{{ $o->order_date->format('d/m/Y') }}</td><td>{{ $o->customer->name }}</td>
        <td>{{ $o->items->map(fn ($i) => $i->quantity.'x '.$i->product->game->name.' '.$i->product->name)->join(', ') }}</td>
        <td class="text-end">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
        <td><form method="POST" action="{{ route('orders.update', $o) }}">@csrf @method('PUT')
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">@foreach (\App\Models\Order::STATUSES as $s)<option @selected($o->status == $s)>{{ $s }}</option>@endforeach</select></form></td>
        <td><form method="POST" action="{{ route('orders.destroy', $o) }}" onsubmit="return confirm('Hapus pesanan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pesanan</td></tr>
    @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
