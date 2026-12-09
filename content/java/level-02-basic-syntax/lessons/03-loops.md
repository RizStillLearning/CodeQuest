---
id: java-l2-loops
title: "Loop: for, while, dan do-while"
order: 3
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        for (int i = 1; i <= 3; i++) {
            System.out.println("Soal " + i);
        }
    }
}
```

Output:

```
Soal 1
Soal 2
Soal 3
```

## Loop `for`

**Loop** (perulangan) menjalankan kode yang sama berkali-kali. `for` punya tiga bagian, dipisahkan titik koma:

| Bagian | Fungsinya |
|---|---|
| `int i = 1` | Nilai awal. Dijalankan sekali, di awal. |
| `i <= 3` | Kondisi. Diperiksa sebelum setiap putaran. Jika `false`, loop berhenti. |
| `i++` | Langkah. Dijalankan setelah setiap putaran. |

## Berapa kali loop-nya berjalan?

| Kode | Nilai `i` | Jumlah putaran |
|---|---|---|
| `for (int i = 0; i < 3; i++)` | 0, 1, 2 | 3 kali |
| `for (int i = 0; i <= 3; i++)` | 0, 1, 2, 3 | 4 kali |
| `for (int i = 1; i <= 5; i++)` | 1, 2, 3, 4, 5 | 5 kali |

Perhatikan bedanya `<` dan `<=`: salah satu tanda ini sering membuat loop berjalan satu kali terlalu banyak atau terlalu sedikit.

## Menjumlahkan dengan loop

```java
int totalXp = 0;
for (int i = 0; i < 5; i++) {
    totalXp += 10;
}
System.out.println(totalXp); // 50
```

## Loop `while`

`while` terus mengulang **selama** kondisinya `true`:

```java
int xp = 0;
while (xp < 30) {
    xp += 10;
    System.out.println(xp);
}
```

Output:

```
10
20
30
```

Setelah `xp` menjadi 30, kondisi `xp < 30` bernilai `false`, jadi loop berhenti.

Pakai `for` jika kamu tahu berapa kali harus mengulang. Pakai `while` jika kamu mengulang sampai sesuatu terjadi.

## Loop `do-while`

`do-while` mirip `while`, tetapi kondisinya diperiksa **setelah** isinya dijalankan:

```java
int tries = 0;
do {
    tries++;
    System.out.println("Percobaan " + tries);
} while (tries < 3);
```

Output:

```
Percobaan 1
Percobaan 2
Percobaan 3
```

Karena kondisinya baru diperiksa di akhir, isi `do-while` **selalu dijalankan minimal sekali**, walaupun kondisinya sudah `false` dari awal:

```java
int xp = 100;
do {
    System.out.println("XP: " + xp);
} while (xp < 50);
```

Output:

```
XP: 100
```

Dengan `while (xp < 50)` biasa, isinya tidak pernah dijalankan. Pakai `do-while` jika sesuatu harus dikerjakan dulu sebelum bisa diperiksa, misalnya meminta input lalu memeriksa apakah inputnya benar. Jangan lupa titik koma setelah `while (...)`.

## Hati-hati: infinite loop

Jika nilai di dalam kondisi tidak pernah berubah, `while` tidak akan pernah berhenti (**infinite loop**):

```java
int xp = 0;
while (xp < 30) {
    System.out.println(xp); // lupa menambah xp: loop ini tidak pernah berhenti!
}
```

Pastikan ada baris di dalam loop yang membuat kondisinya suatu saat menjadi `false`.

## Ingat

- `for (awal; kondisi; langkah)` mengulang selama kondisinya `true`.
- `i < 3` berjalan 3 kali (dari 0), `i <= 3` berjalan 4 kali.
- `while` mengulang selama kondisinya `true`.
- `do { } while (kondisi);` menjalankan isinya dulu, baru memeriksa kondisinya, jadi isinya selalu berjalan minimal sekali.
- Pastikan kondisi `while` suatu saat menjadi `false`.
