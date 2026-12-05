---
id: java-l7-loop-collections
title: Menelusuri ArrayList dan HashMap
order: 3
xp: 20
---

## Coba ini

```java
import java.util.ArrayList;

public class Main {
    public static void main(String[] args) {
        ArrayList<Integer> scores = new ArrayList<>();
        scores.add(80);
        scores.add(95);
        scores.add(70);

        int total = 0;
        for (int score : scores) {
            total += score;
        }
        System.out.println("Total: " + total);
    }
}
```

Output:

```
Total: 245
```

## Menelusuri ArrayList

ArrayList bisa ditelusuri dengan for-each, sama seperti array. Jika kamu butuh indeksnya, pakai `i < scores.size()` dan `scores.get(i)`.

## Menelusuri HashMap

| Kode | Yang didapat di setiap putaran |
|---|---|
| `for (String name : xp.keySet())` | key-nya |
| `for (int value : xp.values())` | value-nya |

```java
HashMap<String, Integer> xp = new HashMap<>();
xp.put("Budi", 120);
xp.put("Siti", 95);
xp.put("Rina", 50);

int total = 0;
for (int value : xp.values()) {
    total += value;
}
System.out.println("Total XP: " + total);
```

Output:

```
Total XP: 265
```

Ingat, urutan isi HashMap tidak dijamin. Menjumlahkan tidak bergantung pada urutan, jadi hasilnya selalu sama.

## Menghitung kemunculan

HashMap sangat cocok untuk menghitung berapa kali sesuatu muncul. Misalnya, berapa banyak pengguna yang memilih setiap jawaban:

```java
String[] answers = {"A", "B", "A", "C", "A", "B"};
HashMap<String, Integer> count = new HashMap<>();
for (String a : answers) {
    count.put(a, count.getOrDefault(a, 0) + 1);
}

System.out.println("A: " + count.get("A"));
System.out.println("B: " + count.get("B"));
System.out.println("C: " + count.get("C"));
```

Output:

```
A: 3
B: 2
C: 1
```

`count.getOrDefault(a, 0)` mengambil jumlah sementara untuk jawaban `a`, atau 0 jika jawaban itu belum pernah muncul. Lalu jumlahnya ditambah 1 dan disimpan lagi dengan `put`.

## Ingat

- Telusuri ArrayList dengan for-each, atau dengan `size()` dan `get(i)`.
- Telusuri HashMap dengan `keySet()` untuk key, atau `values()` untuk value.
- Untuk menghitung kemunculan, pakai `count.put(x, count.getOrDefault(x, 0) + 1);`.
