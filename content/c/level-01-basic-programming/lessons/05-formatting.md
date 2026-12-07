---
id: c-l1-formatting
title: Menyusun Teks dengan printf
order: 5
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    char name[] = "Siti";
    int xp = 120;
    int level = 3;

    printf("%s ada di Level %d dengan %d XP\n", name, level, xp);
    return 0;
}
```

Output:

```
Siti ada di Level 3 dengan 120 XP
```

## Beberapa placeholder dalam satu `printf`

Sejauh ini, setiap `printf` menampilkan satu nilai. Satu `printf` juga bisa berisi beberapa placeholder. Nilainya ditulis setelah teks, dipisahkan koma, dan diisikan **sesuai urutan**:

| Placeholder | Diisi dengan | Tampil |
|---|---|---|
| `%s` | `name` | `Siti` |
| `%d` pertama | `level` | `3` |
| `%d` kedua | `xp` | `120` |

Di C, tanda `+` tidak bisa menyambung teks. Jadi untuk menyusun satu baris dari teks dan beberapa nilai, pakai satu `printf` dengan beberapa placeholder. Bandingkan dengan menampilkannya sepotong-sepotong:

```c
char name[] = "Siti";
int xp = 120;
printf("Halo, ");
printf("%s", name);
printf("! XP kamu ");
printf("%d\n", xp);
printf("Halo, %s! XP kamu %d\n", name, xp);
```

Output:

```
Halo, Siti! XP kamu 120
Halo, Siti! XP kamu 120
```

Hasilnya sama, tetapi satu `printf` jauh lebih pendek dan lebih mudah dibaca.

## Perhitungan sebagai nilai

Seperti `age + 1` di pelajaran Input, nilai setelah teks boleh berupa perhitungan. Hasilnya yang ditampilkan:

```c
int age = 20;
int xp = 120;
printf("Tahun depan umurmu %d\n", age + 1);
printf("XP setelah bonus: %d\n", xp + 50);
```

Output:

```
Tahun depan umurmu 21
XP setelah bonus: 170
```

## Mengatur jumlah desimal

Kamu sudah mengenal `%.2f` di pelajaran Tipe Data. Angka setelah titik menentukan jumlah angka desimal, dan placeholder ini juga bisa ditulis di tengah teks:

```c
double accuracy = 87.456;
double price = 12.5;
printf("Akurasi: %.1f\n", accuracy);
printf("Harga: %.2f\n", price);
```

Output:

```
Akurasi: 87.5
Harga: 12.50
```

Angkanya dibulatkan, jadi 87.456 menjadi 87.5. Jika desimalnya kurang, ditambahkan angka 0, jadi 12.5 menjadi 12.50.

## Hati-hati: placeholder harus cocok dengan nilainya

```c
double price = 12.5;
printf("%d\n", price);   // angka yang salah, bukan 12.5
printf("%.1f\n", price); // 12.5
```

C tidak mengubah `price` menjadi `int` untuk `%d`, jadi yang tampil angka yang salah. Pakai `%d` untuk `int`, `%f` atau `%.2f` untuk `double`, `%c` untuk `char`, dan `%s` untuk teks. Jumlah dan urutan nilainya juga harus sama dengan placeholder-nya.

## Ingat

- Satu `printf` bisa berisi beberapa placeholder. Nilainya diisikan sesuai urutan.
- Nilai di dalam `printf` boleh berupa perhitungan, seperti `xp + 50`.
- Placeholder harus cocok dengan tipe nilainya: `%d` untuk `int`, `%.2f` untuk `double`, `%c` untuk `char`, dan `%s` untuk teks.
