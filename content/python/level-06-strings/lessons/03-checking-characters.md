---
id: python-l6-checking-characters
title: Memeriksa Jenis Karakter
order: 3
xp: 20
---

## Coba ini

```python
code = "Kuis2026"
print(code.isalpha())
print(code[4:].isdigit())
print(code[0].isupper())
```

Output:

```
False
True
True
```

## Method pemeriksa

Method ini memeriksa jenis karakter di sebuah string, dan hasilnya selalu `True` atau `False`:

| Method | `True` jika semua karakternya | Contoh | Hasil |
|---|---|---|---|
| `isdigit()` | angka | `"2026".isdigit()` | `True` |
| `isalpha()` | huruf | `"Kuis".isalpha()` | `True` |
| `isalnum()` | huruf atau angka | `"Kuis2026".isalnum()` | `True` |
| `isupper()` | huruf kapital | `"OK".isupper()` | `True` |
| `islower()` | huruf kecil | `"ok".islower()` | `True` |
| `isspace()` | spasi | `"   ".isspace()` | `True` |

Pada contoh di atas, `"Kuis2026"` berisi angka, jadi `isalpha()` bernilai `False`. Potongannya, `code[4:]`, adalah `"2026"`, jadi `isdigit()` bernilai `True`.

## Menghitung jenis karakter

Method ini juga bisa dipakai untuk satu karakter. Telusuri string-nya dengan `for`, lalu periksa setiap karakter:

```python
password = "Kode123!"
letters = 0
digits = 0
others = 0

for char in password:
    if char.isalpha():
        letters += 1
    elif char.isdigit():
        digits += 1
    else:
        others += 1

print(letters, digits, others)
```

Output:

```
4 3 1
```

## Memeriksa input sebelum diubah ke angka

`int("20a")` membuat program berhenti dengan error. Dengan `isdigit()`, kamu bisa memeriksanya lebih dulu:

```python
age = "20a"
if age.isdigit():
    print(int(age) + 1)
else:
    print("Masukkan angka saja")
```

Output:

```
Masukkan angka saja
```

## Hati-hati: tanda minus dan string kosong

`isdigit()` hanya memeriksa apakah setiap karakternya angka 0 sampai 9. Tanda `-` bukan angka, jadi `"-5".isdigit()` bernilai `False`, walaupun `int("-5")` berhasil. String kosong juga selalu `False`: `"".isdigit()` dan `"".isalpha()` sama-sama `False`.

## Ingat

- `isdigit()`, `isalpha()`, dan `isalnum()` memeriksa apakah semua karakternya angka, huruf, atau huruf dan angka.
- `isupper()` dan `islower()` memeriksa huruf kapital dan huruf kecil.
- Telusuri string dengan `for` untuk memeriksa karakternya satu per satu.
- `"-5".isdigit()` dan `"".isdigit()` bernilai `False`.
