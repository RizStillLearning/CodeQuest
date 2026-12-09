---
id: python-l5-nested-lists
title: List di dalam List
order: 4
xp: 20
---

## Coba ini

```python
scores = [
    [80, 90, 70],
    [60, 75, 95],
]

print(scores[0])
print(scores[1][2])
```

Output:

```
[80, 90, 70]
95
```

## List 2D

Elemen sebuah list boleh berupa list lain. List seperti ini disebut **list 2D**, dan bentuknya seperti tabel: setiap list di dalamnya adalah satu **baris**, dan setiap posisi di baris adalah satu **kolom**.

| | Kolom 0 | Kolom 1 | Kolom 2 |
|---|---|---|---|
| Baris 0 (Budi) | 80 | 90 | 70 |
| Baris 1 (Siti) | 60 | 75 | 95 |

- `scores[1]` mengambil baris 1, yaitu `[60, 75, 95]`.
- `scores[1][2]` mengambil baris 1, lalu kolom 2 dari baris itu, yaitu `95`.
- `len(scores)` adalah banyaknya baris (2), dan `len(scores[0])` adalah banyaknya kolom di baris pertama (3).

Elemennya bisa diubah seperti list biasa: `scores[0][1] = 100` mengganti skor kedua Budi.

## Menelusuri list 2D

Pakai loop di dalam loop: loop luar mengambil setiap baris, dan loop dalam mengambil setiap nilai di baris itu.

```python
scores = [
    [80, 90, 70],
    [60, 75, 95],
]

for row in scores:
    total = 0
    for score in row:
        total += score
    print(total)
```

Output:

```
240
230
```

`total` dibuat ulang menjadi 0 di awal setiap baris, jadi setiap pemain mendapat jumlahnya sendiri.

## Menelusuri dengan indeks

Jika kamu butuh nomor baris dan kolomnya, pakai `range(len(...))`:

```python
board = [
    ["X", "O"],
    ["O", "X"],
]

for r in range(len(board)):
    for c in range(len(board[r])):
        if board[r][c] == "X":
            print("X di baris", r, "kolom", c)
```

Output:

```
X di baris 0 kolom 0
X di baris 1 kolom 1
```

## Ingat

- List 2D adalah list yang berisi list, seperti tabel dengan baris dan kolom.
- `grid[r][c]` mengambil baris `r`, lalu kolom `c` dari baris itu.
- `len(grid)` adalah banyaknya baris, dan `len(grid[0])` adalah banyaknya kolom.
- Telusuri list 2D dengan loop di dalam loop.
