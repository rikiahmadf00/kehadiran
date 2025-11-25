<?php

namespace App\Http\Controllers;

use App\Exports\PendaftaranExport;
use App\Exports\ReportExport;
use App\Models\Absensi;
use Carbon\Carbon;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Agenda;
use Yajra\DataTables\Facades\DataTables;
use PDF;
use Auth;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

class ReportController extends Controller
{
    public function summary(Request $request){

        if (request()->ajax()) {
            $id_agenda = $_GET['agenda'];
            $tgl    = $_GET['tgl'] ? date('Y-m-d',strtotime($_GET['tgl'])) : '';
            $q1 = '';
            if(Auth::user()->level != 'ADMIN'){
                $q1 = 'AND a.id_user = ' . Auth::user()->id;
            }

            $query = "WHERE DATE(ap.tgl) = '".date('Y-m-d')."'";
            if($id_agenda && $tgl){
                $query = "WHERE a.id = " . $id_agenda . " AND DATE(ap.tgl) = '" . $tgl . "'" ;
            }else if($id_agenda){
                $query = 'WHERE a.id = ' . $id_agenda;
            }else if($tgl){
                $query = "WHERE DATE(ap.tgl) = '" . $tgl . "'";
            }
            
            $agenda = DB::select("SELECT ap.*, a.agenda
                FROM t_absensi_apel ap
                JOIN t_agenda a ON a.id = ap.id_agenda
                $query $q1 
                order by ap.id DESC
            ");
            // dd($agenda);
            return DataTables::of($agenda)
                ->addIndexColumn()
                ->addColumn('ttd', function ($row) {
                    return '<img src="'.asset('/uploads/ttd/').'/'.$row->ttd.'" width="50" height="50">';
                })
                ->rawColumns(['ttd'])
                ->toJson();
        }
        
        $d_agenda = Agenda::where('status',1)->get(); 

        if (Auth::user()->level != 'ADMIN') {
            $d_agenda = Agenda::where('status',1)->where('id_user',Auth::user()->id)->get(); 
        }
        $data['agenda'] = $d_agenda;
        return view('report.index', $data);
    }

    public function get(){
        $data['data'] = Agenda::all();

        return response()->json($data, 200);
    }

    public function unduh_pdf(Request $request)
    {
        $agenda = $_GET['agenda'] ? $_GET['agenda'] : '';
        $tgl    = $_GET['tgl'] ? date('Y-m-d',strtotime($_GET['tgl'])) : '';

        $lstart = $request->input('lstart');
        $lend = $request->input('lend');
        
        $query = "WHERE DATE(ap.tgl) = '".date('Y-m-d')."'";
        if($agenda && $tgl){
            $query = "WHERE a.id = " . $agenda . " AND DATE(ap.tgl) = '" . $tgl . "'" ;
        }else if($agenda){
            $query = 'WHERE a.id = ' . $agenda;
        }else if($tgl){
            $query = "WHERE DATE(ap.tgl) = '" . $tgl . "'";
        }
        
        $data['agenda'] = Agenda::find($agenda);
        $data_agenda = DB::select("SELECT ap.*, a.agenda
            FROM t_absensi_apel ap
            JOIN t_agenda a ON a.id = ap.id_agenda
            $query
            order by ap.id ASC
        ");
        $value = [];
        
        foreach($data_agenda as $key => $val){
            // $val->ttd = '';
            if ($lstart != null && $lend != null && $key >= $lstart && $key < $lend) {
                if($val->ttd && $val->ttd_base64 == null){
                    $img_path = file_get_contents('uploads/ttd/'.$val->ttd);
                    $val->ttd = base64_encode($img_path);
                }
                $value[] = $val;
            }else if($lstart == null && $lend == null){
                if ($val->ttd && $val->ttd_base64 == null) {
                    $img_path = file_get_contents('uploads/ttd/' . $val->ttd);
                    $val->ttd = base64_encode($img_path);
                }
                $value[] = $val;
            }
        }

        if($value == null){
            return redirect('agenda')->with('error','Maaf data report tidak tersedia');
        }

        $data['logo'] = base64_encode(file_get_contents(public_path('assets/images/logo-kpppa.png')));
        $data['result'] = $value;
        $data['tanggal'] = $tgl;
        // dd($data);
        // $pdf = PDF::loadView('report.template', $data)
        //     ->setPaper('legal', 'landscape');
        // return $pdf->stream();

        // return $pdf->download('data-kehadiran.pdf');

        $chunks = array_chunk($value, 100); // Split data into chunks of 150
        $pdfFiles = [];

        foreach ($chunks as $index => $chunk) {
            foreach ($chunk as $i => &$item) {
                $item->nomor = $i + 1 + ($index * 100);
            }
            unset($item);
            $data['result'] = $chunk;

            $pdf = PDF::loadView('report.template', $data)
                ->setPaper('legal', 'landscape');

            $fileName = 'data-kehadiran-part-' . ($index + 1) . '.pdf';
            $pdf->save(public_path('../../public_html/pdf/' . $fileName)); // Save each PDF to a file
            $pdfFiles[] = $fileName;
        }

        if (count($pdfFiles) == 1) {
            return response()->download(public_path('../../public_html/pdf/' . $pdfFiles[0]));
        } else if (count($pdfFiles) > 1) {
            $output = '<script>';
            foreach ($pdfFiles as $file) {
                $url = url('pdf/' . $file);
                $output .= 'window.open("' . $url . '", "_blank");';
            }
            $output .= '</script>';
            return $output;
        } else {
            return response()->json(['message' => 'Tidak ada data PDF yang dihasilkan.'], 200);
        }

        // If multiple PDFs, return a zip file
        // $zipFileName = 'data-kehadiran.zip';
        // $zip = new \ZipArchive();
        // $zipPath = public_path('pdf/' . $zipFileName);

        // if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
        //     foreach ($pdfFiles as $file) {
        //         $zip->addFile(public_path('pdf/' . $file), $file);
        //     }
        //     $zip->close();
        // }

        // return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function unduh_excel($id)
    {
        try {
            $slug = Agenda::find($id)->slug;
            return Excel::download(new ReportExport($id), $slug . date('dmyHi') . '.xlsx');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }
    }

    public function show(Request $request, $id){
        $res_agenda = Agenda::find($id);
        if (request()->ajax()) {
            $tgl = date('Y-m-d', strtotime($request->input('tgl')));
            
            $query = '';
            if ($tgl && $res_agenda->tipe != 3) {
                $query = "WHERE DATE(ap.tgl) = '" . $tgl . "'";
            }
            
            $agenda = DB::select("SELECT ap.*, a.agenda
                FROM t_absensi_apel ap
                JOIN t_agenda a ON a.id = ap.id_agenda
                AND a.id = $id
                $query
                order by ap.id ASC
            ");
            // dd($agenda);
            return DataTables::of($agenda)
                ->addIndexColumn()
                ->addColumn('ttd', function ($row) {
                    return '<img src="' . asset('/uploads/ttd/') . '/' . $row->ttd . '" width="50" height="50">';
                })
                ->rawColumns(['ttd'])
                ->toJson();
        }

        $d_agenda = Agenda::where('status', 1)->get();

        if (Auth::user()->level != 'ADMIN') {
            $d_agenda = Agenda::where('status', 1)->where('id_user', Auth::user()->id)->get();
        }
        $data['agenda'] = $d_agenda;
        $data['show_agenda'] = $res_agenda;
        if($data['show_agenda']->tipe == 3){
            return view('report.show-pendaftaran', $data);
        }else{
            return view('report.index', $data);
        }
    }

    public function unduh_pdf_pendaftaran($id)
    {
        $result = Absensi::leftJoin('t_agenda', 't_absensi_apel.id_agenda', '=', 't_agenda.id')
            ->where('t_absensi_apel.id', $id)
            ->first();

        $filePath = base_path('../public_html/' . $result->path_pdf);
        
        if ($result->path_pdf && File::exists($filePath)) {
            return response()->download($filePath);
        } else {
            return redirect()->back()->with('error', 'File PDF tidak ditemukan.');
        }
    }

    public function unduh_pendaftaran_pdf($id){
        $result = Agenda::leftJoin('t_absensi_apel', 't_agenda.id', '=', 't_absensi_apel.id_agenda')
            ->where('t_agenda.id', $id)
            ->select('t_agenda.*', 't_absensi_apel.*')
            ->get();

        if ($result == null) {
            return redirect('report')->with('error', 'Maaf data tidak tersedia.');
        }
        
        $data['logo'] = base64_encode(file_get_contents(public_path('assets/images/logo-kpppa.png')));
        $data['result'] = $result;
        $data['agenda'] = Agenda::find($id);
        
        $chunks = array_chunk($result->toArray(), 150); // Ensure $agenda is an array before splitting
        $pdfFiles = [];
        
        foreach ($chunks as $index => $chunk) {
            foreach ($chunk as $i => &$item) {
                $item['nomor'] = $i + 1 + ($index * 150);
            }
            unset($item);
            $data['result'] = $chunk;

            $pdf = PDF::loadView('report.template-pendaftaran-pdf', $data)
                ->setPaper('legal', 'landscape');
            return $pdf->stream('data-pendaftaran-part-' . ($index + 1) . '.pdf'); // Stream each PDF to the browser
            $fileName = 'data-pendaftaran-part-' . ($index + 1) . '.pdf';
            $pdf->save(public_path('pdf/' . $fileName)); // Save each PDF to a file
            $pdfFiles[] = $fileName;
        }
        
        if (count($pdfFiles) == 1) {
            return response()->download(public_path('pdf/' . $pdfFiles[0]));
        } else if (count($pdfFiles) > 1) {
            $output = '<script>';
            foreach ($pdfFiles as $file) {
                $url = public_path('pdf/' . $file);
                $output .= 'window.open("' . $url . '", "_blank");';
            }
            $output .= '</script>';
            return $output;
        } else {
            return response()->json(['message' => 'Tidak ada data PDF yang dihasilkan.'], 200);
        }
    }

    public function unduh_pendaftaran_excel($id){
        try {
            return Excel::download(new PendaftaranExport($id), 'data-pendaftaran-' . time() . '.xlsx');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }
    }
}
