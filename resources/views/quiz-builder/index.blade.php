@extends('layouts.app')

@section('title', 'Buat Bank Soal')
@section('page_title', 'Buat Bank Soal')

@section('content')
    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <div class="grid grid-2">
        <div class="card">
            <h3 style="margin-top: 0;">Generator AI</h3>
            <p class="muted">Isi topik lalu generate soal otomatis berdasarkan tipe.</p>

            <label>Topik</label>
            <input type="text" id="topic" placeholder="Contoh: Sistem Pencernaan Kelas 8" />

            <label>Jenis Soal</label>
            <select id="type">
                @foreach ($types as $type)
                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                @endforeach
            </select>

            <label>Tingkat Kesulitan</label>
            <select id="difficulty">
                <option value="">Campuran</option>
                <option value="easy">Mudah</option>
                <option value="medium">Sedang</option>
                <option value="hard">Sulit</option>
            </select>

            <label>Jumlah Soal</label>
            <input type="number" id="total" value="5" min="1" max="20" />

            <div class="actions">
                <button class="btn btn-light" type="button" id="btn-generate">Generate AI</button>
                <button class="btn btn-light" type="button" id="btn-clear">Clear Preview</button>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top: 0;">Form Bank Soal</h3>
            <form action="{{ route('quiz-builder.store') }}" method="POST">
                @csrf
                <label>Judul Bank Soal</label>
                <input name="title" required placeholder="Bank Soal IPA Semester Ganjil" />

                <label>Mata Pelajaran</label>
                <input name="subject" required placeholder="IPA" />

                <label>Tingkat Kelas</label>
                <input name="grade_level" placeholder="Contoh: Kelas 8" />

                <label>Deskripsi</label>
                <textarea name="description" rows="3" placeholder="Deskripsi singkat"></textarea>

                <label>JSON Soal (otomatis terisi dari AI)</label>
                <textarea name="questions_json" id="questions-json" rows="14" placeholder='[{"type":"multiple_choice","prompt":"..."}]'></textarea>

                <div class="actions">
                    <button class="btn btn-primary" type="submit">Simpan Bank Soal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card" style="margin-top: 16px;">
        <h3 style="margin-top:0;">Preview Soal</h3>
        <div id="preview" class="muted">Belum ada soal. Klik tombol Generate AI.</div>
    </div>
@endsection

@push('scripts')
<script>
    const btnGenerate = document.getElementById('btn-generate');
    const btnClear = document.getElementById('btn-clear');
    const preview = document.getElementById('preview');
    const jsonField = document.getElementById('questions-json');

    function renderPreview(questions, fallbackType) {
        if (!questions.length) {
            preview.innerHTML = '<div class="muted">AI belum mengembalikan soal.</div>';
            return;
        }

        preview.innerHTML = questions.map((q, idx) => {
            const options = (q.options || []).map((o) => `<li>${o.content}${o.is_correct ? ' ✅' : ''}</li>`).join('');
            const pairs = (q.matching_pairs || []).map((p) => `<li>${p.left_item} ↔ ${p.right_item}</li>`).join('');

            return `
                <div class="question-box">
                    <strong>${idx + 1}. ${q.prompt || '-'}</strong>
                    <div class="muted">Tipe: ${q.type || fallbackType} | Level: ${q.difficulty || '-'}</div>
                    ${options ? `<ul class="list">${options}</ul>` : ''}
                    ${pairs ? `<ul class="list">${pairs}</ul>` : ''}
                    ${q.explanation ? `<div class="muted"><em>Pembahasan:</em> ${q.explanation}</div>` : ''}
                </div>
            `;
        }).join('');
    }

    btnGenerate.addEventListener('click', async () => {
        const payload = {
            topic: document.getElementById('topic').value,
            type: document.getElementById('type').value,
            total: Number(document.getElementById('total').value || 5),
            difficulty: document.getElementById('difficulty').value || null,
        };

        const response = await fetch('{{ route('quiz-builder.generate') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        const questions = result.questions || [];

        jsonField.value = JSON.stringify(questions, null, 2);
        renderPreview(questions, payload.type);
    });

    btnClear.addEventListener('click', () => {
        jsonField.value = '';
        preview.innerHTML = '<div class="muted">Preview dibersihkan.</div>';
    });
</script>
@endpush
