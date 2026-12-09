---
id: c-l5-2d-arrays
title: Array 2D
order: 4
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int scores[2][3] = {
        {80, 90, 70},
        {60, 75, 95}
    };

    printf("%d\n", scores[0][1]);
    printf("%d\n", scores[1][2]);
    return 0;
}
```

Output:

```
90
95
```

## Array di dalam array

`int scores[2][3]` adalah array berisi 2 elemen, dan setiap elemennya berupa array berisi 3 `int`. Array seperti ini disebut **array 2D**, dan bentuknya seperti tabel: angka pertama adalah banyaknya **baris**, dan angka kedua adalah banyaknya **kolom** di setiap baris.

| | Kolom 0 | Kolom 1 | Kolom 2 |
|---|---|---|---|
| Baris 0 (Budi) | 80 | 90 | 70 |
| Baris 1 (Siti) | 60 | 75 | 95 |

`scores[1][2]` mengambil baris 1, lalu kolom 2 dari baris itu, yaitu `95`.

## Membuat array 2D kosong

```c
int board[3][4] = {0};
board[1][2] = 7;
printf("%d\n", board[1][2]);
printf("%d\n", board[0][0]);
```

Output:

```
7
0
```

`int board[3][4] = {0};` membuat 3 baris dan 4 kolom, dan `{0}` membuat semua elemennya bernilai 0.

## Menelusuri array 2D

Pakai loop di dalam loop: loop luar untuk setiap baris, dan loop dalam untuk setiap kolom di baris itu.

```c
int scores[2][3] = {
    {80, 90, 70},
    {60, 75, 95}
};

for (int r = 0; r < 2; r++) {
    int total = 0;
    for (int c = 0; c < 3; c++) {
        total += scores[r][c];
    }
    printf("Pemain %d: %d\n", r + 1, total);
}
```

Output:

```
Pemain 1: 240
Pemain 2: 230
```

`total` dibuat ulang menjadi 0 di awal setiap baris, jadi setiap pemain mendapat jumlahnya sendiri. Batas loop-nya, `2` dan `3`, sama dengan ukuran yang ditulis saat array dibuat.

## Hati-hati: ukuran kolom harus ditulis

Seperti array biasa, ukuran baris boleh dikosongkan jika isinya ditulis langsung: `int scores[][3] = {...};`. Ukuran kolom **tidak boleh** dikosongkan. `int scores[][] = {...};` ditolak dengan error `array type has incomplete element type 'int[]'`.

## Ingat

- `int grid[2][3]` adalah array 2D dengan 2 baris dan 3 kolom, seperti tabel.
- `grid[r][c]` mengambil baris `r`, lalu kolom `c` dari baris itu.
- Telusuri array 2D dengan loop di dalam loop: baris di luar, kolom di dalam.
- Ukuran kolom harus selalu ditulis.
