<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\PerubahanPerpres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerubahanPerpresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('perubahan-perpres-front');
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
        // dd($request->all());
        DB::beginTransaction();

        $input['nip']                   = $request->nip;
        $input['nama']                  = $request->nama;
        $input['jabatan']               = $request->jabatan;
        $input['instansi']              = $request->instansi;
        $input['no_telepon_seluler']    = $request->no_telepon_seluler;
        $input['email']                 = $request->email;
        $input['persetujuan']           = $request->persetujuan;
        $input['catatan']               = $request->catatan;
        $input['ttd_base64']            = $request->ttd;

        PerubahanPerpres::create($input);

        DB::commit();
        
        return redirect('harmonisasi-perubahan-perpres-25-2021-kla')->with('success', 'Persetujuan Harmonisasi Berhasil Disimpan.');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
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
