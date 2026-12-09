---
id: python-l11-sort-and-sorted
title: Mengurutkan dengan sort dan sorted
order: 3
xp: 20
---

## Coba ini

```python
scores = [70, 95, 60, 85]
scores.sort()
print(scores)

names = ["Siti", "Budi", "Rina"]
print(sorted(names))
print(names)
```

Output:

```
[60, 70, 85, 95]
['Budi', 'Rina', 'Siti']
['Siti', 'Budi', 'Rina']
```

## `sort()` dan `sorted()`

Kamu tidak perlu menulis bubble sort setiap kali ingin mengurutkan. Python sudah menyediakan dua cara:

| | `scores.sort()` | `sorted(scores)` |
|---|---|---|
| Jenisnya | method milik list | fungsi bawaan |
| List aslinya | **diubah** | tidak berubah |
| Hasilnya | `None` | list baru yang sudah urut |

Teks diurutkan sesuai abjad, seperti di kamus. Pada contoh di atas, `sorted(names)` menghasilkan list baru, jadi `names` tetap dalam urutan aslinya.

## Dari besar ke kecil: `reverse=True`

```python
scores = [70, 95, 60, 85]
print(sorted(scores, reverse=True))
```

Output:

```
[95, 85, 70, 60]
```

`reverse=True` adalah keyword argument, seperti yang kamu pelajari di Level 4. `scores.sort(reverse=True)` juga bisa dipakai.

## Mengurutkan data pemain dengan `key`

Bagaimana mengurutkan list berisi dictionary? Python tidak tahu mana yang harus dibandingkan: nama atau XP? Parameter `key` menerima sebuah **fungsi** yang mengambil nilai yang dibandingkan dari setiap elemen:

```python
players = [
    {"name": "Budi", "xp": 120},
    {"name": "Siti", "xp": 250},
    {"name": "Rina", "xp": 180},
]

def get_xp(player):
    return player["xp"]

ranking = sorted(players, key=get_xp, reverse=True)
for i in range(len(ranking)):
    player = ranking[i]
    print(f"{i + 1}. {player['name']} - {player['xp']} XP")
```

Output:

```
1. Siti - 250 XP
2. Rina - 180 XP
3. Budi - 120 XP
```

`key=get_xp` mengirim fungsinya sendiri, **tanpa** tanda kurung. Python memanggil `get_xp` untuk setiap pemain, lalu mengurutkan pemain berdasarkan hasilnya, yaitu XP mereka. Beginilah papan peringkat disusun.

## Hati-hati: hasil `sort()` adalah `None`

```python
scores = [70, 95, 60]
scores = scores.sort()
print(scores)  # None
```

`sort()` mengurutkan list-nya langsung dan mengembalikan `None`. Menyimpan hasilnya ke `scores` justru membuang list-nya. Tulis `scores.sort()` saja, atau `scores = sorted(scores)`.

## Ingat

- `list.sort()` mengurutkan list aslinya, dan hasilnya `None`.
- `sorted(list)` menghasilkan list baru yang sudah urut, dan list aslinya tidak berubah.
- `reverse=True` mengurutkan dari besar ke kecil.
- `key=fungsi` menentukan nilai yang dibandingkan dari setiap elemen, misalnya XP setiap pemain.
