---
id: python-l5-lists
title: Membuat List
order: 1
xp: 20
---

## Coba ini

```python
scores = [80, 95, 70]

print(scores)
print(scores[0])
print(scores[2])
print(len(scores))
```

Output:

```
[80, 95, 70]
80
70
3
```

## Apa itu list?

**List** menyimpan banyak nilai dalam satu variabel. Nilainya ditulis di dalam kurung siku `[ ]` dan dipisahkan koma. Setiap nilai di dalam list disebut **elemen**.

`len(scores)` memberi tahu jumlah elemen di dalam list.

## Indeks dimulai dari 0

Setiap elemen punya nomor posisi yang disebut **indeks**. Ambil elemen dengan menulis indeksnya di dalam kurung siku: `scores[0]`.

| Indeks | 0 | 1 | 2 |
|---|---|---|---|
| Elemen | 80 | 95 | 70 |

Elemen pertama ada di indeks **0**, bukan 1. Elemen terakhir ada di indeks `len(scores) - 1`, yaitu 2.

Python juga punya indeks negatif yang dihitung dari belakang: `scores[-1]` adalah elemen terakhir (70), dan `scores[-2]` adalah elemen kedua dari belakang (95).

## Mengubah dan menambah elemen

```python
scores = [80, 95, 70]
scores[1] = 100
scores.append(85)
print(scores)
```

Output:

```
[80, 100, 70, 85]
```

| Kode | Fungsinya |
|---|---|
| `scores[1] = 100` | Mengganti elemen di indeks 1 dengan 100. |
| `scores.append(85)` | Menambahkan 85 di akhir list. |

## Hati-hati: indeks di luar list

```python
scores = [80, 95, 70]
print(scores[3])  # IndexError: list ini hanya punya indeks 0, 1, dan 2
```

List berisi 3 elemen punya indeks 0, 1, dan 2. Indeks 3 tidak ada.

## Ingat

- List ditulis di dalam `[ ]`, dan elemennya dipisahkan koma.
- Indeks dimulai dari 0. Elemen terakhir ada di indeks `len(list) - 1` atau `-1`.
- `list[i] = nilai` mengganti elemen, dan `list.append(nilai)` menambah elemen di akhir.
