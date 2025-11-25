<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use App\Models\KonfirmasiKehadiran;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $agendas = Agenda::where('tanggal',date('Y-m-d'))
            ->get();
        $result_agenda = [];
        foreach($agendas as $agenda){
            $result_agenda[] = [
                'judul_agenda' => $agenda->agenda,   
                'absen' => Absensi::where('id_agenda',$agenda->id)->count(), 
                'konfirmasi' => KonfirmasiKehadiran::where('id_agenda', $agenda->id)->count(),
            ];
        }
        // dd(count($result_agenda));
        $data = compact('result_agenda');
        return view('home',$data);
    }
}
