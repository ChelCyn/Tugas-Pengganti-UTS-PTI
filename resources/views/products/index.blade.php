@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Produk</h4>
    @can('admin')<a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>@endcan</div>
<form class="mb-3" method="GET"><select name="game_id" class="form-select w-auto" onchange="this.form.submit()">
    <option value="">Semua game</option>@foreach ($games as $g)<option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->name }}</option>@endforeach</select></form>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Game</th><th>Produk</th><th class="text-end">Harga</th><th></th></tr></thead><tbody>
    @forelse ($products as $p)
    <tr><td>{{ $p->game->name }}</td><td>{{ $p->name }}</td><td class="text-end">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
        <td class="text-end">@can('admin')
            <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
            <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
        @else <small class="text-muted">hanya admin</small> @endcan</td></tr>
    @empty <tr><td colspan="4" class="text-center text-muted py-4">Belum ada produk.</td></tr>
    @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
