---
id: java-l9-inheritance
title: Inheritance (Pewarisan)
order: 1
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        Mentor siti = new Mentor("Siti");
        Player budi = new Player("Budi");

        siti.help(budi);
        siti.addXp(5);

        System.out.println(budi.name + ": " + budi.xp + " XP");
        System.out.println(siti.name + ": " + siti.xp + " XP, membantu " + siti.helped + " kali");
    }
}

class Player {
    String name;
    int xp;

    Player(String name) {
        this.name = name;
    }

    void addXp(int amount) {
        xp += amount;
    }
}

class Mentor extends Player {
    int helped;

    Mentor(String name) {
        super(name);
    }

    void help(Player p) {
        p.addXp(10);
        helped++;
    }
}
```

Output:

```
Budi: 10 XP
Siti: 5 XP, membantu 1 kali
```

## Mewarisi class yang sudah ada

Seorang mentor juga seorang pemain: punya nama, punya XP, dan bisa menambah XP. Bedanya, mentor juga bisa membantu pemain lain. Daripada menulis ulang semuanya, `Mentor` **mewarisi** `Player` dengan kata `extends`.

| Istilah | Di contoh |
|---|---|
| **superclass** (class induk) | `Player` |
| **subclass** (class anak) | `Mentor` |

`Mentor` otomatis punya semua field dan method milik `Player` (`name`, `xp`, dan `addXp`), ditambah miliknya sendiri (`helped` dan `help`). Itulah kenapa `siti.addXp(5)` bisa dipanggil, walaupun `addXp` tidak ditulis di dalam `Mentor`.

## `super(...)`: memanggil constructor superclass

`super(name);` menjalankan constructor milik `Player`, sehingga `name` milik mentor ikut terisi.

- `super(...)` harus menjadi **baris pertama** di dalam constructor subclass.
- Jika constructor superclass membutuhkan parameter, seperti `Player(String name)`, constructor subclass **wajib** memanggil `super(...)` dengan argumen yang sesuai. Jika tidak, Java menolak menjalankan kodenya, dengan error `constructor Player in class Player cannot be applied to given types`.

## Ingat

- `class Mentor extends Player` membuat subclass `Mentor` mewarisi field dan method milik superclass-nya, `Player`.
- Subclass boleh menambah field dan method miliknya sendiri.
- `super(...)` memanggil constructor superclass, dan harus menjadi baris pertama constructor subclass.
