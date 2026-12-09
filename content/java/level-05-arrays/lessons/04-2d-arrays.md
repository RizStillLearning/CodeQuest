---
id: java-l5-2d-arrays
title: Array 2D
order: 4
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        int[][] scores = {
            {80, 90, 70},
            {60, 75, 95}
        };

        System.out.println(scores[0][1]);
        System.out.println(scores[1][2]);
        System.out.println(scores.length);
        System.out.println(scores[0].length);
    }
}
```

Output:

```
90
95
2
3
```

## Array di dalam array

`int[][]` adalah array yang setiap elemennya berupa array `int`. Array seperti ini disebut **array 2D**, dan bentuknya seperti tabel: setiap array di dalamnya adalah satu **baris**, dan setiap posisi di baris adalah satu **kolom**.

| | Kolom 0 | Kolom 1 | Kolom 2 |
|---|---|---|---|
| Baris 0 (Budi) | 80 | 90 | 70 |
| Baris 1 (Siti) | 60 | 75 | 95 |

- `scores[1][2]` mengambil baris 1, lalu kolom 2 dari baris itu, yaitu `95`.
- `scores.length` adalah banyaknya baris (2), dan `scores[0].length` adalah banyaknya kolom di baris pertama (3).

## Membuat array 2D kosong

```java
int[][] board = new int[3][4];
board[1][2] = 7;
System.out.println(board[1][2]);
System.out.println(board[0][0]);
```

Output:

```
7
0
```

`new int[3][4]` membuat 3 baris dan 4 kolom, dan semua elemennya berisi 0.

## Menelusuri array 2D

Pakai loop di dalam loop: loop luar untuk setiap baris, dan loop dalam untuk setiap kolom di baris itu.

```java
int[][] scores = {
    {80, 90, 70},
    {60, 75, 95}
};

for (int r = 0; r < scores.length; r++) {
    int total = 0;
    for (int c = 0; c < scores[r].length; c++) {
        total += scores[r][c];
    }
    System.out.println("Pemain " + (r + 1) + ": " + total);
}
```

Output:

```
Pemain 1: 240
Pemain 2: 230
```

`total` dibuat ulang menjadi 0 di awal setiap baris, jadi setiap pemain mendapat jumlahnya sendiri.

## Hati-hati: menampilkan array 2D

Seperti array biasa, `System.out.println(scores)` tidak menampilkan isinya. `Arrays.toString(scores[0])` menampilkan satu baris, seperti `[80, 90, 70]`. Untuk menampilkan semuanya, telusuri setiap barisnya.

## Ingat

- `int[][]` adalah array 2D: array yang berisi array, seperti tabel.
- `grid[r][c]` mengambil baris `r`, lalu kolom `c` dari baris itu.
- `grid.length` adalah banyaknya baris, dan `grid[r].length` adalah banyaknya kolom di baris `r`.
- `new int[3][4]` membuat 3 baris dan 4 kolom berisi 0.
