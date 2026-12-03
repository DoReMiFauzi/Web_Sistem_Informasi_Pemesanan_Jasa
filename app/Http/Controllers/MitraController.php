<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MitraProfile;
use App\Models\Kategori;
use App\Models\LayananJasa;
use Illuminate\Support\Facades\Auth;

class MitraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        return view('mitra.dashboard', compact('nama', 'namaUsaha'));
    }

    public function katalogJasa()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $layananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->get();
        $kategori = Kategori::get();
        return view('mitra.KatalogJasaMitra', compact('nama', 'namaUsaha', 'layananJasa', 'kategori'));
    }

    public function TambahKatalogJasaView()
    {
        $nama = Auth::user()->name;
        $kategori = Kategori::all();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        return view('mitra.TambahKatalogJasa', compact('nama', 'namaUsaha', 'kategori'));
    }

    public function TambahKatalogJasa(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|exists:kategori,id',
            'tarif' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'satuan' => 'required|string|max:255',
            'foto_layanan' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        LayananJasa::create([
            'nama_layanan' => $request->nama_layanan,
            'kategori_id' => $request->kategori,
            'harga' => $request->tarif,
            'deskripsi' => $request->deskripsi,
            'satuan' => $request->satuan,
            'foto_layanan' => $request->file('foto_layanan') ? $request->file('foto_layanan')->store('foto_layanan', 'public') : null,
            'mitra_id' => MitraProfile::where('user_id', Auth::id())->value('id'),
        ]);

        return redirect()->route('mitra.katalogJasaMitra')->with('success', 'Layanan jasa berhasil ditambahkan.');
    }
    
    public function HapusKatalogJasa($id)
    {
        $layananJasa = LayananJasa::findOrFail($id);
        $layananJasa->delete();

        return redirect()->route('mitra.katalogJasaMitra')->with('success', 'Layanan jasa berhasil dihapus.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

        // Fungsi Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
