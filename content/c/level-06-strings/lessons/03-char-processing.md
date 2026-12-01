---
id: c-l6-char-processing
title: Mengolah Karakter (ctype.h)
order: 3
xp: 20
---

## Coba ini

```c
#include <stdio.h>
#include <ctype.h>

int main(void) {
    char word[] = "kuis";

    for (int i = 0; word[i] != '\0'; i++) {
        word[i] = toupper(word[i]);
    }

    printf("%s\n", word);
    return 0;
}
```

Output:

```
KUIS
```

## Fungsi-fungsi dari `ctype.h`

`ctype.h` berisi fungsi untuk memeriksa dan mengubah **satu karakter**.
Tambahkan `#include <ctype.h>` di paling atas.

| Fungsi | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `toupper(c)` | mengubah menjadi huruf kapital | `toupper('k')` | `'K'` |
| `tolower(c)` | mengubah menjadi huruf kecil | `tolower('K')` | `'k'` |
| `isdigit(c)` | apakah `c` angka 0–9 | `isdigit('7')` | benar (bukan 0) |
| `isalpha(c)` | apakah `c` huruf | `isalpha('7')` | salah (0) |
| `isspace(c)` | apakah `c` spasi | `isspace(' ')` | benar (bukan 0) |

Fungsi ini hanya bekerja pada **satu karakter**. Untuk mengubah seluruh teks, pakai
perulangan seperti pada contoh di atas.

## Menghitung jenis karakter

```c
char code[] = "Kuis 2026";
int letters = 0;
int digits = 0;
for (int i = 0; code[i] != '\0'; i++) {
    if (isalpha(code[i])) {
        letters++;
    } else if (isdigit(code[i])) {
        digits++;
    }
}
printf("Huruf: %d\n", letters);
printf("Angka: %d\n", digits);
```

Output:

```
Huruf: 4
Angka: 4
```

Spasi bukan huruf dan bukan angka, jadi tidak dihitung.

## Menyamakan jawaban sebelum dibandingkan

Pengguna sering mengetik huruf kapital tanpa sengaja. Ubah dulu jawabannya menjadi
huruf kecil semua, baru bandingkan dengan `strcmp`:

```c
char answer[] = "JaVa";
for (int i = 0; answer[i] != '\0'; i++) {
    answer[i] = tolower(answer[i]);
}

if (strcmp(answer, "java") == 0) {
    printf("Benar!\n");
}
```

Output:

```
Benar!
```

## Ingat

- `toupper` dan `tolower` mengubah satu karakter. Butuh `#include <ctype.h>`.
- `isdigit`, `isalpha`, dan `isspace` memeriksa jenis karakter.
- Untuk mengolah seluruh teks, telusuri karakternya sampai bertemu `'\0'`.
