@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Item</h1>
        <p class="text-slate-500">Update data barang: <span class="text-blue-600 font-bold">{{ $item->nama_barang }}</span></p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <form action="{{ route('items.update', $item->id) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $item->kode_barang) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Stok</label>
                    <input type="number" name="stok_barang" value="{{ old('stok_barang', $item->stok_barang) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Harga</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                    <input type="number" name="harga_barang" value="{{ old('harga_barang', $item->harga_barang) }}" required
                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-4">
                <button type="submit" class="flex-1 bg-slate-900 text-white font-black py-4 rounded-xl transition hover:bg-slate-800">
                    UPDATE DATA
                </button>
                <a href="{{ route('items.index') }}" class="flex-1 bg-slate-100 text-slate-600 font-black py-4 rounded-xl transition hover:bg-slate-200 text-center">
                    BATAL
                </a>
            </div>
        </form>
    </div>
</div>
@endsection