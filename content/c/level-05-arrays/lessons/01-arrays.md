---
id: c-l5-arrays
title: Membuat Array
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int scores[3] = {80, 95, 70};

    printf("%d\n", scores[0]);
    printf("%d\n", scores[2]);
    return 0;
}
```

Output:

```
80
70
```

## Apa itu array?

**Array** menyimpan banyak nilai dalam satu variabel. Setiap nilai di dalam array disebut
**elemen**, dan semua elemennya harus bertipe sama.

| Kode | Artinya |
|---|---|
| `int scores[3]` | array bernama `scores` berisi 3 elemen `int` |
| `{80, 95, 70}` | nilai awal elemen-elemennya, dipisahkan koma |
| `scores[0]` | elemen di indeks 0 |

Ukuran array **tetap**: array berisi 3 elemen tidak bisa ditambah menjadi 4.

## Indeks dimulai dari 0

Setiap elemen punya nomor posisi yang disebut **indeks**.

| Indeks | 0 | 1 | 2 |
|---|---|---|---|
| Elemen | 80 | 95 | 70 |

Elemen pertama ada di indeks **0**, bukan 1. Array berisi 3 elemen punya indeks 0, 1, dan 2.

## Mengubah elemen dan memberi nilai awal

```c
int scores[5] = {0};
scores[0] = 80;
scores[4] = 70;
printf("%d\n", scores[0]);
printf("%d\n", scores[1]);
```

Output:

```
80
0
```

`{0}` membuat semua elemen bernilai 0. Seperti variabel biasa, array tanpa nilai awal
berisi nilai acak, jadi selalu beri nilai awal.

## Menghitung jumlah elemen

C tidak punya cara langsung seperti `.length`. Jika kamu menulis isinya, ukurannya boleh
dikosongkan, lalu jumlah elemennya bisa dihitung dengan `sizeof`:

```c
int scores[] = {80, 95, 70, 88};
int count = sizeof(scores) / sizeof(scores[0]);
printf("%d\n", count); // 4
```

`sizeof(scores)` adalah ukuran seluruh array, dan `sizeof(scores[0])` adalah ukuran satu
elemen. Hasil baginya adalah jumlah elemen.

## Hati-hati: C tidak memeriksa indeks

```c
int scores[3] = {80, 95, 70};
printf("%d\n", scores[3]); // tidak error, tetapi hasilnya nilai acak!
```

Indeks 3 tidak ada, tetapi C **tidak menghentikan** programmu. C membaca memori di luar
array, jadi hasilnya nilai acak, atau programnya bisa berhenti tiba-tiba. Kamu sendiri yang harus
memastikan indeksnya benar.

## Ingat

- `int scores[3] = {80, 95, 70};` membuat array berisi 3 elemen.
- Indeks dimulai dari 0. Array berisi `n` elemen punya indeks 0 sampai `n - 1`.
- Hitung jumlah elemen dengan `sizeof(array) / sizeof(array[0])`.
- C tidak memeriksa indeks, jadi jangan pernah memakai indeks di luar array.
