@extends('layouts.app')

@section('title', 'Pembuat Soal AI')

@section('content')
    <h1>Pembuat Soal + AI (Laravel)</h1>
    <p>Buat bank soal dengan tipe: pilihan ganda, pilihan ganda kompleks, benar/salah, dan menjodohkan.</p>

    <div class="grid">
        <div class="card">
            <h3>Generate dari AI</h3>
            <label>Topik</label>
            <input type="text" id="topic" placeholder="Contoh: Fotosintesis kelas 8" />

            <label>Jenis Soal</label>
            <select id="type">
                @foreach ($types as $type)
                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                @endforeach
            </select>

            <label>Jumlah</label>
            <input type="number" id="total" value="5" min="1" max="20" />

            <div class="actions">
                <button class="btn-secondary" type="button" id="btn-generate">Generate AI</button>
            </div>
        </div>

        <div class="card">
            <h3>Simpan Bank Soal</h3>
            <form action="{{ route('quiz-builder.store') }}" method="POST">
                @csrf
                <label>Judul</label>
                <input name="title" required placeholder="Bank Soal IPA Semester 1" />

                <label>Mata Pelajaran</label>
                <input name="subject" required placeholder="IPA" />

                <label>Deskripsi</label>
                <textarea name="description" rows="3"></textarea>

                <label>JSON Soal</label>
                <textarea name="questions_json" id="questions-json" rows="12" placeholder='[{"type":"multiple_choice","prompt":"..."}]'></textarea>

                <div class="actions">
                    <button class="btn-primary" type="submit">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card" style="margin-top: 16px;">
        <h3>Preview Hasil AI</h3>
        <div id="preview"></div>
    </div>
@endsection

@push('scripts')
<script>
    const btnGenerate = document.getElementById('btn-generate');
    const preview = document.getElementById('preview');
    const jsonField = document.getElementById('questions-json');

    btnGenerate.addEventListener('click', async () => {
        const payload = {
            topic: document.getElementById('topic').value,
            type: document.getElementById('type').value,
            total: Number(document.getElementById('total').value || 5)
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
        preview.innerHTML = questions.map((q, idx) => `
            <div class="question-item">
                <strong>${idx + 1}. ${q.prompt}</strong>
                <div>Tipe: ${q.type ?? payload.type}</div>
                <div>Kesulitan: ${q.difficulty ?? '-'}</div>
            </div>
        `).join('');
    });
</script>
@endpush
