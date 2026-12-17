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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class MitraController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nama = MitraProfile::where('user_id', Auth::id())->value('nama_mitra');
        $pesananMasuk = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'selesai')
            ->get();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $pesananHariIni = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->whereIn('status', ['pending', 'diterima', 'proses'])
            ->whereDate('tanggal_pengerjaan', now()->toDateString())
            ->latest('updated_at')->get();
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();
        
        $hariIni = Carbon::today()->format('d F Y');
        return view('mitra.dashboard', compact('nama', 'namaUsaha', 'pesananMasuk', 'pesananHariIni', 'pesananSelesai','mitraProfile', 'hariIni'));
    }

    public function katalogJasa()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $layananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->get();
        $kategori = Kategori::get();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count(); 
        $totalLayananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->count();
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();

        return view('mitra.KatalogJasaMitra', compact('nama', 'namaUsaha', 'layananJasa', 'kategori', 'totalLayananJasa','pesananBaru','mitraProfile'));
    }

    public function SearchKatalogJasa(Request $request)
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $kategori = Kategori::get();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count(); 
        $q = $request->input('q');
        $totalLayananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))->count();
        $layananJasa = LayananJasa::where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where(function ($query) use ($q) {
                $query->where('nama_layanan', 'like', '%' . $q . '%')
                    ->orWhereHas('kategori', function ($query) use ($q) {
                        $query->where('nama_kategori', 'like', '%' . $q . '%');
                    });
            })->get();

        return view('mitra.KatalogJasaMitra', compact('nama', 'namaUsaha', 'layananJasa', 'kategori', 'totalLayananJasa','pesananBaru'));
    }

    public function TambahKatalogJasaView()
    {
        $nama = Auth::user()->name;
        $kategori = Kategori::all();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $satuan = Satuan::all();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count(); 
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();

        return view('mitra.TambahKatalogJasa', compact('nama', 'namaUsaha', 'kategori', 'satuan','pesananBaru', 'mitraProfile'));
    }


    public function TambahKatalogJasa(Request $request)
    {
        $statusLangganan = MitraProfile::where('user_id', Auth::id())
            ->value('status_langganan') ?? 'gratis';

        // Bersihkan format harga sebelum validasi
        $harga = str_replace('.', '', $request->harga);
        $request->merge(['harga' => $harga]);

        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori'     => 'required|exists:kategori,id',
            'harga'        => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'satuan'       => 'required|exists:satuan,id',
            'foto_layanan' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $statusJasa = $statusLangganan === 'bisnis'
            ? 'approved'
            : 'pending';

        LayananJasa::create([
            'status'       => $statusJasa,
            'nama_layanan' => $request->nama_layanan,
            'kategori_id'  => $request->kategori,
            'harga'        => $harga,
            'deskripsi'    => $request->deskripsi,
            'satuan_id'    => $request->satuan,
            'foto_layanan' => $request->file('foto_layanan')
                ? $request->file('foto_layanan')->store('foto_layanan', 'public')
                : null,
            'mitra_id'     => MitraProfile::where('user_id', Auth::id())->value('id'),
        ]);

        return redirect()
            ->route('mitra.katalogJasaMitra')
            ->with('success', 'Layanan jasa berhasil ditambahkan.');
    }


    public function EditKatalogJasaView($id)
    {
        $nama = Auth::user()->name;
        $kategori = Kategori::all();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $satuan = Satuan::all();
        $layananJasa = LayananJasa::findOrFail($id);
        $kategori = Kategori::all();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count(); 
        return view('mitra.EditKatalogJasa', compact('nama', 'namaUsaha', 'kategori', 'satuan', 'layananJasa','pesananBaru'));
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
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'pending')
        ->count();   
        $pesananDiproses = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'proses')
        ->count();
        $pesananDibatalkan = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'dibatalkan')
        ->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'selesai')
        ->get();
        $pesananDiterima = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'diterima')
        ->count();
        $pesanan = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->latest('updated_at')
            ->get();

        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();

        return view('mitra.pesananMasuk', compact('nama', 'namaUsaha', 'pesananBaru', 'pesanan', 'pesananDiproses', 'pesananSelesai', 'mitraProfile', 'pesananDibatalkan', 'pesananDiterima'));
    }

    public function searchPesananMasuk(Request $request)
    {
        $mitraId = MitraProfile::where('user_id', Auth::id())->value('id');
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();

        $pesananBaru = Pesanan::where('mitra_id', $mitraId)
            ->where('status', 'pending')
            ->count();

        $pesananDiproses = Pesanan::where('mitra_id', $mitraId)
            ->where('status', 'proses')
            ->count();

        $pesananDiterima = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'diterima')
        ->count();

        $pesananDibatalkan = Pesanan::where('mitra_id', $mitraId)
            ->where('status', 'dibatalkan')
            ->count();

        $pesananSelesai = Pesanan::where('mitra_id', $mitraId)
            ->where('status', 'selesai')
            ->get();

        $q = $request->input('q');

        $pesanan = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])
            ->where('mitra_id', $mitraId)
            ->when($q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('id', 'like', "%{$q}%")
                        ->orWhereHas('pelanggan', function ($pelangganQuery) use ($q) {
                            $pelangganQuery->where('nama_pelanggan', 'like', "%{$q}%")
                                ->orWhere('no_telp', 'like', "%{$q}%");
                        })
                        ->orWhereHas('layananJasa', function ($layananQuery) use ($q) {
                            $layananQuery->where('nama_layanan', 'like', "%{$q}%");
                        });
                });
            })
            ->latest('updated_at')
            ->get();

        return view('mitra.pesananMasuk', compact('nama','namaUsaha','pesananBaru','pesanan','pesananDiproses','pesananSelesai','mitraProfile','pesananDibatalkan','pesananDiterima'));
    }

    public function filterPesananMasuk(Request $request)
    {
        $query = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->latest('updated_at');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'pending')
        ->count();   
        $pesananDiterima = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'diterima')
        ->count();
        $pesananDiproses = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'proses')
        ->count();
        $pesananDibatalkan = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'dibatalkan')
        ->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
        ->where('status', 'selesai')
        ->get();

        $pesanan = $query->get();

        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();

        return view('mitra.pesananMasuk', compact('nama', 'namaUsaha', 'pesananBaru', 'pesanan', 'pesananDiproses', 'pesananSelesai', 'mitraProfile', 'pesananDibatalkan', 'pesananDiterima'));
    }

    public function tolakPesanan($id){
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = 'dibatalkan';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pesanan Telah Dibatalkan');
    }

    public function hapusPesanan($id)
    {
    $pesanan = Pesanan::findOrFail($id);
    $pesanan->delete();

    return redirect()->back()->with('success', 'Data pesanan berhasil dihapus.');
    }

    public function terimaPesanan($id){
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = 'diterima';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pesanan Telah Diterima');
    }

    public function kerjakanPesanan($id){
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = 'proses';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pesanan Telah Diproses');
    }

    public function selesaikanPesanan($id){
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status = 'selesai';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pesanan Telah Selesai');
    }

    public function profileMitraJasaView()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count(); 

        return view('mitra.ProfileMitraJasa', compact('nama', 'namaUsaha', 'mitraProfile', 'pesananBaru'));
    }

    public function EditProfileMitraJasaView()
    {
        $nama = Auth::user()->name;
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();
        $pesananBaru = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count(); 

        return view('mitra.EditProfileMitraJasa', compact('nama', 'namaUsaha', 'mitraProfile', 'pesananBaru'));
    }

    public function updateProfileMitraJasa(Request $request, $id)
    {
        $request->validate([
            'nama_usaha' => 'required|string|max:100',
            'nama_mitra' => 'required|string|max:100',
            'email' => 'required|string|max:255',
            'no_telp' => 'required|string|max:13',
            'jam_operasional_buka' => 'required|date_format:H:i',
            'jam_operasional_tutup' => 'required|date_format:H:i|after:jam_operasional_buka',
            'alamat' => 'required|string|max:500',
            'deskripsi' => 'required|string|max:500'
        ]);

        DB::transaction(function () use ($request, $id) {
            $mitraProfile = MitraProfile::with('user')->findOrFail($id);

            $mitraProfile->nama_usaha = $request->nama_usaha;
            $mitraProfile->nama_mitra = $request->nama_mitra;
            $mitraProfile->no_telp = $request->no_telp;
            $mitraProfile->jam_operasional_buka = $request->jam_operasional_buka;
            $mitraProfile->jam_operasional_tutup = $request->jam_operasional_tutup;
            $mitraProfile->alamat = $request->alamat;
            $mitraProfile->deskripsi = $request->deskripsi;
            
            $mitraProfile->save();
            
            if ($mitraProfile->user) {
                $mitraProfile->user->name = $request->nama_mitra;
                $mitraProfile->user->email = $request->email;
                $mitraProfile->user->save();
            }
        });

        return redirect()->route('mitra.profileMitraJasa')->with('success', 'Profile Anda Berhasil Diedit');

    }

    public function paketLangganan()
    {
        $nama = MitraProfile::where('user_id', Auth::id())->value('nama_mitra');
        $pesananMasuk = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'pending')
            ->count();
        $pesananSelesai = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->where('status', 'selesai')
            ->get();
        $namaUsaha = MitraProfile::where('user_id', Auth::id())->value('nama_usaha');
        $pesananHariIni = Pesanan::with(['layananJasa', 'pelanggan', 'kategori'])->where('mitra_id', MitraProfile::where('user_id', Auth::id())->value('id'))
            ->whereIn('status', ['pending', 'diterima', 'proses'])
            ->whereDate('tanggal_pengerjaan', now()->toDateString())
            ->latest('updated_at')->get();
        $mitraProfile = MitraProfile::where('user_id', Auth::id())->first();

        $hariIni = Carbon::now();
        $satuBulan = Carbon::now()->addDay(30);

        return view('mitra.PaketLangganan', compact('nama', 'namaUsaha', 'pesananMasuk', 'pesananHariIni', 'pesananSelesai','mitraProfile', 'hariIni', 'satuBulan'));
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
