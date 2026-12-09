---
id: java-l2-switch
title: Memilih dengan switch
order: 4
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        int day = 3;

        switch (day) {
            case 1:
                System.out.println("Senin");
                break;
            case 2:
                System.out.println("Selasa");
                break;
            case 3:
                System.out.println("Rabu");
                break;
            default:
                System.out.println("Hari lain");
        }
    }
}
```

Output:

```
Rabu
```

## Cara kerja `switch`

`switch` membandingkan **satu nilai** dengan beberapa kemungkinan nilai yang tepat:

| Bagian | Fungsinya |
|---|---|
| `switch (day)` | nilai yang diperiksa |
| `case 3:` | jika nilainya 3, mulai jalankan kode dari sini |
| `break;` | keluar dari `switch` |
| `default:` | dijalankan jika tidak ada `case` yang cocok |

Nilai yang diperiksa boleh berupa `int`, `char`, atau `String`. `switch` ini sama dengan rangkaian `if (day == 1)`, `else if (day == 2)`, dan seterusnya, tetapi lebih mudah dibaca jika pilihannya banyak.

## Beberapa `case`, satu kode

Beberapa `case` boleh ditulis berurutan untuk menjalankan kode yang sama:

```java
char grade = 'B';

switch (grade) {
    case 'A':
    case 'B':
        System.out.println("Bagus!");
        break;
    case 'C':
        System.out.println("Cukup");
        break;
    default:
        System.out.println("Ayo belajar lagi");
}
```

Output:

```
Bagus!
```

## Hati-hati: lupa `break`

Tanpa `break`, Java **terus menjalankan** kode di `case` berikutnya, walaupun nilainya tidak cocok:

```java
int level = 1;

switch (level) {
    case 1:
        System.out.println("Pemula");
    case 2:
        System.out.println("Menengah");
        break;
    case 3:
        System.out.println("Mahir");
}
```

Output:

```
Pemula
Menengah
```

`level` bernilai 1, tetapi `Menengah` ikut ditampilkan, karena `case 1` tidak punya `break`. Java baru berhenti di `break` milik `case 2`.

## `switch` atau `if`?

`case` hanya bisa berisi nilai yang tepat, seperti `3`, `'A'`, atau `"Senin"`. Untuk memeriksa rentang, seperti `score >= 80`, pakai `if`.

## Bentuk singkat dengan `->`

Sejak Java 14, `case` juga bisa ditulis dengan `->`. Dengan bentuk ini, setiap `case` hanya menjalankan kodenya sendiri, jadi tidak perlu `break`, dan beberapa nilai cukup dipisahkan koma:

```java
int day = 6;

switch (day) {
    case 6, 7 -> System.out.println("Akhir pekan");
    default -> System.out.println("Hari kerja");
}
```

Output:

```
Akhir pekan
```

## Ingat

- `switch` membandingkan satu nilai dengan beberapa `case` yang tepat.
- Akhiri setiap `case` dengan `break`, atau Java ikut menjalankan `case` berikutnya.
- `default` dijalankan jika tidak ada `case` yang cocok.
- Untuk rentang nilai, seperti `score >= 80`, pakai `if`.
