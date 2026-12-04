@extends('layouts.app')
@section('content')
<h4 class="mb-3">{{ $product->exists ? 'Ubah' : 'Tambah' }} Produk</h4>
<form method="POST" class="card card-body col-lg-5" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
    @csrf @if ($product->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Game</label>
        <select name="game_id" class="form-select @error('game_id') is-invalid @enderror"><option value="">-- pilih --</option>
            @foreach ($games as $g)<option value="{{ $g->id }}" @selected(old('game_id', $product->game_id) == $g->id)>{{ $g->name }}</option>@endforeach</select>
        @error('game_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Nama produk</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Harga (Rp)</label>
        <input name="price" type="number" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror">@error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div><button class="btn btn-primary">Simpan</button> <a href="{{ route('products.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
