@extends('layouts.admin')
@section('title', 'Kelola Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-bold mb-1">Data Siswa</h3>
        <p class="text-muted mb-0">Kelola data siswa secara terstruktur berdasarkan rombel dan rayon.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importSiswaModal">
            <i class="bi bi-file-earmark-arrow-up"></i> Import Siswa
        </button>
        <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah Siswa
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('import_errors'))
    <div class="alert alert-warning">
        <div class="fw-bold mb-1">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Detail Baris yang Gagal/Dilewati saat Import:
        </div>
        <ul class="mb-0 small">
            @foreach (session('import_errors') as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Filter Data Siswa --}}
<div class="card p-3 mb-3 shadow-sm">
    <form action="{{ route('admin.siswa.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                class="form-control"
                placeholder="Cari nama, NIS, atau email..."
            >
        </div>

        <div class="col-md-3">
            <select name="rombel_id" class="form-select">
                <option value="">Semua Rombel</option>
                @foreach ($rombels as $r)
                    <option
                        value="{{ $r->id }}"
                        @selected((string) $rombelId === (string) $r->id)
                    >
                        {{ $r->nama_rombel }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <input
                type="text"
                name="rayon"
                value="{{ request('rayon') }}"
                class="form-control"
                placeholder="Cari rayon..."
            >
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Tabel Data Siswa --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">#</th>
                    <th>Nama Lengkap</th>
                    <th>NIS</th>
                    <th>Rombel</th>
                    <th>Rayon</th>
                    <th>Email</th>
                    <th>Materi</th>
                    <th>Quiz</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($siswas as $siswa)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($siswas->currentPage() - 1) * $siswas->perPage() }}
                        </td>

                        <td class="fw-semibold">
                            {{ $siswa->siswa?->nama_lengkap ?? $siswa->name }}
                        </td>

                        <td>
                            <code>{{ $siswa->siswa?->nis ?? $siswa->nis ?? '-' }}</code>
                        </td>

                        <td>
                            <span class="badge text-bg-light border">
                                {{ $siswa->siswa?->rombel?->nama_rombel ?? $siswa->rombel ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="badge text-bg-info text-dark">
                                {{ $siswa->siswa?->rayon ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $siswa->email }}</td>

                        <td>
                            <span class="badge text-bg-success">
                                {{ $siswa->materi_selesais_count }}
                            </span>
                        </td>

                        <td>
                            <span class="badge text-bg-primary">
                                {{ $siswa->hasil_quizzes_count }}
                            </span>
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                <a
                                    href="{{ route('admin.siswa.edit', $siswa) }}"
                                    class="btn btn-sm btn-warning text-white"
                                >
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form
                                    action="{{ route('admin.siswa.destroy', $siswa) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus siswa ini? Semua riwayat belajar dan nilai siswa akan ikut terhapus.')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data siswa yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $siswas->links('pagination::bootstrap-5') }}
</div>

{{-- Modal Import Siswa --}}
<div
    class="modal fade"
    id="importSiswaModal"
    tabindex="-1"
    aria-labelledby="importSiswaModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog">
        <div class="modal-content">
            <form
                action="{{ route('admin.siswa.import') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="importSiswaModalLabel">
                        Import Data Siswa (Excel / CSV)
                    </h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                    ></button>
                </div>

                <div class="modal-body">
                    <p class="small text-muted mb-2">
                        Unduh template agar format kolom sesuai:
                        <a
                            href="{{ route('admin.siswa.template') }}"
                            class="fw-semibold text-decoration-none"
                        >
                            <i class="bi bi-download"></i> Download Template Excel
                        </a>
                    </p>

                    <div class="alert alert-light border small mb-3">
                        <strong>Kolom wajib:</strong>
                        <code>nama_lengkap</code>,
                        <code>nis</code> (8 digit),
                        <code>email</code>,
                        <code>rombel</code>
                        <br>

                        <strong>Opsional:</strong>
                        <code>rayon</code>,
                        <code>jenis_kelamin</code> (L/P),
                        <code>no_hp</code>,
                        <code>password</code> (default = NIS)
                    </div>

                    <div class="mb-2">
                        <label for="importFile" class="form-label fw-semibold">
                            Pilih File (.xlsx, .xls, .csv)
                        </label>

                        <input
                            type="file"
                            id="importFile"
                            name="file"
                            class="form-control"
                            accept=".xlsx,.xls,.csv"
                            required
                        >
                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-upload"></i> Mulai Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
