---
id: python-l1-f-strings
title: Menyusun Teks dengan f-string
order: 5
xp: 20
---

## Coba ini

```python
name = "Siti"
xp = 120
level = 3

print(f"{name} ada di Level {level} dengan {xp} XP")
```

Output:

```
Siti ada di Level 3 dengan 120 XP
```

## Apa itu f-string?

**f-string** adalah string yang diawali huruf `f` sebelum tanda kutip. Di dalamnya, apa pun yang ditulis di dalam kurung kurawal `{ }` diganti dengan nilainya.

Bandingkan dengan menyambung teks memakai `+`:

```python
name = "Siti"
xp = 120
print("Halo, " + name + "! XP kamu " + str(xp))
print(f"Halo, {name}! XP kamu {xp}")
```

Output:

```
Halo, Siti! XP kamu 120
Halo, Siti! XP kamu 120
```

Dengan f-string, kamu tidak perlu `str()` untuk angka, dan tidak perlu banyak tanda `+`.

## Perhitungan di dalam `{ }`

Di dalam `{ }`, kamu juga bisa menulis perhitungan. Hasilnya yang ditampilkan:

```python
age = 20
xp = 120
print(f"Tahun depan umurmu {age + 1}")
print(f"XP setelah bonus: {xp + 50}")
```

Output:

```
Tahun depan umurmu 21
XP setelah bonus: 170
```

## Mengatur jumlah desimal

Tambahkan `:.1f` di dalam `{ }` untuk menampilkan 1 angka desimal, `:.2f` untuk 2, dan seterusnya:

```python
accuracy = 87.456
price = 12.5
print(f"Akurasi: {accuracy:.1f}")
print(f"Harga: {price:.2f}")
```

Output:

```
Akurasi: 87.5
Harga: 12.50
```

Angkanya dibulatkan, jadi 87.456 menjadi 87.5. Jika desimalnya kurang, ditambahkan angka 0, jadi 12.5 menjadi 12.50.

## Hati-hati: jangan lupa huruf `f`

```python
name = "Siti"
print("Halo, {name}!")   # Halo, {name}!
print(f"Halo, {name}!")  # Halo, Siti!
```

Tanpa huruf `f`, `{name}` dianggap teks biasa dan ditampilkan apa adanya.

## Ingat

- Awali string dengan `f` agar `{nama_variabel}` diganti dengan nilainya.
- Di dalam `{ }` boleh ada perhitungan, seperti `{xp + 50}`.
- `{nilai:.1f}` menampilkan 1 angka desimal, `{nilai:.2f}` 2 angka desimal.
