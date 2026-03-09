# Aplikasi Pembuat Soal + AI (Laravel)

Aplikasi ini menyediakan pembuatan bank soal dengan tipe:
- Pilihan Ganda
- Pilihan Ganda Kompleks
- Benar/Salah
- Menjodohkan

## Fitur Utama
1. Form pembuatan bank soal.
2. Generator soal berbasis AI (OpenAI).
3. Penyimpanan soal ke struktur tabel terpisah (`questions`, `options`, `matching_pairs`).

## Alur Singkat
1. Pilih topik + jenis soal.
2. Klik **Generate AI**.
3. Review JSON soal.
4. Simpan ke bank soal.

## Konfigurasi AI
Tambahkan ke `.env`:

```env
OPENAI_API_KEY=your_key
OPENAI_MODEL=gpt-4o-mini
```

Lalu set `config/services.php`:

```php
'openai' => [
    'key' => env('OPENAI_API_KEY'),
    'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
],
```

## Catatan
Struktur kode ini disiapkan mengikuti pola Laravel (controller, request validation, model, migration, blade). Jalankan di project Laravel aktif untuk memakai seluruh fitur framework.
