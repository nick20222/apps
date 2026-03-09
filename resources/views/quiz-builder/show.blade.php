@extends('layouts.app')

@section('title', 'Detail Bank Soal')
@section('page_title', 'Detail Bank Soal')

@section('content')
    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <div class="card" style="margin-bottom:16px;">
        <h2 style="margin-top:0;">{{ $quiz->title }}</h2>
        <div class="muted">Mapel: {{ $quiz->subject }} | Kelas: {{ $quiz->grade_level ?? '-' }}</div>
        <p>{{ $quiz->description ?? '-' }}</p>
        <a href="{{ route('quiz-builder.index') }}" class="btn btn-light" style="text-decoration:none;">+ Buat Soal Lagi</a>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Daftar Soal ({{ $quiz->questions->count() }})</h3>
        @forelse ($quiz->questions as $question)
            <div class="question-box">
                <strong>{{ $loop->iteration }}. {{ $question->prompt }}</strong>
                <div class="muted">Tipe: {{ $question->type->label() }} | Level: {{ $question->difficulty }}</div>

                @if ($question->options->isNotEmpty())
                    <ul class="list">
                        @foreach ($question->options as $option)
                            <li>{{ $option->content }} @if($option->is_correct) ✅ @endif</li>
                        @endforeach
                    </ul>
                @endif

                @if ($question->matchingPairs->isNotEmpty())
                    <ul class="list">
                        @foreach ($question->matchingPairs as $pair)
                            <li>{{ $pair->left_item }} ↔ {{ $pair->right_item }}</li>
                        @endforeach
                    </ul>
                @endif

                @if ($question->explanation)
                    <div class="muted"><em>Pembahasan:</em> {{ $question->explanation }}</div>
                @endif
            </div>
        @empty
            <p class="muted">Belum ada soal pada bank ini.</p>
        @endforelse
    </div>
@endsection
