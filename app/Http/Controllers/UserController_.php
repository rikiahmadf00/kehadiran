<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pegawai;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['result'] = User::all();
        return view('user.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username'  => ['required', 'string', 'string', 'max:255', 'unique:users'],
            'jabatan'   => ['required'],
            'unit_kerja'   => ['required'],
            'level'     => ['required'],
            'status'    => ['required'],
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'username'  => $request->username,
            'jabatan'   => $request->jabatan,
            'unit_kerja'   => $request->unit_kerja,
            'level'     => $request->level,
            'status'    => $request->status,
            'password'  => Hash::make('Demo123!!'),
        ]);

        return redirect('user')->with('success','Data Berhasil Disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        dd($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['result'] = User::find($id);
        return view('user.form',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$id],
            'username'  => ['required', 'string', 'max:255', 'unique:users,username,'.$id],
            'jabatan'   => ['required'],
            'unit_kerja'   => ['required'],
            'level'     => ['required'],
            'status'    => ['required'],
        ]);

        if(isset($request->password)){
            $request->validate([
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }

        $data           = User::find($id);
        $data->username     = $request->username;
        $data->name     = $request->name;
        $data->email    = $request->email;
        $data->level    = $request->level;
        $data->status   = $request->status;
        $data->jabatan      = $request->jabatan;
        $data->unit_kerja   = $request->unit_kerja;
        if(isset($request->password)){
            $data->password = Hash::make($request->password);
        }
        $data->save();

        return redirect('user')->with('success','Data Berhasil Diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::find($id)->delete();
        return redirect('user')->with('success','Data Berhasil Dihapus.');

    }

    public function get_data($nama) {
        
        $nama = $this->pisahkanGelar($nama);
        
        $data       = Pegawai::where('NAMA','like',"%{$nama}%")->where('IS_ASN', 1)->first();
        if($data){
            return response()->json($data);
        }
        return response()->json('error');
    }

    public function option(){
        $data = Pegawai::where('IS_ASN',1)->get();
        $html = array('<option value="">Cari dan Pilih Pegawai</option>');
        foreach($data as $val){
            $html[] = '<option value="'.$val->NAMA.'">'.$val->NAMA.' - '.$val->NIP.'</option>';
        }
        return response()->json($html, 200);
    }
    
    public function autocomplete(Request $request){
        $data =  [
            'name' => $request->term
        ];
        $response   = \Http::withOptions(['verify' => false])->post("https://api-ldap.kemenpppa.go.id/api/user-ldap",$data);
        
        $res        = $response->json();
        
        foreach ($res['data'][0] as $query)
    	{
    	    $results[] = [ 'username' => $query['samaccountname'][0], 'value' => $query['cn'][0]];
    	}
    // 	dd($results);
        return response()->json($results);
    }
    
    function pisahkanGelar($nama) {
        // Jika ada gelar depan, hapus gelar depan dari nama depan
        $gelarDepan = array('Dr.', 'Prof.', 'Ir.', 'Drs.', 'Dra.', 'dr.', 'drg.', 'H.', 'SKM');

        // Hapus kata "Dr." dan "Ir." sebelum titik
        $namaLengkap = str_replace($gelarDepan, '', $nama);

        // Hapus semua kata setelah koma
        $namaLengkap = explode(',', $namaLengkap)[0];

        // Hapus koma
        $namaLengkap = str_replace(',', '', $namaLengkap);
        $namaLengkap = trim($namaLengkap);
        // dd($namaLengkap);
        return $namaLengkap;
    }
    

}
