---
id: c-l11-bubble-sort
title: Bubble Sort
order: 2
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int scores[] = {70, 95, 60, 85};
    int count = 4;

    for (int i = 0; i < count - 1; i++) {
        for (int j = 0; j < count - 1 - i; j++) {
            if (scores[j] > scores[j + 1]) {
                int temp = scores[j];
                scores[j] = scores[j + 1];
                scores[j + 1] = temp;
            }
        }
    }

    for (int i = 0; i < count; i++) {
        printf("%d ", scores[i]);
    }
    printf("\n");
    return 0;
}
```

Output:

```
60 70 85 95
```

## Mengurutkan langkah demi langkah

**Sorting** berarti menyusun data sesuai urutan, misalnya skor dari kecil ke besar. Kode di atas memakai cara yang disebut **bubble sort**:

1. Bandingkan dua elemen yang bersebelahan.
2. Jika urutannya salah (yang kiri lebih besar), tukar posisinya.
3. Geser ke pasangan berikutnya, sampai ujung array.

Setelah satu putaran penuh, nilai terbesar sudah "menggelembung" ke posisi paling akhir. Ulangi putarannya sampai semua elemen berada di tempatnya.

| Setelah putaran | Isi array | Yang sudah di tempatnya |
|---|---|---|
| awal | `70 95 60 85` | - |
| 1 | `70 60 85 95` | 95 |
| 2 | `60 70 85 95` | 85, 95 |
| 3 | `60 70 85 95` | semuanya |

## Kenapa `count - 1 - i`?

- Loop luar, `i`, adalah nomor putaran. Array berisi 4 elemen butuh paling banyak 3 putaran.
- Loop dalam, `j`, membandingkan `scores[j]` dengan `scores[j + 1]`. `j` berhenti satu sebelum indeks terakhir, agar `j + 1` tidak keluar dari array. Ingat, C tidak memeriksa indeks: membaca di luar array tidak menghentikan program, tetapi bisa memasukkan nilai acak ke hasil sorting-mu.
- Setiap putaran sudah menaruh satu nilai terbesar di akhir array. Jadi di putaran ke-`i`, `i` elemen terakhir tidak perlu diperiksa lagi.

## Menukar dua nilai dengan `temp`

```c
int a = 1;
int b = 2;
int temp = a;
a = b;
b = temp;
printf("%d %d\n", a, b);
```

Output:

```
2 1
```

Jika kamu langsung menulis `a = b;`, nilai lama `a` hilang. Karena itu, simpan dulu nilai `a` di variabel sementara, `temp`, sebelum `a` diganti. Seperti menukar isi dua gelas: kamu butuh gelas ketiga.

## Dari besar ke kecil

Untuk mengurutkan dari besar ke kecil, cukup balik perbandingannya: tukar jika yang kiri **lebih kecil**, yaitu `if (scores[j] < scores[j + 1])`. Hasilnya menjadi `95 85 70 60`.

## Ingat

- Bubble sort membandingkan dua elemen yang bersebelahan, lalu menukarnya jika urutannya salah.
- Setiap putaran menaruh satu nilai terbesar di akhir array.
- Tukar dua nilai dengan variabel sementara: `temp = a; a = b; b = temp;`.
- Ganti `>` menjadi `<` untuk mengurutkan dari besar ke kecil.
