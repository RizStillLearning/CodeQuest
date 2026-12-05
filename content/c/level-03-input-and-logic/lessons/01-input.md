---
id: c-l3-input
title: Input Lanjutan
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int count = 0;
    int total = 0;
    scanf("%d", &count);

    for (int i = 0; i < count; i++) {
        int score = 0;
        scanf("%d", &score);
        total += score;
    }

    printf("Jumlah skor: %d\n", total);
    return 0;
}
```

Input yang diketik pengguna:

```
3
80
75
90
```

Output:

```
Jumlah skor: 245
```

Contoh berikutnya hanya menampilkan kode di dalam `main`.

## Membaca input di dalam perulangan

`scanf` di dalam perulangan dijalankan sekali di setiap putaran, dan setiap kali membaca **angka berikutnya**. Angka pertama (`3`) dibaca sebelum perulangan, dan menentukan berapa kali perulangannya berjalan:

| Putaran | `scanf` membaca | `total` |
|---|---|---|
| 1 | `80` | 80 |
| 2 | `75` | 155 |
| 3 | `90` | 245 |

Program yang sama bisa menjumlahkan 2 skor atau 100 skor. Cukup ganti angka pertama, lalu ketik skor sebanyak itu.

## Beberapa angka dalam satu baris

`%d` melewati spasi dan Enter sebelum angkanya, jadi angkanya boleh ditulis dalam satu baris. Input ini menghasilkan output yang sama dengan contoh di atas:

```
3
80 75 90
```

Satu `scanf` juga bisa membaca beberapa angka sekaligus. Tulis satu placeholder dan satu alamat untuk setiap angka:

```c
int coins = 0;
int price = 0;
scanf("%d %d", &coins, &price);
printf("Sisa koin: %d\n", coins - price);
```

Input yang diketik pengguna:

```
100 30
```

Output:

```
Sisa koin: 70
```

Kedua angka juga boleh diketik di baris yang berbeda.

## Berhenti di nilai penanda

Kadang jumlah inputnya tidak diketahui lebih dulu. Pengguna mengetik skor satu per satu, lalu mengetik `-1` sebagai tanda bahwa inputnya sudah selesai:

```c
int total = 0;
int score = 0;
scanf("%d", &score);

while (score != -1) {
    total += score;
    scanf("%d", &score);
}

printf("Jumlah skor: %d\n", total);
```

Input yang diketik pengguna:

```
80
75
90
-1
```

Output:

```
Jumlah skor: 245
```

`-1` di sini disebut **nilai penanda**: bukan skor, hanya tanda untuk berhenti. Perhatikan bahwa `scanf` ditulis dua kali:

| Baris | Fungsinya |
|---|---|
| `scanf("%d", &score);` sebelum `while` | Membaca skor pertama, agar kondisi `while` bisa diperiksa. |
| `scanf("%d", &score);` di akhir perulangan | Membaca skor berikutnya. Tanpa baris ini, `score` tidak pernah berubah dan perulangannya tidak pernah berhenti. |

Pilih penanda yang tidak mungkin menjadi data asli. Skor bisa bernilai 0, jadi penandanya `-1`, bukan `0`.

## Meminta ulang input yang salah

Dengan cara yang sama, program bisa meminta input lagi sampai nilainya masuk akal:

```c
int score = 0;
scanf("%d", &score);

while (score < 0 || score > 100) {
    printf("Skor harus 0 sampai 100. Coba lagi.\n");
    scanf("%d", &score);
}

printf("Skormu %d\n", score);
```

Input yang diketik pengguna:

```
120
-5
85
```

Output:

```
Skor harus 0 sampai 100. Coba lagi.
Skor harus 0 sampai 100. Coba lagi.
Skormu 85
```

Selama skornya di luar 0 sampai 100, perulangan menampilkan pesan lalu membaca skor baru. Jika skor pertama sudah benar, isi perulangannya tidak dijalankan sama sekali.

## Hati-hati: jika input habis

Jika input sudah habis, atau yang diketik bukan angka, `scanf` tidak menyimpan apa-apa dan variabelnya tetap berisi nilai lamanya. Pada contoh nilai penanda, jika inputnya tidak diakhiri `-1`, `score` tidak pernah menjadi `-1` dan perulangannya tidak pernah berhenti. Di soal Tulis Kode, programmu dihentikan setelah beberapa detik. Pastikan isi kotak **Input** sesuai dengan yang dibaca programmu.

## Ingat

- `scanf` di dalam perulangan membaca angka berikutnya di setiap putaran, baik di baris yang sama maupun di baris baru.
- `scanf("%d %d", &a, &b);` membaca dua angka sekaligus.
- Jika jumlah inputnya diketahui, baca jumlahnya dulu, lalu pakai `for`.
- Jika tidak, baca sampai nilai penanda dengan `while`: sekali sebelum perulangan, dan sekali di akhir setiap putaran.
- Cara yang sama bisa meminta ulang input yang salah.
