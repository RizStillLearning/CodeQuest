---
id: python-l9-methods
title: Method
order: 2
xp: 20
---

## Coba ini

```python
class Player:
    def __init__(self, name):
        self.name = name
        self.xp = 0

    def add_xp(self, amount):
        if amount > 0:
            self.xp += amount

    def info(self):
        return f"{self.name} punya {self.xp} XP"

rina = Player("Rina")
rina.add_xp(50)
rina.add_xp(-100)
print(rina.info())
```

Output:

```
Rina punya 50 XP
```

## Method: fungsi milik object

**Method** adalah fungsi yang ditulis di dalam class. Method dipanggil lewat object-nya,
seperti `rina.add_xp(50)`, dan bisa memakai atribut object itu lewat `self`.

- Parameter **pertama** setiap method selalu `self`.
- Saat kamu memanggil `rina.add_xp(50)`, Python otomatis mengisi `self` dengan `rina`,
  dan `amount` dengan `50`.
- Di dalam method, pakai `self.xp` untuk atribut milik object, bukan `xp` saja.

Pada contoh di atas, `add_xp` menolak jumlah negatif, jadi `rina.add_xp(-100)` tidak
mengubah apa-apa. Dengan method, aturan seperti ini cukup ditulis sekali di dalam class.

## Hati-hati: lupa `self` di parameter

```python
class Player:
    def __init__(self, name):
        self.name = name
        self.xp = 0

    def add_xp(amount):  # lupa self
        self.xp += amount

p = Player("Budi")
p.add_xp(50)  # TypeError: Player.add_xp() takes 1 positional argument but 2 were given
```

Python selalu mengirim object-nya sebagai argumen pertama. Karena `self` lupa ditulis,
`add_xp` menerima 2 argumen (`p` dan `50`), padahal hanya menyediakan tempat untuk 1.

## `__str__`: cara object ditampilkan

Tanpa `__str__`, `print(p)` menampilkan teks seperti `<__main__.Player object at 0x...>`.
Method `__str__` menentukan teks yang ditampilkan:

```python
class Player:
    def __init__(self, name, xp):
        self.name = name
        self.xp = xp

    def __str__(self):
        return f"{self.name} ({self.xp} XP)"

budi = Player("Budi", 120)
print(budi)
```

Output:

```
Budi (120 XP)
```

## Ingat

- Method adalah fungsi di dalam class, dengan `self` sebagai parameter pertama.
- Panggil method lewat object: `rina.add_xp(50)`. Python mengisi `self` otomatis.
- Pakai `self.atribut` di dalam method.
- `__str__` menentukan teks yang ditampilkan oleh `print(object)`.
