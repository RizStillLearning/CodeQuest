---
id: c-l1-input
title: Input dari Pengguna
order: 4
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int main(void) {
    char name[50] = "";
    int age = 0;

    scanf("%49s", name);
    scanf("%d", &age);

    printf("Halo, %s!\n", name);
    printf("Tahun depan umurmu %d\n", age + 1);
    return 0;
}
```

Input yang diketik pengguna:

```
Budi
20
```

Output:

```
Halo, Budi!
Tahun depan umurmu 21
```

## Cara kerja `scanf`

| Bagian | Fungsinya |
|---|---|
| `scanf(...)` | **Menunggu** pengguna mengetik lalu menekan Enter, dan menyimpan hasilnya ke variabel. |
| `"%d"` | Jenis data yang dibaca. Placeholder-nya mirip dengan `printf`. |
| `&age` | **Alamat** variabel `age`, yaitu tempat nilai akan disimpan. |

Setiap `scanf` membaca **nilai berikutnya** yang diketik pengguna. `scanf` juga perlu tahu **di mana** nilai itu disimpan, jadi kamu memberikan alamat variabelnya dengan `&`. Tanpa `&`, program bisa berhenti tiba-tiba (crash) atau menyimpan nilai yang aneh.

Variabelnya diberi nilai awal (`0` atau `""`) agar tidak berisi angka acak sebelum diisi.

## Placeholder untuk `scanf`

| Tipe | Contoh | Catatan |
|---|---|---|
| `int` | `scanf("%d", &age);` | |
| `double` | `scanf("%lf", &height);` | `%lf` (huruf L kecil dan f), bukan `%f` seperti `printf` |
| `char` | `scanf(" %c", &grade);` | Spasi sebelum `%c` melewati Enter dari baris sebelumnya |
| teks (satu kata) | `scanf("%49s", name);` | Tanpa `&` |

## Membaca teks

- `char name[50]` adalah kotak untuk teks sampai 49 huruf (1 tempat dipakai untuk penanda akhir teks). `%49s` membatasi bacaan agar tidak melebihi kotaknya.
- Untuk teks, **tidak** perlu `&`.
- `%s` hanya membaca **satu kata**: berhenti di spasi pertama. Jika pengguna mengetik `Budi Santoso`, yang tersimpan hanya `Budi`.

## Input di soal Tulis Kode

Di soal Tulis Kode, kamu tidak mengetik saat programnya berjalan. Inputnya sudah ditulis lebih dulu di kotak **Input** di bawah editor, satu baris untuk setiap nilai yang dibaca. Ganti isinya, lalu tekan **Jalankan** untuk mencoba input lain.

Saat jawabanmu dikirim, programmu dijalankan dengan contoh input dari soal, lalu sekali lagi dengan input lain. Jadi hitung outputnya dari input yang dibaca, jangan menuliskan hasilnya langsung.

Di soal Tulis Kode, jangan menampilkan pertanyaan seperti `printf("Nama: ");` sebelum membaca input. Teksnya ikut tampil di output, sehingga outputmu tidak sama lagi dengan yang diharapkan.

## Ingat

- `scanf("%d", &age);` membaca angka ke dalam `age`. Jangan lupa `&`.
- `double` dibaca dengan `%lf`, satu karakter dengan `" %c"`, dan teks dengan `%49s` tanpa `&`.
- Setiap `scanf` membaca nilai berikutnya dari input.
