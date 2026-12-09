---
id: java-l6-characters
title: Karakter dan Indeks
order: 1
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        String word = "CodeQuest";

        System.out.println(word.charAt(0));
        System.out.println(word.length());
        System.out.println(word.substring(0, 4));
        System.out.println(word.substring(4));
    }
}
```

Output:

```
C
9
Code
Quest
```

## String adalah deretan karakter

**String** (teks) adalah deretan **karakter**: huruf, angka, spasi, atau tanda baca. Seperti array, setiap karakter punya indeks yang dimulai dari 0.

| Indeks | 0 | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 |
|---|---|---|---|---|---|---|---|---|---|
| Karakter | C | o | d | e | Q | u | e | s | t |

| Kode | Hasil | Keterangan |
|---|---|---|
| `word.charAt(0)` | `'C'` | karakter di indeks 0, bertipe `char` |
| `word.length()` | `9` | jumlah karakter, termasuk spasi |

Perhatikan bedanya: String memakai `length()` **dengan** tanda kurung, sedangkan array memakai `length` **tanpa** tanda kurung.

## Mengambil potongan string: `substring`

| Kode | Hasil | Keterangan |
|---|---|---|
| `word.substring(0, 4)` | `Code` | indeks 0 sampai **sebelum** 4 |
| `word.substring(4)` | `Quest` | dari indeks 4 sampai akhir |

Indeks akhir pada `substring` **tidak ikut**.

## Menelusuri karakter

```java
String word = "kuis";
for (int i = 0; i < word.length(); i++) {
    System.out.println(word.charAt(i));
}
```

Output:

```
k
u
i
s
```

## `char` dan `String` berbeda

`charAt()` menghasilkan `char`, jadi bandingkan dengan tanda kutip satu dan `==`: `word.charAt(0) == 'k'`. Untuk `String` (tanda kutip dua), tetap pakai `.equals()`.

## Ingat

- String adalah deretan karakter, dengan indeks yang dimulai dari 0.
- `charAt(i)` mengambil satu karakter, dan `length()` menghitung jumlah karakter.
- `substring(awal, akhir)` mengambil potongan string. Indeks `akhir` tidak ikut.
- Bandingkan `char` dengan `==`, dan `String` dengan `.equals()`.
