@extends('layouts.app')

@section('content')
<div class="mb-10">
    <h1 class="text-4xl font-black text-slate-900 tracking-tight italic uppercase">
        Veritas <span class="text-blue-600">Dashboard</span>
    </h1>
    <p class="text-slate-500 mt-2 font-medium tracking-widest text-xs uppercase">
        Real-time Inventory Overview
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm transition hover:shadow-md">
        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">Total Items</p>
        <h2 class="text-5xl font-black text-slate-900 mt-2">{{ $totalItems }}</h2>
        <div class="mt-4 text-sm text-slate-500 font-medium">Jenis produk terdaftar</div>
    </div>

    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm transition hover:shadow-md">
        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest">Low Stock</p>
        <h2 class="text-5xl font-black {{ $lowStock > 0 ? 'text-red-500' : 'text-slate-900' }} mt-2">
            {{ $lowStock }}
        </h2>
        <div class="mt-4 text-sm text-slate-500 font-medium">Perlu segera restock</div>
    </div>

    <div class="bg-blue-600 p-8 rounded-3xl shadow-xl shadow-blue-200 text-white">
        <p class="text-blue-200 font-bold text-xs uppercase tracking-widest">Inventory Value</p>
        <h2 class="text-3xl font-black mt-2">
            Rp {{ number_format($totalValue, 0, ',', '.') }}
        </h2>
        <div class="mt-6 text-sm text-blue-100 font-medium italic">Total nilai aset Veritas</div>
    </div>
</div>

<div class="bg-slate-900 rounded-3xl p-10 text-white flex flex-col md:flex-row items-center justify-between border-b-8 border-blue-600 shadow-2xl">
    <div class="mb-6 md:mb-0 text-center md:text-left">
        <h2 class="text-2xl font-bold mb-2 uppercase">Butuh barang baru?</h2>
        <p class="text-slate-400">Input data peralatan terbaru Veritas Creative Studio secara akurat.</p>
    </div>
    <a href="{{ route('items.create') }}" class="group bg-white text-slate-900 px-8 py-4 rounded-2xl font-black transition hover:bg-blue-600 hover:text-white flex items-center gap-3">
        TAMBAH ITEM <i class="fa fa-arrow-right transition group-hover:translate-x-2"></i>
    </a>
</div>
@endsection