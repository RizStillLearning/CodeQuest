---
id: python-l10-saving-progress
title: Menyimpan Progres
order: 3
xp: 20
---

## Coba ini

```python
def load_xp(filename):
    try:
        with open(filename) as f:
            return int(f.read())
    except FileNotFoundError:
        return 0


def save_xp(filename, xp):
    with open(filename, "w") as f:
        f.write(str(xp))


print(load_xp("progress.txt"))
save_xp("progress.txt", 70)
print(load_xp("progress.txt"))
```

Output:

```
0
70
```

## Memuat dan menyimpan XP

| Fungsi | Tugasnya |
|---|---|
| `load_xp` | membaca XP dari file. Jika file-nya belum ada, hasilnya 0. |
| `save_xp` | menulis XP ke file. |

- `int(f.read())`: isi file selalu teks, jadi ubah dulu menjadi angka.
- `save_xp` memakai mode `"w"`, bukan `"a"`. File ini hanya menyimpan **satu angka total**,
  jadi isi lamanya memang harus diganti dengan total yang baru.

## Program lengkap

```python
PROGRESS_FILE = "progress.txt"
XP_PER_CORRECT = 10
BONUS_ALL_CORRECT = 20


def check_answer(user_answer, correct_answer):
    return user_answer.strip().lower() == correct_answer.lower()


def calculate_xp(score, total):
    xp = score * XP_PER_CORRECT
    if score == total:
        xp += BONUS_ALL_CORRECT
    return xp


def get_level(xp):
    return xp // 100 + 1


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


def load_xp(filename):
    try:
        with open(filename) as f:
            return int(f.read())
    except FileNotFoundError:
        return 0


def save_xp(filename, xp):
    with open(filename, "w") as f:
        f.write(str(xp))


questions = [
    {"question": "Apa output dari print(2 + 3)?", "answer": "5"},
    {"question": "Fungsi untuk menampilkan teks di Python?", "answer": "print"},
    {"question": "Tipe data untuk True dan False?", "answer": "bool"},
]

total_xp = load_xp(PROGRESS_FILE)
old_level = get_level(total_xp)
print(f"XP kamu sekarang: {total_xp} (Level {old_level})")

score = run_quiz(questions)
earned = calculate_xp(score, len(questions))
total_xp += earned
save_xp(PROGRESS_FILE, total_xp)

print(f"Skor: {score}/{len(questions)}, XP didapat: {earned}")
print(f"Total XP: {total_xp} (Level {get_level(total_xp)})")
if get_level(total_xp) > old_level:
    print("Selamat, kamu naik level!")
```

Output saat dijalankan **pertama kali**, jika semua jawabanmu benar:

```
XP kamu sekarang: 0 (Level 1)
Apa output dari print(2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di Python? print
Benar!
Tipe data untuk True dan False? bool
Benar!
Skor: 3/3, XP didapat: 50
Total XP: 50 (Level 1)
```

Saat dijalankan **kedua kali**, XP-nya dimuat dari file, jadi progresnya berlanjut:

```
XP kamu sekarang: 50 (Level 1)
Apa output dari print(2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di Python? print
Benar!
Tipe data untuk True dan False? bool
Benar!
Skor: 3/3, XP didapat: 50
Total XP: 100 (Level 2)
Selamat, kamu naik level!
```

`get_level` memakai `//` dari Level 2: setiap 100 XP, level naik satu.

## Tantangan

Selamat, kamu sudah menyelesaikan semua level! Coba kembangkan proyekmu:

1. Tambahkan 5 soal baru tentang materi yang paling kamu sukai.
2. Simpan soal-soal di file `questions.txt` dengan format `pertanyaan;jawaban`, lalu muat dengan `split(";")`.
3. Acak urutan soal dengan `random.shuffle(questions)` (tulis `import random` di paling atas).
4. Simpan XP untuk beberapa pemain dalam satu file, dengan dictionary seperti di Level 7.
5. Ubah kode menjadi class `Quiz` dan `Player`, seperti di Level 9.

## Ingat

- Simpan progres ke file agar tidak hilang saat program selesai.
- Tangani `FileNotFoundError` untuk pertama kali program dijalankan.
- Ubah teks dari file menjadi angka dengan `int()`.
- Program besar dibangun dari fungsi-fungsi kecil yang sudah diuji.
