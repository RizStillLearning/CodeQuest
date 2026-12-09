---
id: c-l4-math
title: Fungsi Matematika (math.h)
order: 4
xp: 20
---

## Coba ini

```c
#include <stdio.h>
#include <math.h>

int main(void) {
    printf("%.1f\n", sqrt(49));
    printf("%.0f\n", pow(2, 10));
    printf("%.1f\n", fabs(-2.5));
    return 0;
}
```

Output:

```
7.0
1024
2.5
```

## Fungsi siap pakai dari `math.h`

C punya kumpulan fungsi untuk menghitung di `math.h`. Agar bisa dipakai, tulis `#include <math.h>` di atas program, di bawah `#include <stdio.h>`.

| Fungsi | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `sqrt(x)` | akar kuadrat | `sqrt(49)` | `7.0` |
| `pow(a, b)` | `a` pangkat `b` | `pow(2, 10)` | `1024.0` |
| `fabs(x)` | nilai tanpa tanda minus | `fabs(-2.5)` | `2.5` |

Semua fungsi ini menerima dan mengembalikan `double`, jadi hasilnya ditampilkan dengan `%f`, seperti `%.1f` atau `%.0f`. `%.0f` menampilkan `double` tanpa angka di belakang titik.

## Membulatkan

| Fungsi | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `round(x)` | ke bilangan bulat terdekat | `round(7.5)` | `8.0` |
| `floor(x)` | ke bawah | `floor(7.8)` | `7.0` |
| `ceil(x)` | ke atas | `ceil(7.2)` | `8.0` |

`ceil` berguna saat sisa sekecil apa pun tetap butuh tempat. Misalnya 23 soal yang dibagi ke halaman berisi 5 soal butuh 5 halaman:

```c
int questions = 23;
int pages = (int) ceil(questions / 5.0);
printf("%d\n", pages);
```

Output:

```
5
```

`(int)` mengubah hasil `ceil`, yaitu `5.0`, menjadi `int`, jadi bisa ditampilkan dengan `%d`.

## Hati-hati: pembagian `int` sebelum dibulatkan

`ceil(23 / 5)` menghasilkan `4.0`, bukan `5.0`. `23 / 5` adalah pembagian dua `int`, jadi hasilnya sudah 4 sebelum sampai ke `ceil`. Tulis salah satunya sebagai `double`, seperti `23 / 5.0`, agar hasil pembagiannya 4.6.

## Ingat

- Tulis `#include <math.h>` untuk memakai fungsi matematika.
- `sqrt`, `pow`, dan `fabs` membantu menghitung, dan hasilnya selalu `double`.
- `round` membulatkan ke terdekat, `floor` ke bawah, dan `ceil` ke atas.
- Hati-hati dengan pembagian `int` sebelum membulatkan: tulis `5.0`, bukan `5`.
