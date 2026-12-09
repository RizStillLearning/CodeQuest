---
id: java-l8-constructors-methods
title: Constructor dan Method
order: 2
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        Player budi = new Player("Budi", 120);
        budi.addXp(30);
        System.out.println(budi.info());
    }
}

class Player {
    String name;
    int xp;

    Player(String name, int xp) {
        this.name = name;
        this.xp = xp;
    }

    void addXp(int amount) {
        xp += amount;
    }

    String info() {
        return name + " punya " + xp + " XP";
    }
}
```

Output:

```
Budi punya 150 XP
```

## Constructor

**Constructor** dijalankan otomatis saat object dibuat dengan `new`. Biasanya dipakai untuk mengisi field-fieldnya, jadi `new Player("Budi", 120)` langsung membuat pemain yang lengkap.

- Nama constructor **sama persis** dengan nama class.
- Constructor tidak punya return type, bahkan `void` pun tidak.

## `this`

Di dalam constructor, `name` adalah **parameter**, sedangkan `this.name` adalah **field** milik object ini. `this.name = name;` artinya: isi field `name` dengan nilai parameter `name`.

| Kode | Artinya |
|---|---|
| `this.name` | field milik object ini |
| `name` | parameter (karena namanya sama, parameter yang dipakai) |

## Hati-hati: lupa `this`

```java
Player(String name, int xp) {
    name = name; // hanya mengisi parameter dengan dirinya sendiri
    xp = xp;
}
```

Tanpa `this`, kedua sisi `=` adalah parameter, jadi field-nya tidak pernah terisi dan tetap `null` dan `0`.

## Method milik object

`addXp` dan `info` ditulis **tanpa** `static`, jadi keduanya milik setiap object, dan dipanggil lewat object-nya: `budi.addXp(30)`. Di dalam method, field bisa dipakai langsung, seperti `xp += amount;`.

Sekarang kamu tahu arti `static` dari Level 4: method `static` milik class, dan dipanggil tanpa object. Method tanpa `static` milik setiap object.

## Ingat

- Constructor bernama sama dengan class, tanpa return type, dan dijalankan saat `new`.
- `this.field = parameter;` mengisi field dari parameter yang namanya sama.
- Method tanpa `static` dipanggil lewat object: `budi.addXp(30)`.
