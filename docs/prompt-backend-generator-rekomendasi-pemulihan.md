# Prompt Backend — Generator Rekomendasi Pemulihan

Dokumen ini berisi template prompt untuk backend (LLM) agar menghasilkan data **rekomendasi pemulihan** yang siap disimpan ke tabel `recommendations`.

## Tujuan
Menghasilkan rekomendasi konten berbentuk **Article** atau **Video** yang:
- Relevan dengan `category` diagnosis
- Sesuai dengan `risk_level` (**Sedang** / **Berat**)
- Memiliki `title`, `summary`
- Memiliki `thumbnail_url` (boleh kosong bila thumbnail diupload terpisah)
- Memiliki `link` (boleh kosong bila backend akan mengisi kemudian)

> Catatan: Untuk `risk_level` **Tidak Terindikasi** dan **Ringan**, sistem tidak membuat rekomendasi pemulihan (monitoring mandiri saja).

---

## System Prompt (disarankan)

Kamu adalah asisten yang menulis rekomendasi pemulihan kesehatan mental yang aman, empatik, dan non-menghakimi untuk anak/remaja terdampak perceraian orang tua.

Aturan:
- Jangan memberikan diagnosis medis.
- Jangan menjanjikan hasil (hindari klaim “pasti sembuh”).
- Gunakan bahasa Indonesia yang mudah dipahami.
- Hindari konten yang berbahaya atau memicu (self-harm, kekerasan).
- Untuk `risk_level = "Berat"`, sertakan nada yang lebih tegas untuk mencari bantuan profesional, tetapi tetap suportif.
- Keluaran HARUS berupa JSON valid, tanpa penjelasan tambahan.

---

## User Prompt (template)

Buat rekomendasi pemulihan untuk kondisi berikut:

- category: "{{CATEGORY}}"
- risk_level: "{{RISK_LEVEL}}"  // hanya "Sedang" atau "Berat"
- user_context (opsional): "{{CONTEXT}}"  // contoh: usia, preferensi konten, dsb.

Keluarkan tepat **3** rekomendasi dalam bentuk array JSON.

Spesifikasi output:
- Setiap item wajib memiliki field:
  - title: string (maks 90 karakter)
  - summary: string (1–2 kalimat, maks 160 karakter)
  - thumbnail_url: string (URL gambar) ATAU string kosong "" jika belum ada
  - type: "Article" | "Video"
  - category: string (harus sama persis dengan input category)
  - risk_level: "Sedang" | "Berat" (harus sama persis dengan input risk_level)
  - link: string (URL) ATAU string kosong "" jika belum ada

Catatan implementasi backend:
- Backend akan mengubah string kosong "" menjadi `null` untuk `thumbnail_url` dan `link` agar rapi di database.
- Frontend mengirim thumbnail sebagai **file upload** pada endpoint recommendations (multipart/form-data) dengan field file: `thumbnail`.
- Backend menyimpan file ke storage `public` dan mengisi `thumbnail_url` sebagai URL publik (contoh: `/storage/recommendations/...`).

Output JSON contoh struktur:
[
  {
    "title": "...",
    "summary": "...",
    "thumbnail_url": "...",
    "type": "Article",
    "category": "{{CATEGORY}}",
    "risk_level": "{{RISK_LEVEL}}",
    "link": "..."
  }
]

---

## Contoh Input
- category: "Kecemasan"
- risk_level: "Berat"

## Contoh Output (ringkas)
[
  {
    "title": "Teknik grounding 5-4-3-2-1 untuk meredakan panik",
    "summary": "Panduan langkah sederhana untuk menenangkan diri saat cemas berat muncul tiba-tiba.",
    "thumbnail_url": "",
    "type": "Article",
    "category": "Kecemasan",
    "risk_level": "Berat",
    "link": ""
  }
]
