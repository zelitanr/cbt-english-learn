@extends('layouts.admin')
@section('title', 'Edit Quiz')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.quiz.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Quiz</a>
</div>

<form action="{{ route('admin.quiz.update', $quiz) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.quiz._form', ['quiz' => $quiz])
</form>
@endsection
