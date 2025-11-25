<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KonfirmasiKehadiran;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Agenda;

class KonfirmasiKehadiranController extends Controller
{
    public function store(Request $request){
        
        $input['id_agenda']         = $request->id_agenda;
        $input['peserta']           = $request->peserta;
        $input['status_konfirmasi'] = 1;
        $input['tgl_konfirmasi']    = date('Y-m-d H:i:s');
        
        $agenda = Agenda::find($request->id_agenda);

        if($request->peserta == 'INTERNAL'){
            $cek_data = KonfirmasiKehadiran::where('nip', $request->nip)->where('id_agenda', $request->id_agenda)->count();
            
            if ($cek_data > 0) {
                return redirect('/')->with('error', 'Anda sudah melakukan konfirmasi kehadiran');
            }

            $input['nip'] = $request->nip;
            $input['nama'] = $request->nama;
            $input['instansi_asal'] = $request->instansi_asal;
            $input['jabatan'] = $request->jabatan;
            $input['tingkat_jabatan'] = $request->tingkat_jabatan;
            $input['unit_kerja'] = $request->unit_kerja;
            $input['jenis_kelamin'] = $request->jenis_kelamin;
            $input['email'] = $request->email;
            $input['handphone'] = $request->handphone;
            $input['tipe_peserta'] = $request->tipe_peserta;
        }else if($request->peserta == 'EKSTERNAL'){
            // $cek_data = KonfirmasiKehadiran::where('nama', $request->nama_eks .' '. $request->nama_belakang_eks)
            //     ->where('id_agenda', $request->id_agenda)->count();
            
            // if ($cek_data > 0) {
            //     return redirect('/')->with('error', 'Anda sudah melakukan konfirmasi kehadiran');
            // }

            $input['nama']          = $request->nama_eks .' '. $request->nama_belakang_eks;
            $input['instansi_asal'] = $request->instansi_asal_eks;
            $input['jabatan']       = $request->jabatan_eks;
            $input['jenis_kelamin'] = $request->jenis_kelamin_eks;
            $input['email']         = $request->email_eks;
            $input['handphone']     = $request->handphone_eks;
            $input['tipe_peserta']  = $request->tipe_peserta_eks;
        }

        KonfirmasiKehadiran::create($input);
        
        return redirect('/konfirmasi-kehadiran/'.$agenda->slug)->with('success', 'Konfirmasi kehadiran berhasil disimpan');
        // return redirect('/')->with('success', 'Konfirmasi kehadiran berhasil disimpan');
    }

    public function get($nip){
        $data = KonfirmasiKehadiran::where('nip', $nip)->orWhere('nama',$nip)->first();
        return response()->json($data, 200);
    }

    public function show($id){
         if (request()->ajax()) {
            $id_agenda = $id;

            $agenda = DB::select("SELECT * 
                FROM t_konfirmasi_kehadiran
                WHERE id_agenda = $id_agenda;
            ");
            
            return DataTables::of($agenda)
                ->addIndexColumn()
                ->toJson();
        }

        return view('agenda.konfirmasi_kehadiran');
    }
}
