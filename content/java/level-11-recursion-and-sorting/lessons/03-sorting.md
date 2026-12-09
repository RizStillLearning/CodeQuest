---
id: java-l11-sorting
title: Mengurutkan dengan Arrays.sort dan Collections.sort
order: 3
xp: 20
---

## Coba ini

```java
import java.util.ArrayList;
import java.util.Arrays;
import java.util.Collections;

public class Main {
    public static void main(String[] args) {
        int[] scores = {70, 95, 60, 85};
        Arrays.sort(scores);
        System.out.println(Arrays.toString(scores));

        ArrayList<String> names = new ArrayList<>();
        names.add("Siti");
        names.add("Budi");
        names.add("Rina");
        Collections.sort(names);
        System.out.println(names);
    }
}
```

Output:

```
[60, 70, 85, 95]
[Budi, Rina, Siti]
```

## Sorting siap pakai

Kamu tidak perlu menulis bubble sort setiap kali ingin mengurutkan. Java sudah menyediakannya:

| Untuk | Tulis | Butuh `import` |
|---|---|---|
| array | `Arrays.sort(scores);` | `java.util.Arrays` |
| `ArrayList` | `Collections.sort(names);` | `java.util.Collections` |

Keduanya mengurutkan isinya **secara langsung**, dari kecil ke besar. Teks diurutkan sesuai abjad, seperti di kamus.

## Dari besar ke kecil

```java
ArrayList<Integer> xp = new ArrayList<>();
xp.add(120);
xp.add(250);
xp.add(180);
Collections.sort(xp, Collections.reverseOrder());
System.out.println(xp);
```

Output:

```
[250, 180, 120]
```

`Collections.reverseOrder()` membalik urutannya. Cara ini hanya bisa dipakai untuk `ArrayList` atau array berisi object, seperti `Integer[]`. Untuk array `int[]`, urutkan dengan `Arrays.sort`, lalu telusuri dari indeks terakhir.

## Mengurutkan object dengan `Comparable`

Bagaimana Java tahu cara mengurutkan pemain? Berdasarkan nama atau XP? Kamu yang menentukannya, dengan interface **`Comparable`** dan method `compareTo`:

```java
import java.util.ArrayList;
import java.util.Collections;

public class Main {
    public static void main(String[] args) {
        ArrayList<Player> players = new ArrayList<>();
        players.add(new Player("Budi", 120));
        players.add(new Player("Siti", 250));
        players.add(new Player("Rina", 180));

        Collections.sort(players);
        for (int i = 0; i < players.size(); i++) {
            Player p = players.get(i);
            System.out.println((i + 1) + ". " + p.name + " - " + p.xp + " XP");
        }
    }
}

class Player implements Comparable<Player> {
    String name;
    int xp;

    Player(String name, int xp) {
        this.name = name;
        this.xp = xp;
    }

    public int compareTo(Player other) {
        return other.xp - xp;
    }
}
```

Output:

```
1. Siti - 250 XP
2. Rina - 180 XP
3. Budi - 120 XP
```

`compareTo` membandingkan object ini dengan `other`, dan hasilnya menentukan urutannya:

| Hasil `compareTo` | Artinya |
|---|---|
| negatif | object ini ditaruh **sebelum** `other` |
| 0 | keduanya setara |
| positif | object ini ditaruh **setelah** `other` |

`other.xp - xp` bernilai negatif jika XP object ini lebih besar, jadi pemain dengan XP terbesar ditaruh di depan. Untuk urutan dari XP terkecil, tulis `xp - other.xp`.

## Hati-hati: object tanpa `Comparable`

Jika `Player` tidak memakai `Comparable`, `Collections.sort(players)` ditolak, karena Java tidak tahu cara membandingkan dua pemain. Untuk array berisi object, `Arrays.sort` berhenti dengan `ClassCastException`.

## Ingat

- `Arrays.sort(array)` dan `Collections.sort(list)` mengurutkan isinya secara langsung, dari kecil ke besar.
- `Collections.sort(list, Collections.reverseOrder())` mengurutkan dari besar ke kecil.
- Untuk mengurutkan object, pakai `implements Comparable<Player>` dan tulis `public int compareTo(Player other)`.
- `compareTo` yang negatif menaruh object ini di depan `other`.
