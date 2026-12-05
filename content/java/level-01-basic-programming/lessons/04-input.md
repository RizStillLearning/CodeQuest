---
id: java-l1-input
title: Input dari Pengguna
order: 4
xp: 20
---

## Coba ini

```java
import java.util.Scanner;

public class Main {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);
        String name = input.nextLine();
        int age = input.nextInt();
        int nextAge = age + 1;

        System.out.println("Halo, " + name + "!");
        System.out.println("Tahun depan umurmu " + nextAge);
    }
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

## Cara kerja `Scanner`

| Bagian | Fungsinya |
|---|---|
| `import java.util.Scanner;` | Agar kamu bisa memakai `Scanner`. Ditulis paling atas, sebelum `public class`. |
| `Scanner input = new Scanner(System.in);` | Membuat `Scanner` bernama `input` yang membaca apa yang diketik pengguna (`System.in`). Cukup dibuat sekali. |
| `input.nextLine()` | **Menunggu** pengguna mengetik lalu menekan Enter, dan menghasilkan satu baris teks. |

Untuk sekarang, anggap dua baris pertama sebagai kerangka yang dibutuhkan untuk membaca input, seperti `public class Main`.

## Membaca angka

Setiap pemanggilan membaca **nilai berikutnya** yang diketik pengguna:

| Kode | Membaca | Pengguna mengetik | Isi variabelnya |
|---|---|---|---|
| `String name = input.nextLine();` | satu baris teks | `Budi` | `"Budi"` |
| `int age = input.nextInt();` | bilangan bulat | `20` | `20` |
| `double height = input.nextDouble();` | bilangan desimal | `1.75` | `1.75` |

## Hati-hati: angka lalu teks

`nextInt()` dan `nextDouble()` hanya membaca angkanya, tanpa Enter di belakangnya. Jika setelah itu kamu memanggil `nextLine()`, yang terbaca adalah sisa baris angka tadi, yaitu teks kosong. Baca teksnya lebih dulu, seperti pada contoh di atas, atau panggil `input.nextLine();` sekali lagi untuk membuang sisa baris itu.

## Input di soal Tulis Kode

Di soal Tulis Kode, kamu tidak mengetik saat programnya berjalan. Inputnya sudah ditulis lebih dulu di kotak **Input** di bawah editor, satu baris untuk setiap nilai yang dibaca. Ganti isinya, lalu tekan **Jalankan** untuk mencoba input lain.

Saat jawabanmu dikirim, programmu dijalankan dengan contoh input dari soal, lalu sekali lagi dengan input lain. Jadi hitung outputnya dari input yang dibaca, jangan menuliskan hasilnya langsung.

Di soal Tulis Kode, jangan menampilkan pertanyaan seperti `System.out.print("Nama: ");` sebelum membaca input. Teksnya ikut tampil di output, sehingga outputmu tidak sama lagi dengan yang diharapkan.

## Ingat

- Tulis `import java.util.Scanner;` di paling atas, lalu buat `Scanner input = new Scanner(System.in);` sekali.
- `nextLine()` membaca teks, `nextInt()` bilangan bulat, dan `nextDouble()` bilangan desimal.
- Setelah membaca angka, `nextLine()` membaca sisa baris angka itu dulu.
