---
id: java-l6-formatting
title: Menyusun Teks
order: 3
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        String name = "Siti";
        int xp = 120;
        int level = 3;

        String message = String.format("%s ada di Level %d dengan %d XP", name, level, xp);
        System.out.println(message);
    }
}
```

Output:

```
Siti ada di Level 3 dengan 120 XP
```

## `String.format`

Di Level 1, kamu memakai `System.out.printf` untuk menampilkan teks dari sebuah pola. `String.format` memakai pola dan **placeholder** yang sama, tetapi tidak langsung menampilkan hasilnya. Hasilnya berupa `String` yang bisa disimpan di variabel, lalu dipakai nanti:

| Placeholder | Untuk | Contoh nilai |
|---|---|---|
| `%s` | `String` | `"Siti"` |
| `%d` | `int` | `120` |
| `%.1f` | `double`, dengan 1 angka desimal | `81.666...` menjadi `81.7` |

## `printf` atau `String.format`?

Keduanya menghasilkan teks yang sama:

```java
double average = 245 / 3.0;
System.out.printf("Rata-rata: %.1f%n", average);

String message = String.format("Rata-rata: %.1f", average);
System.out.println(message);
```

Output:

```
Rata-rata: 81.7
Rata-rata: 81.7
```

| Pakai | Jika |
|---|---|
| `System.out.printf` | teksnya langsung ditampilkan |
| `String.format` | teksnya perlu disimpan dulu, misalnya untuk dikembalikan dari method atau disambung dengan teks lain |

Pola untuk `String.format` tidak perlu diakhiri `%n`, karena `println` yang menampilkannya sudah pindah baris.

## Menyusun teks di dalam perulangan

```java
String[] badges = {"Pemula", "Rajin", "Juara"};
String result = "";
for (int i = 0; i < badges.length; i++) {
    result += badges[i];
    if (i < badges.length - 1) {
        result += ", ";
    }
}
System.out.println(result);
```

Output:

```
Pemula, Rajin, Juara
```

Koma hanya ditambahkan jika elemennya **bukan** yang terakhir, jadi tidak ada koma di akhir.

## Ingat

- `String.format(pola, nilai...)` memakai pola yang sama seperti `printf`, tetapi hasilnya berupa `String` yang bisa disimpan.
- Pakai `printf` untuk langsung menampilkan teks, dan `String.format` untuk menyimpannya dulu.
- Teks bisa disusun sedikit demi sedikit dengan `+=` di dalam perulangan.
