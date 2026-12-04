@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Game</h4>
    @can('admin')<a href="{{ route('games.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>@endcan</div>
<div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Nama</th><th>Mata uang game</th><th>Jumlah produk</th><th></th></tr></thead><tbody>
    @forelse ($games as $g)
    <tr><td>{{ $g->name }}</td><td>{{ $g->currency_name }}</td><td>{{ $g->products_count }}</td>
        <td class="text-end">@can('admin')
            <a href="{{ route('games.edit', $g) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
            <form method="POST" action="{{ route('games.destroy', $g) }}" class="d-inline" onsubmit="return confirm('Hapus game ini beserta produknya?')">@csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
        @else <small class="text-muted">hanya admin</small> @endcan</td></tr>
    @empty <tr><td colspan="4" class="text-center text-muted py-4">Belum ada game.</td></tr>
    @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $games->links() }}</div>
@endsection
