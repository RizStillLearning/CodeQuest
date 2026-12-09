---
id: c-l11-sorting-structs
title: Mengurutkan Data Pemain
order: 3
xp: 20
---

## Coba ini

```c
#include <stdio.h>

struct Player {
    char name[20];
    int xp;
};

int main(void) {
    struct Player players[3] = {{"Budi", 120}, {"Siti", 250}, {"Rina", 180}};
    int count = 3;

    for (int i = 0; i < count - 1; i++) {
        for (int j = 0; j < count - 1 - i; j++) {
            if (players[j].xp < players[j + 1].xp) {
                struct Player temp = players[j];
                players[j] = players[j + 1];
                players[j + 1] = temp;
            }
        }
    }

    for (int i = 0; i < count; i++) {
        printf("%d. %s - %d XP\n", i + 1, players[i].name, players[i].xp);
    }
    return 0;
}
```

Output:

```
1. Siti - 250 XP
2. Rina - 180 XP
3. Budi - 120 XP
```

## Papan peringkat dengan bubble sort

Ini bubble sort yang sama seperti di pelajaran sebelumnya, dengan dua perbedaan:

| Bagian | Artinya |
|---|---|
| `players[j].xp < players[j + 1].xp` | bandingkan XP-nya, dan tukar jika yang kiri lebih kecil, agar XP terbesar ada di depan |
| `struct Player temp = players[j];` | `temp` menyimpan **seluruh** data pemain, bukan hanya satu angka |

Struct boleh disalin dengan `=` (Level 7), jadi seluruh pemain bisa ditukar sekaligus: nama dan XP-nya pindah bersama.

## Hati-hati: tukar struct-nya, bukan hanya XP-nya

```c
int temp = players[j].xp;
players[j].xp = players[j + 1].xp;
players[j + 1].xp = temp;
```

Kode ini hanya menukar XP-nya. Nama pemainnya tetap di tempat, jadi seorang pemain tiba-tiba memiliki XP milik pemain lain. Tukar seluruh struct dengan `struct Player temp`, agar data setiap pemain tidak tercampur.

## Mengurutkan nama sesuai abjad

`strcmp` dari Level 6 tidak hanya memeriksa apakah dua string sama. Hasilnya juga menunjukkan mana yang lebih dulu sesuai abjad:

| `strcmp(a, b)` | Artinya | Contoh |
|---|---|---|
| negatif | `a` lebih dulu dari `b` | `strcmp("Budi", "Siti")` |
| `0` | `a` dan `b` sama | `strcmp("Budi", "Budi")` |
| positif | `a` lebih belakang dari `b` | `strcmp("Siti", "Budi")` |

Jadi untuk mengurutkan dari A ke Z, tukar jika nama di kiri lebih belakang dari nama di kanannya:

```c
if (strcmp(players[j].name, players[j + 1].name) > 0) {
    struct Player temp = players[j];
    players[j] = players[j + 1];
    players[j + 1] = temp;
}
```

`strcmp` menganggap semua huruf kapital lebih dulu dari semua huruf kecil, jadi `"budi"` ada setelah `"Siti"`. Tulis semua nama dengan gaya yang sama, misalnya diawali huruf kapital.

## Sorting di dalam fungsi

Seperti array lain (Level 8), array struct yang dikirim ke fungsi bukan salinan. Jadi fungsi ini mengurutkan array aslinya, dan bisa dipanggil untuk array pemain mana pun:

```c
void sort_by_xp(struct Player players[], int count) {
    for (int i = 0; i < count - 1; i++) {
        for (int j = 0; j < count - 1 - i; j++) {
            if (players[j].xp < players[j + 1].xp) {
                struct Player temp = players[j];
                players[j] = players[j + 1];
                players[j + 1] = temp;
            }
        }
    }
}
```

C juga punya fungsi sorting siap pakai, `qsort` di `stdlib.h`, tetapi cara memakainya butuh materi yang lebih lanjut. Untuk data yang tidak terlalu banyak, bubble sort sudah cukup.

## Ingat

- Untuk mengurutkan array struct, bandingkan salah satu anggotanya, seperti `players[j].xp`.
- Tukar seluruh struct dengan `struct Player temp`, agar semua anggotanya pindah bersama.
- `strcmp(a, b) > 0` berarti `a` lebih belakang sesuai abjad, jadi keduanya ditukar untuk urutan A ke Z.
- Fungsi yang menerima array bisa mengurutkan array aslinya.
