---
id: python-l6-characters
title: Karakter dan Indeks
order: 1
xp: 20
---

## Coba ini

```python
word = "CodeQuest"

print(word[0])
print(word[-1])
print(len(word))
print(word[0:4])
print(word[4:])
```

Output:

```
C
t
9
Code
Quest
```

## String adalah deretan karakter

**String** (teks) adalah deretan **karakter**: huruf, angka, spasi, atau tanda baca.
Seperti list, setiap karakter punya indeks yang dimulai dari 0.

| Indeks | 0 | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 |
|---|---|---|---|---|---|---|---|---|---|
| Karakter | C | o | d | e | Q | u | e | s | t |

- `word[0]` adalah karakter pertama, dan `word[-1]` karakter terakhir.
- `len(word)` adalah jumlah karakternya. Spasi juga dihitung.

## Mengambil potongan string (slicing)

`word[awal:akhir]` mengambil karakter dari indeks `awal` sampai **sebelum** `akhir`:

| Kode | Hasil | Keterangan |
|---|---|---|
| `word[0:4]` | `Code` | indeks 0, 1, 2, 3 |
| `word[4:]` | `Quest` | dari indeks 4 sampai akhir |
| `word[:4]` | `Code` | dari awal sampai sebelum indeks 4 |
| `word[-5:]` | `Quest` | 5 karakter terakhir |

Sama seperti `range()`, indeks `akhir` **tidak ikut**.

## Menelusuri karakter

```python
word = "kuis"
for ch in word:
    print(ch)
```

Output:

```
k
u
i
s
```

## Hati-hati: isi string tidak bisa diubah

```python
word = "Code"
word[0] = "M"  # TypeError: string tidak bisa diubah
```

Berbeda dengan list, karakter di dalam string tidak bisa diganti satu per satu. Untuk
mengubahnya, buat string baru, misalnya `word = "M" + word[1:]`, yang menghasilkan `Mode`.

## Ingat

- String adalah deretan karakter, dengan indeks yang dimulai dari 0.
- `len(string)` menghitung jumlah karakter, termasuk spasi.
- `string[awal:akhir]` mengambil potongan string. Indeks `akhir` tidak ikut.
- Isi string tidak bisa diubah. Buat string baru jika perlu.
