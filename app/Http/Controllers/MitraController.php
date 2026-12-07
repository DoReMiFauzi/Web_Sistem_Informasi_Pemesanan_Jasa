<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MitraProfile;
use App\Models\Kategori;
use App\Models\LayananJasa;
use App\Models\Satuan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class MitraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nama = Auth::user()->name;
        $pesananMasuk = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->get();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $pesananHariIni = Pesanan::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->whereDate('tanggal_pengerjaan', now()->toDateString())
            ->count();
        return view('mitra.dashboard', compact('nama', 'namaUsaha', 'pesananMasuk', 'pesananHariIni', 'pesananSelesai'));
    }

    public function katalogJasa()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $layananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->get();
        $kategori = Kategori::get();
        $totalLayananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->count();
        return view('mitra.KatalogJasaMitra', compact('nama', 'namaUsaha', 'layananJasa', 'kategori', 'totalLayananJasa'));
    }

    public function SearchKatalogJasa(Request $request)
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $kategori = Kategori::get();
        $q = $request->input('q');
        $totalLayananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->count();
        $layananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where(function ($query) use ($q) {
                $query->where('nama_layanan', 'like', '%' . $q . '%')
                    ->orWhereHas('kategori', function ($query) use ($q) {
                        $query->where('nama_kategori', 'like', '%' . $q . '%');
                    });
            })->get();

        return view('mitra.KatalogJasaMitra', compact('nama', 'namaUsaha', 'layananJasa', 'kategori', 'totalLayananJasa'));
    }

    public function TambahKatalogJasaView()
    {
        $nama = Auth::user()->name;
        $kategori = Kategori::all();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $satuan = Satuan::all();
        return view('mitra.TambahKatalogJasa', compact('nama', 'namaUsaha', 'kategori', 'satuan'));
    }

    public function TambahKatalogJasa(Request $request)
    {
        
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|exists:kategori,id',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'satuan' => 'required|exists:satuan,id',
            'foto_layanan' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            
        $tarifClean = str_replace('.', '', $request->harga);

        LayananJasa::create([
            'status' => 'pending',
            'nama_layanan' => $request->nama_layanan,
            'kategori_id' => $request->kategori,
            'harga' => $tarifClean,
            'deskripsi' => $request->deskripsi,
            'status' => 'pending',
            'satuan_id' => $request->satuan,
            'foto_layanan' => $request->file('foto_layanan') ? $request->file('foto_layanan')->store('foto_layanan', 'public') : null,
            'mitra_id' => MitraProfile::where('user_id', Auth::id())->value('id'),
        ]);

        return redirect()->route('mitra.katalogJasaMitra')->with('success', 'Layanan jasa berhasil ditambahkan.');
    }

    public function EditKatalogJasaView($id)
    {
        $nama = Auth::user()->name;
        $kategori = Kategori::all();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $satuan = Satuan::all();
        $layananJasa = LayananJasa::findOrFail($id);
        $kategori = Kategori::all();
        return view('mitra.EditKatalogJasa', compact('nama', 'namaUsaha', 'kategori', 'satuan', 'layananJasa'));
    }

    public function EditKatalogJasa(Request $request, $id)
    {
        $layananJasa = LayananJasa::findOrFail($id);

        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|exists:kategori,id',
            'satuan' => 'required|exists:satuan,id',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto_layanan' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('foto_layanan')) {
            // Hapus foto lama jika perlu, lalu simpan foto baru
            $path = $request->file('foto_layanan')->store('foto_layanan', 'public');
            $layananJasa->foto_layanan = $path;
        }

        $tarifClean = str_replace('.', '', $request->harga);

        $layananJasa->update([
            'nama_layanan' => $request->nama_layanan,
            'kategori_id' => $request->kategori,
            'satuan_id' => $request->satuan,
            'harga' => $tarifClean,
            'deskripsi' => $request->deskripsi,
            'foto_layanan' => $request->file('foto_layanan') ? $request->file('foto_layanan')->store('foto_layanan', 'public') : $layananJasa->foto_layanan,
            'status' => 'pending',
        ]);

        return redirect()->route('mitra.katalogJasaMitra')->with('success', 'Layanan jasa berhasil diperbarui.');
    }
    
    public function HapusKatalogJasa($id)
    {
        $layananJasa = LayananJasa::findOrFail($id);
        $layananJasa->delete();

        return redirect()->route('mitra.katalogJasaMitra')->with('success', 'Layanan jasa berhasil dihapus.');
    }

    public function pesananMasuk()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $pesanan = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->get();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count();   
        $pesananDiproses = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'proses')
            ->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'selesai')
            ->get();
        return view('mitra.pesananMasuk', compact('nama', 'namaUsaha', 'pesananBaru', 'pesanan', 'pesananDiproses', 'pesananSelesai'));
    }

    public function EditProfileMitraJasaView()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();
        return view('mitra.EditProfileMitraJasa', compact('nama', 'namaUsaha', 'mitraProfile'));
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
