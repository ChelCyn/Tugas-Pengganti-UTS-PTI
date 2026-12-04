@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Pelanggan</h4>
    <a href="{{ route('customers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a></div>
<form class="mb-3 col-md-5 p-0" method="GET"><div class="input-group"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email"><button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Pesanan</th><th></th></tr></thead><tbody>
    @forelse ($customers as $c)
    <tr><td>{{ $c->name }}</td><td>{{ $c->email ?? '-' }}</td><td>{{ $c->phone ?? '-' }}</td><td>{{ $c->orders_count }}</td>
        <td class="text-end"><a href="{{ route('customers.edit', $c) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
        <form method="POST" action="{{ route('customers.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus pelanggan beserta pesanannya?')">@csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
    @empty <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pelanggan.</td></tr>
    @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $customers->links() }}</div>
@endsection
