<?php

namespace App\Exports;

use App\Models\Guru;
use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\{
    FromArray, WithHeadings, WithTitle, WithEvents, WithStyles
};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class AbsensiGuruExport implements FromArray, WithHeadings, WithTitle, WithEvents, WithStyles
{
    protected $kelasId;
    protected $kelasNama;
    protected $tanggalDari;
    protected $tanggalSampai;
    protected $namaGuru;

    public function __construct($kelasId, $kelasNama, $tanggalDari = null, $tanggalSampai = null, $namaGuru = null)
    {
        $this->kelasId = $kelasId;
        $this->kelasNama = $kelasNama;
        $this->tanggalDari = $tanggalDari;
        $this->tanggalSampai = $tanggalSampai;
        $this->namaGuru = $namaGuru;
    }

    public function headings(): array
    {
        $bulan = $this->tanggalDari ? Carbon::parse($this->tanggalDari)->translatedFormat('F') : '';

        return [
            ['LAPORAN KETIDAKHADIRAN GURU DI KELAS KOMPETENSI KEAHLIAN REKAYASA PERANGKAT LUNAK'],
            ['SMK NEGERI 1 SUBANG'],
            ['TAHUN PELAJARAN 2024/2025'],
            ['Bulan', '', '', '', '', '', '', '', '', '', '', $bulan],
            [],
            [
                'No', 'Nama Guru', 'Jml minggu', 'Jml Pertemuan per minggu',
                'Sakit', 'Ijin', 'Ket', 'Alfa',
                'Jml ketidak hadiran', '% ketidak hadiran', '% kehadiran'
            ]
        ];
    }

    public function array(): array
    {
        $data = [];
        $guruQuery = Guru::query();

        if ($this->namaGuru) {
            $guruQuery->where('nama', 'like', '%' . $this->namaGuru . '%');
        }

        $gurus = $guruQuery->orderBy('nama')->get();
        $no = 1;
        $totalKetidakhadiran = 0;
        $totalKehadiran = 0;

        foreach ($gurus as $guru) {
            $absensiQuery = Absensi::where('guru_id', $guru->id)
                ->where('kelas_id', $this->kelasId);

            if ($this->tanggalDari) {
                $absensiQuery->whereDate('tanggal', '>=', $this->tanggalDari);
            }

            if ($this->tanggalSampai) {
                $absensiQuery->whereDate('tanggal', '<=', $this->tanggalSampai);
            }

            $absensiData = $absensiQuery->get();

            $jumlahMinggu = $absensiData->pluck('minggu_ke')->unique()->count();
            $jumlahPertemuanPerMinggu = $absensiData->pluck('pertemuan_ke')->unique()->count();

            $sakit = $absensiData->where('keterangan', 'sakit')->count();
            $izin  = $absensiData->where('keterangan', 'izin')->count();
            $alfa  = $absensiData->where('keterangan', 'alfa')->count();

            $total = $sakit + $izin + $alfa;
            $jumlahPertemuan = $absensiData->count();

            $persenKetidakhadiran = $jumlahPertemuan > 0
                ? round(($total / $jumlahPertemuan) * 100, 2)
                : 0;

            $persenKehadiran = 100 - $persenKetidakhadiran;

            $data[] = [
                $no++,
                $guru->nama,
                $jumlahMinggu,
                $jumlahPertemuanPerMinggu,
                $sakit,
                $izin,
                '', // Kolom Ket bisa disesuaikan
                $alfa,
                $total,
                number_format($persenKetidakhadiran, 2),
                number_format($persenKehadiran, 2),
            ];

            $totalKetidakhadiran += $persenKetidakhadiran;
            $totalKehadiran += $persenKehadiran;
        }

        $jumlahGuru = count($gurus);
        $rataKetidakhadiran = $jumlahGuru ? number_format($totalKetidakhadiran / $jumlahGuru, 2) : '0.00';
        $rataKehadiran = $jumlahGuru ? number_format($totalKehadiran / $jumlahGuru, 2) : '100.00';

        // Tambahkan baris rata-rata
        $data[] = [
            'Persentase rata-rata', '', '', '', '', '', '', '',
            '', $rataKetidakhadiran, $rataKehadiran
        ];

        // Tambahkan baris kosong untuk tanda tangan
        for ($i = 0; $i < 5; $i++) {
            $data[] = array_fill(0, 11, '');
        }

        // Baris tanda tangan
        $data[] = ['Mengetahui,', '', '', '', '', '', '', '', '', 'Subang, 30 Mei 2025'];
        $data[] = ['Wakasek Kurikulum', '', '', '', '', '', '', '', '', 'Kepala Program Keahlian RPL'];
        $data[] = array_fill(0, 11, '');
        $data[] = ['Retti Sulistiawati, S.Si.', '', '', '', '', '', '', '', '', 'Rizal Suyaman, S.Kom'];
        $data[] = ['NIP. 19720812 200501 2 010', '', '', '', '', '', '', '', '', 'NIP. 19860126 202221 1 007'];

        return $data;
    }

    public function title(): string
    {
        return 'Rekap Absensi';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $highestRow = $sheet->getHighestRow();

                // Set alignment dan border pada seluruh tabel
                $sheet->getStyle("A6:K$highestRow")->applyFromArray([
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center'
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);

                // Judul dan subjudul
                $sheet->mergeCells('A1:K1');
                $sheet->mergeCells('A2:K2');
                $sheet->mergeCells('A3:K3');

                $sheet->getStyle('A1:A3')->applyFromArray([
                    'alignment' => ['horizontal' => 'center'],
                    'font' => ['bold' => true],
                ]);

                // Baris Bulan
                $sheet->mergeCells('A4:B4');
                $sheet->getStyle('A4')->getAlignment()->setHorizontal('left');

                // Kolom rata-rata
                $sheet->getStyle("J6:J$highestRow")->getNumberFormat()->setFormatCode('0.00');
                $sheet->getStyle("K6:K$highestRow")->getNumberFormat()->setFormatCode('0.00');

                // Atur lebar kolom agar mirip
                $widths = [
                    'A' => 5,
                    'B' => 30,
                    'C' => 10,
                    'D' => 22,
                    'E' => 8,
                    'F' => 8,
                    'G' => 8,
                    'H' => 8,
                    'I' => 18,
                    'J' => 16,
                    'K' => 16,
                ];
                foreach ($widths as $col => $width) {
                    $sheet->getColumnDimension($col)->setWidth($width);
                }
            }
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            2 => ['alignment' => ['horizontal' => 'center'], 'font' => ['bold' => true]],
            3 => ['alignment' => ['horizontal' => 'center'], 'font' => ['bold' => true]],
        ];
    }
}
