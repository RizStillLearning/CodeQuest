---
id: python-l10-functions-xp
title: Fungsi, Skor, dan XP
order: 2
xp: 20
---

## Coba ini

```python
XP_PER_CORRECT = 10
BONUS_ALL_CORRECT = 20


def check_answer(user_answer, correct_answer):
    return user_answer.strip().lower() == correct_answer.lower()


def calculate_xp(score, total):
    xp = score * XP_PER_CORRECT
    if score == total:
        xp += BONUS_ALL_CORRECT
    return xp


def run_quiz(questions):
    score = 0
    for q in questions:
        answer = input(q["question"] + " ")
        if check_answer(answer, q["answer"]):
            print("Benar!")
            score += 1
        else:
            print("Salah. Jawabannya:", q["answer"])
    return score


questions = [
    {"question": "Apa output dari print(2 + 3)?", "answer": "5"},
    {"question": "Fungsi untuk menampilkan teks di Python?", "answer": "print"},
    {"question": "Tipe data untuk True dan False?", "answer": "bool"},
]

score = run_quiz(questions)
xp = calculate_xp(score, len(questions))
print(f"Skor: {score}/{len(questions)}, XP didapat: {xp}")
```

Output, jika semua jawabanmu benar:

```
Apa output dari print(2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di Python? print
Benar!
Tipe data untuk True dan False? bool
Benar!
Skor: 3/3, XP didapat: 50
```

## Aturan XP

| Aturan | XP |
|---|---|
| setiap jawaban benar | 10 |
| bonus jika semua jawaban benar | 20 |

Jadi 3 jawaban benar dari 3 soal memberi 3 × 10 + 20 = 50 XP.

`XP_PER_CORRECT` dan `BONUS_ALL_CORRECT` disebut **konstanta**: nilai yang tidak berubah selama program berjalan. Namanya ditulis dengan huruf kapital agar mudah dikenali. Jika aturannya berubah, kamu cukup mengubah satu baris di atas.

## Satu fungsi, satu tugas

| Fungsi | Tugasnya |
|---|---|
| `check_answer` | memeriksa apakah satu jawaban benar |
| `calculate_xp` | menghitung XP dari skor |
| `run_quiz` | menjalankan kuis, lalu mengembalikan skornya |

Dengan fungsi-fungsi kecil, setiap bagian bisa **diuji sendiri-sendiri** tanpa menjalankan seluruh kuis:

```python
XP_PER_CORRECT = 10
BONUS_ALL_CORRECT = 20


def check_answer(user_answer, correct_answer):
    return user_answer.strip().lower() == correct_answer.lower()


def calculate_xp(score, total):
    xp = score * XP_PER_CORRECT
    if score == total:
        xp += BONUS_ALL_CORRECT
    return xp


print(check_answer("  PRINT ", "print"))
print(check_answer("prin", "print"))
print(calculate_xp(3, 3))
print(calculate_xp(2, 3))
```

Output:

```
True
False
50
20
```

Biasakan menguji fungsi dengan beberapa contoh seperti ini, termasuk contoh yang **seharusnya salah**, seperti `"prin"`.

## Ingat

- Simpan aturan yang mungkin berubah sebagai konstanta, misalnya `XP_PER_CORRECT`.
- Pecah program menjadi fungsi-fungsi kecil yang masing-masing punya satu tugas.
- Uji setiap fungsi dengan beberapa contoh, termasuk contoh yang seharusnya gagal.
