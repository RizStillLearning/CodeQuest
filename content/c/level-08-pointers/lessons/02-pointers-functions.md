---
id: c-l8-pointers-functions
title: Pointer dan Fungsi
order: 2
xp: 20
---

## Coba ini

```c
#include <stdio.h>

void add_bonus(int *xp) {
    *xp += 10;
}

int main(void) {
    int my_xp = 50;
    add_bonus(&my_xp);
    printf("%d\n", my_xp);
    return 0;
}
```

Output:

```
60
```

## Mengubah variabel dari dalam fungsi

Di Level 4, mengubah parameter tidak mengubah variabel aslinya, karena fungsi hanya menerima **salinan nilainya**. Saat itu dijanjikan cara lain: inilah caranya.

| Bagian | Artinya |
|---|---|
| `int *xp` | parameter-nya pointer, jadi fungsi menerima **alamat** |
| `add_bonus(&my_xp)` | yang dikirim adalah alamat `my_xp` |
| `*xp += 10` | menambah 10 pada nilai di alamat itu, yaitu `my_xp` sendiri |

Mulai dari sini, contoh tidak menampilkan baris `#include`.

## Contoh klasik: menukar dua nilai

```c
void swap(int *a, int *b) {
    int temp = *a;
    *a = *b;
    *b = temp;
}

int main(void) {
    int x = 1;
    int y = 2;
    swap(&x, &y);
    printf("%d %d\n", x, y);
    return 0;
}
```

Output:

```
2 1
```

Tanpa pointer, `swap` hanya akan menukar salinannya, dan `x` dan `y` tetap sama.

## Pointer ke struct: `->`

Ini juga cara lain untuk masalah di Level 7, yaitu mengubah struct dari dalam fungsi:

```c
struct Player {
    char name[20];
    int xp;
};

void add_bonus(struct Player *p) {
    p->xp += 50;
}

int main(void) {
    struct Player budi = {"Budi", 120};
    add_bonus(&budi);
    printf("%d\n", budi.xp);
    return 0;
}
```

Output:

```
170
```

Untuk pointer ke struct, anggotanya diambil dengan `->`, bukan titik. `p->xp` sama artinya dengan `(*p).xp`.

## Ingat

- Agar fungsi bisa mengubah variabel aslinya, kirim alamatnya (`&x`) ke parameter pointer (`int *x`).
- Di dalam fungsi, pakai `*x` untuk mengubah nilainya.
- Untuk pointer ke struct, pakai `p->anggota`.
