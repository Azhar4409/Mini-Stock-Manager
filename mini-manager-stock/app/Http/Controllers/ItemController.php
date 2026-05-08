<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // WAJIB ada buat hitung total harga

class ItemController extends Controller
{
    /**
     * Method khusus untuk halaman Dashboard
     */
    public function dashboard()
    {
        // Hitung total jenis barang (misal: Kamera, Tripod = 2 jenis)
        $totalItems = Item::count();

        // Hitung berapa jenis barang yang stoknya <= 5
        $lowStock = Item::where('stok_barang', '<=', 5)->count();

        // Hitung total nilai uang dari semua stok (stok x harga)
        $totalValue = Item::sum(DB::raw('stok_barang * harga_barang'));

        return view('dashboard', compact('totalItems', 'lowStock', 'totalValue'));
    }

    /**
     * Tampilan daftar barang (Index) + Statistik Ringkas
     */
    public function index()
    {
        // Ambil data barang terbaru
        $items = Item::latest()->get();
        
        // Statistik untuk dipasang di atas tabel index
        $totalItemsCount = Item::count();
        $lowStock = Item::where('stok_barang', '<=', 5)->count();
        $totalValue = Item::sum(DB::raw('stok_barang * harga_barang'));

        return view('items.index', compact('items', 'totalItemsCount', 'lowStock', 'totalValue'));
    }

    /**
     * Form tambah barang
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Proses simpan barang baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:items',
            'stok_barang' => 'required|numeric',
            'harga_barang' => 'required|numeric',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')
                         ->with('success', 'Item berhasil ditambahkan ke database Veritas!');
    }

    /**
     * Form edit barang
     */
    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    /**
     * Proses update data barang
     */
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kode_barang' => 'required|unique:items,kode_barang,' . $item->id,
            'stok_barang' => 'required|numeric',
            'harga_barang' => 'required|numeric',
        ]);

        $item->update($request->all());

        return redirect()->route('items.index')
                         ->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Proses hapus barang
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')
                         ->with('success', 'Barang telah dihapus dari inventaris.');
    }
}