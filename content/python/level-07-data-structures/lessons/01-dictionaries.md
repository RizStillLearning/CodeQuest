---
id: python-l7-dictionaries
title: Dictionary
order: 1
xp: 20
---

## Coba ini

```python
xp = {"Budi": 120, "Siti": 95}

print(xp["Budi"])
xp["Rina"] = 50
xp["Siti"] = 100
print(xp)
print(len(xp))
```

Output:

```
120
{'Budi': 120, 'Siti': 100, 'Rina': 50}
3
```

## Apa itu dictionary?

**Dictionary** (`dict`) menyimpan data **berpasangan**: setiap **key** (kunci) punya sebuah **value** (nilai). Ditulis di dalam kurung kurawal `{ }`, dengan format `key: value`.

| Key | Value |
|---|---|
| `"Budi"` | `120` |
| `"Siti"` | `95` |

List mengambil nilai dengan **indeks** (`scores[0]`), sedangkan dictionary mengambil nilai dengan **key** (`xp["Budi"]`). Dictionary cocok untuk data seperti "XP milik siapa".

## Menambah dan mengubah nilai

| Kode | Fungsinya |
|---|---|
| `xp["Rina"] = 50` | Key `"Rina"` belum ada, jadi pasangan baru ditambahkan. |
| `xp["Siti"] = 100` | Key `"Siti"` sudah ada, jadi nilainya diganti. |
| `del xp["Rina"]` | Menghapus key `"Rina"` beserta nilainya. |

Setiap key hanya boleh muncul **sekali** di dalam dictionary.

## Memeriksa key

```python
xp = {"Budi": 120, "Siti": 95}
print("Budi" in xp)  # True
print("Dewi" in xp)  # False
```

`in` pada dictionary memeriksa **key**-nya, bukan value-nya.

## Hati-hati: key yang tidak ada

```python
xp = {"Budi": 120}
print(xp["Dewi"])  # KeyError: 'Dewi'
```

Mengambil key yang tidak ada menyebabkan `KeyError`. Pakai `get()` agar aman:

```python
xp = {"Budi": 120}
print(xp.get("Budi", 0))  # 120
print(xp.get("Dewi", 0))  # 0
```

`get(key, default)` mengembalikan nilai milik key itu, atau nilai `default` jika key-nya tidak ada.

## Ingat

- Dictionary menyimpan pasangan `key: value` di dalam `{ }`.
- Ambil nilai dengan `dict[key]`. Tambah atau ubah dengan `dict[key] = nilai`.
- `key in dict` memeriksa apakah sebuah key ada.
- `dict.get(key, default)` aman dipakai untuk key yang mungkin tidak ada.
