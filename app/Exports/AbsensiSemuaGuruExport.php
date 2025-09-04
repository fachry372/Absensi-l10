<?php

namespace App\Exports;

use App\Models\{Guru, Absensi, JumlahPertemuan, Jurusan};
use Maatwebsite\Excel\Concerns\{FromArray, WithEvents, WithStyles, WithCustomStartCell, WithTitle};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use Carbon\Carbon;

class AbsensiSemuaGuruExport implements FromArray, WithEvents, WithStyles, WithCustomStartCell, WithTitle
{
    protected $tanggalDari, $tanggalSampai, $namaGuru, $jurusanId, $bulan, $jumlahGuru = 0, $jurusanNama;

    public function __construct($tanggalDari = null, $tanggalSampai = null, $namaGuru = null, $jurusanId = null, $bulan = null)
    {
        $this->tanggalDari = $tanggalDari;
        $this->tanggalSampai = $tanggalSampai;
        $this->namaGuru = $namaGuru;
        $this->jurusanId = $jurusanId;
        $this->bulan = $bulan;
        $this->jurusanNama = Jurusan::find($jurusanId)?->nama ?? 'Semua Jurusan';
    }

    public function startCell(): string { return 'A1'; }
    public function title(): string { return 'Rekap Absensi'; }

    public function array(): array
    {
        $bulanFormatted = $this->bulan
            ? Carbon::createFromFormat('Y-m', $this->bulan)->locale('id')->translatedFormat('F Y')
            : now()->locale('id')->translatedFormat('F Y');

        $data = [
            ["LAPORAN KETIDAKHADIRAN GURU DI KELAS KOMPETENSI KEAHLIAN {$this->jurusanNama}"],
            ['SMK NEGERI 1 SUBANG'],
            ['TAHUN PELAJARAN 2024/2025'],
            ['Bulan', ':', $bulanFormatted],
            [
                'No', 'Nama Guru', 'Jml minggu', 'Jml Pertemuan per minggu',
                'Ketidakhadiran', '', '', '', 'Jml ketidakhadiran',
                '% ketidakhadiran', '% kehadiran'
            ],
            ['', '', '', '', 'Sakit', 'Ijin', 'Ket', 'Alfa', '', '', '']
        ];

        $guruQuery = Guru::orderBy('nama');
        if ($this->namaGuru) $guruQuery->where('nama', 'like', "%{$this->namaGuru}%");
        if ($this->jurusanId) $guruQuery->where('jurusan_id', $this->jurusanId);

        $gurus = $guruQuery->get();
        $no = 1;
        $totalPersenHadir = 0;
        $this->jumlahGuru = $gurus->count();

        foreach ($gurus as $guru) {
            $absensiQuery = Absensi::where('guru_id', $guru->id);
            if ($this->tanggalDari) $absensiQuery->whereDate('tanggal', '>=', $this->tanggalDari);
            if ($this->tanggalSampai) $absensiQuery->whereDate('tanggal', '<=', $this->tanggalSampai);

            $absensiData = $absensiQuery->get();
            $jp = JumlahPertemuan::where('guru_id', $guru->id)->first();
            $jm = $jp->jml_minggu ?? 0;
            $jpm = $jp->jml_pertemuan_per_minggu ?? 0;
            $jumlahPertemuan = $jm * $jpm;

            $sakit = $absensiData->where('keterangan', 'sakit')->count();
            $izinData = $absensiData->where('keterangan', 'izin');
            $izin = $izinData->count();
            $alfa = $absensiData->where('keterangan', 'alfa')->count();
            $ketLain = $absensiData->filter(fn($i) => !in_array($i->keterangan, ['sakit', 'izin', 'alfa']));

            $kolomKet = implode(", ", array_filter([
                $absensiData->where('keterangan', 'sakit')->map(fn($i) => "$i->tanggal (sakit)")->implode(", "),
                $izinData->map(fn($i) => "$i->tanggal (izin" . ($i->alasan ? ": $i->alasan)" : ")"))->implode(", "),
                $absensiData->where('keterangan', 'alfa')->map(fn($i) => "$i->tanggal (alfa)")->implode(", "),
                $ketLain->map(fn($i) => "$i->tanggal ({$i->keterangan})")->implode(", ")
            ])) ?: '-';

            $totalKetidakhadiran = $sakit + $izin + $alfa;

            if ($jumlahPertemuan > 0) {
                $persenKet = round(($totalKetidakhadiran / $jumlahPertemuan) * 100, 2);
                $persenHadir = round(100 - $persenKet, 2);
            } else {
                $persenKet = 0.00;
                $persenHadir = 100.00;
            }

            $totalPersenHadir += $persenHadir;

            $data[] = [
                $no++,
                $guru->nama,
                $jm,
                $jpm,
                $sakit,
                $izin,
                $kolomKet,
                $alfa,
                $totalKetidakhadiran ?: 0,
                number_format($persenKet, 2, '.', ''),
                number_format($persenHadir, 2, '.', ''),
            ];
        }

        $rata2Hadir = $this->jumlahGuru ? round($totalPersenHadir / $this->jumlahGuru, 2) : 0.00;
        $rata2Alpa = number_format(100 - $rata2Hadir, 2, '.', '');

        $data[] = [
            '', 'Persentase rata-rata', '', '', '', '', '', '', '',
            $rata2Alpa,
            number_format($rata2Hadir, 2, '.', '')
        ];

        return $data;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                Carbon::setLocale('id');
                $s = $event->sheet;
                $baris = 5 + 2 + $this->jumlahGuru;
                $mergeRow = 6 + $this->jumlahGuru + 1;

                $s->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
                $s->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
                $s->getPageSetup()->setFitToPage(true)->setFitToWidth(1)->setFitToHeight(0);
                $s->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 6);

