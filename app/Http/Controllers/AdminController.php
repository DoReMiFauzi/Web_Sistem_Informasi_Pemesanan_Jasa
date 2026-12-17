<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MitraProfile;
use App\Models\Pelanggan;
use App\Models\Kategori;
use App\Models\LayananJasa;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $MitraNonAktif = MitraProfile::where('status', 'pending')->get();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalKategori = Kategori::count();
        $layananJasa = LayananJasa::where('status', 'pending')->get();

        return view('admin.dashboard', compact('totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'MitraNonAktif', 'totalKategori', 'layananJasa'));
    }

    public function ApprovalMitra()
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitraDitolak = MitraProfile::where('status', 'rejected')->count();
        $totalMitraDisetujui = MitraProfile::where('status', 'approved')->count();
        $totalMitraDiblokir = MitraProfile::where('status', 'blokir')->count();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $mitraProfiles = MitraProfile::where('status', 'pending')->orWhere('status', 'rejected')->get();
        $totalKategori = Kategori::count();
        return view('admin.approvalMitra', compact('totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitraDitolak', 'totalMitra', 'totalMitraDisetujui', 'totalMitraDiblokir', 'mitraProfiles', 'totalKategori'));
    }

    public function DetailApprovalMitra($id)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalKategori = Kategori::count();
        $mitraProfile = MitraProfile::with('user')->findOrFail($id);
        return view('admin.DetailApprovalMitra', compact('mitraProfile','totalMitra','totalKategori','totalMitraNonAktif','totalMitraAktif','totalPelanggan'));
    }

    public function approveMitra($id)
    {
        $mitraProfile = MitraProfile::findOrFail($id);
        $mitraProfile->status = 'approved';
        $mitraProfile->save();

        return redirect()->back()->with('success', 'Mitra profile approved successfully.');
    }

    public function rejectMitra($id)
    {
        $mitraProfile = MitraProfile::findOrFail($id);
        $mitraProfile->status = 'rejected';
        $mitraProfile->save();

        return redirect()->back()->with('success', 'Mitra profile rejected successfully.');
    }

    public function SearchMitra(Request $request)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalMitraDisetujui = MitraProfile::where('status', 'approved')->count();
        $totalMitraDitolak = MitraProfile::where('status', 'rejected')->count();
        $totalMitraDiblokir = MitraProfile::where('status', 'blokir')->count();
        $totalKategori = Kategori::count();
        $q = $request->q;

        $mitraProfiles = MitraProfile::where('nama_mitra', 'like', "%$q%")
                ->orWhere('nama_usaha', 'like', "%$q%")
                ->orWhere('NIK', 'like', "%$q%")
                ->get();

         return view('admin.approvalMitra',compact('mitraProfiles','totalKategori','totalMitra','totalMitraAktif','totalMitraNonAktif','totalPelanggan','totalMitraDisetujui','totalMitraDitolak','totalMitraDiblokir'));

    }

    public function DataPelanggan()
    {
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        $pelangganProfile = Pelanggan::with('user')->get();
        $totalKategori = Kategori::count();

        return view('admin.DataPelanggan',compact('totalPelanggan','totalKategori','totalPelangganAktif','totalPelangganNonaktif','totalMitraNonAktif','totalMitra','pelangganProfile'));
    }

    public function searchDataPelanggan(Request $request)
    {
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        $totalKategori = Kategori::count();

        
        $q = $request->q;
        
        $pelangganProfile = Pelanggan::with('user')->where('nama_pelanggan', 'like', "%$q%")
                ->orWhereHas('user', fn($u) => $u->where('email', 'like', "%$q%") )
                ->orWhere('no_telp', 'like', "%$q%")
                ->get();


        return view('admin.DataPelanggan', compact('totalPelanggan','totalPelangganAktif', 'totalKategori','totalPelangganNonaktif','totalMitraNonAktif','totalMitra','pelangganProfile'));
    }

    public function filterData(Request $request)
    {
        $query = Pelanggan::with('user');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        $pelangganProfile = $query->get();
        $totalKategori = Kategori::count();

        return view('admin.DataPelanggan', compact('totalMitra','totalMitraNonAktif','totalPelanggan','totalPelangganAktif','totalPelangganNonaktif','pelangganProfile','totalKategori'));
    }

    public function detailDataPelanggan($id)
    {
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        $pelangganProfile = Pelanggan::with('user')->findOrFail($id);

        return view('admin.DetailDataPelanggan', compact('totalMitra','totalMitraNonAktif','totalPelanggan','totalPelangganAktif','totalPelangganNonaktif','pelangganProfile'));
    }


    public function blokirAkunPelanggan($id)
    {
        $pelangganProfile = Pelanggan::findOrFail($id);
        $pelangganProfile->status = 'nonaktif';
        $pelangganProfile->save();

        return redirect()->back()->with('success', 'Akun Pelanggan Telah Diblokir.');
    }

    public function pulihkanAkunPelanggan($id)
    {
        $pelangganProfile = Pelanggan::findOrFail($id);
        $pelangganProfile->status = 'aktif';
        $pelangganProfile->save();

        return redirect()->back()->with('success', 'Akun Pelanggan Telah Dipulihkan.');
    }

    public function hapusAkunPelanggan($id)
    {
        $pelangganProfile = User::findOrFail($id);
        $pelangganProfile->delete();

        return redirect()->back()->with('succsess', 'Akun Pelanggan Berhasil Di Hapus');
    }

    public function dataMitra(){
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraDiblokir = MitraProfile::where('status', 'blokir')->count();
        $mitraProfile = MitraProfile::with('user')->where('status', 'approved')->orWhere('status', 'blokir')->get();
        $totalKategori = Kategori::count();
        $totalLayananPending = LayananJasa::where('status', 'pending')->count();

        return view('admin.DataMitra',compact('totalMitra','totalMitraNonAktif','totalKategori','totalPelanggan','totalMitraAktif','totalMitraDiblokir','mitraProfile','totalLayananPending'));
    }

    public function searchDataMitra(Request $request){
        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraDiblokir = MitraProfile::where('status', 'blokir')->count();
        $totalKategori = Kategori::count();
        $totalLayananPending = LayananJasa::where('status', 'pending')->count();

        $q = $request->q;
        
        $mitraProfile = MitraProfile::with('user')->where('nama_mitra', 'like', "%$q%")
                ->orWhereHas('user', fn($u) => $u->where('email', 'like', "%$q%") )
                ->orWhere('no_telp', 'like', "%$q%")
                ->orWhere('nama_usaha', 'like', "%$q%")
                ->get();
        
        return view('admin.DataMitra',compact('totalMitra','totalMitraNonAktif','totalKategori','totalPelanggan','totalMitraAktif','totalMitraDiblokir','mitraProfile','totalLayananPending'));
    }

    public function filterDataMitra(Request $request){
        $query = MitraProfile::with('user');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $totalMitra = MitraProfile::where('status', 'approved')->orWhere('status', 'blokir')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraDiblokir = MitraProfile::where('status', 'blokir')->count();
        $mitraProfile = $query->get();
        $totalKategori = Kategori::count();
        $totalLayananPending = LayananJasa::where('status', 'pending')->count();

        return view('admin.DataMitra',compact('totalMitra','totalMitraNonAktif','totalKategori','totalPelanggan','totalMitraAktif','totalMitraDiblokir','mitraProfile','totalLayananPending'));
    }

    public function updateLanggananMitra(Request $request, $id)
    {
    $request->validate([
        'status_langganan' => 'required|in:gratis,pro,bisnis',
    ]);

    $mitra = MitraProfile::findOrFail($id);
    $mitra->status_langganan = $request->status_langganan;
    $mitra->save();

    return redirect()->back()->with('success', 'Status langganan mitra berhasil diperbarui.');
    }

    
    public function DetailDataMitra($id)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalKategori = Kategori::count();
        $mitraProfile = MitraProfile::with('user')->findOrFail($id);
        return view('admin.DetailDataMitra', compact('mitraProfile','totalMitra','totalKategori','totalMitraNonAktif','totalMitraAktif','totalPelanggan'));
    }

    public function blokirAkunMitra($id)
    {
        $MitraProfile = MitraProfile::findOrFail($id);
        $MitraProfile->status = 'blokir';
        $MitraProfile->save();

        return redirect()->back()->with('success', 'Akun Mitra Telah Diblokir.');
    }

    public function pulihkanAkunMitra($id)
    {
        $MitraProfile = MitraProfile::findOrFail($id);
        $MitraProfile->status = 'approved';
        $MitraProfile->save();

        return redirect()->back()->with('success', 'Akun Mitra Telah Dipulihkan.');
    }

    public function hapusAkunMitra($id)
    {
        $mitraProfile = MitraProfile::findOrFail($id);
        $mitraProfile->delete();

        return redirect()->back()->with('succsess', 'Akun Mitra Berhasil Di Hapus');
    }

    public function approvalLayananjasa()
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalKategori = Kategori::count();
        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])->latest()->get();
        $kategori = Kategori::all();
        $totalLayananJasaPending = LayananJasa::where('status', 'pending')->count();
        return view('admin.ApprovalLayananjasa', compact('totalPelanggan', 'layananJasa', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'totalKategori', 'kategori', 'totalLayananJasaPending'));
    }

    public function searchApprovalLayananjasa(Request $request)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalKategori = Kategori::count();
        $kategori = Kategori::all();
        $totalLayananJasaPending = LayananJasa::where('status', 'pending')->count();

        $q = $request->input('q');
        $kategoriId = $request->input('kategori');
        $status = $request->input('status');

        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_layanan', 'like', "%{$q}%")
                        ->orWhereHas('mitra', function ($mitraQuery) use ($q) {
                            $mitraQuery->where('nama_usaha', 'like', "%{$q}%")
                                ->orWhere('nama_mitra', 'like', "%{$q}%");
                        });
                });
            })
            ->when($kategoriId, function ($query) use ($kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

    return view('admin.ApprovalLayananjasa', compact(
        'totalPelanggan',
        'layananJasa',
        'totalMitraAktif',
        'totalMitraNonAktif',
        'totalMitra',
        'totalKategori',
        'kategori',
        'totalLayananJasaPending'
    ));
    }

    public function DetailApprovalLayananJasa($id)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalKategori = Kategori::count();
        $kategori = Kategori::all();
        $totalLayananJasaPending = LayananJasa::where('status', 'pending')->count();

        $layananJasa = LayananJasa::with(['mitra', 'kategori', 'satuan'])->findOrFail($id);
        return view('admin.DetailApprovalLayananJasa', compact('layananJasa', 'totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif','totalMitra','totalKategori','kategori','totalLayananJasaPending'));
    }

    public function approveLayananJasa($id)
    {
        $layananJasa = LayananJasa::findOrFail($id);
        $layananJasa->status = 'approved';
        $layananJasa->save();

        return redirect()->route('admin.approvalLayananJasa')->with('success', 'Layanan jasa berhasil disetujui.');
    }

    public function rejectLayananJasa($id)
    {
        $layananJasa = LayananJasa::findOrFail($id);
        $layananJasa->status = 'rejected';
        $layananJasa->save();

        return redirect()->route('admin.approvalLayananJasa')->with('success', 'Layanan jasa berhasil ditolak.');
    }

    public function kategoriMitra()
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $kategori = Kategori::withCount('layananJasa')->get();
        $totalLayanan = LayananJasa::count();
        $totalKategori = Kategori::count();
        return view('admin.Kategori', compact('totalPelanggan', 'kategori', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'totalKategori', 'totalLayanan'));
    }

    public function searchKategoriMitra(Request $request)
    {
        $q = $request->input('q');

        $kategori = Kategori::withCount('layananJasa')
            ->when($request->filled('q'), function ($query) use ($q) {
                $query->where('nama_kategori', 'like', "%{$q}%");
            })
            ->get();
            
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalLayanan = LayananJasa::count();
        $totalKategori = Kategori::count();
        return view('admin.Kategori', compact('totalPelanggan', 'kategori', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'totalKategori', 'totalLayanan'));
    }

    public function tambahKategoriView()
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalKategori = Kategori::count();
        return view('admin.tambahKategori', compact('totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'totalKategori'));
    }

    public function tambahKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:250',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategoriMitra')->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function editKategoriView($id)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalKategori = Kategori::count();
        $kategori = Kategori::findOrFail($id);
        return view('admin.EditKategori', compact('kategori', 'totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'totalKategori'));
    }

    public function updateKategori(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:250',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->nama_kategori = $request->nama_kategori;
        $kategori->deskripsi = $request->deskripsi;
        $kategori->save();

        return redirect()->route('admin.kategoriMitra')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function hapusKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->back()->with('success', 'Kategori Berhasil Di Hapus');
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
