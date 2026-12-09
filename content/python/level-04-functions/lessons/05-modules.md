---
id: python-l4-modules
title: "Modul: math dan random"
order: 5
xp: 20
---

## Coba ini

```python
import math

print(math.sqrt(49))
print(math.floor(7.8))
print(math.ceil(7.2))
```

Output:

```
7.0
7
8
```

## Apa itu modul?

**Modul** adalah kumpulan fungsi siap pakai yang sudah ditulis orang lain. Python punya banyak modul bawaan, tetapi modul harus dimuat dulu dengan `import` sebelum fungsinya bisa dipakai. Setelah itu, panggil fungsinya dengan nama modul dan titik: `math.sqrt(49)`.

| Fungsi dari `math` | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `math.sqrt(x)` | akar kuadrat | `math.sqrt(16)` | `4.0` |
| `math.floor(x)` | membulatkan ke bawah | `math.floor(7.8)` | `7` |
| `math.ceil(x)` | membulatkan ke atas | `math.ceil(7.2)` | `8` |
| `math.pi` | nilai π | `math.pi` | `3.141592653589793` |

`math.ceil` berguna saat sisa sekecil apa pun tetap butuh tempat. Misalnya 23 soal yang dibagi ke halaman berisi 5 soal butuh `math.ceil(23 / 5)` = 5 halaman, karena 3 soal terakhir tetap butuh satu halaman sendiri.

## Angka acak dengan `random`

```python
import random

dice = random.randint(1, 6)
print(dice)
```

Contoh output (angkanya bisa berbeda setiap kali dijalankan):

```
4
```

`random.randint(a, b)` menghasilkan angka bulat acak dari `a` sampai `b`, **termasuk** `b`. Angka acak membuat game terasa berbeda setiap kali dimainkan, misalnya untuk dadu atau hadiah kejutan.

## Memuat satu fungsi saja: `from ... import`

```python
from math import sqrt

print(sqrt(81))
```

Output:

```
9.0
```

Dengan `from math import sqrt`, fungsinya bisa dipanggil langsung sebagai `sqrt(81)`, tanpa `math.` di depannya.

## Hati-hati: lupa `import`

```python
print(math.sqrt(16))  # NameError: name 'math' is not defined
```

Tanpa `import math`, Python tidak mengenal nama `math`. Tulis `import` di baris paling atas program, agar semua kode di bawahnya bisa memakainya.

## Ingat

- `import math` memuat modul, lalu fungsinya dipanggil dengan `math.nama_fungsi()`.
- `math.sqrt`, `math.floor`, dan `math.ceil` menghitung akar, membulatkan ke bawah, dan membulatkan ke atas.
- `random.randint(a, b)` menghasilkan angka acak dari `a` sampai `b`.
- `from math import sqrt` memuat satu fungsi, yang lalu bisa dipanggil tanpa `math.`.
