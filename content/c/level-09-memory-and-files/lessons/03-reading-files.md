---
id: c-l9-reading-files
title: Membaca dari File
order: 3
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    // Buat file contoh dulu
    FILE *f = fopen("scores.txt", "w");
    fprintf(f, "Budi 120\nSiti 95\nRina 50\n");
    fclose(f);

    f = fopen("scores.txt", "r");
    if (f == NULL) {
        printf("File tidak ditemukan\n");
        return 1;
    }

    char name[20];
    int xp = 0;
    int total = 0;
    while (fscanf(f, "%19s %d", name, &xp) == 2) {
        printf("%s: %d XP\n", name, xp);
        total += xp;
    }
    fclose(f);

    printf("Total: %d XP\n", total);
    return 0;
}
```

Output:

```
Budi: 120 XP
Siti: 95 XP
Rina: 50 XP
Total: 265 XP
```

## Membaca dengan `fscanf`

`fscanf(f, ...)` bekerja seperti `scanf`, tetapi membaca dari file `f`. Hasil `fscanf`
adalah **jumlah nilai yang berhasil dibaca**:

| Hasil | Artinya |
|---|---|
| `2` | nama dan XP berhasil dibaca |
| kurang dari `2` | data habis, atau formatnya tidak cocok |

Jadi `while (fscanf(f, "%19s %d", name, &xp) == 2)` terus membaca selama setiap baris berhasil
dibaca, dan berhenti sendiri di akhir file.

## Membaca per baris dengan `fgets`

`fgets` membaca satu baris utuh, termasuk spasi di dalamnya:

```c
FILE *f = fopen("log.txt", "w");
fprintf(f, "Kuis 1 selesai\nKuis 2 selesai\n");
fclose(f);

f = fopen("log.txt", "r");
char line[100];
int count = 0;
while (fgets(line, sizeof(line), f) != NULL) {
    count++;
    printf("%d. %s", count, line);
}
fclose(f);
```

Output:

```
1. Kuis 1 selesai
2. Kuis 2 selesai
```

`fgets` menghasilkan `NULL` saat file sudah habis. Baris yang dibaca masih berisi `\n`
di akhirnya, jadi `printf` di atas tidak perlu menambahkan `\n` lagi.

## Hati-hati: jangan pakai `while (!feof(f))`

Kode seperti ini sering ditemukan di internet, tetapi salah:

```c
while (!feof(f)) {
    fscanf(f, "%d", &score);
    total += score;
}
```

`feof` baru bernilai benar **setelah** pembacaan gagal. Akibatnya, perulangan berjalan sekali
lagi setelah data terakhir, `fscanf` gagal, dan nilai terakhir **dihitung dua kali**.
Periksa hasil `fscanf` atau `fgets` secara langsung, seperti pada contoh-contoh di atas.

## Ingat

- `fscanf(f, ...)` membaca seperti `scanf`, dan menghasilkan jumlah nilai yang berhasil dibaca.
- Ulangi selama hasilnya sesuai: `while (fscanf(...) == 2)`.
- `fgets(line, sizeof(line), f)` membaca satu baris, dan menghasilkan `NULL` di akhir file.
- Jangan memakai `while (!feof(f))` untuk membaca file.
