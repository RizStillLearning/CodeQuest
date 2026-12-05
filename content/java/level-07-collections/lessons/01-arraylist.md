---
id: java-l7-arraylist
title: ArrayList
order: 1
xp: 20
---

## Coba ini

```java
import java.util.ArrayList;

public class Main {
    public static void main(String[] args) {
        ArrayList<String> badges = new ArrayList<>();
        badges.add("Pemula");
        badges.add("Rajin");

        System.out.println(badges);
        System.out.println(badges.get(0));
        System.out.println(badges.size());
    }
}
```

Output:

```
[Pemula, Rajin]
Pemula
2
```

## Apa itu ArrayList?

**ArrayList** adalah daftar yang **ukurannya bisa berubah**. Berbeda dengan array, kamu bisa terus menambah atau menghapus elemen.

| Kode | Artinya |
|---|---|
| `import java.util.ArrayList;` | Agar kamu bisa memakai `ArrayList`. Ditulis paling atas. |
| `ArrayList<String>` | ArrayList yang berisi `String` |
| `new ArrayList<>()` | membuat ArrayList baru yang masih kosong |

Mulai dari sini, contoh tidak menampilkan baris `import`.

## Method ArrayList

| Method | Fungsinya | Contoh |
|---|---|---|
| `add(x)` | menambah `x` di akhir | `badges.add("Juara");` |
| `get(i)` | mengambil elemen di indeks `i` | `badges.get(0)` |
| `set(i, x)` | mengganti elemen di indeks `i` dengan `x` | `badges.set(0, "Master");` |
| `remove(i)` | menghapus elemen di indeks `i` | `badges.remove(0);` |
| `size()` | jumlah elemen | `badges.size()` |
| `contains(x)` | apakah `x` ada di dalam daftar | `badges.contains("Rajin")` |

Setelah `remove(0)`, elemen-elemen berikutnya **bergeser** maju: elemen yang tadinya di indeks 1 sekarang di indeks 0.

Berbeda dengan array, ArrayList bisa langsung ditampilkan dengan `println`.

## Array vs ArrayList

| | Array | ArrayList |
|---|---|---|
| Ukuran | tetap | bisa berubah |
| Ambil elemen | `scores[0]` | `scores.get(0)` |
| Jumlah elemen | `scores.length` | `scores.size()` |

## Hati-hati: `int` harus ditulis `Integer`

ArrayList tidak bisa berisi tipe dasar seperti `int`. Pakai pasangannya:

| Tipe dasar | Ditulis di dalam `< >` |
|---|---|
| `int` | `Integer` |
| `double` | `Double` |
| `boolean` | `Boolean` |
| `char` | `Character` |

```java
ArrayList<Integer> scores = new ArrayList<>();
scores.add(80);
scores.add(95);
System.out.println(scores.get(0) + scores.get(1));
```

Output:

```
175
```

`ArrayList<int>` menyebabkan error saat compile. Setelah ditulis `Integer`, nilainya tetap bisa dipakai seperti `int` biasa.

## Ingat

- `ArrayList<Tipe> nama = new ArrayList<>();` membuat daftar yang ukurannya bisa berubah.
- Pakai `add`, `get`, `set`, `remove`, `size`, dan `contains`.
- Untuk angka, tulis `ArrayList<Integer>`, bukan `ArrayList<int>`.
