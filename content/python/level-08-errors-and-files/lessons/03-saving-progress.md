---
id: python-l8-saving-progress
title: Menyimpan dan Memuat Progres
order: 3
xp: 20
---

## Coba ini

```python
xp = {"Budi": 120, "Siti": 95}

with open("xp.txt", "w") as f:
    for name, value in xp.items():
        f.write(f"{name},{value}\n")

loaded = {}
with open("xp.txt") as f:
    for line in f:
        name, value = line.strip().split(",")
        loaded[name] = int(value)

print(loaded)
```

Output:

```
{'Budi': 120, 'Siti': 95}
```

## Menyimpan dictionary ke file

Setiap pasangan disimpan sebagai satu baris dengan format `nama,xp`. Isi `xp.txt` menjadi:

```
Budi,120
Siti,95
```

## Memuat kembali

Untuk setiap baris:

| Langkah | Kode | Hasil untuk baris pertama |
|---|---|---|
| Buang `"\n"` | `line.strip()` | `"Budi,120"` |
| Pecah di koma | `.split(",")` | `["Budi", "120"]` |
| Bongkar ke dua variabel | `name, value = ...` | `name = "Budi"`, `value = "120"` |
| Ubah ke angka | `int(value)` | `120` |

Semua yang dibaca dari file adalah **teks**. Jangan lupa `int()` sebelum memakai angkanya.

## File yang belum ada

Saat program pertama kali dijalankan, file progresnya belum ada. Membukanya untuk
dibaca menyebabkan `FileNotFoundError`. Tangani dengan `try` dan `except`:

```python
try:
    with open("progress.txt") as f:
        print(f.read())
except FileNotFoundError:
    print("Belum ada progres tersimpan. Ayo mulai dari Level 1!")
```

Output, jika `progress.txt` belum ada:

```
Belum ada progres tersimpan. Ayo mulai dari Level 1!
```

## Ingat

- Simpan setiap data sebagai satu baris, misalnya `nama,xp`.
- Muat kembali dengan `strip()`, `split(",")`, dan `int()`.
- Data dari file selalu berupa teks.
- Tangani `FileNotFoundError` untuk file yang mungkin belum ada.
