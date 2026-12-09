---
id: c-l7-struct-functions
title: Struct dan Fungsi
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

void print_player(struct Player p) {
    printf("%s punya %d XP\n", p.name, p.xp);
}

int main(void) {
    struct Player budi = {"Budi", 120};
    print_player(budi);
    return 0;
}
```

Output:

```
Budi punya 120 XP
```

## Mengirim struct ke fungsi

Struct bisa dikirim ke fungsi seperti variabel biasa. Parameter `struct Player p` menerima satu pemain, dan anggotanya diambil dengan titik: `p.name`, `p.xp`.

Definisi struct harus ditulis **di atas** fungsi yang memakainya.

## Hati-hati: fungsi menerima salinan

Seperti `int` di Level 4, struct yang dikirim ke fungsi **disalin**. Mengubah salinannya tidak mengubah struct aslinya:

```c
struct Player {
    char name[20];
    int xp;
};

void add_bonus(struct Player p) {
    p.xp += 50;
}

int main(void) {
    struct Player budi = {"Budi", 120};
    add_bonus(budi);
    printf("%d\n", budi.xp); // 120, bukan 170
    return 0;
}
```

## Cara yang benar: kembalikan struct-nya

Fungsi boleh mengembalikan struct. Ubah salinannya, kembalikan, lalu simpan hasilnya:

```c
struct Player {
    char name[20];
    int xp;
};

struct Player add_bonus(struct Player p) {
    p.xp += 50;
    return p;
}

int main(void) {
    struct Player budi = {"Budi", 120};
    budi = add_bonus(budi);
    printf("%d\n", budi.xp); // 170
    return 0;
}
```

Return type-nya `struct Player`, dan hasilnya disimpan lagi ke `budi`. Ada juga cara lain dengan pointer, yang akan kamu pelajari di level selanjutnya.

## Ingat

- Struct bisa dikirim ke fungsi sebagai parameter, dan dikembalikan dengan `return`.
- Fungsi menerima **salinan** struct, jadi perubahan di dalam fungsi tidak mengubah aslinya.
- Untuk mengubah struct, kembalikan yang baru lalu simpan: `budi = add_bonus(budi);`.
