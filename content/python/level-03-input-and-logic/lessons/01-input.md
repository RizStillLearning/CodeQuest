---
id: python-l3-input
title: Input Lanjutan
order: 1
xp: 20
---

## Coba ini

```python
count = int(input())
total = 0

for i in range(count):
    score = int(input())
    total += score

print("Jumlah skor:", total)
```

Input yang diketik pengguna:

```
3
80
75
90
```

Output:

```
Jumlah skor: 245
```

## Membaca input di dalam perulangan

`input()` di dalam perulangan dijalankan sekali di setiap putaran, dan setiap kali membaca **baris berikutnya**. Baris pertama (`3`) dibaca sebelum perulangan, dan menentukan berapa kali perulangannya berjalan:

| Putaran | `input()` membaca | `total` |
|---|---|---|
| 1 | `80` | 80 |
| 2 | `75` | 155 |
| 3 | `90` | 245 |

Program yang sama bisa menjumlahkan 2 skor atau 100 skor. Cukup ganti angka di baris pertama, lalu ketik skor sebanyak itu.

## Berhenti di nilai penanda

Kadang jumlah inputnya tidak diketahui lebih dulu. Pengguna mengetik skor satu per satu, lalu mengetik `-1` sebagai tanda bahwa inputnya sudah selesai:

```python
total = 0
score = int(input())

while score != -1:
    total += score
    score = int(input())

print("Jumlah skor:", total)
```

Input yang diketik pengguna:

```
80
75
90
-1
```

Output:

```
Jumlah skor: 245
```

`-1` di sini disebut **nilai penanda**: bukan skor, hanya tanda untuk berhenti. Perhatikan bahwa `input()` ditulis dua kali:

| Baris | Fungsinya |
|---|---|
| `score = int(input())` sebelum `while` | Membaca skor pertama, agar kondisi `while` bisa diperiksa. |
| `score = int(input())` di akhir perulangan | Membaca skor berikutnya. Tanpa baris ini, `score` tidak pernah berubah dan perulangannya tidak pernah berhenti. |

Pilih penanda yang tidak mungkin menjadi data asli. Skor bisa bernilai 0, jadi penandanya `-1`, bukan `0`.

## Meminta ulang input yang salah

Dengan cara yang sama, program bisa meminta input lagi sampai nilainya masuk akal:

```python
score = int(input())

while score < 0 or score > 100:
    print("Skor harus 0 sampai 100. Coba lagi.")
    score = int(input())

print("Skormu", score)
```

Input yang diketik pengguna:

```
120
-5
85
```

Output:

```
Skor harus 0 sampai 100. Coba lagi.
Skor harus 0 sampai 100. Coba lagi.
Skormu 85
```

Selama skornya di luar 0 sampai 100, perulangan menampilkan pesan lalu membaca skor baru. Jika skor pertama sudah benar, isi perulangannya tidak dijalankan sama sekali.

## Satu `input()`, satu baris

`input()` selalu membaca **satu baris penuh**. Jika pengguna mengetik `80 75` dalam satu baris, `int(input())` menyebabkan `ValueError`, karena `"80 75"` bukan satu angka. Jadi tulis setiap nilai di barisnya sendiri. Cara memecah satu baris menjadi beberapa nilai akan kamu pelajari di level selanjutnya.

Jika programmu membaca lebih banyak baris daripada yang diketik, misalnya kotak **Input** berisi 3 baris tetapi `input()` dijalankan 4 kali, `input()` menyebabkan `EOFError` (input sudah habis). Pastikan isi kotak Input sesuai dengan yang dibaca programmu.

## Ingat

- `input()` di dalam perulangan membaca baris berikutnya di setiap putaran.
- Jika jumlah inputnya diketahui, baca jumlahnya dulu, lalu pakai `for`.
- Jika tidak, baca sampai nilai penanda dengan `while`: sekali sebelum perulangan, dan sekali di akhir setiap putaran.
- Cara yang sama bisa meminta ulang input yang salah.
