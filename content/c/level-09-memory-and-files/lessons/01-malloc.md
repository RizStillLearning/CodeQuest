---
id: c-l9-malloc
title: malloc dan free
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>
#include <stdlib.h>

int main(void) {
    int count = 3;
    int *scores = malloc(count * sizeof(int));
    if (scores == NULL) {
        printf("Memori tidak cukup\n");
        return 1;
    }

    scores[0] = 80;
    scores[1] = 95;
    scores[2] = 70;

    int total = 0;
    for (int i = 0; i < count; i++) {
        total += scores[i];
    }
    printf("Total: %d\n", total);

    free(scores);
    return 0;
}
```

Output:

```
Total: 245
```

## Kenapa butuh memori dinamis?

Ukuran array biasa ditentukan saat kamu menulis kode, misalnya `int scores[3]`. Tetapi kadang ukurannya baru diketahui saat program berjalan, misalnya jumlah kuis yang diketik pengguna. Untuk itu, minta memori saat program berjalan dengan `malloc`.

| Kode | Artinya |
|---|---|
| `#include <stdlib.h>` | Agar kamu bisa memakai `malloc` dan `free`. |
| `sizeof(int)` | ukuran satu `int` dalam byte |
| `malloc(count * sizeof(int))` | minta memori untuk `count` buah `int` |
| `int *scores = ...` | `malloc` mengembalikan **alamat** memori itu, jadi disimpan di pointer |
| `scores[0]` | dipakai seperti array biasa |
| `free(scores)` | kembalikan memorinya setelah selesai dipakai |

Mulai dari sini, contoh tidak menampilkan baris `#include`.

## Ukuran dari input

```c
int count = 0;
printf("Berapa kuis? ");
scanf("%d", &count);

int *scores = malloc(count * sizeof(int));
if (scores == NULL) {
    printf("Memori tidak cukup\n");
    return 1;
}

for (int i = 0; i < count; i++) {
    scores[i] = (i + 1) * 10;
}
printf("Skor terakhir: %d\n", scores[count - 1]);
free(scores);
```

Output, jika kamu mengetik `4`:

```
Berapa kuis? 4
Skor terakhir: 40
```

## Selalu periksa `NULL`

Jika memorinya tidak cukup, `malloc` mengembalikan `NULL`. Periksa dulu sebelum memakainya, seperti pada contoh di atas.

## Hati-hati: lupa `free`, atau memakai setelah `free`

| Kesalahan | Akibatnya |
|---|---|
| Tidak pernah memanggil `free` | Memorinya tetap terpakai sampai program selesai. Ini disebut **memory leak**. |
| Memakai pointer setelah `free` | Memorinya sudah bukan milikmu lagi. Hasilnya tidak bisa ditebak, atau programnya berhenti tiba-tiba. |

Setiap `malloc` harus punya pasangan `free`. Setelah `free(scores);`, kamu bisa menulis `scores = NULL;` agar pointer itu tidak terpakai lagi tanpa sengaja.

## Ingat

- `malloc(jumlah * sizeof(tipe))` meminta memori saat program berjalan.
- Hasil `malloc` disimpan di pointer, lalu dipakai seperti array.
- Periksa apakah hasilnya `NULL` sebelum memakainya.
- Kembalikan memorinya dengan `free`, dan jangan memakainya lagi setelah itu.
