---
id: python-l10-quiz
title: Merancang Kuis
order: 1
xp: 20
---

## Coba ini

```python
questions = [
    {"question": "Apa output dari print(2 + 3)?", "answer": "5"},
    {"question": "Fungsi untuk menampilkan teks di Python?", "answer": "print"},
    {"question": "Tipe data untuk True dan False?", "answer": "bool"},
]

score = 0
for q in questions:
    answer = input(q["question"] + " ")
    if answer.strip().lower() == q["answer"]:
        print("Benar!")
        score += 1
    else:
        print("Salah. Jawabannya:", q["answer"])

print(f"Skor kamu: {score}/{len(questions)}")
```

Output, jika kamu mengetik `5`, `PRINT`, lalu `int`:

```
Apa output dari print(2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di Python? PRINT
Benar!
Tipe data untuk True dan False? int
Salah. Jawabannya: bool
Skor kamu: 2/3
```

## Proyek akhir: Mini CodeQuest

Di level terakhir ini, kamu akan membuat versi kecil dari CodeQuest sendiri, dalam tiga langkah:

| Pelajaran | Yang dibuat |
|---|---|
| 1. Merancang Kuis | menampilkan soal, membaca jawaban, dan menghitung skor |
| 2. Fungsi, Skor, dan XP | merapikan kode ke dalam fungsi, lalu menghitung XP dan level |
| 3. Menyimpan Progres | menyimpan XP ke file, agar progres tidak hilang |

## Konsep yang dipakai

Program di atas hanya memakai hal-hal yang sudah kamu pelajari:

| Konsep | Dipakai untuk | Dipelajari di |
|---|---|---|
| list berisi dictionary | menyimpan semua soal | Level 7 |
| `for` | menampilkan soal satu per satu | Level 2 |
| `input()` | membaca jawaban | Level 3 |
| `strip()` dan `lower()` | menyamakan jawaban sebelum dibandingkan | Level 6 |
| `if` dan `else` | memeriksa benar atau salah | Level 2 |
| f-string | menampilkan skor akhir | Level 6 |

## Merancang data soal

Setiap soal punya dua data: pertanyaan dan jawabannya. Karena itu, setiap soal disimpan
sebagai satu dictionary, dan semua soal dikumpulkan dalam satu list.

Jawaban di dalam data ditulis dengan **huruf kecil semua**. Jawaban pengguna juga diubah
menjadi huruf kecil dengan `lower()`, jadi `PRINT`, `Print`, dan `print` sama-sama dianggap benar.

Untuk menambah soal, cukup tambahkan satu dictionary baru ke dalam list. Kode di bawahnya
tidak perlu diubah sama sekali.

## Ingat

- Rancang datanya dulu: di sini, setiap soal adalah dictionary dengan `question` dan `answer`.
- Simpan jawaban dalam huruf kecil, dan samakan jawaban pengguna dengan `strip().lower()`.
- Program yang baik bisa ditambah soal baru tanpa mengubah kodenya.
