---
id: python-l1-input
title: Input dari Pengguna
order: 4
xp: 20
---

## Coba ini

```python
name = input()
age = int(input())

print("Halo, " + name + "!")
print("Tahun depan umurmu " + str(age + 1))
```

Input yang diketik pengguna:

```
Budi
20
```

Output:

```
Halo, Budi!
Tahun depan umurmu 21
```

## Cara kerja `input()`

`input()` **menunggu** pengguna mengetik sesuatu lalu menekan Enter. Apa yang diketik menjadi nilainya, jadi bisa langsung disimpan ke variabel.

Setiap `input()` membaca **satu baris**. Pada contoh di atas, `input()` pertama membaca `Budi`, dan `input()` kedua membaca `20`.

| Kode | Fungsinya |
|---|---|
| `name = input()` | Membaca satu baris, lalu menyimpannya ke `name`. |
| `input("Siapa namamu? ")` | Sama, tetapi menampilkan pertanyaan dulu. |

## Hasil `input()` selalu teks

Walaupun pengguna mengetik angka, `input()` selalu menghasilkan `str`. Ubah dulu dengan `int()` atau `float()` sebelum berhitung:

| Kode | Pengguna mengetik | Isi variabelnya |
|---|---|---|
| `name = input()` | `Budi` | `"Budi"` (`str`) |
| `age = int(input())` | `20` | `20` (`int`) |
| `height = float(input())` | `1.75` | `1.75` (`float`) |

Tanpa `int()`, `age + 1` menyebabkan `TypeError`, karena `"20"` adalah teks.

## Input di soal Tulis Kode

Di soal Tulis Kode, kamu tidak mengetik saat programnya berjalan. Inputnya sudah ditulis lebih dulu di kotak **Input** di bawah editor, satu baris untuk setiap `input()`. Ganti isinya, lalu tekan **Jalankan** untuk mencoba input lain.

Saat jawabanmu dikirim, programmu dijalankan dengan contoh input dari soal, lalu sekali lagi dengan input lain. Jadi hitung outputnya dari input yang dibaca, jangan menuliskan hasilnya langsung.

Di soal Tulis Kode, tulis `input()` tanpa pertanyaan. Pertanyaan di dalam `input()` ikut tampil di output, sehingga outputmu tidak sama lagi dengan yang diharapkan.

## Ingat

- `input()` membaca satu baris yang diketik pengguna.
- Hasil `input()` selalu teks (`str`), walaupun yang diketik angka.
- Ubah ke angka dengan `int(input())` atau `float(input())`.
