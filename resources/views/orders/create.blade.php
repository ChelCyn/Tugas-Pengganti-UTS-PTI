@extends('layouts.app')
@section('content')
<h4 class="mb-3">Pesanan Baru</h4>
<form method="POST" action="{{ route('orders.store') }}" class="card card-body">@csrf
    <div class="row g-3 mb-4">
        <div class="col-md-6"><label class="form-label">Pelanggan</label>
            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror"><option value="">-- pilih --</option>
                @foreach ($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }}</option>@endforeach</select>
            @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label class="form-label">Tanggal</label>
            <input type="date" name="order_date" max="{{ date('Y-m-d') }}" value="{{ old('order_date', date('Y-m-d')) }}" class="form-control @error('order_date') is-invalid @enderror">
            @error('order_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    </div>
    <label class="form-label">Jumlah per produk (isi 0 jika tidak dibeli)</label>
    <div class="row">@foreach ($products as $game => $items)
        <div class="col-md-6 col-xl-3 mb-3"><div class="fw-semibold mb-2">{{ $game }}</div>
        @foreach ($items as $p)<div class="d-flex align-items-center justify-content-between mb-2">
            <label for="q{{ $p->id }}" class="small">{{ $p->name }}<br><span class="text-muted">Rp {{ number_format($p->price, 0, ',', '.') }}</span></label>
            <input type="number" min="0" max="100" id="q{{ $p->id }}" name="quantities[{{ $p->id }}]" value="{{ old('quantities.'.$p->id, 0) }}" class="form-control form-control-sm" style="width:70px"></div>@endforeach</div>
    @endforeach</div>
    <div><button class="btn btn-primary">Simpan Pesanan</button> <a href="{{ route('orders.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
