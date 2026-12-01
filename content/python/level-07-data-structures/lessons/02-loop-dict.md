---
id: python-l7-loop-dict
title: Menelusuri Dictionary
order: 2
xp: 20
---

## Coba ini

```python
xp = {"Budi": 120, "Siti": 95, "Rina": 50}

for name, value in xp.items():
    print(name, "punya", value, "XP")
```

Output:

```
Budi punya 120 XP
Siti punya 95 XP
Rina punya 50 XP
```

## Tiga cara menelusuri dictionary

| Kode | Yang didapat di setiap putaran |
|---|---|
| `for name in xp:` | key-nya saja |
| `for value in xp.values():` | value-nya saja |
| `for name, value in xp.items():` | key dan value sekaligus |

Python menelusuri dictionary sesuai **urutan data dimasukkan**.

## Menjumlahkan semua value

```python
xp = {"Budi": 120, "Siti": 95, "Rina": 50}
total = 0
for value in xp.values():
    total += value
print("Total XP:", total)
```

Output:

```
Total XP: 265
```

Cara singkatnya: `sum(xp.values())`.

## Menghitung kemunculan

Dictionary sangat cocok untuk menghitung berapa kali sesuatu muncul. Misalnya,
berapa banyak pengguna yang memilih setiap jawaban:

```python
answers = ["A", "B", "A", "C", "A", "B"]
count = {}
for a in answers:
    count[a] = count.get(a, 0) + 1

print(count)
```

Output:

```
{'A': 3, 'B': 2, 'C': 1}
```

`count.get(a, 0)` mengambil jumlah sementara untuk jawaban `a`, atau 0 jika jawaban itu
belum pernah muncul. Lalu jumlahnya ditambah 1.

## Ingat

- `for key in dict` menelusuri key-nya.
- `dict.values()` untuk value-nya, dan `dict.items()` untuk key dan value sekaligus.
- Untuk menghitung kemunculan, pakai `count[x] = count.get(x, 0) + 1`.
