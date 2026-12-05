---
id: python-l6-methods
title: Method String
order: 2
xp: 20
---

## Coba ini

```python
answer = "  PyThOn  "
clean = answer.strip().lower()

print(clean)
print(clean == "python")
```

Output:

```
python
True
```

## Method untuk mengolah string

**Method** adalah fungsi yang dipanggil dari sebuah nilai dengan tanda titik, seperti `answer.lower()`. Kamu sudah memakai satu di Level 5: `scores.append()`.

| Method | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `upper()` | semua huruf menjadi kapital | `"kuis".upper()` | `KUIS` |
| `lower()` | semua huruf menjadi kecil | `"KUIS".lower()` | `kuis` |
| `strip()` | membuang spasi di awal dan akhir | `"  hai  ".strip()` | `hai` |
| `replace(a, b)` | mengganti `a` dengan `b` | `"saya suka C".replace("C", "Java")` | `saya suka Java` |
| `count(x)` | menghitung berapa kali `x` muncul | `"banana".count("a")` | `3` |
| `startswith(x)` | apakah string diawali `x` | `"CodeQuest".startswith("Code")` | `True` |

`answer.strip().lower()` menjalankan dua method berurutan: buang spasi dulu, lalu ubah menjadi huruf kecil. Ini cara yang bagus untuk memeriksa jawaban kuis, karena pengguna sering mengetik spasi atau huruf kapital tanpa sengaja.

## Mencari substring di dalam string

**Substring** adalah potongan dari sebuah string, misalnya `"Python"` di dalam `"Belajar Python Dasar"`. Operator `in` juga bisa memeriksa apakah sebuah substring ada di dalam string lain:

```python
title = "Belajar Python Dasar"
print("Python" in title)  # True
print("Java" in title)    # False
```

## Memecah string: `split()`

```python
languages = "Python,Java,C"
parts = languages.split(",")
print(parts)
print(len(parts))
```

Output:

```
['Python', 'Java', 'C']
3
```

`split(",")` memecah string di setiap koma dan menghasilkan **list**. Tanpa argumen, `split()` memecah di setiap spasi.

## Menggabungkan isi list: `join()`

`join()` adalah kebalikan dari `split()`. Method ini menggabungkan isi list menjadi satu string:

```python
badges = ["Pemula", "Rajin", "Juara"]
print(", ".join(badges))
```

Output:

```
Pemula, Rajin, Juara
```

String sebelum `.join` (di sini `", "`) dipakai sebagai pemisah di antara setiap elemen.

## Hati-hati: method tidak mengubah string aslinya

```python
word = "kuis"
word.upper()
print(word)          # kuis, bukan KUIS

word = word.upper()
print(word)          # KUIS
```

Karena isi string tidak bisa diubah, method string selalu menghasilkan **string baru**. Simpan hasilnya ke variabel jika ingin memakainya.

## Ingat

- `upper()`, `lower()`, dan `strip()` membantu menyamakan string sebelum dibandingkan.
- `substring in string` memeriksa apakah sebuah substring ada di dalam string lain.
- `split()` memecah string menjadi list, dan `pemisah.join(list)` menggabungkannya kembali.
- Method string menghasilkan string baru. Simpan hasilnya: `word = word.upper()`.
