---
id: python-l6-formatting
title: Menyusun String dengan f-string
order: 3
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

**f-string** adalah string yang diawali huruf `f` sebelum tanda kutip. Di dalamnya,
apa pun yang ditulis di dalam kurung kurawal `{ }` diganti dengan nilainya.

Bandingkan dengan cara lama:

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

Dengan f-string, kamu tidak perlu `str()` dan tidak perlu banyak tanda `+`.

## Perhitungan di dalam `{ }`

Di dalam `{ }`, kamu juga bisa menulis perhitungan atau memanggil fungsi:

```python
scores = [80, 95, 70]
print(f"Jumlah kuis: {len(scores)}")
print(f"Total XP setelah bonus: {sum(scores) + 50}")
```

Output:

```
Jumlah kuis: 3
Total XP setelah bonus: 295
```

## Mengatur jumlah desimal

Tambahkan `:.1f` di dalam `{ }` untuk menampilkan 1 angka desimal, `:.2f` untuk 2, dan seterusnya:

```python
average = 245 / 3
print(average)
print(f"Rata-rata: {average:.1f}")
```

Output:

```
81.66666666666667
Rata-rata: 81.7
```

Angkanya dibulatkan, jadi 81.666... menjadi 81.7.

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

## Ingat

- Awali string dengan `f` agar `{nama_variabel}` diganti dengan nilainya.
- Di dalam `{ }` boleh ada perhitungan, seperti `{xp + 50}`.
- `{nilai:.1f}` menampilkan 1 angka desimal.
- `pemisah.join(list)` menggabungkan isi list menjadi satu string.
