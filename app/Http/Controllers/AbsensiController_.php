<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function index(){
        $data['agenda'] = Agenda::first();
        return view('kehadiran',$data);
    }

    public function store(Request $request){
        $folder_path    = 'uploads/ttd/';
        // dd($request->all());
        $input['id_agenda']         = $request->id_agenda;
        if($request->peserta == 'EKSTERNAL'){
            $img_name       = explode(";base64,", $request->ttd_eks);
            $img_type_aux   = explode("image/", $img_name[0]);
            $img_type       = $img_type_aux[1];
            $img_base64     = base64_decode($img_name[1]);
    
            $file_name = time() . '.' . $img_type;
            $file = $folder_path . $file_name;
            file_put_contents($file, $img_base64);
            
            $input['peserta']           = $request->peserta;
            $input['tgl']               = date('Y-m-d H:i:s');
            $input['nama']              = $request->nama_eks . ' ' . $request->nama_belakang_eks;
            $input['instansi_asal']     = $request->instansi_asal_eks;
            $input['jabatan']           = $request->jabatan_eks;
            $input['jenis_kelamin']     = $request->jenis_kelamin_eks;
            $input['email']             = $request->email_eks;
            $input['hp']                = $request->handphone_eks;
            $input['ttd']               = $file_name;

            if($request->tipe_tempat == 2){
                $input['bank']              = $request->bank_eks;
                $input['rekening']          = $request->rekening_eks;
            }

        }else if($request->peserta == 'INTERNAL'){
            $cek_data = Absensi::where('nip', $request->nip)->whereDate('tgl', date('Y-m-d'))->where('peserta','INTERNAL')->where('id_agenda',$request->id_agenda)->count();
            
            if (!$request->nama) {
                return redirect()->back()->with('error', 'Maaf Data Anda tidak ada!');
            }
            if ($cek_data > 0) {
                return redirect()->back()->with('error', 'Anda sudah melakukan presensi kehadiran');
            }
            
            $img_name       = explode(";base64,", $request->ttd);
            $img_type_aux   = explode("image/", $img_name[0]);
            $img_type       = $img_type_aux[1];
            $img_base64     = base64_decode($img_name[1]);
    
            $file_name = time() . '.' . $img_type;
            $file = $folder_path . $file_name;
            file_put_contents($file, $img_base64);

            $input['peserta']           = $request->peserta;
            $input['tgl']               = date('Y-m-d H:i:s');
            $input['nip']               = $request->nip;
            $input['nama']              = $request->nama;
            $input['instansi_asal']     = $request->instansi_asal;
            $input['jabatan']           = $request->jabatan;
            $input['tingkat_jabatan']   = $request->tingkat_jabatan;
            $input['unit_kerja']        = $request->unit_kerja;
            $input['jenis_kelamin']     = $request->jenis_kelamin;
            $input['email']             = $request->email;
            $input['hp']                = $request->handphone;
            $input['ttd']               = $file_name;

            if($request->tipe_tempat == 2){
                $input['bank']              = $request->bank;
                $input['rekening']          = $request->rekening;
            }

        }else if($request->id_agenda == 2){
            $cek_data = Absensi::where('nip', $request->nip)->whereDate('tgl', date('Y-m-d'))->count();
            if ($cek_data > 0) {
                return redirect()->back()->with('error', 'Anda sudah melakukan presensi kehadiran');
            }

            $input['peserta']           = '';
            $input['tgl']               = date('Y-m-d H:i:s');
            $input['nip']               = $request->nip;
            $input['nama']              = $request->nama;
            $input['instansi_asal']     = $request->instansi_asal;
            $input['jabatan']           = $request->jabatan;
            $input['tingkat_jabatan']   = $request->tingkat_jabatan;
            $input['unit_kerja']        = $request->unit_kerja;
            $input['jenis_kelamin']     = $request->jenis_kelamin;
            $input['email']             = $request->email;
            $input['hp']                = $request->handphone;
        }

        Absensi::create($input);

        return redirect()->back()->with('success','Presensi kehadiran behasil disimpan');
    }

    public function get($id){
        
        $data = [];
        // $result = DB::select("select * from v_pegawai where nip = '$id'");
        $result = Pegawai::where('NIP',$id)->first();
        if($result != null){
            $data = $result;
        }

        // dd($data);

        return response()->json($data);
    }
}
