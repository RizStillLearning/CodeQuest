---
id: java-l1-formatting
title: Menyusun Teks dengan printf
order: 5
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        String name = "Siti";
        int xp = 120;
        int level = 3;

        System.out.printf("%s ada di Level %d dengan %d XP%n", name, level, xp);
    }
}
```

Output:

```
Siti ada di Level 3 dengan 120 XP
```

## Apa itu `printf`?

`System.out.printf` menampilkan teks dari sebuah **pola**. Di dalam pola ada **placeholder**, yaitu tanda yang "memesan tempat" untuk sebuah nilai. Setiap placeholder diganti dengan nilai yang ditulis setelah polanya, **sesuai urutan**: `%s` diisi `name`, `%d` pertama diisi `level`, dan `%d` kedua diisi `xp`.

| Placeholder | Untuk | Contoh nilai |
|---|---|---|
| `%s` | `String` | `"Siti"` |
| `%d` | `int` | `120` |
| `%.2f` | `double`, dengan 2 angka desimal | `12.5` tampil sebagai `12.50` |
| `%n` | pindah ke baris baru | |

Placeholder harus cocok dengan nilainya. Jika `%d` diisi teks, misalnya `"Siti"`, program berhenti dengan error.

Bandingkan dengan menyambung teks memakai `+`:

```java
String name = "Siti";
int xp = 120;
System.out.println("Halo, " + name + "! XP kamu " + xp);
System.out.printf("Halo, %s! XP kamu %d%n", name, xp);
```

Output:

```
Halo, Siti! XP kamu 120
Halo, Siti! XP kamu 120
```

Dengan `printf`, teksnya tidak terpotong-potong oleh tanda kutip dan `+`, jadi lebih mudah dibaca, dan spasinya lebih mudah diperiksa.

## Perhitungan sebagai nilai

Nilai setelah pola juga boleh berupa perhitungan. Hasilnya yang ditampilkan:

```java
int age = 20;
int xp = 120;
System.out.printf("Tahun depan umurmu %d%n", age + 1);
System.out.printf("XP setelah bonus: %d%n", xp + 50);
```

Output:

```
Tahun depan umurmu 21
XP setelah bonus: 170
```

## Mengatur jumlah desimal

`%.1f` menampilkan `double` dengan 1 angka desimal, `%.2f` dengan 2, dan seterusnya:

```java
double accuracy = 87.456;
double price = 12.5;
System.out.printf("Akurasi: %.1f%n", accuracy);
System.out.printf("Harga: %.2f%n", price);
```

Output:

```
Akurasi: 87.5
Harga: 12.50
```

Angkanya dibulatkan, jadi 87.456 menjadi 87.5. Jika desimalnya kurang, ditambahkan angka 0, jadi 12.5 menjadi 12.50.

Catatan: di komputer dengan pengaturan bahasa Indonesia, `%.1f` bisa menampilkan **koma** sebagai tanda desimal, misalnya `87,5`. Di CodeQuest, yang tampil selalu titik.

## Hati-hati: jangan lupa `%n`

```java
System.out.printf("Level %d", 3);
System.out.printf("XP %d", 120);
```

Output:

```
Level 3XP 120
```

Seperti `print`, `printf` tidak otomatis pindah baris, jadi output berikutnya menempel di baris yang sama. Tulis `"Level %d%n"` agar `XP 120` tampil di baris baru.

## Ingat

- `System.out.printf(pola, nilai...)` menampilkan teks. Setiap placeholder diganti dengan nilai berikutnya, sesuai urutan.
- `%s` untuk `String`, `%d` untuk `int`, dan `%.2f` untuk `double` dengan 2 angka desimal.
- Akhiri pola dengan `%n` agar output berikutnya pindah baris.
