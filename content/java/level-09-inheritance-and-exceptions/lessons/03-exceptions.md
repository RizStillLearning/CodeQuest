---
id: java-l9-exceptions
title: "Exception: try dan catch"
order: 3
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        String text = "12a";
        try {
            int number = Integer.parseInt(text);
            System.out.println("Angkanya " + number);
        } catch (NumberFormatException e) {
            System.out.println(text + " bukan angka");
        }
        System.out.println("Program tetap berjalan");
    }
}
```

Output:

```
12a bukan angka
Program tetap berjalan
```

## Menangkap exception

**Exception** adalah error yang terjadi saat program berjalan. Tanpa ditangani, program
langsung berhenti. Dengan `try` dan `catch`, kamu bisa menangkapnya:

| Bagian | Fungsinya |
|---|---|
| `try { ... }` | Kode yang mungkin menyebabkan exception. |
| `catch (NumberFormatException e) { ... }` | Dijalankan jika terjadi exception jenis itu di dalam `try`. |

Saat exception terjadi, Java **langsung melompat** ke `catch`. Baris di dalam `try` setelah
baris yang error tidak dijalankan.

## Exception yang sudah kamu temui

| Exception | Biasanya terjadi saat |
|---|---|
| `NumberFormatException` | `Integer.parseInt("12a")` |
| `InputMismatchException` | `nextInt()` menerima input yang bukan angka |
| `ArrayIndexOutOfBoundsException` | indeks di luar array |
| `NullPointerException` | memakai nilai `null`, seperti di Level 7 |
| `ArithmeticException` | membagi bilangan bulat dengan nol |

## `finally`: selalu dijalankan

Kode di dalam `finally` **selalu** dijalankan, baik terjadi exception maupun tidak:

```java
int[] scores = {80, 95};
try {
    System.out.println(scores[5]);
} catch (ArrayIndexOutOfBoundsException e) {
    System.out.println("Indeks tidak ada");
} finally {
    System.out.println("Pemeriksaan selesai");
}
```

Output:

```
Indeks tidak ada
Pemeriksaan selesai
```

## `throw`: membuat exception sendiri

Kamu juga bisa melempar exception sendiri saat aturan programmu dilanggar:

```java
static void addXp(int amount) {
    if (amount <= 0) {
        throw new IllegalArgumentException("XP harus lebih dari 0");
    }
    System.out.println("XP bertambah " + amount);
}

public static void main(String[] args) {
    try {
        addXp(50);
        addXp(-10);
    } catch (IllegalArgumentException e) {
        System.out.println("Gagal: " + e.getMessage());
    }
}
```

Output:

```
XP bertambah 50
Gagal: XP harus lebih dari 0
```

`e.getMessage()` mengambil pesan yang ditulis saat exception dibuat.

## Ingat

- Tulis kode yang mungkin error di dalam `try`, dan cara menanganinya di dalam `catch`.
- Tulis jenis exception yang kamu harapkan, seperti `catch (NumberFormatException e)`.
- `finally` selalu dijalankan.
- `throw new IllegalArgumentException("pesan");` melempar exception saat aturan dilanggar.
