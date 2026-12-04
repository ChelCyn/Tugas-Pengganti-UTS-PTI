@extends('layouts.app')
@section('content')
<h4 class="mb-3">{{ $game->exists ? 'Ubah' : 'Tambah' }} Game</h4>
<form method="POST" class="card card-body col-lg-5" action="{{ $game->exists ? route('games.update', $game) : route('games.store') }}">
    @csrf @if ($game->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Nama game</label>
        <input name="name" value="{{ old('name', $game->name) }}" class="form-control @error('name') is-invalid @enderror">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Nama mata uang game</label>
        <input name="currency_name" value="{{ old('currency_name', $game->currency_name) }}" placeholder="Diamonds / UC / VP" class="form-control @error('currency_name') is-invalid @enderror">@error('currency_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div><button class="btn btn-primary">Simpan</button> <a href="{{ route('games.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
