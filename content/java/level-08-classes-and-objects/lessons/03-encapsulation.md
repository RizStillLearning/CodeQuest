---
id: java-l8-encapsulation
title: Melindungi Data dengan private
order: 3
xp: 20
---

## Coba ini

```java
class Player {
    private String name;
    private int xp;

    Player(String name) {
        this.name = name;
        this.xp = 0;
    }

    void addXp(int amount) {
        if (amount > 0) {
            xp += amount;
        }
    }

    String getName() {
        return name;
    }

    int getXp() {
        return xp;
    }
}

public class Main {
    public static void main(String[] args) {
        Player rina = new Player("Rina");
        rina.addXp(50);
        rina.addXp(-100);
        System.out.println(rina.getName() + ": " + rina.getXp() + " XP");
    }
}
```

Output:

```
Rina: 50 XP
```

## `private`

Field yang ditulis `private` hanya bisa diakses dari **dalam class itu sendiri**.
Kode di luar class, termasuk `main`, tidak bisa membaca atau mengubahnya secara langsung:

```java
rina.xp = 999; // Error: xp has private access in Player
```

Kenapa ini berguna? XP seharusnya hanya bertambah lewat aturan yang benar. Dengan
`private`, satu-satunya cara mengubah XP adalah lewat `addXp`, dan `addXp` menolak
jumlah negatif. Itulah kenapa `rina.addXp(-100)` tidak mengubah apa-apa.

Cara melindungi data seperti ini disebut **enkapsulasi**.

## Getter

Agar nilai field `private` tetap bisa dibaca, buat method yang mengembalikannya.
Method seperti ini disebut **getter**, dan biasanya diberi nama `get` + nama field-nya:

| Field | Getter |
|---|---|
| `private String name;` | `String getName()` |
| `private int xp;` | `int getXp()` |

Pada contoh ini tidak ada method untuk mengganti `name` sesukanya, jadi nama pemain
tidak bisa diubah setelah object dibuat.

## Ingat

- `private` membuat field hanya bisa diakses dari dalam class-nya.
- Ubah data `private` lewat method yang memeriksa aturannya, seperti `addXp`.
- Getter, seperti `getXp()`, dipakai untuk membaca nilai field `private`.
