---
id: c-l7-struct-arrays
title: Array of Struct
order: 2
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
    struct Player players[3] = {
        {"Budi", 120},
        {"Siti", 150},
        {"Rina", 90},
    };

    for (int i = 0; i < 3; i++) {
        printf("%s: %d XP\n", players[i].name, players[i].xp);
    }
    return 0;
}
```

Output:

```
Budi: 120 XP
Siti: 150 XP
Rina: 90 XP
```

## Array berisi struct

Seperti array `int`, kamu bisa membuat array berisi struct. Setiap elemen adalah satu pemain.

| Kode | Hasil |
|---|---|
| `players[1]` | seluruh data pemain kedua |
| `players[1].name` | `Siti` |
| `players[1].xp` | `150` |

Indeks ditulis dulu untuk memilih pemainnya, lalu titik untuk memilih anggotanya.

Mulai dari sini, contoh menampilkan definisi struct dan `main` tanpa baris `#include`.

## Menjumlahkan XP semua pemain

```c
struct Player {
    char name[20];
    int xp;
};

int main(void) {
    struct Player players[3] = {{"Budi", 120}, {"Siti", 150}, {"Rina", 90}};

    int total = 0;
    for (int i = 0; i < 3; i++) {
        total += players[i].xp;
    }
    printf("Total XP: %d\n", total);
    return 0;
}
```

Output:

```
Total XP: 360
```

## Mencari juara

Cari pemain dengan XP tertinggi. Kali ini yang disimpan adalah **indeks** pemain terbaik,
agar nama dan XP-nya bisa diambil sekaligus:

```c
struct Player {
    char name[20];
    int xp;
};

int main(void) {
    struct Player players[3] = {{"Budi", 120}, {"Siti", 150}, {"Rina", 90}};

    int best = 0;
    for (int i = 1; i < 3; i++) {
        if (players[i].xp > players[best].xp) {
            best = i;
        }
    }
    printf("Juara: %s dengan %d XP\n", players[best].name, players[best].xp);
    return 0;
}
```

Output:

```
Juara: Siti dengan 150 XP
```

`best` dimulai dari 0, yaitu pemain pertama. Jika ada pemain dengan XP lebih tinggi,
`best` diganti dengan indeks pemain itu.

## Ingat

- `struct Player players[3]` adalah array berisi 3 pemain.
- `players[i].xp` mengambil XP milik pemain di indeks `i`.
- Untuk mencari juara, simpan indeks pemain terbaik, lalu ambil datanya di akhir.
