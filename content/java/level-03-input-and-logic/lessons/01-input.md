---
id: java-l3-input
title: Input Lanjutan
order: 1
xp: 20
---

## Coba ini

```java
import java.util.Scanner;

public class Main {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);
        int count = input.nextInt();
        int total = 0;

        for (int i = 0; i < count; i++) {
            int score = input.nextInt();
            total += score;
        }

        System.out.println("Jumlah skor: " + total);
    }
}
```

Input yang diketik pengguna:

```
3
80
75
90
```

Output:

```
Jumlah skor: 245
```

Contoh berikutnya hanya menampilkan kode di dalam `main`. Jangan lupa menulis `import java.util.Scanner;` di paling atas.

## Membaca input di dalam perulangan

`input.nextInt()` di dalam perulangan dijalankan sekali di setiap putaran, dan setiap kali membaca **angka berikutnya**. Angka pertama (`3`) dibaca sebelum perulangan, dan menentukan berapa kali perulangannya berjalan:

| Putaran | `nextInt()` membaca | `total` |
|---|---|---|
| 1 | `80` | 80 |
| 2 | `75` | 155 |
| 3 | `90` | 245 |

Program yang sama bisa menjumlahkan 2 skor atau 100 skor. Cukup ganti angka pertama, lalu ketik skor sebanyak itu.

## Beberapa angka dalam satu baris

`nextInt()` melewati spasi dan Enter di antara angka, jadi angkanya boleh ditulis dalam satu baris. Input ini menghasilkan output yang sama dengan contoh di atas:

```
3
80 75 90
```

| Method | Membaca sampai |
|---|---|
| `nextInt()`, `nextDouble()` | spasi atau Enter berikutnya: satu angka |
| `nextLine()` | Enter berikutnya: satu baris penuh, termasuk spasinya |

## Berhenti di nilai penanda

Kadang jumlah inputnya tidak diketahui lebih dulu. Pengguna mengetik skor satu per satu, lalu mengetik `-1` sebagai tanda bahwa inputnya sudah selesai:

```java
Scanner input = new Scanner(System.in);
int total = 0;
int score = input.nextInt();

while (score != -1) {
    total += score;
    score = input.nextInt();
}

System.out.println("Jumlah skor: " + total);
```

Input yang diketik pengguna:

```
80
75
90
-1
```

Output:

```
Jumlah skor: 245
```

`-1` di sini disebut **nilai penanda**: bukan skor, hanya tanda untuk berhenti. Perhatikan bahwa `nextInt()` ditulis dua kali:

| Baris | Fungsinya |
|---|---|
| `int score = input.nextInt();` sebelum `while` | Membaca skor pertama, agar kondisi `while` bisa diperiksa. |
| `score = input.nextInt();` di akhir perulangan | Membaca skor berikutnya. Tanpa baris ini, `score` tidak pernah berubah dan perulangannya tidak pernah berhenti. |

Pilih penanda yang tidak mungkin menjadi data asli. Skor bisa bernilai 0, jadi penandanya `-1`, bukan `0`.

## Meminta ulang input yang salah

Dengan cara yang sama, program bisa meminta input lagi sampai nilainya masuk akal:

```java
Scanner input = new Scanner(System.in);
int score = input.nextInt();

while (score < 0 || score > 100) {
    System.out.println("Skor harus 0 sampai 100. Coba lagi.");
    score = input.nextInt();
}

System.out.println("Skormu " + score);
```

Input yang diketik pengguna:

```
120
-5
85
```

Output:

```
Skor harus 0 sampai 100. Coba lagi.
Skor harus 0 sampai 100. Coba lagi.
Skormu 85
```

Selama skornya di luar 0 sampai 100, perulangan menampilkan pesan lalu membaca skor baru. Jika skor pertama sudah benar, isi perulangannya tidak dijalankan sama sekali.

## Jika inputnya tidak sesuai

| Yang terjadi | Error |
|---|---|
| `nextInt()` dipanggil, tetapi input sudah habis | `NoSuchElementException` |
| Pengguna mengetik sesuatu yang bukan angka | `InputMismatchException` |

Di soal Tulis Kode, error pertama muncul jika kotak **Input** berisi lebih sedikit angka daripada yang dibaca programmu. Cara menangani error seperti ini akan kamu pelajari di level selanjutnya.

## Ingat

- `nextInt()` di dalam perulangan membaca angka berikutnya di setiap putaran, baik di baris yang sama maupun di baris baru.
- Jika jumlah inputnya diketahui, baca jumlahnya dulu, lalu pakai `for`.
- Jika tidak, baca sampai nilai penanda dengan `while`: sekali sebelum perulangan, dan sekali di akhir setiap putaran.
- Cara yang sama bisa meminta ulang input yang salah.
