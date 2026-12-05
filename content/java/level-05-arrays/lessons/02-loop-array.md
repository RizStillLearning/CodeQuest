---
id: java-l5-loop-array
title: Menelusuri Array
order: 2
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        int[] scores = {80, 90, 70};

        for (int i = 0; i < scores.length; i++) {
            System.out.println("Soal " + (i + 1) + ": " + scores[i]);
        }
    }
}
```

Output:

```
Soal 1: 80
Soal 2: 90
Soal 3: 70
```

## `for` dengan indeks

`i` dimulai dari 0 dan berhenti **sebelum** `scores.length`, jadi `i` bernilai 0, 1, dan 2: semua indeks array ini. `i + 1` dipakai agar nomor soalnya dimulai dari 1.

Pakai `i < scores.length`, bukan `i <= scores.length`. Dengan `<=`, perulangannya mencoba membaca `scores[3]`, yang tidak ada.

## for-each: tanpa indeks

Jika kamu hanya butuh nilainya, pakai **for-each**:

```java
int[] scores = {80, 90, 70};
for (int score : scores) {
    System.out.println(score);
}
```

Output:

```
80
90
70
```

Baca `for (int score : scores)` sebagai "untuk setiap `score` di dalam `scores`".

| Pakai | Jika kamu butuh |
|---|---|
| `for (int score : scores)` | nilainya saja |
| `for (int i = 0; i < scores.length; i++)` | indeksnya juga |

## Menjumlahkan dan menghitung rata-rata

```java
int[] scores = {80, 90, 70};
int total = 0;
for (int score : scores) {
    total += score;
}

double average = (double) total / scores.length;
System.out.println("Total: " + total);
System.out.println("Rata-rata: " + average);
```

Output:

```
Total: 240
Rata-rata: 80.0
```

`(double)` dipakai agar pembagiannya tidak membuang desimal, karena `total` dan `scores.length` sama-sama `int`.

## Ingat

- Telusuri indeks dengan `for (int i = 0; i < array.length; i++)`.
- Pakai for-each, `for (int x : array)`, jika kamu hanya butuh nilainya.
- Rata-rata = total dibagi `array.length`. Ubah ke `double` agar desimalnya tidak hilang.
