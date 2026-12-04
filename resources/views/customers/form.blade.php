@extends('layouts.app')
@section('content')
<h4 class="mb-3">{{ $customer->exists ? 'Ubah' : 'Tambah' }} Pelanggan</h4>
<form method="POST" class="card card-body col-lg-5" action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}">
    @csrf @if ($customer->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Nama</label>
        <input name="name" value="{{ old('name', $customer->name) }}" class="form-control @error('name') is-invalid @enderror">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Email</label>
        <input name="email" value="{{ old('email', $customer->email) }}" class="form-control @error('email') is-invalid @enderror">@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">No. HP</label>
        <input name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control @error('phone') is-invalid @enderror">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div><button class="btn btn-primary">Simpan</button> <a href="{{ route('customers.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
