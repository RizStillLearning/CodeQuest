---
id: c-l6-string-functions
title: Fungsi untuk Teks (string.h)
order: 2
xp: 20
---

## Coba ini

```c
#include <stdio.h>
#include <string.h>

int main(void) {
    char name[20] = "";
    strcpy(name, "Budi");

    char greeting[30] = "Halo, ";
    strcat(greeting, name);

    printf("%s\n", greeting);
    printf("%d\n", strcmp(name, "Budi") == 0);
    return 0;
}
```

Output:

```
Halo, Budi
1
```

## Fungsi-fungsi dari `string.h`

Teks di C adalah array, jadi kamu **tidak bisa** memakai `=` untuk mengisinya, `+` untuk
menyambungnya, atau `==` untuk membandingkannya. Pakai fungsi-fungsi ini:

| Fungsi | Fungsinya | Contoh |
|---|---|---|
| `strlen(a)` | menghitung panjang teks | `strlen("Budi")` menghasilkan 4 |
| `strcpy(a, b)` | menyalin teks `b` ke dalam `a` | `strcpy(name, "Budi");` |
| `strcat(a, b)` | menambahkan teks `b` di akhir `a` | `strcat(greeting, name);` |
| `strcmp(a, b)` | membandingkan `a` dan `b` | `0` jika sama persis |

## Membandingkan teks dengan `strcmp`

`strcmp` menghasilkan **0 jika kedua teks sama persis**, dan angka selain 0 jika berbeda:

```c
char answer[] = "java";
if (strcmp(answer, "java") == 0) {
    printf("Benar!\n");
}
```

Output:

```
Benar!
```

Jangan lupa `== 0`. Karena 0 berarti salah di dalam `if`, `if (strcmp(a, b))` justru
bernilai benar saat kedua teksnya **berbeda**.

## Hati-hati: `=` dan `==` tidak bisa dipakai untuk teks

```c
char name[20] = "";
name = "Budi";             // Error: array tidak bisa diisi dengan =
if (name == "Budi") { }    // Salah: membandingkan alamat memori, bukan isi teks
```

Pakai `strcpy(name, "Budi");` untuk mengisi, dan `strcmp(name, "Budi") == 0` untuk membandingkan.

## Hati-hati: ukuran array harus cukup

`strcpy` dan `strcat` tidak memeriksa ukuran array. Jika teksnya lebih panjang dari
array tujuan, C menulis di luar array, dan programnya bisa berhenti tiba-tiba. Pastikan arraynya
cukup besar untuk semua huruf, ditambah 1 untuk `'\0'`.

## Ingat

- `strcpy(a, b)` mengisi teks, dan `strcat(a, b)` menyambung teks.
- `strcmp(a, b) == 0` berarti kedua teks sama persis.
- Jangan pakai `=` atau `==` untuk teks.
- Array tujuan `strcpy` dan `strcat` harus cukup besar.
