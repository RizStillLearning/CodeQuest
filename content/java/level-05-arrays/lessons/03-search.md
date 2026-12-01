---
id: java-l5-search
title: Mencari Nilai di Array
order: 3
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        int[] scores = {80, 95, 70, 88};

        int highest = scores[0];
        for (int score : scores) {
            if (score > highest) {
                highest = score;
            }
        }

        System.out.println("Skor tertinggi: " + highest);
    }
}
```

Output:

```
Skor tertinggi: 95
```

## Mencari nilai terbesar

Mulai dengan menganggap elemen pertama sebagai yang terbesar. Lalu bandingkan dengan
setiap elemen. Jika ada yang lebih besar, ganti `highest` dengan elemen itu.

| `score` | `score > highest`? | `highest` sekarang |
|---|---|---|
| 80 | tidak | 80 |
| 95 | ya | 95 |
| 70 | tidak | 95 |
| 88 | tidak | 95 |

Kenapa mulai dari `scores[0]`, bukan `0`? Jika semua nilainya negatif, misalnya
`{-5, -2, -9}`, mulai dari `0` akan menghasilkan `0`, padahal `0` tidak ada di array.

## Mencari apakah sebuah nilai ada

```java
String[] badges = {"Pemula", "Rajin", "Juara"};
boolean found = false;
for (String badge : badges) {
    if (badge.equals("Rajin")) {
        found = true;
        break;
    }
}
System.out.println(found);
```

Output:

```
true
```

`found` dimulai dari `false`, dan berubah menjadi `true` saat nilainya ditemukan.
`break` menghentikan perulangan, karena tidak perlu mencari lagi. Ingat, `String`
dibandingkan dengan `.equals()`.

## Menghitung elemen yang memenuhi syarat

```java
int[] scores = {80, 95, 60, 70, 88};
int passed = 0;
for (int score : scores) {
    if (score >= 75) {
        passed++;
    }
}
System.out.println("Jumlah lulus: " + passed);
```

Output:

```
Jumlah lulus: 3
```

`passed` dimulai dari 0 dan bertambah 1 setiap kali ada skor yang memenuhi syarat.

## Ingat

- Cari nilai terbesar dengan memulai dari elemen pertama, lalu bandingkan satu per satu.
- Untuk mencari, pakai `boolean found = false;`, lalu ubah menjadi `true` dan `break` saat ketemu.
- Untuk menghitung, mulai dari 0 dan tambah 1 setiap kali syaratnya terpenuhi.
