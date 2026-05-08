@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Inventory List</h1>
        <p class="text-slate-500">Kelola semua stok barang Veritas Creative Studio di sini.</p>
    </div>
    <a href="{{ route('items.create') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition shadow-lg shadow-blue-200">
        <i class="fa fa-plus mr-2 text-sm"></i> Tambah Item Baru
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Barang</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($items as $item)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="px-6 py-4 text-sm text-slate-500">#{{ $item->id }}</td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold text-slate-900">{{ $item->nama_barang }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-mono text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">{{ $item->kode_barang }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @if($item->stok_barang <= 5)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-600">
                                {{ $item->stok_barang }} <span class="ml-1">Low Stock</span>
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-600">
                                {{ $item->stok_barang }} Unit
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">
                        Rp {{ number_format($item->harga_barang, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('items.edit', $item->id) }}" class="inline-flex p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition">
                            <i class="fa fa-edit"></i>
                        </a>
                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex p-2 text-red-500 hover:bg-red-50 rounded-lg transition" onclick="return confirm('Yakin mau hapus?')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection