<?php

namespace App\Exports;

use App\Models\HasilQuiz;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapNilaiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    private $no = 0;

    private $semester;
    private $rombelId;
    private $rayonId;
    private $quizId;
    private $search;

    public function __construct($semester = null, $rombelId = null, $rayonId = null, $quizId = null, $search = '')
    {
        $this->semester = $semester;
        $this->rombelId = $rombelId;
        $this->rayonId = $rayonId;
        $this->quizId = $quizId;
        $this->search = $search;
    }

    public function collection(): Collection
    {
        $query = HasilQuiz::with(['user.siswa.rombel', 'user.siswa.rayon', 'quiz.kategori'])
            ->whereHas('user', function ($q) {
                $q->where('role', 'user');
            });

        if ($this->semester) {
            $query->whereHas('quiz', function ($q) {
                $q->where('semester', $this->semester);
            });
        }

        if ($this->rombelId) {
            $query->whereHas('user.siswa', function ($q) {
                $q->where('rombel_id', $this->rombelId);
            });
        }

        if ($this->rayonId) {
            $query->whereHas('user.siswa', function ($q) {
                $q->where('rayon_id', $this->rayonId);
            });
        }

        if ($this->quizId) {
            $query->where('quiz_id', $this->quizId);
        }

        if ($this->search !== '') {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('nis', 'like', "%{$this->search}%");
            });
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'NIS',
            'Rombel',
            'Rayon',
            'Judul Quiz',
            'Kategori',
            'Semester',
            'Nilai',
            'Predikat',
            'Status',
            'Waktu Pengerjaan (Menit)',
            'Tanggal',
        ];
    }

    public function map($row): array
    {
        return [
            ++$this->no,
            $row->user?->siswa?->nama_lengkap ?? $row->user?->name ?? '-',
            $row->user?->siswa?->nis ?? $row->user?->nis ?? '-',
            $row->user?->siswa?->rombel?->nama_rombel ?? $row->user?->rombel ?? '-',
            $row->user?->siswa?->rayon?->nama_rayon ?? '-',
            $row->quiz?->judul ?? '-',
            $row->quiz?->kategori?->nama_kategori ?? '-',
            ucfirst((string) ($row->quiz?->semester ?? '-')),
            $row->nilai,
            $row->predikat(),
            $row->isMenungguKoreksi() ? 'Menunggu Koreksi' : ($row->isLulus() ? 'Lulus' : 'Belum Lulus'),
            $row->waktu_pengerjaan,
            $row->created_at?->format('Y-m-d H:i') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $totalRows = $this->collection()->count() + 1;

        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => 'D9D9D9',
                    ],
                ],
            ],

            "A1:M{$totalRows}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => [
                            'rgb' => '000000',
                        ],
                    ],
                ],
            ],
        ];
    }
}
