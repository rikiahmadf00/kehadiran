<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Voting;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class KoperasiController extends Controller
{
    public function get_voting(Request $request,$id)
    {
        $client = new Client();

        try {
            if (strlen((string)$id) < 15) {
                $data = '';
                return response()->json($data);
            }
            $response = $client->post('https://simpeg.kemenpppa.go.id/api/auth/login', [
                'headers' => [
                    'Content-Type' => 'application/json'
                ],
                'json' => [
                    'username' => 'riki.ahmad',
                    'password' => 'Kiww#95!!',
                    'recaptcha' => 'simpeg-terintegrasi2024',
                    'id_auth_role' => ['1', '2']
                ]
            ]);

            $response = json_decode($response->getBody(), true);
            $token = 'Bearer ' . $response['data']['access_token'];

            $profile = $client->get('https://simpeg.kemenpppa.go.id/api/profil-karir/profil?nip_baru=' . $id, [
                'headers' => [
                    'Authorization' => $token
                ]
            ]);
            $profile = json_decode($profile->getBody(), true);
            if (empty($profile['data'])) {
                return response()->json('');
            }

            //cek apakah sudah melakukan pendaftaran koperasi
            $cek_data = Absensi::join('t_agenda', 't_agenda.id', '=', 't_absensi_apel.id_agenda')
                ->where('nip', $id)
                ->where('id_agenda', 1250) //id agenda
                ->where('tipe', 3)
                ->count();
            if ($cek_data == 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Maaf Anda belum melakukan pendaftaran koperasi.'
                ]);
            }

            //cek apakah sudah melakukan voting
            $voting_kandidat = Voting::where('nip',$id)->where('tipe', $request->input('tipe'))->count();
            if ($voting_kandidat > 0) {
                $message = $request->input('tipe') == 1 ? 'kandidat pengurus dan pengawas koperasi.' : 'pengurus dan pengawas koperasi.';
                return response()->json([
                    'status' => 'error',
                    'message' => 'Maaf Anda sudah melakukan vote ' . $message
                ]);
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
                "JABATAN" => $result['jenis_jabatan_id'] == 1 ? $result['unor_bkn']['nama_jabatan'] : ($result['jenis_jabatan_id'] == 2 || $result['jenis_jabatan_id'] == 3 ? $result['jabatan_fungsional']['nama'] : ($result['jenis_jabatan_id'] == 4 ? $result['jabatan_fungsional_umum']['nama'] : null)),
                "EMAIL" => $result['orang']['email'] ?? null,
                "UNIT_KERJA_ES2" => $result['unor_bkn']['nama_unor'] ?? null,

                "MULAI_BEKERJA" => date('d-m-Y', strtotime($result['tmt_cpns'])) ?? null,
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
    }

    public function get_kandidat(Request $request)
    {
        try {
            $query = Absensi::select('nama', 'nip')
                ->where('id_agenda', 1250);
            
            if ($request->filled('search')) {
                $query->where('nama', 'like', '%' . $request->search . '%');
            }

            if ($request->filled('exclude')) {
                $exclude = is_array($request->exclude) ? $request->exclude : [$request->exclude];
                $query->whereNotIn('nip', $exclude);
            }

            $data = $query->get(); 
            
            return response()->json([
                'data' => $data 
            ]);
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function pemilihan_kandidat(){
        $status = 2;
        
        if ($status == 2) {
            return redirect('/')->with('error', 'Maaf pemilihan kandidat kepengurusan koperasi sudah ditutup.');
        }
        return view('koperasi.pemilihan-kandidat');
    }
    
    public function store_kandidat(Request $request){
        $validated = $request->validate([
            'nip'           => ['required', 'string'],
            'nama'          => ['required', 'string'],
            'jabatan'       => ['nullable'],
            'unit_kerja'    => ['required', 'string'],
            "ketua"         => ['required', 'string'],
            "sekretaris"    => ['required', 'string'],
            "bendahara"     => ['required', 'string'],
            "koordinator"   => ['required', 'string'],
            "anggota_i"     => ['required', 'string'],
            "anggota_ii"    => ['required', 'string'],
        ]);

        $validated['tipe'] = 1;

        $result = Voting::create($validated);

        if ($result) {
            return redirect()->back()->with('success', 'Voting kandidat kepengurusan koperasi berhasil disimpan.');
        } else {
            return redirect()->back()->with('success', 'Voting kandidat kepengurusan koperasi gagal disimpan.');
        }
    }

    public function pemilihan_kepengurusan(){
        $status = 1;
        if ($status == 1) {
            return redirect('/')->with('error', 'Maaf voting kepengurusan koperasi sudah ditutup.');
        }

        $data['datas'] = $this->dataCalon();
        // $types = [
        //     'ketua' => 'Calon Ketua Pengurus Koperasi',
        //     'sekretaris' => 'Calon Sekretaris Pengurus Koperasi',
        //     'bendahara' => 'Calon Bendahara Pengurus Koperasi',
        //     'koordinator' => 'Calon Koordinator Pengawas Koperasi',
        //     'anggota_i' => 'Calon Anggota I Pengawas Koperasi',
        //     'anggota_ii' => 'Calon Anggota II Pengawas Koperasi',
        // ];

        // $fotoList = [
        //     198805312014022004 => 'https://randomuser.me/api/portraits/men/32.jpg',
        //     110310000007031987 => 'https://randomuser.me/api/portraits/women/44.jpg',
        //     199111102024211002 => 'https://randomuser.me/api/portraits/men/76.jpg',
        // ];

        // $result = [];
        // foreach ($types as $tipe => $title) {
        //     $kandidats = $this->query_voting($tipe)->map(function ($item) use ($tipe, $fotoList) {
        //         return [
        //             'tipe' => $tipe,
        //             'jumlah' => $item->jumlah,
        //             'nama' => $item->nama,
        //             'nip' => $item->$tipe,
        //             'jabatan' => $item->jabatan,
        //             'unit_kerja' => $item->unit_kerja,
        //             'foto' => 'https://randomuser.me/api/portraits/lego/1.jpg', // fallback foto
        //         ];
        //     })->toArray();

        //     $result[] = [
        //         'title' => $title,
        //         'kandidats' => $kandidats
        //     ];
        // }

        // return $result;
        // $data['datas'] = $result;

        return view('koperasi.pemilihan-kepengurusan',$data);
    }
    
    function dataCalon(){
        return [
            [
                "title" => "Calon Ketua Pengurus Koperasi",
                "kandidats" => [
                    [
                        "tipe" => "ketua",
                        "jumlah" => 12,
                        "nama" => "FAKIH USMAN",
                        "nip" => "196910181989121001",
                        "jabatan" => "INSPEKTUR",
                        "unit_kerja" => "INSPEKTORAT",
                        "foto" => "196910181989121001.jpg"
                    ],
                    [
                        "tipe" => "ketua",
                        "jumlah" => 9,
                        "nama" => "NUR HANDAYANI",
                        "nip" => "197806142006042031",
                        "jabatan" => "SEKRETRAIS DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "unit_kerja" => "SEKRETARIAT DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "foto" => "197806142006042031.jpg"
                    ],
                    [
                        "tipe" => "ketua",
                        "jumlah" => 21,
                        "nama" => "DIAN RAHMAWATI",
                        "nip" => "197811062006042022",
                        "jabatan" => "KEPALA BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "unit_kerja" => "BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "foto" => "197811062006042022.jpg"
                    ],
                ]
            ],
            [
                "title" => "Calon Sekretaris Pengurus Koperasi",
                "kandidats" => [
                    [
                        "tipe" => "sekretaris",
                        "jumlah" => 17,
                        "nama" => "NUR HANDAYANI",
                        "nip" => "197806142006042031",
                        "jabatan" => "SEKRETARIS DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "unit_kerja" => "SEKRETARIAT DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "foto" => "197806142006042031.jpg"
                    ],
                    [
                        "tipe" => "sekretaris",
                        "jumlah" => 19,
                        "nama" => "DIAN RAHMAWATI",
                        "nip" => "197811062006042022",
                        "jabatan" => "KEPALA BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "unit_kerja" => "BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "foto" => "197811062006042022.jpg"
                    ],
                    [
                        "tipe" => "sekretaris",
                        "jumlah" => 10,
                        "nama" => "TRI HADIYANTO WIBOWO",
                        "nip" => "198611102011011012",
                        "jabatan" => "ANALIS SUMBER DAYA MANUSIA APARATUR AHLI MUDA",
                        "unit_kerja" => "BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "foto" => "198611102011011012.jpg"
                    ]
                ]
            ],
            [
                "title" => "Calon Bendahara Pengurus Koperasi",
                "kandidats" => [
                    [
                        "tipe" => "bendahara",
                        "jumlah" => 8,
                        "nama" => "NURUL KHAKHIMAH",
                        "nip" => "197210041995032001",
                        "jabatan" => "KEPALA BIRO HUBUNGAN MASYARAKAT DAN UMUM",
                        "unit_kerja" => "BIRO HUBUNGAN MASYARAKAT DAN UMUM",
                        "foto" => "197210041995032001.jpg"
                    ],
                    [
                        "tipe" => "bendahara",
                        "jumlah" => 16,
                        "nama" => "SRI MURNI",
                        "nip" => "197903151998032001",
                        "jabatan" => "ANALIS PENGELOLAAN KEUANGAN APBN AHLI MADYA",
                        "unit_kerja" => "SEKRETARIAT DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "foto" => "197903151998032001.jpg"
                    ],
                    [
                        "tipe" => "bendahara",
                        "jumlah" => 16,
                        "nama" => "PRASETYATININGSIH",
                        "nip" => "197502191997032002",
                        "jabatan" => "ANALIS SUMBER DAYA MANUSIA APARATUR AHLI MUDA",
                        "unit_kerja" => "BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "foto" => "197502191997032002.jpg"
                    ]
                ]
            ],
            [
                "title" => "Calon Koordinator Pengawas Koperasi",
                "kandidats" => [
                    [
                        "tipe" => "koordinator",
                        "jumlah" => 10,
                        "nama" => "TITI EKO RAHAYU",
                        "nip" => "196903041995032001",
                        "jabatan" => "SEKRETARIS KEMENTERIAN",
                        "unit_kerja" => "SEKRETARIS KEMENTERIAN",
                        "foto" => "196903041995032001.jpg"
                    ],
                    [
                        "tipe" => "koordinator",
                        "jumlah" => 13,
                        "nama" => "RINI HANDAYANI",
                        "nip" => "196906081996032001",
                        "jabatan" => "STAF AHLI BIDANG PARTISIPASI DAN LINGKUNGAN STRATEGIS",
                        "unit_kerja" => "STAF AHLI BIDANG PARTISIPASI DAN LINGKUNGAN STRATEGIS",
                        "foto" => "196906081996032001.jpg"
                    ],
                    [
                        "tipe" => "koordinator",
                        "jumlah" => 47,
                        "nama" => "FAKIH USMAN",
                        "nip" => "196910181989121001",
                        "jabatan" => "INSPEKTUR",
                        "unit_kerja" => "INSPEKTORAT",
                        "foto" => "196910181989121001.jpg"
                    ]
                ]
            ],
            [
                "title" => "Calon Anggota I Pengawas Koperasi",
                "kandidats" => [
                    [
                        "tipe" => "anggota_i",
                        "jumlah" => 6,
                        "nama" => "EKO NOVI ARIYANTI RAHAYU DAMAYANTI",
                        "nip" => "196711051993122002",
                        "jabatan" => "ASISTEN DEPUTI KOORDINASI PELAKSANANAAN KEBIJAKAN PEMENUHAN HAK ANAK WILAYAH II",
                        "unit_kerja" => "ASISTEN DEPUTI KOORDINASI PELAKSANANAAN KEBIJAKAN PEMENUHAN HAK ANAK WILAYAH II",
                        "foto" => "196711051993122002.jpg"
                    ],
                    [
                        "tipe" => "anggota_i",
                        "jumlah" => 6,
                        "nama" => "FAKIH USMAN",
                        "nip" => "196910181989121001",
                        "jabatan" => "INSPEKTUR",
                        "unit_kerja" => "INSPEKTORAT",
                        "foto" => "196910181989121001.jpg"
                    ],
                    [
                        "tipe" => "anggota_i",
                        "jumlah" => 6,
                        "nama" => "INDAH LUKITASARI",
                        "nip" => "198804122010122003",
                        "jabatan" => "STATISTISI AHLI MUDA",
                        "unit_kerja" => "BIRO  DATA  DAN INFORMASI",
                        "foto" => "198804122010122003.jpg"
                    ]
                ]
            ],
            [
                "title" => "Calon Anggota II Pengawas Koperasi",
                "kandidats" => [
                    [
                        "tipe" => "anggota_ii",
                        "jumlah" => 7,
                        "nama" => "NUR HANDAYANI",
                        "nip" => "197806142006042031",
                        "jabatan" => "SEKRETARIS DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "unit_kerja" => "SEKRETARIAT DEPUTI BIDANG PERLINDUNGAN HAK PEREMPUAN",
                        "foto" => "197806142006042031.jpg"
                    ],
                    [
                        "tipe" => "anggota_ii",
                        "jumlah" => 8,
                        "nama" => "SANDI TRI LEKSONO",
                        "nip" => "197609292006041001",
                        "jabatan" => "AUDITOR AHLI MADYA",
                        "unit_kerja" => "INSPEKTORAT",
                        "foto" => "197609292006041001.jpg"
                    ],
                    [
                        "tipe" => "anggota_ii",
                        "jumlah" => 7,
                        "nama" => "NOVALIA FAJRI",
                        "nip" => "198611272010012017",
                        "jabatan" => "ANALIS SUMBER DAYA MANUSIA APARATUR AHLI MUDA",
                        "unit_kerja" => "BIRO SUMBER DAYA  MANUSIA DAN ORGANISASI",
                        "foto" => "198611272010012017.jpg"
                    ]
                ]
            ]
        ];
    }
    
    function query_voting($tipe)
    {
        $query = Voting::select(
            't_voting.' . $tipe,
            DB::raw('count(*) as jumlah'),
            't_absensi_apel.nama',
            't_absensi_apel.jabatan',
            't_absensi_apel.unit_kerja',
            DB::raw("'" . $tipe . "' as tipe")
        )
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) use ($tipe) {
                $join->on('t_voting.' . $tipe, '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.' . $tipe, 't_absensi_apel.nama', 't_absensi_apel.jabatan', 't_absensi_apel.unit_kerja','t_absensi_apel.id')
            ->orderBy('jumlah', 'desc')
            ->orderBy('t_absensi_apel.id', 'asc')
            ->limit(3)
            ->get();

        return $query;
    }

    public function store_pengurus(Request $request)
    {
        $validated = $request->validate([
            'nip'           => ['required', 'string'],
            'nama'          => ['required', 'string'],
            'jabatan'       => ['nullable'],
            'unit_kerja'    => ['required', 'string'],
            "ketua"         => ['required', 'string'],
            "sekretaris"    => ['required', 'string'],
            "bendahara"     => ['required', 'string'],
            "koordinator"   => ['required', 'string'],
            "anggota_i"     => ['required', 'string'],
            "anggota_ii"    => ['required', 'string'],
        ]);

        $validated['tipe'] = 2;

        $result = Voting::create($validated);

        if ($result) {
            return redirect()->back()->with('success', 'Voting kandidat kepengurusan koperasi berhasil disimpan.');
        } else {
            return redirect()->back()->with('success', 'Voting kandidat kepengurusan koperasi gagal disimpan.');
        }
    }

    public function dashboard(){
        if(!in_array(Auth::user()->id, array(5,38))){
            return redirect('home');
        }
        $result['jumlahKetua'] = Voting::select('t_voting.ketua', DB::raw('count(*) as jumlah'), 't_absensi_apel.nama')
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) {
                $join->on('t_voting.ketua', '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.ketua', 't_absensi_apel.nama')
            ->orderBy('jumlah', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama,
                    'y' => $item->jumlah,
                ];
            })
            ->toJson();
            
        $result['jumlahSekretaris'] = Voting::select('t_voting.sekretaris', DB::raw('count(*) as jumlah'), 't_absensi_apel.nama')
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) {
                $join->on('t_voting.sekretaris', '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.sekretaris', 't_absensi_apel.nama')
            ->orderBy('jumlah', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama,
                    'y' => $item->jumlah,
                ];
            })
            ->toJson();

        $result['jumlahBendahara'] = Voting::select('t_voting.bendahara', DB::raw('count(*) as jumlah'), 't_absensi_apel.nama')
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) {
                $join->on('t_voting.bendahara', '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.bendahara', 't_absensi_apel.nama')
            ->orderBy('jumlah', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama,
                    'y' => $item->jumlah,
                ];
            })
            ->toJson();
        
        $result['jumlahVoting'] = Voting::where('tipe', 1)->count();
        // dd($result);
        return view('koperasi.dashboard-kandidat', $result);
    }
    
    public function dashboard_pengawas()
    {
        $result['jumlahKoordinator'] = Voting::select('t_voting.koordinator', DB::raw('count(*) as jumlah'), 't_absensi_apel.nama')
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) {
                $join->on('t_voting.koordinator', '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.koordinator', 't_absensi_apel.nama')
            ->orderBy('jumlah', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama,
                    'y' => $item->jumlah,
                ];
            })
            ->toJson();

        $result['jumlahAnggotaI'] = Voting::select('t_voting.anggota_i', DB::raw('count(*) as jumlah'), 't_absensi_apel.nama')
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) {
                $join->on('t_voting.anggota_i', '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.anggota_i', 't_absensi_apel.nama')
            ->orderBy('jumlah', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama,
                    'y' => $item->jumlah,
                ];
            })
            ->toJson();

        $result['jumlahAnggotaIi'] = Voting::select('t_voting.anggota_ii', DB::raw('count(*) as jumlah'), 't_absensi_apel.nama')
            ->where('t_voting.tipe', 1)
            ->join('t_absensi_apel', function ($join) {
                $join->on('t_voting.anggota_ii', '=', 't_absensi_apel.nip')
                    ->where('t_absensi_apel.id_agenda', '=', 1250);
            })
            ->groupBy('t_voting.anggota_ii', 't_absensi_apel.nama')
            ->orderBy('jumlah', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->nama,
                    'y' => $item->jumlah,
                ];
            })
            ->toJson();
            
        $result['jumlahVoting'] = Voting::where('tipe', 1)->count();
        // dd($result);
        return view('koperasi.dashboard-pengawas', $result);
    }
    
    public function dashboard_utama(){
        $result['pendaftaran'] = Absensi::where('id_agenda', 1250)->count();
        $result['voting_kandidat'] = Voting::where('tipe', 1)->count();

        return view('koperasi.dashboard', $result);
    }
    
    public function dashboard_pemilihan(){
        $datas = $this->dataCalon();
        $tipeTotals = [];

        foreach ($datas as $section) {
            foreach ($section['kandidats'] as $kandidat) {
                $tipe = $kandidat['tipe'];
                $nip = $kandidat['nip'];

                if (!isset($tipeTotals[$tipe][$nip])) {
                    $tipeTotals[$tipe][$nip] = [
                        'name' => $kandidat['nama'],
                        'y' => 0,
                    ];
                }

                $cariJumlah = Voting::where($kandidat['tipe'], $nip)
                    ->where('tipe', 2)
                    ->count();
                
                $tipeTotals[$tipe][$nip]['y'] += $cariJumlah;
            }
        }

        $output = [];

        foreach ($tipeTotals as $tipe => $kandidatList) {
            $key = 'jumlah' . ucfirst($tipe);
            $output[$key] = json_encode(array_values($kandidatList));
        }
        $output['jumlahPemilih'] = Voting::where('tipe', 2)->count();
        // dd($output);
        return view('koperasi.dashboard-pemilihan', $output);
    }
}
