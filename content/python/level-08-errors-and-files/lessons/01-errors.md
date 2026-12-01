---
id: python-l8-errors
title: Menangani Error dengan try dan except
order: 1
xp: 20
---

## Coba ini

```python
try:
    age = int(input("Berapa umurmu? "))
    print("Tahun depan umurmu", age + 1)
except ValueError:
    print("Umur harus berupa angka.")
```

Output, jika kamu mengetik `dua puluh`:

```
Berapa umurmu? dua puluh
Umur harus berupa angka.
```

## Cara kerja `try` dan `except`

Di Level 3, `int(input())` membuat program berhenti dengan `ValueError` jika pengguna
mengetik sesuatu yang bukan angka. Dengan `try` dan `except`, kamu bisa **menangkap**
error itu dan menangani dengan cara yang lebih ramah.

| Bagian | Fungsinya |
|---|---|
| `try:` | Kode yang mungkin menyebabkan error. |
| `except ValueError:` | Dijalankan jika terjadi `ValueError` di dalam `try`. |

Jika terjadi error di dalam `try`, Python **langsung melompat** ke `except`. Baris di
dalam `try` setelah baris yang error tidak dijalankan. Jika tidak ada error, bagian
`except` dilewati.

## Jenis-jenis error

| Error | Biasanya terjadi saat |
|---|---|
| `ValueError` | mengubah teks yang bukan angka: `int("abc")` |
| `TypeError` | memakai tipe yang salah: `"5" + 5` |
| `ZeroDivisionError` | membagi dengan nol: `10 / 0` |
| `IndexError` | indeks di luar list: `scores[10]` |
| `KeyError` | key tidak ada di dictionary |
| `FileNotFoundError` | membuka file yang tidak ada |

Tulis jenis error yang kamu harapkan setelah `except`. Hindari `except:` tanpa jenis
error, karena itu juga menyembunyikan kesalahan lain yang seharusnya kamu perbaiki.

## Ulangi sampai inputnya benar

Gabungkan dengan `while True` dari Level 3:

```python
while True:
    try:
        age = int(input("Berapa umurmu? "))
        break
    except ValueError:
        print("Masukkan angka, ya.")

print("Umurmu", age)
```

Output, jika kamu mengetik `abc`, lalu `20`:

```
Berapa umurmu? abc
Masukkan angka, ya.
Berapa umurmu? 20
Umurmu 20
```

Jika `int()` berhasil, `break` menghentikan perulangan. Jika gagal, `break` dilewati,
pesannya ditampilkan, dan pertanyaannya diulang.

## Ingat

- Tulis kode yang mungkin error di dalam `try`, dan cara menanganinya di dalam `except`.
- Saat error terjadi, Python langsung melompat ke `except`.
- Tulis jenis errornya, misalnya `except ValueError:`.
- Gabungkan dengan `while True` untuk mengulang sampai inputnya benar.
