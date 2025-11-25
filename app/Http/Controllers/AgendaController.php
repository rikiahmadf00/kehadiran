<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\EmeetingAgenda;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tanggal = $request->tgl ? date('Y-m-d',strtotime($request->tgl)) : '';
        
        
        if (Auth::user()->level == 'ADMIN') {
            if ($tanggal) {
                $agenda = Agenda::where('tanggal', $tanggal)->orderBy('tanggal', 'DESC')->get();
            } else {
                $tahun = date('Y');
                $agenda = Agenda::whereYear('tanggal', $tahun)->orderBy('tanggal', 'DESC')->get();
            }
        }else{
            if ($tanggal) {
                $agenda = Agenda::where('id_user', Auth::user()->id)
                    ->where('tanggal', $tanggal)->orderBy('tanggal', 'DESC')
                    ->get();
            } else {
                $agenda = Agenda::where('id_user', Auth::user()->id)->orderBy('tanggal', 'DESC')->get();
            }
        }
        $data['result'] = $agenda;
        return view('agenda.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agenda.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $slugOld = Agenda::where('slug', Str::slug($request->agenda))->count();
        if( $slugOld > 0 ) {
            $slug = Str::slug($request->agenda) . '-' . $slugOld++;
        } else {
            $slug = Str::slug($request->agenda);
        }
        
        $input = $request->all();
        $input['tanggal'] = date('Y-m-d',strtotime($request->tanggal));
        $input['slug'] = $slug;
        $input['id_user'] = Auth::user()->id;
        $input['tgl_konfirmasi_mulai']      = date('Y-m-d H:i:s', strtotime($request->tgl_konfirmasi_mulai));
        $input['tgl_konfirmasi_selesai']    = date('Y-m-d H:i:s', strtotime($request->tgl_konfirmasi_selesai));
        Agenda::create($input);

        return redirect('agenda')->with('success','Data berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        // $data = Pegawai::all();
        $data = EmeetingAgenda::all();
        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['result'] = Agenda::find($id);
        return view('agenda.form',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $agenda = Agenda::find($id);
        $input = $request->all();
        $input['tanggal']   = date('Y-m-d',strtotime($request->tanggal));
        $input['slug']      = Str::slug($request->agenda);
        $input['tgl_konfirmasi_mulai']      = date('Y-m-d H:i:s', strtotime($request->tgl_konfirmasi_mulai));
        $input['tgl_konfirmasi_selesai']    = date('Y-m-d H:i:s', strtotime($request->tgl_konfirmasi_selesai));
        $agenda->update($input);

        return redirect('agenda')->with('success','Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Agenda::find($id)->delete();
        return redirect('agenda')->with('success','Data berhasil dihapus');
    }

    public function store_emeeting(){
        $data = EmeetingAgenda::all();
        
        foreach($data as $val){
            $cek_agenda = Agenda::where('id_emeeting', $val->id)->count();
            // dd($data);
            if($cek_agenda == 0){ //cek agenda duplikat dari e-meeting
                $cek_slug = Agenda::where('slug', Str::slug($val->agenda))->count();
                if ($cek_slug == 0) {
                    $slug = Str::slug($val->agenda);
                } else {
                    $slug = Str::slug($val->agenda) . '-' . $cek_slug++;
                }
                
                //Input dari e-Meeting
                $input['agenda']        = $val->agenda;
                $input['deskripsi']     = $val->deskripsi; 
                $input['pelaksana']     = $val->pelaksana; 
                $input['tempat']        = $val->tempat; 
                $input['tanggal']       = date('Y-m-d', strtotime($val->tanggal_mulai));
                $input['jam_mulai']     = date('H:i:s', strtotime($val->tanggal_mulai)); 
                $input['jam_selesai']   = date('H:i:s', strtotime($val->tanggal_selesai));
                $input['id_emeeting']   = $val->id; //ID emeeting
                
                //Input dari kehadiran
                $input['judul']         = $val->agenda;
                $input['tipe']          = 2;
                $input['tipe_tempat']   = 1;
                $input['status']        = 1;
                $input['slug']          = $slug;
                $input['id_user']       = 0;
                $input['is_emeeting']   = 1; //Flag penanda dari e-meeting
                
                Agenda::create($input);
            }
        }

        return true;
    }
}
