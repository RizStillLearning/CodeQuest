---
id: c-l5-loop-array
title: Menelusuri Array
order: 2
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int scores[] = {80, 90, 70};
    int count = sizeof(scores) / sizeof(scores[0]);

    for (int i = 0; i < count; i++) {
        printf("Soal %d: %d\n", i + 1, scores[i]);
    }
    return 0;
}
```

Output:

```
Soal 1: 80
Soal 2: 90
Soal 3: 70
```

## `for` dengan indeks

`i` dimulai dari 0 dan berhenti **sebelum** `count`, jadi `i` bernilai 0, 1, dan 2: semua indeks array ini. `i + 1` dipakai agar nomor soalnya dimulai dari 1.

Pakai `i < count`, bukan `i <= count`. Dengan `<=`, perulangannya membaca `scores[3]`, yang berada di luar array, dan C tidak akan memperingatkanmu.

## Menjumlahkan dan menghitung rata-rata

```c
int scores[] = {80, 90, 70};
int count = 3;
int total = 0;
for (int i = 0; i < count; i++) {
    total += scores[i];
}

double average = (double) total / count;
printf("Total: %d\n", total);
printf("Rata-rata: %.1f\n", average);
```

Output:

```
Total: 240
Rata-rata: 80.0
```

`(double)` dipakai agar pembagiannya tidak membuang desimal, karena `total` dan `count` sama-sama `int`.

## Mengirim array ke fungsi

```c
int sum(int numbers[], int count) {
    int total = 0;
    for (int i = 0; i < count; i++) {
        total += numbers[i];
    }
    return total;
}

int main(void) {
    int scores[] = {80, 90, 70};
    printf("%d\n", sum(scores, 3));
    return 0;
}
```

Output:

```
240
```

`int numbers[]` berarti parameter ini menerima array `int`. Di dalam fungsi, C **tidak bisa** menghitung jumlah elemen array dengan `sizeof`, jadi jumlahnya harus dikirim sebagai parameter tambahan, seperti `count`.

## Ingat

- Telusuri array dengan `for (int i = 0; i < count; i++)`.
- Rata-rata = total dibagi jumlah elemen. Ubah ke `double` agar desimalnya tidak hilang.
- Saat mengirim array ke fungsi, kirim juga jumlah elemennya.
