# Aplikasi Pembuat Soal + AI (Laravel)

Aplikasi dashboard bank soal dengan generator AI untuk membuat soal:
- Pilihan Ganda
- Pilihan Ganda Kompleks
- Benar/Salah
- Menjodohkan

## Fitur
- Dashboard statistik (total bank soal, total pertanyaan, list terbaru).
- Halaman builder dengan UI modern (sidebar, topbar, card layout).
- Generator soal AI berdasarkan topik, tipe soal, level kesulitan, dan jumlah soal.
- Preview soal hasil AI (opsi jawaban, pasangan menjodohkan, pembahasan).
- Simpan bank soal ke database terstruktur (`quizzes`, `questions`, `options`, `matching_pairs`).
- Halaman detail bank soal untuk meninjau semua soal yang tersimpan.

## Route Utama
- `GET /` : Dashboard
- `GET /quiz-builder` : Halaman pembuatan soal
- `POST /quiz-builder/generate` : Endpoint generate AI
- `POST /quiz-builder` : Simpan bank soal
- `GET /quiz-builder/{quiz}` : Detail bank soal

## Konfigurasi AI
Tambahkan ke `.env`:

```env
OPENAI_API_KEY=your_key
OPENAI_MODEL=gpt-4o-mini
```

Set juga di `config/services.php`:

```php
'openai' => [
    'key' => env('OPENAI_API_KEY'),
    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
],
```

## Catatan
Kode mengikuti struktur Laravel (controller, request validation, service, model, migration, blade view). Jalankan dalam proyek Laravel aktif agar seluruh fitur framework (routing, DB, facades) bekerja penuh.
