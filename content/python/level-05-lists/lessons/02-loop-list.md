---
id: python-l5-loop-list
title: Menelusuri List
order: 2
xp: 20
---

## Coba ini

```python
scores = [80, 95, 70]

for score in scores:
    print("Skor:", score)
```

Output:

```
Skor: 80
Skor: 95
Skor: 70
```

## `for` pada list

`for score in scores` mengambil elemen list **satu per satu, sesuai urutannya**. Di setiap putaran, `score` berisi elemen berikutnya.

## Menjumlahkan dan menghitung rata-rata

```python
scores = [80, 90, 70]
total = 0
for score in scores:
    total += score

average = total / len(scores)
print("Total:", total)
print("Rata-rata:", average)
```

Output:

```
Total: 240
Rata-rata: 80.0
```

Python juga punya fungsi bawaan `sum()`: `sum(scores)` langsung menghasilkan 240.

## Perulangan dengan indeks

Jika kamu juga butuh posisi elemennya, telusuri indeksnya dengan `range(len(...))`:

```python
scores = [80, 90, 70]
for i in range(len(scores)):
    print("Soal", i + 1, "skornya", scores[i])
```

Output:

```
Soal 1 skornya 80
Soal 2 skornya 90
Soal 3 skornya 70
```

`range(len(scores))` menghasilkan 0, 1, dan 2, yaitu semua indeks list ini. `i + 1` dipakai agar nomor soalnya dimulai dari 1.

| Pakai | Jika kamu butuh |
|---|---|
| `for score in scores` | nilainya saja |
| `for i in range(len(scores))` | indeksnya juga |

## Ingat

- `for item in list` mengambil elemen satu per satu.
- Jumlahkan elemen dengan perulangan, atau dengan `sum(list)`.
- Rata-rata = total dibagi `len(list)`.
- Pakai `range(len(list))` jika kamu butuh indeksnya.
