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
use Illuminate\Support\Facades\DB;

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
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();
        $pesananSelesai = Pesanan::where('pelanggan_id', $pelanggan->id)->where('status', 'selesai')->count();
        return view('costumer.dashboard', compact('nama', 'layananJasa', 'kategori', 'pelanggan', 'pesananAktif','pesananSelesai'));
        }
        
        public function searchLayananJasa(Request $request)
    {
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $kategori = Kategori::get();

        $q = $request->input('q');
        $kategoriId = $request->input('kategori');

        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])
            ->where('status', 'approved')
            ->when($request->filled('kategori'), function ($query) use ($kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->when($request->filled('q'), function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_layanan', 'like', "%{$q}%")
                        ->orWhereHas('mitra', function ($mitraQuery) use ($q) {
                            $mitraQuery->where('nama_usaha', 'like', "%{$q}%")
                                ->orWhere('nama_mitra', 'like', "%{$q}%");
                        });
                });
            })
            ->latest()
            ->get();

        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();
        $pesananSelesai = Pesanan::where('pelanggan_id', $pelanggan->id)->where('status', 'selesai')->count();
        return view('costumer.dashboard', compact('nama', 'layananJasa', 'kategori', 'pelanggan', 'pesananAktif','pesananSelesai'));
        }

        public function pesanan($id)
    {
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])->where('id', $id)->first();
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();
        return view('costumer.pesanan', compact('nama', 'layananJasa', 'pelanggan','pesananAktif'));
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
            $pesanan->catatan = $request->input('catatan') ?? 'Tidak Ada Catatan Tambahan';
        $pesanan->save();
        
        return redirect()->route('costumer.dashboard')->with('success', 'Pesanan berhasil dibuat!');
    }
    
    public function pesananSaya()
    { 
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();
        $pesananSaya = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->latest('updated_at')->get();

        $pesananSemua = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->count();
        $pesananPending = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'pending')->count();
        $pesananDiterima = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'diterima')->count();
        $pesananProses = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'proses')->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'selesai')->count();
        $pesananDibatalkan = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'dibatalkan')->count();


        return view('costumer.pesananSaya', compact('nama', 'pesananSaya', 'pelanggan','pesananAktif', 'pesananPending', 'pesananDiterima', 'pesananProses', 'pesananSelesai', 'pesananDibatalkan', 'pesananSemua'));
    }
    
    public function searchPesananSaya(Request $request)
    { 
        $nama = Auth::user()->name;
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();

        $q = $request->input('q');

        $pesananSaya = Pesanan::with(['layananJasa', 'mitra', 'kategori'])
            ->where('pelanggan_id', $pelanggan->id)
            ->when($request->filled('q'), function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('id', 'like', "%{$q}%")
                        // Jika ada kolom kode/nomor pesanan khusus, misal kode_pesanan / no_pesanan, tambahkan di sini:
                        // ->orWhere('kode_pesanan', 'like', "%{$q}%")
                        ->orWhereHas('mitra', function ($mitraQuery) use ($q) {
                            $mitraQuery->where('nama_usaha', 'like', "%{$q}%")
                                ->orWhere('nama_mitra', 'like', "%{$q}%");
                        })
                        ->orWhereHas('layananJasa', function ($layananQuery) use ($q) {
                            $layananQuery->where('nama_layanan', 'like', "%{$q}%");
                        });
                });
            })
            ->latest('updated_at')
            ->get();

        $pesananSemua = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->count();
        $pesananPending = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'pending')->count();
        $pesananDiterima = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'diterima')->count();
        $pesananProses = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'proses')->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'selesai')->count();
        $pesananDibatalkan = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'dibatalkan')->count();

        return view('costumer.pesananSaya', compact('nama', 'pesananSaya', 'pelanggan','pesananAktif','pesananPending', 'pesananDiterima', 'pesananProses', 'pesananSelesai', 'pesananDibatalkan', 'pesananSemua'));
    }

    public function filterPesananSaya(Request $request)
    { 
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $query = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->latest('updated_at');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $pesananSemua = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->count();
        $pesananPending = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'pending')->count();
        $pesananDiterima = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'diterima')->count();
        $pesananProses = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'proses')->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'selesai')->count();
        $pesananDibatalkan = Pesanan::with(['layananJasa', 'mitra', 'kategori'])->where('pelanggan_id', $pelanggan->id)->where('status', 'dibatalkan')->count();

        $nama = Auth::user()->name;
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();

        $pesananSaya = $query->get();

        return view('costumer.pesananSaya', compact('nama', 'pesananSaya', 'pelanggan','pesananAktif', 'pesananPending', 'pesananDiterima', 'pesananProses', 'pesananSelesai', 'pesananDibatalkan', 'pesananSemua'));
    }

    public function batalkanPesanan($id){
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = 'dibatalkan';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pesanan Telah Dibatalkan');
    }

    public function profile()
    {
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();
        return view('costumer.Profile', compact('pesananAktif','pelanggan'));
    }

    public function editProfile()
    {
        $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
        $pesananAktif = Pesanan::where('pelanggan_id', $pelanggan->id)->whereIn('status', ['pending', 'proses','diterima'])->get();
        return view('costumer.EditProfile', compact('pesananAktif','pelanggan')); 
    }

    public function updateProfile(Request $request, $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'email' => 'required|string|max:100',
            'no_telp' => 'required|string|max:13',
            'alamat' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($request, $id) {
                $pelanggan = Pelanggan::with('user')->findOrFail($id);

                $pelanggan->nama_pelanggan = $request->nama_pelanggan;
                $pelanggan->no_telp = $request->no_telp;
                $pelanggan->alamat = $request->alamat;
                $pelanggan->save();
                
                if ($pelanggan->user) {
                    $pelanggan->user->name = $request->nama_pelanggan;
                    $pelanggan->user->email = $request->email;
                    $pelanggan->user->save();
                }
            });
        return redirect()->route('costumer.profile')->with('success', 'Profile Telah Diubah');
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
