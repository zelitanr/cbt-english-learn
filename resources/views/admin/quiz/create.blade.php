@extends('layouts.admin')
@section('title', 'Buat Quiz')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.quiz.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Quiz</a>
</div>

<form action="{{ route('admin.quiz.store') }}" method="POST">
    @csrf
    @include('admin.quiz._form', ['quiz' => null])
</form>
@endsection
