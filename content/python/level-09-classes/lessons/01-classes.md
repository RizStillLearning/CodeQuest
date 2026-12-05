---
id: python-l9-classes
title: Membuat Class dan Object
order: 1
xp: 20
---

## Coba ini

```python
class Player:
    def __init__(self, name, xp):
        self.name = name
        self.xp = xp

budi = Player("Budi", 120)
siti = Player("Siti", 95)

print(budi.name, budi.xp)
print(siti.name, siti.xp)
```

Output:

```
Budi 120
Siti 95
```

## Class dan object

| Istilah | Artinya | Di contoh |
|---|---|---|
| **Class** | cetakan, yang menjelaskan data apa saja yang dimiliki | `class Player` |
| **Object** | benda nyata yang dibuat dari cetakan | `budi` dan `siti` |
| **Atribut** | data yang dimiliki setiap object | `name` dan `xp` |

`Player("Budi", 120)` membuat object baru dari class `Player`. Setiap object punya datanya sendiri: mengubah `budi.xp` tidak mengubah `siti.xp`. Atribut diambil atau diubah dengan titik, seperti `budi.xp`.

Nama class biasanya diawali huruf kapital, seperti `Player`.

## `__init__` dan `self`

`__init__` (dua garis bawah di depan dan di belakang) dijalankan **otomatis** setiap kali object baru dibuat. Isinya biasanya mengisi atribut-atribut object.

`self` adalah **object yang sedang dibuat**. Saat Python menjalankan `Player("Budi", 120)`:

| Parameter | Nilainya |
|---|---|
| `self` | object baru, yang nanti disimpan ke `budi` |
| `name` | `"Budi"` |
| `xp` | `120` |

`self.name = name` artinya: buat atribut `name` milik object ini, dan isi dengan nilai parameter `name`. Kamu tidak perlu mengirim `self`, karena Python mengisinya sendiri.

## Hati-hati: lupa `self.`

```python
class Player:
    def __init__(self, name):
        name = name  # hanya variabel lokal, bukan atribut

p = Player("Budi")
print(p.name)  # AttributeError: 'Player' object has no attribute 'name'
```

Tanpa `self.`, `name = name` hanya mengisi variabel lokal di dalam `__init__`, dan object-nya tidak pernah punya atribut `name`.

## Ingat

- Class adalah cetakan, dan object adalah benda yang dibuat darinya: `budi = Player(...)`.
- `__init__` dijalankan otomatis saat object dibuat.
- `self` adalah object itu sendiri. Simpan atribut dengan `self.nama = nilai`.
- Setiap object punya atributnya sendiri.
