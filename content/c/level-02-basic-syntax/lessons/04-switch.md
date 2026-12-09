---
id: c-l2-switch
title: Memilih dengan switch
order: 4
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    int day = 3;

    switch (day) {
        case 1:
            printf("Senin\n");
            break;
        case 2:
            printf("Selasa\n");
            break;
        case 3:
            printf("Rabu\n");
            break;
        default:
            printf("Hari lain\n");
    }
    return 0;
}
```

Output:

```
Rabu
```

## Cara kerja `switch`

`switch` membandingkan **satu nilai** dengan beberapa kemungkinan nilai yang tepat:

| Bagian | Fungsinya |
|---|---|
| `switch (day)` | nilai yang diperiksa |
| `case 3:` | jika nilainya 3, mulai jalankan kode dari sini |
| `break;` | keluar dari `switch` |
| `default:` | dijalankan jika tidak ada `case` yang cocok |

`switch` ini sama dengan rangkaian `if (day == 1)`, `else if (day == 2)`, dan seterusnya, tetapi lebih mudah dibaca jika pilihannya banyak.

## Beberapa `case`, satu kode

Beberapa `case` boleh ditulis berurutan untuk menjalankan kode yang sama:

```c
char grade = 'B';

switch (grade) {
    case 'A':
    case 'B':
        printf("Bagus!\n");
        break;
    case 'C':
        printf("Cukup\n");
        break;
    default:
        printf("Ayo belajar lagi\n");
}
```

Output:

```
Bagus!
```

## Hati-hati: lupa `break`

Tanpa `break`, C **terus menjalankan** kode di `case` berikutnya, walaupun nilainya tidak cocok:

```c
int level = 1;

switch (level) {
    case 1:
        printf("Pemula\n");
    case 2:
        printf("Menengah\n");
        break;
    case 3:
        printf("Mahir\n");
}
```

Output:

```
Pemula
Menengah
```

`level` bernilai 1, tetapi `Menengah` ikut ditampilkan, karena `case 1` tidak punya `break`. C baru berhenti di `break` milik `case 2`.

## `switch` atau `if`?

Di C, nilai yang diperiksa `switch` harus berupa bilangan bulat, seperti `int`, atau `char`. `case` juga hanya bisa berisi nilai yang tepat, seperti `3` atau `'A'`. Jadi pakai `if` untuk:

- memeriksa rentang, seperti `score >= 80`;
- memeriksa `double`;
- memeriksa teks, seperti `"Senin"`. `switch (day)` dengan `day` berupa teks ditolak dengan error `switch quantity not an integer`.

## Ingat

- `switch` membandingkan satu nilai `int` atau `char` dengan beberapa `case` yang tepat.
- Akhiri setiap `case` dengan `break`, atau C ikut menjalankan `case` berikutnya.
- `default` dijalankan jika tidak ada `case` yang cocok.
- Untuk rentang nilai, `double`, atau teks, pakai `if`.
