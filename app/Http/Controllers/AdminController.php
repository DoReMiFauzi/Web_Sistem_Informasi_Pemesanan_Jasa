<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MitraProfile;
use App\Models\Pelanggan;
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
        $totalMitra = MitraProfile::count();
        return view('admin.dashboard', compact('totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra'));
    }

    public function ApprovalMitra()
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalMitraDisetujui = MitraProfile::where('status', 'approved')->count();
        $totalMitraDitolak = MitraProfile::where('status', 'rejected')->count();
        $mitraProfiles = MitraProfile::get();
        return view('admin.approvalMitra', compact('totalPelanggan', 'totalMitraAktif', 'totalMitraNonAktif', 'totalMitra', 'totalMitraDisetujui', 'totalMitraDitolak', 'mitraProfiles'));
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

        $q = $request->q;

        $mitraProfiles = MitraProfile::where('nama_mitra', 'like', "%$q%")
                ->orWhere('nama_usaha', 'like', "%$q%")
                ->orWhere('NIK', 'like', "%$q%")
                ->get();

         return view('admin.approvalMitra',compact('mitraProfiles','totalMitra','totalMitraAktif','totalMitraNonAktif','totalPelanggan','totalMitraDisetujui','totalMitraDitolak'));

    }

    public function DetailMitra($id)
    {
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalMitraAktif = MitraProfile::where('status', 'approved')->count();
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $mitraProfile = MitraProfile::with('user')->findOrFail($id);
        return view('admin.DetailApprovalMitra', compact('mitraProfile','totalMitra','totalMitraNonAktif','totalMitraAktif','totalPelanggan'));
    }

    public function DataPelanggan()
    {
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        $pelangganProfile = Pelanggan::with('user')->get();
        return view('admin.DataPelanggan',compact('totalPelanggan','totalPelangganAktif','totalPelangganNonaktif','totalMitraNonAktif','totalMitra','pelangganProfile'));
    }

    public function searchDataPelanggan(Request $request)
    {
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        
        $q = $request->q;
        
        $pelangganProfile = Pelanggan::with('user')->where('nama_pelanggan', 'like', "%$q%")
                ->orWhereHas('user', fn($u) => $u->where('email', 'like', "%$q%") )
                ->orWhere('no_telp', 'like', "%$q%")
                ->get();


        return view('admin.DataPelanggan', compact('totalPelanggan','totalPelangganAktif','totalPelangganNonaktif','totalMitraNonAktif','totalMitra','pelangganProfile'));
    }

    public function filterData(Request $request)
    {
        $query = Pelanggan::with('user');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
        $totalPelanggan = User::where('role', 'costumer')->count();
        $totalPelangganAktif = Pelanggan::where('status', 'aktif')->count();
        $totalPelangganNonaktif = Pelanggan::where('status', 'nonaktif')->count();
        $pelangganProfile = $query->get();

        return view('admin.DataPelanggan', compact('totalMitra','totalMitraNonAktif','totalPelanggan','totalPelangganAktif','totalPelangganNonaktif','pelangganProfile'));
    }

    public function detailDataPelanggan($id)
    {
        $totalMitraNonAktif = MitraProfile::where('status', 'pending')->count();
        $totalMitra = MitraProfile::count();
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
