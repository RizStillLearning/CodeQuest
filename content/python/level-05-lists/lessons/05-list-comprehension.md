---
id: python-l5-list-comprehension
title: List Comprehension
order: 5
xp: 20
---

## Coba ini

```python
scores = [70, 85, 90]
bonus = [score + 5 for score in scores]
print(bonus)
```

Output:

```
[75, 90, 95]
```

## Cara singkat membuat list

Kode di atas membuat list baru dari list lain dalam satu baris. Cara ini disebut **list comprehension**. Hasilnya sama dengan loop ini:

```python
scores = [70, 85, 90]
bonus = []
for score in scores:
    bonus.append(score + 5)
print(bonus)
```

Output:

```
[75, 90, 95]
```

Bacalah `[score + 5 for score in scores]` dari tengah: untuk setiap `score` di `scores`, masukkan `score + 5` ke list baru.

| Bagian | Artinya |
|---|---|
| `score + 5` | nilai yang dimasukkan ke list baru |
| `for score in scores` | ambil setiap elemen dari `scores` |

## Menyaring dengan `if`

Tambahkan `if` di akhir untuk hanya mengambil elemen yang memenuhi syarat:

```python
scores = [70, 85, 90, 55]
passed = [score for score in scores if score >= 80]
print(passed)
```

Output:

```
[85, 90]
```

## Dengan `range()`

List comprehension juga bisa memakai `range()`:

```python
squares = [n * n for n in range(1, 6)]
print(squares)
```

Output:

```
[1, 4, 9, 16, 25]
```

## Kapan memakainya?

Pakai list comprehension untuk membuat list baru dengan aturan yang singkat, seperti menambah bonus atau menyaring skor. Jika isi loop-nya panjang, misalnya ada beberapa `if` dan `print`, loop biasa lebih mudah dibaca.

## Ingat

- `[hasil for elemen in list]` membuat list baru dari setiap elemen.
- `[hasil for elemen in list if syarat]` hanya mengambil elemen yang memenuhi syarat.
- List comprehension selalu menghasilkan list baru. List aslinya tidak berubah.
