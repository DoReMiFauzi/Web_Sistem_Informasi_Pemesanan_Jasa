<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\layananJasa;
use App\Models\MitraProfile;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Satuan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class CostumerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $kategori = Kategori::get();
        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])->where('status', 'approved')->get();
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses'])->get();
        return view('costumer.dashboard', compact('nama', 'layananJasa', 'kategori', 'pelanggan', 'pesananAktif'));
    }

    public function pesanan($id)
    {
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])->where('id', $id)->first();
        return view('costumer.pesanan', compact('nama', 'layananJasa', 'pelanggan'));
    }

    public function pesananStore(Request $request)
    {
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $layananJasa = LayananJasa::findOrFail($request->input('layanan_id'));

        $pesanan = new Pesanan();
        $pesanan->pelanggan_id = $pelanggan->id;
        $pesanan->layanan_jasa_id = $layananJasa->id;
        $pesanan->mitra_id = $layananJasa->mitra_id;
        $pesanan->kategori_id = $layananJasa->kategori_id;
        $pesanan->alamat = $request->input('alamat');
        $pesanan->harga = $layananJasa->harga;
        $pesanan->status = 'pending';
        $pesanan->tanggal_pengerjaan = $request->input('tanggal_pengerjaan');
        $pesanan->jam_kedatangan = $request->input('jam_kedatangan');
        $pesanan->catatan = $request->input('catatan');
        $pesanan->save();

        return redirect()->route('costumer.dashboard')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function pesananSaya()
    {
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $pesananSaya = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->get();
        return view('costumer.pesananSaya', compact('nama', 'pesananSaya', 'pelanggan'));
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
