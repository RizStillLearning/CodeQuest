---
id: java-l8-classes
title: Membuat Class dan Object
order: 1
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        Player budi = new Player();
        budi.name = "Budi";
        budi.xp = 120;

        Player siti = new Player();
        siti.name = "Siti";
        siti.xp = 95;

        System.out.println(budi.name + " punya " + budi.xp + " XP");
        System.out.println(siti.name + " punya " + siti.xp + " XP");
    }
}

class Player {
    String name;
    int xp;
}
```

Output:

```
Budi punya 120 XP
Siti punya 95 XP
```

## Class dan object

Java adalah bahasa **berorientasi objek** (OOP, *Object-Oriented Programming*): program disusun dari object-object yang punya data sendiri.

| Istilah | Artinya | Di contoh |
|---|---|---|
| **Class** | cetakan, yang menjelaskan data apa saja yang dimiliki | `class Player` |
| **Field** | data yang dimiliki setiap object | `name` dan `xp` |
| **Object** | benda nyata yang dibuat dari cetakan | `budi` dan `siti` |

`new Player()` membuat object baru dari class `Player`. Kamu sebenarnya sudah melakukannya sejak Level 3: `new Scanner(System.in)` dan `new ArrayList<>()` juga membuat object.

## Setiap object punya datanya sendiri

`budi` dan `siti` dibuat dari class yang sama, tetapi datanya terpisah. Mengubah `budi.xp` tidak mengubah `siti.xp`. Field diambil atau diubah dengan titik: `budi.xp`.

Field yang belum diisi punya nilai bawaan: `0` untuk `int`, `false` untuk `boolean`, dan `null` untuk `String`.

## Di mana class ditulis?

Untuk sekarang, tulis `class Player` di file yang sama, di bawah `public class Main`, **tanpa** kata `public`. Java bisa menjalankan file seperti ini secara langsung, dan saat itu Java memulai dari class pertama di file. Karena itu, `public class Main`, yang berisi `main`, ditulis paling atas. Di proyek sungguhan, setiap class biasanya ditulis di filenya sendiri, misalnya `Player.java`.

## Ingat

- Class adalah cetakan, dan object adalah benda yang dibuat dari cetakan itu.
- Field adalah data milik setiap object.
- `new NamaClass()` membuat object baru.
- Setiap object punya datanya sendiri. Ambil dan ubah field dengan titik.
- Tulis `public class Main` paling atas, dan class lainnya di bawahnya.
