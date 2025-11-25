<?php

namespace App\Exports;

use App\Models\Agenda;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

use function Laravel\Prompts\error;

class PendaftaranExport implements FromCollection, WithHeadings, WithMapping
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
            ->where('t_agenda.id', $this->id) // Filter by the $id
            ->get();
        
        if (!$agenda) {
            return back()->with('error', 'Data pendaftaran tidak ditemukan.');
        }
        return $agenda;
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Tempat, Tanggal Lahir',
            'Jenis Kelamin',
            'NIK',
            'Mulai Bekerja',
            'Departemen/Divisi/Group (terakhir)',
            'Simpanan Pokok',
            'Simpanan Wajib',
            'Simpanan Sukarela',
            // Tambahkan kolom lain yang ingin Anda ekspor
        ];
    }

    public function map($row): array
    {
        return [
            $row->nama,
            $row->tempat_lahir . ', ' . \Carbon\Carbon::parse($row->tanggal_lahir)->translatedFormat('d F Y'),
            $row->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            '`'.$row->nik,
            \Carbon\Carbon::parse($row->mulai_bekerja)->format('d-m-Y'),
            $row->unit_kerja,
            $row->simpanan_pokok,
            $row->simpanan_wajib,
            $row->simpanan_sukarela,
            // Tambahkan kolom lain yang ingin Anda ekspor
        ];
    }
}
