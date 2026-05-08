@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="mb-8">
        <a href="{{ route('items.index') }}" class="text-sm font-bold text-blue-600 hover:text-blue-700 transition">
            <i class="fa fa-arrow-left mr-2"></i> Kembali ke List
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight mt-4">Tambah Item</h1>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <form action="{{ route('items.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50" placeholder="Contoh: Kamera Sony A7III">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kode Barang</label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50" placeholder="VRT-001">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Stok</label>
                    <input type="number" name="stok_barang" value="{{ old('stok_barang') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Harga</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                    <input type="number" name="harga_barang" value="{{ old('harga_barang') }}" required
                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition bg-slate-50" placeholder="0">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl transition shadow-lg shadow-blue-200">
                    SIMPAN DATA BARANG
                </button>
            </div>
        </form>
    </div>
</div>
@endsection