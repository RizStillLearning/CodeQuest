---
id: python-l7-sets
title: Set
order: 4
xp: 20
---

## Coba ini

```python
logins = ["Budi", "Siti", "Budi", "Rina", "Siti"]
players = set(logins)

print(len(logins))
print(len(players))
print("Rina" in players)
```

Output:

```
5
3
True
```

## Apa itu set?

**Set** adalah kumpulan nilai yang **tidak punya duplikat**. Nilai yang sama hanya disimpan sekali. Pada contoh di atas, Budi dan Siti login dua kali, tetapi set `players` hanya menyimpan setiap nama sekali, jadi isinya 3 nama.

| | List | Set |
|---|---|---|
| Ditulis dengan | `[1, 2, 2]` | `{1, 2}` |
| Boleh ada duplikat? | Ya | Tidak |
| Punya urutan dan indeks? | Ya | Tidak |
| Cocok untuk | menyimpan data sesuai urutan | membuang duplikat dan memeriksa keanggotaan |

`set(list)` membuat set dari sebuah list, dan `len(set(list))` adalah cara singkat untuk menghitung berapa nilai yang berbeda.

## Menambah dan menghapus

```python
badges = {"Pemula"}
badges.add("Rajin")
badges.add("Rajin")
badges.discard("Pemula")

print(len(badges))
print("Rajin" in badges)
```

Output:

```
1
True
```

`add()` menambahkan nilai, tetapi nilai yang sudah ada tidak ditambahkan lagi. `discard()` menghapus nilai, dan tidak apa-apa jika nilainya tidak ada.

## Membandingkan dua set

```python
monday = {"Budi", "Siti", "Rina"}
tuesday = {"Siti", "Andi"}

print(len(monday & tuesday))
print(len(monday | tuesday))
print("Budi" in monday - tuesday)
```

Output:

```
1
4
True
```

| Operator | Hasilnya | Contoh di atas |
|---|---|---|
| `a & b` | nilai yang ada di `a` **dan** di `b` | Siti |
| `a \| b` | semua nilai dari `a` dan `b`, tanpa duplikat | Budi, Siti, Rina, Andi |
| `a - b` | nilai di `a` yang tidak ada di `b` | Budi, Rina |

## Hati-hati: set tidak punya urutan

Set tidak menyimpan urutan, jadi `print(players)` bisa menampilkan namanya dalam urutan yang berbeda setiap kali program dijalankan, dan `players[0]` menyebabkan `TypeError`. Pakai `in`, `len()`, atau `for` untuk memakai isinya.

`{}` membuat dictionary kosong, bukan set kosong. Untuk set kosong, tulis `set()`.

## Ingat

- Set menyimpan setiap nilai sekali saja, tanpa urutan dan tanpa indeks.
- `set(list)` membuang duplikat dari list, dan `len(set(list))` menghitung nilai yang berbeda.
- `add()` menambah dan `discard()` menghapus nilai.
- `&`, `|`, dan `-` mencari nilai yang sama, menggabungkan, dan mencari selisih dua set.
- Set kosong ditulis `set()`, bukan `{}`.
