---
id: python-l5-search
title: Mencari Nilai di List
order: 3
xp: 20
---

## Coba ini

```python
scores = [80, 95, 70, 88]

highest = scores[0]
for score in scores:
    if score > highest:
        highest = score

print("Skor tertinggi:", highest)
```

Output:

```
Skor tertinggi: 95
```

## Mencari nilai terbesar

Mulai dengan menganggap elemen pertama sebagai yang terbesar. Lalu bandingkan dengan setiap elemen. Jika ada yang lebih besar, ganti `highest` dengan elemen itu.

| `score` | `score > highest`? | `highest` sekarang |
|---|---|---|
| 80 | tidak | 80 |
| 95 | ya | 95 |
| 70 | tidak | 95 |
| 88 | tidak | 95 |

Kenapa mulai dari `scores[0]`, bukan `0`? Jika semua nilainya negatif, misalnya `[-5, -2, -9]`, mulai dari `0` akan menghasilkan `0`, padahal `0` tidak ada di list.

Python juga punya fungsi bawaan `max()` dan `min()`: `max(scores)` langsung menghasilkan 95.

## Mencari apakah sebuah nilai ada

Operator `in` memeriksa apakah sebuah nilai ada di dalam list. Hasilnya `True` atau `False`:

```python
badges = ["Pemula", "Rajin", "Juara"]
print("Rajin" in badges)    # True
print("Master" in badges)   # False
```

## Menghitung elemen yang memenuhi syarat

```python
scores = [80, 95, 60, 70, 88]
passed = 0
for score in scores:
    if score >= 75:
        passed += 1

print("Jumlah lulus:", passed)
```

Output:

```
Jumlah lulus: 3
```

`passed` dimulai dari 0 dan bertambah 1 setiap kali ada skor yang memenuhi syarat.

## Ingat

- Cari nilai terbesar dengan memulai dari elemen pertama, lalu bandingkan satu per satu.
- `max()`, `min()`, dan `sum()` adalah fungsi bawaan untuk list angka.
- `nilai in list` memeriksa apakah sebuah nilai ada di list.
- Untuk menghitung, mulai dari 0 dan tambah 1 setiap kali syaratnya terpenuhi.
