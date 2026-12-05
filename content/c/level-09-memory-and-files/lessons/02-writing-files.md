---
id: c-l9-writing-files
title: Menulis ke File
order: 2
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    FILE *f = fopen("scores.txt", "w");
    if (f == NULL) {
        printf("Gagal membuka file\n");
        return 1;
    }

    fprintf(f, "Budi %d\n", 120);
    fprintf(f, "Siti %d\n", 95);
    fclose(f);

    printf("Skor tersimpan\n");
    return 0;
}
```

Output:

```
Skor tersimpan
```

Isi file `scores.txt` setelah program dijalankan:

```
Budi 120
Siti 95
```

## Kenapa file?

Variabel hilang saat program selesai. Agar data seperti skor atau progres tetap ada saat program dijalankan lagi, simpan ke **file**. File-nya dibuat di folder tempat program dijalankan.

## Membuka, menulis, dan menutup file

| Kode | Fungsinya |
|---|---|
| `FILE *f` | pointer ke file yang dibuka |
| `fopen("scores.txt", "w")` | membuka file dengan mode tertentu |
| `fprintf(f, ...)` | menulis ke file, persis seperti `printf`, tetapi tujuannya file `f` |
| `fclose(f)` | menutup file. Data baru benar-benar tersimpan setelah file ditutup. |

| Mode | Artinya |
|---|---|
| `"r"` | membaca. Gagal jika file-nya tidak ada. |
| `"w"` | menulis. **Isi lama dihapus**, atau file baru dibuat. |
| `"a"` | menambah. Isi baru ditambahkan di akhir file. |

Jika `fopen` gagal, misalnya karena file-nya tidak ada untuk mode `"r"`, hasilnya `NULL`. Selalu periksa sebelum memakai `f`.

## Menambah tanpa menghapus

```c
FILE *f = fopen("log.txt", "w");
fprintf(f, "Kuis 1 selesai\n");
fclose(f);

f = fopen("log.txt", "a");
fprintf(f, "Kuis 2 selesai\n");
fclose(f);

printf("Log tersimpan\n");
```

Output:

```
Log tersimpan
```

Isi `log.txt`:

```
Kuis 1 selesai
Kuis 2 selesai
```

Jika baris kedua juga memakai `"w"`, isi `log.txt` hanya tinggal `Kuis 2 selesai`.

## Ingat

- `fopen(nama, mode)` membuka file, dan hasilnya `NULL` jika gagal.
- `"w"` menulis ulang dari awal, `"a"` menambah di akhir, dan `"r"` membaca.
- `fprintf(f, ...)` menulis ke file seperti `printf`.
- Selalu tutup file dengan `fclose(f)`.
