---
id: java-l9-override
title: Override dan Polymorphism
order: 2
xp: 20
---

## Coba ini

```java
import java.util.ArrayList;

public class Main {
    public static void main(String[] args) {
        ArrayList<Player> members = new ArrayList<>();
        members.add(new Player("Budi"));
        members.add(new Mentor("Siti"));

        for (Player m : members) {
            System.out.println(m.info());
        }
    }
}

class Player {
    String name;

    Player(String name) {
        this.name = name;
    }

    String role() {
        return "Pemain";
    }

    String info() {
        return name + " (" + role() + ")";
    }
}

class Mentor extends Player {
    Mentor(String name) {
        super(name);
    }

    @Override
    String role() {
        return "Mentor";
    }
}
```

Output:

```
Budi (Pemain)
Siti (Mentor)
```

## Override: mengganti method superclass

`Mentor` menulis ulang method `role()` milik `Player` dengan nama, parameter, dan return type yang **sama persis**. Ini disebut **override**. Untuk object `Mentor`, yang dipakai adalah versi milik `Mentor`.

`@Override` di atas method meminta Java memeriksa bahwa method itu memang mengganti method superclass. Jika kamu salah ketik, misalnya `String rol()`, Java langsung memberi error, daripada diam-diam membuat method baru.

## Polymorphism

Perhatikan `ArrayList<Player>` pada contoh di atas: isinya boleh `Player` maupun `Mentor`, karena seorang mentor juga seorang pemain. Saat `m.info()` memanggil `role()`, Java memakai versi milik **object yang sebenarnya**:

| Object | `role()` yang dipakai | Hasil `info()` |
|---|---|---|
| `new Player("Budi")` | milik `Player` | `Budi (Pemain)` |
| `new Mentor("Siti")` | milik `Mentor` | `Siti (Mentor)` |

Kemampuan satu perintah yang sama bekerja berbeda sesuai object-nya disebut **polymorphism**.

## Override `toString`

Setiap class di Java mewarisi method `toString()`, yang dipakai saat object ditampilkan dengan `println`. Itulah sumber teks aneh seperti `[I@6d06d69c` di Level 5. Override `toString()` agar object-mu tampil rapi:

```java
public class Main {
    public static void main(String[] args) {
        System.out.println(new Player("Rina"));
    }
}

class Player {
    String name;

    Player(String name) {
        this.name = name;
    }

    @Override
    public String toString() {
        return "Pemain " + name;
    }
}
```

Output:

```
Pemain Rina
```

`toString` harus ditulis `public`, karena versi di superclass-nya juga `public`.

## Ingat

- Override: tulis ulang method superclass dengan nama, parameter, dan return type yang sama.
- Tulis `@Override` agar Java memeriksa bahwa method-nya benar-benar mengganti method superclass.
- Variabel bertipe superclass boleh berisi object subclass, dan method yang dipakai sesuai object sebenarnya.
- Override `public String toString()` agar `println(object)` tampil rapi.