                $s->mergeCells("A1:K1");
                $s->mergeCells("A2:K2");
                $s->mergeCells("A3:K3");
                $s->mergeCells("A4:B4");

                $s->getStyle('A1:A3')->getAlignment()->setHorizontal('center');
                $s->getStyle('A2')->getFont()->setBold(true)->setSize(14);

                $s->mergeCells('A5:A6')->mergeCells('B5:B6')->mergeCells('C5:C6')->mergeCells('D5:D6');
                $s->mergeCells('E5:H5')->mergeCells('I5:I6')->mergeCells('J5:J6')->mergeCells('K5:K6');

                $s->getStyle("A5:K6")->getFont()->setBold(true);
                $s->getStyle("A5:K6")->getAlignment()->setHorizontal('center')->setVertical('center');

                $s->getStyle("A7:K$baris")->getAlignment()->setHorizontal('right');
                $s->getStyle("B7:B$baris")->getAlignment()->setHorizontal('left');
                $s->getStyle("E7:G$baris")->getAlignment()->setHorizontal('center');
                $s->getStyle("G7:G$baris")->getAlignment()->setWrapText(true);

                $s->mergeCells("B$mergeRow:I$mergeRow");
                $s->setCellValue("B$mergeRow", 'Persentase rata-rata');
                $s->getStyle("B$mergeRow:I$mergeRow")->getFont()->setBold(true);

                foreach (range('B', 'I') as $col) {
                    $s->getDelegate()->getStyle("{$col}{$mergeRow}")
                        ->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)
                        ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                }

                $s->getDelegate()->getStyle("J$mergeRow:K$mergeRow")
                    ->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

                $s->getStyle("J7:K$baris")->getNumberFormat()->setFormatCode('0.00"%"');
                $s->getStyle("J$mergeRow:K$mergeRow")->getNumberFormat()->setFormatCode('0.00"%"');

                for ($row = 7; $row <= $mergeRow; $row++) {
                    $s->getRowDimension($row)->setRowHeight(-1);
                }

                $s->getStyle("A5:K$mergeRow")->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]
                ]);

                $widths = [
                    'A' => 5, 'B' => 35, 'C' => 12, 'D' => 25,
                    'E' => 8, 'F' => 8, 'G' => 25, 'H' => 8,
                    'I' => 15, 'J' => 15, 'K' => 15
                ];
                foreach ($widths as $col => $w) {
                    $s->getDelegate()->getColumnDimension($col)->setWidth($w);
                }

                $ttdRow = $mergeRow + 4;
                $tanggal = Carbon::now()->translatedFormat('d F Y');
                $s->mergeCells("H$ttdRow:K$ttdRow")->setCellValue("H$ttdRow", "Subang, $tanggal");

                $s->mergeCells("H" . ($ttdRow + 1) . ":K" . ($ttdRow + 1))
                    ->setCellValue("H" . ($ttdRow + 1), "Kepala Program Keahlian {$this->jurusanNama}");

                if ($this->jurusanNama === 'TKJ') {
                    $namaKapro = 'Intjer Kurnia Syukur, S. T';
                    $nipKapro = 'NIP. 19890713 202221 2 010';
                } else {
                    $namaKapro = 'Rizal Suyaman, S.Kom';
                    $nipKapro = 'NIP. 19860126 202221 1 007';
                }

                $s->mergeCells("H" . ($ttdRow + 6) . ":K" . ($ttdRow + 6))->setCellValue("H" . ($ttdRow + 6), $namaKapro);
                $s->mergeCells("H" . ($ttdRow + 7) . ":K" . ($ttdRow + 7))->setCellValue("H" . ($ttdRow + 7), $nipKapro);

                $s->mergeCells("A$ttdRow:C$ttdRow")->setCellValue("A$ttdRow", 'Mengetahui,');
                $s->mergeCells("A" . ($ttdRow + 1) . ":C" . ($ttdRow + 1))->setCellValue("A" . ($ttdRow + 1), 'Wakasek Kurikulum');
                $s->mergeCells("A" . ($ttdRow + 6) . ":C" . ($ttdRow + 6))->setCellValue("A" . ($ttdRow + 6), 'Retti Sulistiawati, S.Si.');
                $s->mergeCells("A" . ($ttdRow + 7) . ":C" . ($ttdRow + 7))->setCellValue("A" . ($ttdRow + 7), 'NIP. 19720812 200501 2 010');

                $s->getStyle("A$ttdRow:C" . ($ttdRow + 7))->getAlignment()->setHorizontal('center');
                $s->getStyle("H$ttdRow:K" . ($ttdRow + 7))->getAlignment()->setHorizontal('center');
            }
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['alignment' => ['horizontal' => 'center']],
            2 => ['alignment' => ['horizontal' => 'center'], 'font' => ['bold' => true]],
            3 => ['alignment' => ['horizontal' => 'center']],
        ];
    }
}
