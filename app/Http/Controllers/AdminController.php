<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MitraProfile;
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
