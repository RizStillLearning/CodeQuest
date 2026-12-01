---
id: c-l8-pointers-arrays
title: Pointer, Array, dan NULL
order: 3
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int scores[] = {80, 95, 70};
    int *p = scores;

    printf("%d\n", *p);
    printf("%d\n", *(p + 1));
    printf("%d\n", p[2]);
    return 0;
}
```

Output:

```
80
95
70
```

## Nama array adalah alamat

Nama array, seperti `scores`, bisa dipakai sebagai **alamat elemen pertamanya**.
Jadi `int *p = scores;` membuat `p` menunjuk ke `scores[0]`.

| Kode | Artinya | Hasil |
|---|---|---|
| `*p` | nilai di alamat `p` | `80` |
| `p + 1` | alamat elemen berikutnya | alamat `scores[1]` |
| `*(p + 1)` | nilai elemen berikutnya | `95` |
| `p[2]` | sama dengan `*(p + 2)` | `70` |

## Array di dalam fungsi

Saat array dikirim ke fungsi, yang dikirim sebenarnya adalah **alamat elemen pertamanya**,
bukan salinan seluruh array. Karena itu, fungsi **bisa** mengubah isi array aslinya:

```c
void double_all(int numbers[], int count) {
    for (int i = 0; i < count; i++) {
        numbers[i] *= 2;
    }
}

int main(void) {
    int scores[] = {10, 20, 30};
    double_all(scores, 3);
    printf("%d %d %d\n", scores[0], scores[1], scores[2]);
    return 0;
}
```

Output:

```
20 40 60
```

Ini juga alasan dari Level 5: di dalam fungsi, `numbers` hanyalah sebuah alamat, jadi
`sizeof` tidak bisa menghitung jumlah elemennya. Karena itu `count` harus dikirim.

## `NULL`: pointer yang sengaja kosong

`NULL` adalah nilai khusus yang berarti "pointer ini tidak menunjuk ke mana-mana".
Beri nilai `NULL` pada pointer yang belum punya alamat, lalu periksa sebelum memakainya:

```c
int *p = NULL;

if (p == NULL) {
    printf("Pointer belum menunjuk ke mana-mana\n");
} else {
    printf("%d\n", *p);
}
```

Output:

```
Pointer belum menunjuk ke mana-mana
```

Memakai `*p` saat `p` bernilai `NULL` membuat program berhenti tiba-tiba. Pemeriksaan `p == NULL`
mencegahnya.

## Ingat

- Nama array adalah alamat elemen pertamanya, dan `p[i]` sama dengan `*(p + i)`.
- Fungsi yang menerima array menerima alamatnya, jadi bisa mengubah isi array aslinya.
- Beri `NULL` pada pointer yang belum punya alamat, dan periksa sebelum memakai `*p`.
