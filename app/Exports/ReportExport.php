<?php

namespace App\Exports;

use App\Models\Agenda;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

use Maatwebsite\Excel\Concerns\FromCollection;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $id;

    public function __construct($id)
    {
        $this->id = $id;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $agenda = Agenda::leftJoin('t_absensi_apel', 't_absensi_apel.id_agenda', '=', 't_agenda.id')
            ->select('t_agenda.*', 't_absensi_apel.*', 't_absensi_apel.nik as nik_pegawai')
            ->where('t_agenda.id', $this->id) // Filter by the $id
            ->get();
        
        if (!$agenda) {
            return back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }
        return $agenda;
    }

    public function headings(): array
    {
        // Ambil agenda untuk cek nilai nik dan tipe_tempat
        $agenda = Agenda::find($this->id);
        $headings = [
            'NAMA',
            'NIP',
            'TANGGAL PRESENSI',
            'JENIS KELAMIN',
            'INSTANSI ASAL',
            'JABATAN',
            'TINGKAT JABATAN',
            'UNIT KERJA',
            'EMAIL',
            'NO HP',
        ];

        if ($agenda && $agenda->nik == 2) {
            array_splice($headings, 1, 0, 'NIK'); // Sisipkan NIK setelah NAMA
        }

        if ($agenda && $agenda->tipe_tempat == 2) {
            $headings[] = 'NOMOR REKENING';
            $headings[] = 'BANK';
            $headings[] = 'NAMA PEMILIK REKENING';
        }

        return $headings;
    }

    public function map($row): array
    {
        // Ambil agenda untuk cek nilai nik dan tipe_tempat
        $agenda = Agenda::find($this->id);

        $data = [
            $row->nama,
        ];

        if ($agenda && $agenda->nik == 2) {
            $data[] = $row->nik_pegawai ? '`' . $row->nik_pegawai . '`' : '';
        }

        $data = array_merge($data, [
            $row->nip ? '`'.$row->nip : '',
            date('d-m-Y H:i:s', strtotime($row->tgl)),
            $row->jenis_kelamin,
            $row->instansi_asal,
            $row->jabatan,
            $row->tingkat_jabatan,
            $row->unit_kerja,
            $row->email,
            $row->hp,
        ]);

        if ($agenda && $agenda->tipe_tempat == 2) {
            $data[] = $row->rekening ? '`' . $row->rekening : '';
            $data[] = $row->bank ?? '';
            $data[] = $row->nama_pemilik_rekening ?? '';
        }

        return $data;
    }
}
