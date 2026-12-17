
@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'user.user')
@section('title', $user->isAdmin() ? 'Profil Admin' : 'Profil Siswa')

@section('content')
<div class="mx-auto profile-card card" style="max-width:600px;">
    @if ($user->isAdmin())
        <div class="card p-4 shadow-sm">
    @endif

    <div style="text-align:center; margin-bottom:18px;">
        <h2 style="font-size:20px; font-weight:700; margin:0 0 4px;">
            {{ $user->isAdmin() ? 'Profil Guru / Admin' : 'Profil Siswa' }}
        </h2>
        <p style="font-size:12px; color:#6b7280; margin:0;">
            Kelola informasi akun dan preferensi belajar Anda di EnglishLearn.
        </p>
    </div>

    <div style="text-align:center;">
        @if ($user->foto_profil)
            <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil"
                 style="width:88px;height:88px;border-radius:50%;object-fit:cover;border:3px solid #e8f1fb;margin-bottom:10px;">
        @else
            <div style="width:88px;height:88px;border-radius:50%;background:#e8f1fb;color:#3b7bbf;display:inline-flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;margin-bottom:10px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        @endif
        <h3 style="font-size:16px; font-weight:700; margin:0;">{{ $user->name }}</h3>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:12px; margin:22px 0;">
        @if ($user->isUser())
            <div style="background:#f9fafb;border:1px solid #ece7e4;border-radius:10px;padding:12px 14px;">
                <small style="display:block;font-size:11px;color:#6b7280;margin-bottom:4px;"><i class="bi bi-person-vcard"></i> Nomor Induk Siswa (NIS)</small>
                <strong style="font-size:13px;">{{ $user->nis ?? '-' }}</strong>
            </div>
        @endif

        <div style="background:#f9fafb;border:1px solid #ece7e4;border-radius:10px;padding:12px 14px;">
            <small style="display:block;font-size:11px;color:#6b7280;margin-bottom:4px;"><i class="bi bi-envelope"></i> Email</small>
            <strong style="font-size:13px;word-break:break-all;">{{ $user->email }}</strong>
        </div>

        @if ($user->isUser())
            <div style="background:#f9fafb;border:1px solid #ece7e4;border-radius:10px;padding:12px 14px;">
                <small style="display:block;font-size:11px;color:#6b7280;margin-bottom:4px;"><i class="bi bi-people"></i> Rombel</small>
                <strong style="font-size:13px;">{{ $user->siswa?->rombel?->nama_rombel ?? $user->rombel ?? '-' }}</strong>
            </div>

            <div style="background:#f9fafb;border:1px solid #ece7e4;border-radius:10px;padding:12px 14px;">
                <small style="display:block;font-size:11px;color:#6b7280;margin-bottom:4px;"><i class="bi bi-geo-alt"></i> Rayon</small>
                <strong style="font-size:13px;">{{ $user->siswa?->rayon?->nama_rayon ?? '-' }}</strong>
            </div>
        @endif

        <div style="background:#f9fafb;border:1px solid #ece7e4;border-radius:10px;padding:12px 14px;">
            <small style="display:block;font-size:11px;color:#6b7280;margin-bottom:4px;"><i class="bi bi-building"></i> Sekolah</small>
            <strong style="font-size:13px;">SMK Wikrama Bogor</strong>
        </div>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; border-top:1px solid #ece7e4; padding-top:16px;">
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="{{ route('profile.edit') }}" class="btn btn-soft">
                <i class="bi bi-pencil"></i> Edit Profile
            </a>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-danger-soft" style="background:#fee2e2;color:#dc2626;border:0;border-radius:8px;padding:0 16px;height:36px;font-size:12px;font-weight:600;cursor:pointer;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    @if ($user->isAdmin())
        </div>
    @endif
</div>
@endsection
