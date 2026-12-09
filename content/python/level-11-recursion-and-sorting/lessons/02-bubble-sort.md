---
id: python-l11-bubble-sort
title: Bubble Sort
order: 2
xp: 20
---

## Coba ini

```python
scores = [70, 95, 60, 85]

for i in range(len(scores) - 1):
    for j in range(len(scores) - 1 - i):
        if scores[j] > scores[j + 1]:
            scores[j], scores[j + 1] = scores[j + 1], scores[j]

print(scores)
```

Output:

```
[60, 70, 85, 95]
```

## Mengurutkan langkah demi langkah

**Sorting** berarti menyusun data sesuai urutan, misalnya skor dari kecil ke besar. Kode di atas memakai cara yang disebut **bubble sort**:

1. Bandingkan dua elemen yang bersebelahan.
2. Jika urutannya salah (yang kiri lebih besar), tukar posisinya.
3. Geser ke pasangan berikutnya, sampai ujung list.

Setelah satu putaran penuh, nilai terbesar sudah "menggelembung" ke posisi paling akhir. Ulangi putarannya sampai semua elemen berada di tempatnya.

| Setelah putaran | Isi list | Yang sudah di tempatnya |
|---|---|---|
| awal | `[70, 95, 60, 85]` | - |
| 1 | `[70, 60, 85, 95]` | 95 |
| 2 | `[60, 70, 85, 95]` | 85, 95 |
| 3 | `[60, 70, 85, 95]` | semuanya |

## Kenapa `len(scores) - 1 - i`?

- Loop luar, `i`, adalah nomor putaran. List berisi 4 elemen butuh paling banyak 3 putaran.
- Loop dalam, `j`, membandingkan `scores[j]` dengan `scores[j + 1]`. `j` berhenti satu sebelum indeks terakhir, agar `j + 1` tidak keluar dari list.
- Setiap putaran sudah menaruh satu nilai terbesar di akhir list. Jadi di putaran ke-`i`, `i` elemen terakhir tidak perlu diperiksa lagi.

## Menukar dua nilai

```python
a = 1
b = 2
a, b = b, a
print(a, b)
```

Output:

```
2 1
```

`a, b = b, a` menukar isi dua variabel dalam satu baris: nilai di kanan diambil dulu, baru disimpan ke variabel di kiri. Bubble sort memakai cara ini untuk menukar `scores[j]` dan `scores[j + 1]`.

## Dari besar ke kecil

Untuk mengurutkan dari besar ke kecil, cukup balik perbandingannya: tukar jika yang kiri **lebih kecil**.

```python
scores = [70, 95, 60, 85]

for i in range(len(scores) - 1):
    for j in range(len(scores) - 1 - i):
        if scores[j] < scores[j + 1]:
            scores[j], scores[j + 1] = scores[j + 1], scores[j]

print(scores)
```

Output:

```
[95, 85, 70, 60]
```

## Ingat

- Bubble sort membandingkan dua elemen yang bersebelahan, lalu menukarnya jika urutannya salah.
- Setiap putaran menaruh satu nilai terbesar di akhir list.
- `a, b = b, a` menukar isi dua variabel.
- Ganti `>` menjadi `<` untuk mengurutkan dari besar ke kecil.
