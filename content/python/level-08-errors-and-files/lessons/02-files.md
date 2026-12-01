---
id: python-l8-files
title: Membaca dan Menulis File
order: 2
xp: 20
---

## Coba ini

```python
with open("scores.txt", "w") as f:
    f.write("Budi,120\n")
    f.write("Siti,95\n")

with open("scores.txt", "r") as f:
    for line in f:
        print(line.strip())
```

Output:

```
Budi,120
Siti,95
```

## Kenapa file?

Variabel hilang saat program selesai. Agar data seperti skor atau progres tetap ada
saat program dijalankan lagi, simpan ke **file**. File-nya dibuat di folder yang sama
dengan programmu.

## Membuka file

`open("nama_file", mode)` membuka sebuah file. Mode menentukan apa yang akan dilakukan:

| Mode | Artinya |
|---|---|
| `"r"` | membaca (read). Ini mode bawaan jika mode tidak ditulis. |
| `"w"` | menulis (write). **Isi lama dihapus**, atau file baru dibuat. |
| `"a"` | menambah (append). Isi baru ditambahkan di akhir file. |

`with open(...) as f:` membuka file sebagai `f`, dan **otomatis menutupnya** setelah
blok `with` selesai. Biasakan selalu memakai `with`.

## Menulis ke file

- `f.write(teks)` menulis teks ke file.
- `write` **tidak** otomatis pindah baris, jadi tambahkan `"\n"` di akhir.
- `write` hanya menerima teks. Ubah angka dulu: `f.write(str(score) + "\n")`.

## Membaca file

| Kode | Hasilnya |
|---|---|
| `f.read()` | seluruh isi file sebagai satu teks |
| `f.readlines()` | list berisi setiap baris |
| `for line in f:` | menelusuri baris satu per satu |

Setiap baris yang dibaca masih berakhiran `"\n"`. Pakai `line.strip()` untuk membuangnya.

## Hati-hati: mode `"w"` menghapus isi lama

```python
with open("log.txt", "w") as f:
    f.write("Kuis 1 selesai\n")

with open("log.txt", "w") as f:
    f.write("Kuis 2 selesai\n")

with open("log.txt") as f:
    print(f.read().strip())
```

Output:

```
Kuis 2 selesai
```

Setiap kali dibuka dengan `"w"`, isi lama dihapus. Untuk menambah data tanpa menghapus
yang lama, pakai mode `"a"`.

## Ingat

- `with open(nama, mode) as f:` membuka file dan menutupnya otomatis.
- `"r"` untuk membaca, `"w"` untuk menulis ulang, dan `"a"` untuk menambah di akhir.
- `write` butuh teks dan tidak otomatis pindah baris: tambahkan `"\n"`.
- Buang `"\n"` dari baris yang dibaca dengan `strip()`.
