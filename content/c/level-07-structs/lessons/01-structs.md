---
id: c-l7-structs
title: Membuat Struct
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>

struct Player {
    char name[20];
    int xp;
    int level;
};

int main(void) {
    struct Player budi = {"Budi", 120, 2};

    printf("%s\n", budi.name);
    printf("%d\n", budi.xp);

    budi.xp += 30;
    printf("%d\n", budi.xp);
    return 0;
}
```

Output:

```
Budi
120
150
```

## Apa itu struct?

**Struct** mengelompokkan beberapa data yang saling berhubungan menjadi **satu tipe baru**. Seorang pemain punya nama, XP, dan level, jadi ketiganya dikelompokkan dalam `struct Player`.

| Bagian | Artinya |
|---|---|
| `struct Player { ... };` | Membuat tipe baru bernama `struct Player`. Ditulis di luar `main`. |
| `char name[20]; int xp; int level;` | **Anggota** (member) struct: data yang dimiliki setiap pemain. |
| `struct Player budi = {"Budi", 120, 2};` | Membuat variabel `budi`, dengan nilai awal sesuai urutan anggotanya. |
| `budi.xp` | Mengambil anggota `xp` milik `budi`, dengan tanda titik. |

Berbeda dengan array, anggota struct boleh bertipe berbeda-beda.

## Hati-hati: titik koma setelah `}`

Definisi struct **harus** diakhiri `};`. Lupa titik koma di sini menyebabkan error yang sering membingungkan, karena compiler melaporkannya di baris berikutnya.

## Mengubah anggota

Anggota struct dipakai seperti variabel biasa:

| Kode | Fungsinya |
|---|---|
| `budi.xp += 30;` | menambah XP |
| `budi.level = 3;` | mengganti level |
| `strcpy(budi.name, "Budi S");` | mengganti nama. Ingat, teks diisi dengan `strcpy`, bukan `=` |

## Menyalin struct

Berbeda dengan array, struct **boleh** disalin dengan `=`. Semua anggotanya ikut tersalin:

```c
struct Player {
    char name[20];
    int xp;
    int level;
};

int main(void) {
    struct Player a = {"Budi", 120, 2};
    struct Player b = a;
    b.xp = 200;
    printf("%d %d\n", a.xp, b.xp);
    return 0;
}
```

Output:

```
120 200
```

`b` adalah salinan, jadi mengubah `b.xp` tidak mengubah `a.xp`.

## Nama pendek dengan `typedef`

Menulis `struct Player` setiap kali bisa terasa panjang. `typedef` memberi sebuah tipe nama baru, jadi kata `struct` tidak perlu ditulis lagi:

```c
typedef struct {
    char name[20];
    int xp;
} Player;

int main(void) {
    Player budi = {"Budi", 120};
    printf("%s %d\n", budi.name, budi.xp);
    return 0;
}
```

Output:

```
Budi 120
```

`Player` sekarang adalah nama tipe, seperti `int`, jadi variabelnya cukup dibuat dengan `Player budi`. Hasilnya sama dengan `struct Player`. Contoh di CodeQuest tetap menulis `struct Player`, tetapi kamu akan sering melihat `typedef` di program C lain.

## Ingat

- `struct Nama { ... };` mengelompokkan beberapa anggota menjadi satu tipe. Jangan lupa `;`.
- Ambil atau ubah anggota dengan titik: `budi.xp`.
- Isi anggota teks dengan `strcpy`.
- Struct boleh disalin dengan `=`, dan hasilnya adalah salinan yang terpisah.
- `typedef struct { ... } Player;` membuat nama tipe `Player`, jadi kata `struct` tidak perlu ditulis lagi.
