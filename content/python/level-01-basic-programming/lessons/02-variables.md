---
id: python-l1-variables
title: Variabel
order: 2
xp: 20
---

## Coba ini

```python
name = "Budi"
age = 20
print(name)
print(age)
```

Output:

```
Budi
20
```

## Apa itu variabel?

**Variabel** adalah kotak berlabel yang menyimpan sebuah nilai. `name = "Budi"` artinya: buat kotak bernama `name`, lalu masukkan `"Budi"` ke dalamnya.

Tanda `=` artinya **"simpan nilai ini"**, bukan "sama dengan".

## Mengubah nilai

Variabel bisa diberi nilai baru. Nilai lama akan diganti.

```python
score = 10
score = 15
print(score)  # 15
```

Kamu bisa memakai nilai variabel saat ini untuk menghitung nilai barunya:

```python
xp = 50
xp = xp + 10
print(xp)  # 60
```

## Aturan penamaan

| Boleh | Tidak boleh |
|---|---|
| `total_xp` | `total xp` (tidak boleh ada spasi) |
| `level2` | `2level` (tidak boleh diawali angka) |
| `user_name` | `user-name` (tidak boleh ada tanda hubung) |

Nama variabel **membedakan huruf besar dan kecil**: `Age` dan `age` adalah dua variabel yang berbeda. Gaya penulisan Python memakai huruf kecil yang disambung dengan `_`, seperti `total_xp`.

## Konstanta

Beberapa nilai tidak pernah berubah selama program berjalan, seperti jumlah nyawa maksimal di sebuah kuis. Nilai seperti ini disimpan di **konstanta**, yang namanya ditulis dengan huruf kapital semua:

```python
MAX_HEARTS = 3
hearts = MAX_HEARTS
hearts = hearts - 1
print(hearts)
print(MAX_HEARTS)
```

Output:

```
2
3
```

`hearts` berkurang, tetapi `MAX_HEARTS` tetap 3. Python sebenarnya tetap mengizinkan konstanta diubah, tetapi nama berhuruf kapital memberi tahu siapa pun yang membaca kodenya: nilai ini jangan diubah. Jika aturannya berubah, misalnya nyawa maksimal menjadi 5, cukup ganti satu baris itu.

## Ingat

- `=` menyimpan nilai ke dalam variabel.
- Nilai baru menggantikan nilai lama.
- Nama variabel tidak boleh mengandung spasi atau diawali angka.
- Nilai yang tidak boleh berubah disimpan di konstanta, dengan nama berhuruf kapital: `MAX_HEARTS = 3`.
