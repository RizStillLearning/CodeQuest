---
id: c-l5-search
title: Mencari Nilai di Array
order: 3
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int scores[] = {80, 95, 70, 88};
    int count = 4;

    int highest = scores[0];
    for (int i = 1; i < count; i++) {
        if (scores[i] > highest) {
            highest = scores[i];
        }
    }

    printf("Skor tertinggi: %d\n", highest);
    return 0;
}
```

Output:

```
Skor tertinggi: 95
```

## Mencari nilai terbesar

Mulai dengan menganggap elemen pertama sebagai yang terbesar. Lalu bandingkan dengan
elemen-elemen berikutnya. Jika ada yang lebih besar, ganti `highest` dengan elemen itu.
Perulangannya bisa dimulai dari `i = 1`, karena `scores[0]` sudah dipakai sebagai nilai awal.

| `i` | `scores[i]` | `scores[i] > highest`? | `highest` sekarang |
|---|---|---|---|
| (awal) | | | 80 |
| 1 | 95 | ya | 95 |
| 2 | 70 | tidak | 95 |
| 3 | 88 | tidak | 95 |

Kenapa mulai dari `scores[0]`, bukan `0`? Jika semua nilainya negatif, misalnya
`{-5, -2, -9}`, mulai dari `0` akan menghasilkan `0`, padahal `0` tidak ada di array.

## Mencari apakah sebuah nilai ada

```c
int scores[] = {80, 100, 70};
int count = 3;
int found = 0;
for (int i = 0; i < count; i++) {
    if (scores[i] == 100) {
        found = 1;
        break;
    }
}

if (found) {
    printf("Ada skor sempurna!\n");
} else {
    printf("Belum ada skor sempurna.\n");
}
```

Output:

```
Ada skor sempurna!
```

`found` dimulai dari 0 (salah), dan berubah menjadi 1 (benar) saat nilainya ditemukan.
`break` menghentikan perulangan, karena tidak perlu mencari lagi.

## Menghitung elemen yang memenuhi syarat

```c
int scores[] = {80, 95, 60, 70, 88};
int count = 5;
int passed = 0;
for (int i = 0; i < count; i++) {
    if (scores[i] >= 75) {
        passed++;
    }
}
printf("Jumlah lulus: %d\n", passed);
```

Output:

```
Jumlah lulus: 3
```

`passed` dimulai dari 0 dan bertambah 1 setiap kali ada skor yang memenuhi syarat.

## Ingat

- Cari nilai terbesar dengan memulai dari elemen pertama, lalu bandingkan satu per satu.
- Untuk mencari, pakai `int found = 0;`, lalu ubah menjadi 1 dan `break` saat ketemu.
- Untuk menghitung, mulai dari 0 dan tambah 1 setiap kali syaratnya terpenuhi.
