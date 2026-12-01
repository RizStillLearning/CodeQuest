---
id: python-l9-objects-together
title: Object yang Bekerja Sama
order: 3
xp: 20
---

## Coba ini

```python
class Player:
    def __init__(self, name, xp):
        self.name = name
        self.xp = xp

    def is_better_than(self, other):
        return self.xp > other.xp

budi = Player("Budi", 120)
siti = Player("Siti", 150)

print(siti.is_better_than(budi))
print(budi.is_better_than(siti))
```

Output:

```
True
False
```

## Method yang menerima object lain

Method boleh menerima object lain sebagai parameter. Pada `siti.is_better_than(budi)`:

| Di dalam method | Isinya |
|---|---|
| `self` | `siti` (object yang memanggil) |
| `other` | `budi` (object yang dikirim) |

Jadi `self.xp > other.xp` sama dengan `150 > 120`, hasilnya `True`.

## List berisi object

Seperti list berisi dictionary di Level 7, kamu bisa menyimpan banyak object di dalam list:

```python
class Player:
    def __init__(self, name, xp):
        self.name = name
        self.xp = xp

    def is_better_than(self, other):
        return self.xp > other.xp

players = [Player("Budi", 120), Player("Siti", 150), Player("Rina", 90)]

best = players[0]
total = 0
for p in players:
    total += p.xp
    if p.is_better_than(best):
        best = p

print("Juara:", best.name)
print("Total XP:", total)
```

Output:

```
Juara: Siti
Total XP: 360
```

Bandingkan dengan Level 7: dulu ditulis `p["xp"]`, sekarang `p.xp`. Bedanya, object juga
punya method, jadi aturan seperti "siapa yang lebih baik" tersimpan di dalam class-nya.

## Kapan memakai class?

| Pakai | Jika |
|---|---|
| dictionary | datanya sederhana dan hanya disimpan |
| class | datanya punya aturan atau perilaku sendiri, seperti menambah XP dengan syarat |

## Ingat

- Method bisa menerima object lain sebagai parameter, misalnya `other`.
- Simpan banyak object di dalam list, lalu telusuri dengan `for`.
- Pakai class jika datanya punya aturan atau perilaku sendiri.
