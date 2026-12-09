---
id: python-l9-inheritance
title: Inheritance
order: 4
xp: 20
---

## Coba ini

```python
class Player:
    def __init__(self, name):
        self.name = name
        self.xp = 0

    def add_xp(self, amount):
        self.xp += amount

class Mentor(Player):
    def __init__(self, name):
        super().__init__(name)
        self.helped = 0

    def help(self):
        self.helped += 1
        self.add_xp(5)

siti = Mentor("Siti")
siti.add_xp(20)
siti.help()
print(siti.name, siti.xp, siti.helped)
```

Output:

```
Siti 25 1
```

## Mewarisi class yang sudah ada

Seorang mentor juga seorang pemain: punya nama, punya XP, dan bisa menambah XP. Bedanya, mentor juga bisa membantu pemain lain. Daripada menulis ulang semuanya, `class Mentor(Player)` membuat `Mentor` **mewarisi** semua method milik `Player`. Ini disebut **inheritance**.

| Istilah | Di contoh |
|---|---|
| **superclass** (class induk) | `Player` |
| **subclass** (class anak) | `Mentor` |

Itulah kenapa `siti.add_xp(20)` bisa dipanggil, walaupun `add_xp` tidak ditulis di dalam `Mentor`.

## `super().__init__()`: menjalankan `__init__` milik superclass

`Mentor` punya `__init__` sendiri untuk membuat atribut `helped`. `__init__` ini menggantikan milik `Player`, jadi `name` dan `xp` tidak dibuat, kecuali `__init__` milik `Player` dijalankan juga. Itulah tugas `super().__init__(name)`.

Tanpa baris itu, `self.add_xp(5)` berhenti dengan `AttributeError: 'Mentor' object has no attribute 'xp'`. Jika subclass tidak menulis `__init__` sama sekali, Python otomatis memakai `__init__` milik superclass.

## Override: menulis ulang method

Subclass boleh menulis ulang method milik superclass dengan nama yang sama. Ini disebut **override**:

```python
class Player:
    def __init__(self, name):
        self.name = name

    def role(self):
        return "Pemain"

class Mentor(Player):
    def role(self):
        return "Mentor"

players = [Player("Budi"), Mentor("Siti")]
for p in players:
    print(p.name, "-", p.role())
```

Output:

```
Budi - Pemain
Siti - Mentor
```

Loop yang sama memanggil `p.role()`, tetapi hasilnya berbeda sesuai object-nya: `Player` memakai `role()` miliknya, dan `Mentor` memakai versi yang ditulis ulang. `Mentor` di sini tidak punya `__init__`, jadi `Mentor("Siti")` memakai `__init__` milik `Player`.

## Ingat

- `class Mentor(Player)` membuat subclass `Mentor` mewarisi semua method milik superclass-nya, `Player`.
- Jika subclass punya `__init__` sendiri, panggil `super().__init__(...)` agar atribut milik superclass ikut dibuat.
- Override: tulis ulang method superclass dengan nama yang sama di subclass.
