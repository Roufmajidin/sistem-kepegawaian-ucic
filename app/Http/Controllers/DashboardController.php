<?php
namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        //
        $dosen      = Dosen::get();
        $tendik     = Dosen::where('jabatan', 'tendik')->get();
        $dfti       = Dosen::where('fakultas_id', 1)->get();
        $dfeb       = Dosen::where('fakultas_id', 2)->get();
        $fti        = Fakultas::find(1);
        $feb        = Fakultas::find(2);
        $jurusanFti = $fti->jurusan; // akan menjadi array
        $jurusanFeb = $feb->jurusan;

        $jurusanFti = array_combine(range(1, count($jurusanFti)), $jurusanFti);
        $jurusanFeb = array_combine(range(1, count($jurusanFeb)), $jurusanFeb);

// dd($jurusanFti, $jurusanFeb);
        return view('dashboard.dashboard', compact('dosen', 'tendik', 'dfti', 'dfeb', 'jurusanFti', 'jurusanFeb'));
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
}
