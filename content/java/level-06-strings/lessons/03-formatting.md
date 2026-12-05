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

`String.format` menyusun teks dari sebuah pola. Setiap **placeholder** di dalam pola diganti dengan nilai setelahnya, sesuai urutan:

| Placeholder | Untuk | Contoh nilai |
|---|---|---|
| `%s` | `String` | `"Siti"` |
| `%d` | `int` | `120` |
| `%.1f` | `double`, dengan 1 angka desimal | `81.666...` menjadi `81.7` |

Bandingkan dengan menyambung memakai `+`:

```java
String name = "Siti";
int xp = 120;
System.out.println("Halo, " + name + "! XP kamu " + xp);
System.out.println(String.format("Halo, %s! XP kamu %d", name, xp));
```

Output:

```
Halo, Siti! XP kamu 120
Halo, Siti! XP kamu 120
```

Untuk teks yang panjang dengan banyak nilai, `String.format` biasanya lebih mudah dibaca.

## `System.out.printf`

`printf` memakai pola yang sama, tetapi langsung menampilkan hasilnya. `printf` tidak otomatis pindah baris, jadi tambahkan `%n` di akhir:

```java
double average = 245 / 3.0;
System.out.printf("Rata-rata: %.1f%n", average);
```

Output:

```
Rata-rata: 81.7
```

Catatan: di komputer dengan pengaturan bahasa Indonesia, `%.1f` bisa menampilkan **koma** sebagai tanda desimal, misalnya `81,7`.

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

- `String.format(pola, nilai...)` menyusun teks dengan `%s`, `%d`, dan `%.1f`.
- `System.out.printf` menampilkan teks dengan pola yang sama. Tambahkan `%n` untuk pindah baris.
- Teks bisa disusun sedikit demi sedikit dengan `+=` di dalam perulangan.
