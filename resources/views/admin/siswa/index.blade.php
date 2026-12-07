@extends('layouts.admin')
@section('title', 'Kelola Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Siswa</h3>
        <p class="text-muted mb-0">Kelola data siswa secara terstruktur berdasarkan rombel.</p>
    </div>
    <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus"></i> Tambah Siswa
    </a>
</div>

<div class="card p-3 mb-3 shadow-sm">
    <form action="{{ route('admin.siswa.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama, NIS, atau email...">
        </div>
        <div class="col-md-4">
            <select name="rombel" class="form-select">
                <option value="">Semua Rombel</option>
                @foreach ($daftarRombel as $r)
                    <option value="{{ $r }}" @selected($rombel === $r)>{{ $r }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Filter</button>
            <a href="{{ route('admin.siswa.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60">#</th>
                    <th>Nama Lengkap</th>
                    <th>NIS</th>
                    <th>Rombel</th>
                    <th>Email</th>
                    <th>Materi Selesai</th>
                    <th>Quiz Dikerjakan</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($siswas as $siswa)
                    <tr>
                        <td>{{ $loop->iteration + ($siswas->currentPage() - 1) * $siswas->perPage() }}</td>
                        <td class="fw-semibold">{{ $siswa->name }}</td>
                        <td><code>{{ $siswa->nis ?? '-' }}</code></td>
                        <td><span class="badge text-bg-light border">{{ $siswa->rombel ?? '-' }}</span></td>
                        <td>{{ $siswa->email }}</td>
                        <td><span class="badge text-bg-success">{{ $siswa->materi_selesais_count }}</span></td>
                        <td><span class="badge text-bg-primary">{{ $siswa->hasil_quizzes_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.siswa.edit', $siswa) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.siswa.destroy', $siswa) }}" method="POST"
                                      onsubmit="return confirm('Hapus siswa ini? Semua riwayat belajar dan nilai siswa akan ikut terhapus.')">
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
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data siswa yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $siswas->links('pagination::bootstrap-5') }}</div>
@endsection
