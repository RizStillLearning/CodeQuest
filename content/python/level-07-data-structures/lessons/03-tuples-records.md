---
id: python-l7-tuples-records
title: Tuple dan Data Pemain
order: 3
xp: 20
---

## Coba ini

```python
players = [
    {"name": "Budi", "xp": 120},
    {"name": "Siti", "xp": 150},
    {"name": "Rina", "xp": 90},
]

best = players[0]
for p in players:
    if p["xp"] > best["xp"]:
        best = p

print("Juara:", best["name"], "dengan", best["xp"], "XP")
```

Output:

```
Juara: Siti dengan 150 XP
```

## List berisi dictionary

Setiap pemain punya beberapa data (nama dan XP), jadi setiap pemain disimpan sebagai
satu dictionary. Semua pemain dikumpulkan di dalam satu list.

| Kode | Hasil |
|---|---|
| `players[1]` | `{'name': 'Siti', 'xp': 150}` |
| `players[1]["name"]` | `Siti` |
| `len(players)` | `3` |

Mencari juaranya memakai cara yang sama seperti di Level 5: mulai dari elemen pertama,
lalu bandingkan satu per satu. Bedanya, yang dibandingkan adalah `p["xp"]`.

## Tuple

**Tuple** mirip list, tetapi ditulis dengan **kurung biasa** `( )`, dan isinya **tidak
bisa diubah** setelah dibuat:

```python
player = ("Budi", 120)
print(player[0])
print(player[1])
```

Output:

```
Budi
120
```

```python
player = ("Budi", 120)
player[1] = 200  # TypeError: isi tuple tidak bisa diubah
```

Pakai tuple untuk data yang memang tidak akan berubah.

## Membongkar tuple (unpacking)

Isi tuple bisa langsung dimasukkan ke beberapa variabel sekaligus:

```python
name, xp = ("Budi", 120)
print(name)
print(xp)
```

Output:

```
Budi
120
```

Ini berguna untuk fungsi yang mengembalikan **lebih dari satu nilai**:

```python
def min_max(scores):
    return min(scores), max(scores)

low, high = min_max([70, 95, 80])
print("Terendah:", low)
print("Tertinggi:", high)
```

Output:

```
Terendah: 70
Tertinggi: 95
```

`return min(scores), max(scores)` sebenarnya mengembalikan satu tuple berisi dua nilai.

## Ingat

- Simpan data beberapa pemain sebagai list berisi dictionary.
- Tuple ditulis dengan `( )` dan isinya tidak bisa diubah.
- `a, b = tuple` memasukkan isi tuple ke beberapa variabel sekaligus.
- Fungsi bisa mengembalikan beberapa nilai sebagai tuple: `return a, b`.
