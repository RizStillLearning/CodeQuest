---
id: c-l8-pointers
title: Alamat dan Pointer
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int xp = 50;
    int *p = &xp;

    printf("%d\n", *p);
    *p = 80;
    printf("%d\n", xp);
    return 0;
}
```

Output:

```
50
80
```

## Alamat memori

Setiap variabel disimpan di memori, dan setiap tempat di memori punya **alamat**.
Kamu sudah memakai `&` sejak Level 3: `&xp` adalah alamat variabel `xp`, dan itulah
yang dikirim ke `scanf` agar `scanf` tahu di mana nilainya harus disimpan.

```c
int xp = 50;
printf("%p\n", (void *) &xp);
```

Output (contoh, angkanya berbeda di setiap komputer dan setiap kali dijalankan):

```
0x7ffd3a8c1b4c
```

## Pointer

**Pointer** adalah variabel yang menyimpan **alamat** variabel lain.

| Kode | Artinya |
|---|---|
| `int *p` | `p` adalah pointer ke sebuah `int` |
| `p = &xp` | `p` menyimpan alamat `xp`, jadi `p` "menunjuk ke" `xp` |
| `*p` | nilai yang ada di alamat itu, yaitu isi `xp` |
| `*p = 80` | mengubah nilai di alamat itu, jadi `xp` ikut berubah |

Tanda `*` punya dua arti:

- Saat **membuat** variabel (`int *p`), artinya "`p` adalah pointer".
- Saat **memakai** pointer (`*p`), artinya "ambil atau ubah nilai di alamat yang ditunjuk".

Pada contoh pertama, `*p = 80` mengubah nilai di alamat milik `xp`, jadi `xp` menjadi 80,
walaupun kita tidak pernah menulis `xp = 80`.

## Hati-hati: pointer tanpa alamat

```c
int *p;      // belum menunjuk ke mana-mana
*p = 80;     // berbahaya: menulis ke alamat acak, program bisa crash
```

Seperti variabel biasa, pointer tanpa nilai awal berisi alamat acak. Selalu beri
pointer sebuah alamat sebelum memakai `*p`.

## Ingat

- `&x` adalah alamat variabel `x`.
- `int *p = &x;` membuat pointer `p` yang menunjuk ke `x`.
- `*p` mengambil atau mengubah nilai di alamat yang ditunjuk `p`.
- Jangan memakai `*p` sebelum `p` diberi alamat.
