<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use Illuminate\Http\Request;
use App\Models\Pegawai;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;

class AbsensiController extends Controller
{
    public function index(){
        $data['agenda'] = Agenda::first();
        return view('kehadiran',$data);
    }

    public function store(Request $request){
        DB::beginTransaction();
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
            $input['ttd_base64']        = $request->ttd_eks;
            
            if($request->is_nik == 2){
                $input['nik']               = $request->nik_eks;
            }

            if($request->tipe_tempat == 2){
                $input['bank']              = $request->bank_eks;
                $input['rekening']          = $request->rekening_eks;
                $input['nama_pemilik_rekening']          = $request->nama_pemilik_rekening_eks;
            }
            
            if(in_array($request->id_agenda, array(1302))){
                $input['bank']              = $request->bank_eks;
                $input['rekening']          = $request->rekening_eks;
                $input['nama_pemilik_rekening']          = $request->nama_pemilik_rekening_eks;
            }

        }else if($request->peserta == 'INTERNAL'){
            if($request->tipe == 3){ //Pendaftaran
                $cek_data = Absensi::where('nip', $request->nip)
                    ->where('peserta', 'INTERNAL')
                    ->where('id_agenda', $request->id_agenda)
                    ->count();
            }else{
                $cek_data = Absensi::where('nip', $request->nip)
                            ->whereDate('tgl', date('Y-m-d'))
                            ->where('peserta','INTERNAL')
                            ->where('id_agenda',$request->id_agenda)
                            ->count();
            }
            
            if (!$request->nama) {
                return redirect()->back()->with('error', 'Maaf Data Anda tidak ada!');
            }
            if ($cek_data > 0) {
                if ($cek_data > 0) {
                    if ($request->tipe == 3) {
                        return redirect()->back()->with('error', 'Anda sudah melakukan pendaftaran');
                    } else {
                        return redirect()->back()->with('error', 'Anda sudah melakukan presensi kehadiran');
                    }
                }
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
            $input['ttd_base64']        = $request->ttd;
            
            if ($request->is_nik == 2) {
                $input['nik']               = $request->nik;
            }

            if ($request->tipe == 3) {
                $input['tempat_lahir']      = $request->tempat_lahir;
                $input['tanggal_lahir']     = date('Y-m-d',strtotime($request->tanggal_lahir));
                $input['nik']               = $request->nik;
                $input['mulai_bekerja']     = date('Y-m-d',strtotime($request->mulai_bekerja));
                $input['simpanan_pokok']     = $request->simpanan_pokok;
                $input['simpanan_wajib']     = $request->simpanan_wajib;
                $input['simpanan_sukarela']  = $request->simpanan_sukarela;
                $input['jenis_simpanan_sukarela']  = $request->jenis_simpanan_sukarela;

                $data = $request->all();
                
                if ($request->jenis_kelamin == 'L') {
                    $data['jenis_kelamin'] = 'Laki-laki';
                    $data['icon_jk_laki_laki'] = $this->iconCheck['check'];
                    $data['icon_jk_perempuan'] = $this->iconCheck['no_check'];
                } elseif ($request->jenis_kelamin == 'P') {
                    $data['jenis_kelamin'] = 'Perempuan';
                    $data['icon_jk_laki_laki'] = $this->iconCheck['no_check'];
                    $data['icon_jk_perempuan'] = $this->iconCheck['check'];
                } else {
                    $data['jenis_kelamin'] = '-';
                    $data['icon_jk_laki_laki'] = $this->iconCheck['no_check'];
                    $data['icon_jk_perempuan'] = $this->iconCheck['no_check'];
                }

                if ($request->status_perkawinan == 1) {
                    $data['status_perkawinan'] = 'Belum Kawin';
                    $data['icon_belum_kawin'] = $this->iconCheck['check'];
                    $data['icon_kawin'] = $this->iconCheck['no_check'];
                    $data['icon_cerai'] = $this->iconCheck['no_check'];
                } elseif ($request->status_perkawinan == 2) {
                    $data['status_perkawinan'] = 'Kawin';
                    $data['icon_belum_kawin'] = $this->iconCheck['no_check'];
                    $data['icon_kawin'] = $this->iconCheck['check'];
                    $data['icon_cerai'] = $this->iconCheck['no_check'];
                } elseif ($request->status_perkawinan == 3) {
                    $data['status_perkawinan'] = 'Cerai';
                    $data['icon_belum_kawin'] = $this->iconCheck['no_check'];
                    $data['icon_kawin'] = $this->iconCheck['no_check'];
                    $data['icon_cerai'] = $this->iconCheck['check'];
                } else {
                    $data['status_perkawinan'] = '-';
                    $data['icon_belum_kawin'] = $this->iconCheck['no_check'];
                    $data['icon_kawin'] = $this->iconCheck['no_check'];
                    $data['icon_cerai'] = $this->iconCheck['no_check'];
                }
                
                $pdf = Pdf::loadView('absensi.preview', $data);
                $filePath = 'uploads/pdf/';
                $fileName = 'pendaftaran' . $request->id_agenda . '-' . $request->nip . '-' . time() . '.pdf';
                file_put_contents($filePath . $fileName, $pdf->output());

                $input['path_pdf']          = $filePath . $fileName;
            }

            if($request->tipe_tempat == 2){
                $input['bank']              = $request->bank;
                $input['rekening']          = $request->rekening;
                $input['nama_pemilik_rekening']          = $request->nama_pemilik_rekening;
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

        DB::commit();
        if ($request->tipe == 3) {
            return redirect()->back()->with('success', 'Pendaftaran berhasil disimpan');
        } else {
            return redirect()->back()->with('success', 'Presensi kehadiran berhasil disimpan');
        }
    }

    public function get($id)
    {
        $client = new Client();

        try {
            if(strlen((string)$id) < 15){
                $data = '';
                return response()->json($data);
            }
            $response = $client->post('https://simpeg.kemenpppa.go.id/api/auth/login', [
                'headers' => [
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'username' => 'administrator01-st',
                    'password' => '7lA4mFMb*99',
                    'recaptcha' => 'simpeg-terintegrasi2024',
                    'id_auth_role' => ['1', '2']
                ]
            ]);

            $response = json_decode($response->getBody(), true);
            $token = 'Bearer ' . $response['data']['access_token'];

            $profile = $client->get('https://simpeg.kemenpppa.go.id/api/profil-karir/profil?nip_baru='.$id, [
                'headers' => [
                    'Authorization' => $token
                ]
            ]);  
            $profile = json_decode($profile->getBody(), true);
            if (empty($profile['data'])) {
                return response()->json('');
            }
            if ($id_agenda = request()->query('id_agenda')) {
                $cek_data = Absensi::join('t_agenda', 't_agenda.id', '=', 't_absensi_apel.id_agenda')
                    ->where('nip', $id)
                    ->where('id_agenda', $id_agenda)
                    ->where('tipe', 3)
                    ->count();

                if ($cek_data > 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Maaf Anda sudah melakukan pendaftaran, Anda bisa melakukan unduh formulir pendaftaran'
                    ]);
                }
            }
            $result = $profile['data'][0];
            // return response()->json($result);
            $data = [
                "NIP" => $result['nip_baru'] ?? null,
                "NIP_BARU" => $result['nip_baru'] ?? null,
                "UNIT_KERJA" => $result['unor_bkn']['nama_unor'] ?? null,
                "NAMA" => $result['orang']['nama'] ?? null,
                "GELAR_DPN" => $result['orang']['gelar_depan'] ?? null,
                "GELAR_BLK" => $result['orang']['gelar_blk'] ?? null,
                "KELAMIN" => $result['orang']['jenis_kelamin']['id'] == 1 ? 'L' : ($result['orang']['jenis_kelamin']['id'] == 2 ? 'P' : null),
                "TEMPAT_LAHIR" =>  $result['orang']['tempat_lhr'] ?? null,
                "TGL_LAHIR" =>  date('d-m-Y', strtotime($result['orang']['tgl_lhr'])) ?? null,
                "ALAMAT" => $result['orang']['alamat'] ?? null,
                "HP" => $result['orang']['nomor_hp'] ?? null,
                "STATUS_PEGAWAI" => $result['kedudukan_hukum_id'] == '71' ? 'PPPK' : ($result['kedudukan_hukum_id'] == '01' ? 'PNS' : null),
                "IS_ASN" => 1,
                // "PANGKAT" => $result['golongan_akhir']['nama_pangkat'] . '/' . str_replace('/', '', $result['golongan_akhir']['nama']),
                "PANGKAT" => $result['golongan_akhir']['nama_pangkat'] ?? null,
                "JABATAN" => $result['jenis_jabatan_id'] == 1 ? $result['unor_bkn']['nama_jabatan'] : 
                            ($result['jenis_jabatan_id'] == 2 || $result['jenis_jabatan_id'] == 3 ? $result['jabatan_fungsional']['nama'] : 
                            ($result['jenis_jabatan_id'] == 4 ? $result['jabatan_fungsional_umum']['nama'] : null)),
                "EMAIL" => $result['orang']['email'] ?? null,
                "UNIT_KERJA_ES2" => $result['unor_bkn']['nama_unor'] ?? null,

                "MULAI_BEKERJA" => date('d-m-Y',strtotime($result['tmt_cpns'])) ?? null,
                "NIK" => $result['orang']['nik'] ?? null,
            ];
            // dd($result);
            return response()->json($data);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
        // die();
        // $data = [];
        // $result = DB::select("select * from v_pegawai where nip = '$id'");
        // $result = Pegawai::where('NIP',$id)->first();
        // if($result != null){
        //     $data = $result;
        // }

        // return response()->json($data);
    }

    public function preview(Request $request){
        $data = $request->all();
        if ($request->jenis_kelamin == 'L') {
            $data['jenis_kelamin'] = 'Laki-laki';
            $data['icon_jk_laki_laki'] = $this->iconCheck['check'];
            $data['icon_jk_perempuan'] = $this->iconCheck['no_check'];
        } elseif ($request->jenis_kelamin == 'P') {
            $data['jenis_kelamin'] = 'Perempuan';
            $data['icon_jk_laki_laki'] = $this->iconCheck['no_check'];
            $data['icon_jk_perempuan'] = $this->iconCheck['check'];
        } else {
            $data['jenis_kelamin'] = '-';
            $data['icon_jk_laki_laki'] = $this->iconCheck['no_check'];
            $data['icon_jk_perempuan'] = $this->iconCheck['no_check'];
        }
        
        if ($request->status_perkawinan == 1) {
            $data['status_perkawinan'] = 'Belum Kawin';
            $data['icon_belum_kawin'] = $this->iconCheck['check'];
            $data['icon_kawin'] = $this->iconCheck['no_check'];
            $data['icon_cerai'] = $this->iconCheck['no_check'];
        } elseif ($request->status_perkawinan == 2) {
            $data['status_perkawinan'] = 'Kawin';
            $data['icon_belum_kawin'] = $this->iconCheck['no_check'];
            $data['icon_kawin'] = $this->iconCheck['check'];
            $data['icon_cerai'] = $this->iconCheck['no_check'];
        } elseif ($request->status_perkawinan == 3) {
            $data['status_perkawinan'] = 'Cerai';
            $data['icon_belum_kawin'] = $this->iconCheck['no_check'];
            $data['icon_kawin'] = $this->iconCheck['no_check'];
            $data['icon_cerai'] = $this->iconCheck['check'];
        } else {
            $data['status_perkawinan'] = '-';
            $data['icon_belum_kawin'] = $this->iconCheck['no_check'];
            $data['icon_kawin'] = $this->iconCheck['no_check'];
            $data['icon_cerai'] = $this->iconCheck['no_check'];
        }
        
        $pdf = Pdf::loadView('absensi.preview', $data);

        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="preview.pdf"');
    }

    public function unduh_pdf(Request $request){
        $agenda = Absensi::join('t_agenda', 't_absensi_apel.id_agenda', '=', 't_agenda.id')
            ->where('t_absensi_apel.nip', $request->nip)
            ->where('t_agenda.id', $request->id_agenda)
            ->first();
        if (!$agenda) {
            return response()->json([
                'status' => 'error',
                'message' => 'Maaf data tidak ditemukan, silahkan coba lagi.'
            ]);
        }
        $path = base_path('../public_html/' . $agenda->path_pdf);
        
        if (File::exists($path)) {
            return response()->download($path);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Maaf File PDF tidak ditemukan.'
            ]);
        }
    }
    
    private $iconCheck = [
        'check' => 'data:image/png;base64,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', // Base64 string for male icon
        'no_check' => 'data:image/png;base64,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AAEQAAEQAAFoMAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACAAIAAgACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAACIAANRgBAAEAAQABAAEAAQABAAEAAQABAAEAAQABAAEAAQABAAEAAQABAAEAAQABAAEAAQABAAHBegDXRxy/RYN25Igp0zVgUff4qDdad66JAF40Z0edDNFh3bogCnTEmRJ+/TYN1544o0AkjLvr8AA3WnUFRoHFjRPT5KA3WnZgo0BGjX/T5SRqsO5OiQPuNPtHnU9vpsN5sT4kC7TNCsnmDUlqsN6WyPENGt6ygihbrTZUsz26jU1bQTIv1plmWZ6fRKivoosV60yXLs9X4VlYQo8V6MyrL84TxpawgGaDHOrNTdhNg7jc+ky0HmhU0WWcqZWmmcwzjsazkHE3WmQuyNBPrJb/KSoZoss7ck6f5i6zk6U66rC+fJ2VpXluv+V5WYtbRZn35ThhmcL3mG2FNP23Wl0FhmCfXa/YJa1aL6LOufCG8pTMPrhf5fxcWnaHRuiKc1jVXdjyvGhBWxWm0rsSFUUZeVP0grDKP02k9OS5N8vyLsq9MJW9AOyLSJI+9KMt5Jq07Sq915Kg0x2Tuy8J70sIwzdaRsDTH11t8f5QWmkfotn4cEcd48VXl1+LKmI9+64YvJo7x9f6+/FVxaQMN140GcYhr+a9rfxPXLhTScb0oXBCHeP9NcZu41uyh5XrRI8+w7U1xibw4zc4grahIyzMs+aNcfv1gzrEmpBFFc/IE397f2yQvN4e30Xdd2DasEGDTWwMUphQGaKfxutCuEF/qnev4sMII6Uo6rweVChcA703n1iqMYD45QO914MATlfRq3xkjsKQyxvReuu88e6dVslt674RPr8og5oPd9N9pdj9Qiq73vWHKlUYxR3NJwFlyR9WSK39/oDG1cQYwwNn8B9RyG/tgpGpT8TeA/wIOslvx79+s/mAo37jiUA+4EnSMvQ8UQxvfYD2/TnEsc5q7QYc4MK2a2UbHu/xTqqM9YUbIESqfqCY25d9ovEbV4cx0O+sCWWdbe1o5sMYNR8yZVR7QHGZtMMsUDaunNZuz8ZhB9SHNOfYHZJWKOQthBT8yaN68hUHTPewSyxqFPWkLUc3nfWzcetMKCw3sFc4KvoYFS0HVf3zoiKWBzRjnBbLAkZi1lD51sq8saW1sM8ypsQxzNGwxomTZp4bvMK0S4exwBjkesRxQxye/IDdh+QvMeOsXJJUJvmiNW08nscnqXY1pA2uD331OXvby+XeDa3ZkU7PZF4VNW0jeu1DJA+VsYmflhXtJe3LZ/GB38bJpF6nRruaqUt4xYoHtpVXNXaMp2yJZLt78O1tMe0lNxgbv3Lh+5WcQcOX6jTuDscmUzWG0bMW6WyZ4lFtb+tkpeESnvMmjgq394zm8Qq+8yMrhrV56nKZZXuT01i8+b9It73FTcPeR95B+eY2HeZL7z0PLdMxbLB+SzUCcomXe4pR0DuosPfMSZ+WzkJfpmne4rDAN7QvRN68QUtqs579L57zBXb/aUlQgSu+8QFT5ba+7xume+xnfpb4cvSdB/9xOYo+VDQn7MMDl/HeftS0pe/gv4Gr+vcewyC6uBF3MyF+tb0sLcDfoWu78xY6NiX5mhFxKj9+wBR+zwq7komEbrAy5j3SrYSOn2B/gMv73d8NWDrFHyFX8x/ZHt+WxT9BF/DMTx/JOs1vcJaz8w8gIhzkx4gom/2ZkiAJOjbmAfxUYmaOFuwHNWW42MkpxmB7rTLjYyDQ1rBBrS6LGyAK5HUlarSPJjmy9vaMsQrf1I1JmZI/6eRquF/P1RlbJC87SdH2YDeYZ2SancYrG68FUY47hBP46NgxqwHid33AKX/UYATjLWLXDz2gv710iBadY6i03nCdQG06RRfZJhWsDGsT/gsKmGIFkl1iTZm9oKWm7v0os2WH1fluJXum/JL/qYpRZ4gyTjF6sytcx/VfkHjsfYedQhliJnD/mhpd17zh4MnhtKJEmMbtIJ4auBU8e3OGC8N8iZ/+J1s7uUF//SHxiZnGNGCWsLc5MxEf6+0Ldna0n9mdwou//JkXuOSrWGJYAAAAASUVORK5CYII=', // Base64 string for female icon
    ];
}
