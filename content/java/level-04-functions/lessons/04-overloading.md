---
id: java-l4-overloading
title: Method Overloading
order: 4
xp: 20
---

## Coba ini

```java
public class Main {
    static int add(int a, int b) {
        return a + b;
    }

    static int add(int a, int b, int c) {
        return a + b + c;
    }

    static double add(double a, double b) {
        return a + b;
    }

    public static void main(String[] args) {
        System.out.println(add(2, 3));
        System.out.println(add(1, 2, 3));
        System.out.println(add(2.5, 1.5));
    }
}
```

Output:

```
5
6
4.0
```

## Satu nama, beberapa versi

Ketiga method di atas bernama sama, `add`, tetapi parameternya berbeda. Menulis beberapa method dengan nama yang sama dan parameter yang berbeda disebut **method overloading**. Java memilih versi yang dipanggil dari argumennya:

| Pemanggilan | Versi yang dipakai | Kenapa |
|---|---|---|
| `add(2, 3)` | `add(int a, int b)` | dua argumen `int` |
| `add(1, 2, 3)` | `add(int a, int b, int c)` | tiga argumen |
| `add(2.5, 1.5)` | `add(double a, double b)` | dua argumen `double` |

Parameternya harus berbeda dalam **jumlah** atau **tipe**. Kamu sudah sering memakai method yang di-overload: `System.out.println()` punya versi untuk `int`, `double`, `String`, dan tipe lainnya.

## Versi singkat dan versi lengkap

Overloading sering dipakai untuk membuat versi singkat dari sebuah method:

```java
static void showXp(String name, int xp) {
    System.out.println(name + " punya " + xp + " XP");
}

static void showXp(String name) {
    showXp(name, 0);
}

public static void main(String[] args) {
    showXp("Siti", 120);
    showXp("Budi");
}
```

Output:

```
Siti punya 120 XP
Budi punya 0 XP
```

`showXp(String name)` cukup memanggil versi lengkapnya dengan XP 0, jadi kode untuk menampilkan kalimatnya hanya ditulis sekali.

## Hati-hati: return type saja tidak cukup

```java
static int score() {
    return 10;
}

static double score() { // Error: method score() is already defined
    return 10.0;
}
```

Kedua method ini punya nama dan parameter yang sama persis, dan hanya berbeda return type-nya. Saat kamu menulis `score()`, Java tidak bisa tahu versi mana yang kamu maksud, jadi kodenya ditolak.

## Ingat

- Method overloading: beberapa method bernama sama dengan parameter yang berbeda.
- Parameternya harus berbeda dalam jumlah atau tipenya.
- Java memilih versi yang dipakai dari argumen yang dikirim.
- Method yang hanya berbeda return type-nya tidak boleh ditulis bersama.
