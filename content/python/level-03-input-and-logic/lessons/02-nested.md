---
id: python-l3-nested
title: Nested If dan Nested Loop
order: 2
xp: 20
---

## Coba ini

```python
score = 85
finished = True

if finished:
    if score >= 80:
        print("Lulus dengan nilai A")
    else:
        print("Lulus")
else:
    print("Kuis belum selesai")
```

Output:

```
Lulus dengan nilai A
```

## `if` di dalam `if`

`if` bisa ditulis di dalam `if` lain, seperti kotak di dalam kotak. Ini disebut **nested if** (`if` bersarang). `if` yang di dalam hanya diperiksa jika `if` yang di luar bernilai `True`.

Setiap kali masuk satu tingkat lebih dalam, tambahkan 4 spasi lagi di awal barisnya.

| `finished` | `score` | Output |
|---|---|---|
| `True` | `85` | Lulus dengan nilai A |
| `True` | `70` | Lulus |
| `False` | berapa pun | Kuis belum selesai |

Kadang nested `if` bisa diganti dengan `and`:

```python
score = 85
finished = True

if finished and score >= 80:
    print("Lulus dengan nilai A")
```

Pakai `and` jika kamu hanya butuh satu pilihan. Pakai nested `if` jika setiap kondisi punya pilihan `else` sendiri, seperti pada contoh pertama.

## Loop di dalam loop (nested loop)

```python
for level in range(1, 3):
    for question in range(1, 4):
        print("Level", level, "- Soal", question)
```

Output:

```
Level 1 - Soal 1
Level 1 - Soal 2
Level 1 - Soal 3
Level 2 - Soal 1
Level 2 - Soal 2
Level 2 - Soal 3
```

Untuk setiap putaran loop luar, loop dalam berjalan **sampai selesai**. Loop luar berjalan 2 kali dan loop dalam 3 kali, jadi `print` dijalankan 2 × 3 = 6 kali.

## Ingat

- `if` di dalam `if` hanya diperiksa jika `if` luarnya `True`.
- Setiap tingkat lebih dalam ditulis dengan 4 spasi tambahan di awal baris.
- Jika ada loop di dalam loop, loop dalam berjalan sampai selesai di setiap putaran loop luar.
- Jumlah putaran total = putaran luar × putaran dalam.
