---
id: python-l2-conditionals
title: "Percabangan: if dan else"
order: 2
xp: 20
---

## Coba ini

```python
score = 75

if score >= 70:
    print("Lulus!")
else:
    print("Coba lagi")
```

Output:

```
Lulus!
```

## Cara kerja `if`

`if` memeriksa sebuah kondisi. Jika kondisinya `True`, kode di bawahnya dijalankan. Jika `False`, Python menjalankan kode di bawah `else`.

| Bagian | Fungsinya |
|---|---|
| `if score >= 70:` | Kondisi yang diperiksa. Diakhiri titik dua `:`. |
| `print("Lulus!")` (diawali 4 spasi) | Dijalankan jika kondisinya `True`. |
| `else:` | Pilihan lain jika kondisinya `False`. `else` boleh tidak ditulis. |

## Spasi di awal baris itu penting

Python melihat **spasi di awal baris** untuk tahu baris mana yang termasuk isi `if`. Baris yang diawali 4 spasi (jadi agak masuk ke kanan) adalah isi `if`. Spasi ini disebut **indentasi**:

```python
score = 50

if score >= 70:
    print("Lulus!")
print("Selesai")
```

Output:

```
Selesai
```

`print("Lulus!")` diawali 4 spasi, jadi ia isi `if`. Kondisinya `False`, jadi baris itu dilewati. `print("Selesai")` ditulis rata kiri, jadi bukan isi `if` dan selalu dijalankan.

Lupa memberi spasi di awal baris menyebabkan error:

```python
if score >= 70:
print("Lulus!")  # IndentationError
```

## Lebih dari dua pilihan: `elif`

```python
xp = 120

if xp >= 200:
    print("Level 3")
elif xp >= 100:
    print("Level 2")
else:
    print("Level 1")
```

Output:

```
Level 2
```

Python memeriksa kondisi dari atas ke bawah dan **hanya menjalankan bagian pertama yang kondisinya `True`**. Sisanya dilewati.

## Hati-hati: urutan kondisi

Karena Python berhenti di kondisi pertama yang `True`, periksa kondisi yang paling ketat lebih dulu. Pada contoh di atas, `xp >= 200` harus diperiksa sebelum `xp >= 100`. Jika urutannya dibalik, XP 250 akan masuk ke `Level 2`.

## Ingat

- `if` menjalankan kode hanya jika kondisinya `True`.
- `else` dijalankan jika semua kondisi sebelumnya `False`.
- `elif` menambah pilihan. Hanya bagian pertama yang `True` yang dijalankan.
- Isi `if` ditulis dengan 4 spasi di awal barisnya (indentasi).
