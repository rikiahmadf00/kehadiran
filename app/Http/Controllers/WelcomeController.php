<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agenda;
use App\Models\Pegawai;
use App\Models\Bank;
use App\Models\KonfirmasiKehadiran;

class WelcomeController extends Controller
{
    public function index(){
        $currentDateTime = now();
        // $data['agenda'] = Agenda::where('tgl_konfirmasi_mulai', '<=', $currentDateTime)
        //     ->where('tgl_konfirmasi_selesai', '>=', $currentDateTime)
        //     ->get();
        $data['agenda'] = Agenda::where('tanggal', date('Y-m-d'))
            // ->orWhere('tgl_konfirmasi_mulai', '<=', $currentDateTime)
            // ->where('tgl_konfirmasi_selesai', '>=', $currentDateTime)
            ->where('tipe', 2)
            ->where('status', 1)
            ->get();
        // dd($data);
        // dd($data);
        $data['apel'] = Agenda::where('tipe', 1)->first();
        return view('welcome',$data);
    }

    public function show($slug){
        $agenda = Agenda::where('slug', $slug)->firstOrFail();
        $data['agenda'] = $agenda;
        $waktu = date('H:i:s');
        if($agenda){
            if($agenda->tipe == 2){
                // if($agenda->tipe_tempat == 2){
                    $data['bank'] = Bank::all();
                // }
                if($agenda->id != 880 || $agenda->id != 881){
                    if($agenda->tanggal != date('Y-m-d')){ //jika tgl agenda tidak sama dengan tgl hari ini
                        return redirect('/')->with('error','Maaf agenda kegiatan tidak tersedia');
                    }
                }
                
                if(!($waktu >= $agenda->jam_mulai && $waktu <= $agenda->jam_selesai)){ //jika tgl agenda sama dengan hari ini tetapi waktunya tidak sesuai dengan jadwal
                    return redirect('/')->with('error','Maaf waktu untuk presensi kehadiran sudah selesai');
                }

                $data['pegawai'] = KonfirmasiKehadiran::where('id_agenda', $agenda->id)
                    ->where('peserta','INTERNAL')->get();
                $data['pegawai_eks'] = KonfirmasiKehadiran::where('id_agenda', $agenda->id)
                    ->where('peserta','EKSTERNAL')->get();
                if($agenda->is_emeeting == 1){
                    return view('emeeting-front',$data); //tampilkan halaman absensi agenda
                }
                return view('agenda-front',$data); //tampilkan halaman absensi agenda
            }else if($agenda->tipe == 1){ //jika agenda apel pagi
                // if(!\Carbon\Carbon::now()->isMonday()){ //jika tgl bukan hari senin
                    // return redirect('/')->with('error','Maaf Anda belum bisa melakukan presensi Apel Pagi.');
                // }else{ //jika tgl hari senin tetapi di luar jam mulai - selesai
                    if(!($waktu >= $agenda->jam_mulai && $waktu <= $agenda->jam_selesai)){
                        return redirect('/')->with('error','Maaf waktu untuk presensi kehadiran sudah selesai');
                    }
                // }

                return view('apel-front',$data); //tampilkan halaman absensi apel pagi
            }else if($agenda->tipe == 3){ //jika agenda apel sore
                if($agenda->status == 2){
                    return redirect('/')->with('error', 'Maaf pendaftaran koperasi sudah ditutup.');
                }
                return view('pendaftaran-front',$data); //tampilkan halaman absensi apel sore
            }else if($agenda->tipe == 4){ //jika agenda bimtek
                $data['bank'] = Bank::all();
                if($agenda->status == 2){
                    return redirect('/')->with('error', 'Maaf Presensi sudah ditutup.');
                }
                if (!($waktu >= $agenda->jam_mulai && $waktu <= $agenda->jam_selesai)) { //jika tgl agenda sama dengan hari ini tetapi waktunya tidak sesuai dengan jadwal
                    return redirect('/')->with('error', 'Maaf Agenda Kegiatan Sudah Tidak Tersedia.');
                }
                return view('bimtek-front',$data);
            }
        }
    }

    public function confirm($slug){
        $agenda = Agenda::where('slug', $slug)->firstOrFail();
        // dd($agenda);
        $data['agenda'] = $agenda;
        $data['pegawai'] = KonfirmasiKehadiran::all();
        return view('konfirmasi-kehadiran-front',$data);
    }
}
