---
id: python-l4-default-parameters
title: Parameter dengan Nilai Default
order: 4
xp: 20
---

## Coba ini

```python
def add_xp(xp, bonus=10):
    return xp + bonus

print(add_xp(50))
print(add_xp(50, 25))
```

Output:

```
60
75
```

## Nilai default

`bonus=10` memberi parameter `bonus` sebuah **nilai default**: nilai yang dipakai jika argumennya tidak dikirim. Dengan begitu, `bonus` boleh dikirim atau tidak.

| Pemanggilan | `xp` | `bonus` | Hasil |
|---|---|---|---|
| `add_xp(50)` | 50 | 10 (default) | 60 |
| `add_xp(50, 25)` | 50 | 25 | 75 |

Parameter tanpa nilai default, seperti `xp`, tetap wajib diisi: `add_xp()` menyebabkan `TypeError`.

## Hati-hati: parameter dengan default ditulis paling akhir

```python
def add_xp(bonus=10, xp):
    return xp + bonus
```

Kode ini langsung ditolak dengan `SyntaxError`. Python mengisi argumen sesuai urutan, jadi parameter yang wajib diisi harus ditulis lebih dulu, baru parameter yang punya nilai default.

## Mengirim argumen dengan nama parameternya

```python
def show_player(name, level=1, xp=0):
    print(f"{name} - Level {level} - {xp} XP")

show_player("Budi")
show_player("Siti", 3, 250)
show_player("Rina", xp=40)
```

Output:

```
Budi - Level 1 - 0 XP
Siti - Level 3 - 250 XP
Rina - Level 1 - 40 XP
```

`xp=40` mengirim argumen **dengan nama parameternya**. Cara ini disebut **keyword argument**. Karena namanya disebut, `level` boleh dilewati dan tetap memakai nilai default-nya, 1. Tanpa nama, `show_player("Rina", 40)` akan memasukkan 40 ke `level`.

## Ingat

- `def add_xp(xp, bonus=10)`: jika `bonus` tidak dikirim, nilainya 10.
- Parameter dengan nilai default ditulis setelah parameter yang wajib diisi.
- Keyword argument, seperti `xp=40`, mengisi parameter sesuai namanya, bukan urutannya.
