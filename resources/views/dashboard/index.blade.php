@extends('layouts.app')

@section('title', 'Dashboard Quiz Builder')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid grid-3" style="margin-bottom: 16px;">
        <div class="card">
            <div class="muted">Total Bank Soal</div>
            <div class="stat-value">{{ $quizCount }}</div>
        </div>
        <div class="card">
            <div class="muted">Total Pertanyaan</div>
            <div class="stat-value">{{ $questionCount }}</div>
        </div>
        <div class="card">
            <div class="muted">Aksi Cepat</div>
            <div class="actions">
                <a href="{{ route('quiz-builder.index') }}" class="btn btn-primary" style="text-decoration:none;">+ Buat Bank Soal</a>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Bank Soal Terbaru</h3>
        @if ($recentQuizzes->isEmpty())
            <p class="muted">Belum ada bank soal. Mulai dari menu Buat Soal.</p>
        @else
            <ul class="list">
                @foreach ($recentQuizzes as $quiz)
                    <li>
                        <a href="{{ route('quiz-builder.show', $quiz) }}">{{ $quiz->title }}</a>
                        <span class="muted"> - {{ $quiz->subject }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
