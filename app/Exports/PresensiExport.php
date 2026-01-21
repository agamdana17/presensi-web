<?php

namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Request;

class PresensiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Presensi::with('karyawan');

        // Apply filters
        if ($this->request->tanggal) {
            $query->whereDate('tanggal', $this->request->tanggal);
        }

        if ($this->request->kode_karyawan) {
            $query->where('kode_karyawan', $this->request->kode_karyawan);
        }

        if ($this->request->status) {
            $query->where('status', $this->request->status);
        }

        if ($this->request->bulan) {
            $query->whereYear('tanggal', \Carbon\Carbon::parse($this->request->bulan)->year)
                  ->whereMonth('tanggal', \Carbon\Carbon::parse($this->request->bulan)->month);
        }

        return $query->orderBy('tanggal', 'desc')->orderBy('jam_masuk', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Karyawan',
            'Nama',
            'Jabatan',
            'Tanggal',
            'Hari',
            'Jam Masuk',
            'Jam Keluar',
            'Total Jam',
            'Status',
            'Confidence',
            'Keterangan',
        ];
    }

    public function map($presensi): array
    {
        static $no = 0;
        $no++;

        // Hitung total jam kerja
        $totalJam = '-';
        if ($presensi->jam_masuk && $presensi->jam_keluar) {
            $masuk = \Carbon\Carbon::parse($presensi->jam_masuk);
            $keluar = \Carbon\Carbon::parse($presensi->jam_keluar);
            $diff = $masuk->diff($keluar);
            $totalJam = $diff->format('%H jam %I menit');
        }

        return [
            $no,
            $presensi->kode_karyawan,
            $presensi->karyawan->nama ?? '-',
            $presensi->karyawan->jabatan ?? '-',
            \Carbon\Carbon::parse($presensi->tanggal)->format('d/m/Y'),
            \Carbon\Carbon::parse($presensi->tanggal)->isoFormat('dddd'),
            $presensi->jam_masuk ? \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i:s') : '-',
            $presensi->jam_keluar ? \Carbon\Carbon::parse($presensi->jam_keluar)->format('H:i:s') : '-',
            $totalJam,
            ucfirst($presensi->status),
            $presensi->confidence ?? '-',
            $presensi->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true],
            ],
        ];
    }
}