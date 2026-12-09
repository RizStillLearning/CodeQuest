---
id: java-l3-nested
title: Nested If dan Nested Loop
order: 2
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        int score = 85;
        boolean finished = true;

        if (finished) {
            if (score >= 80) {
                System.out.println("Lulus dengan nilai A");
            } else {
                System.out.println("Lulus");
            }
        } else {
            System.out.println("Kuis belum selesai");
        }
    }
}
```

Output:

```
Lulus dengan nilai A
```

## `if` di dalam `if`

`if` bisa ditulis di dalam `if` lain, seperti kotak di dalam kotak. Ini disebut **nested if** (`if` bersarang). `if` yang di dalam hanya diperiksa jika `if` yang di luar bernilai `true`.

| `finished` | `score` | Output |
|---|---|---|
| `true` | `85` | Lulus dengan nilai A |
| `true` | `70` | Lulus |
| `false` | berapa pun | Kuis belum selesai |

Pastikan setiap `{` punya pasangan `}`. Tulis isi setiap `{ }` agak masuk ke kanan, supaya mudah terlihat `}` mana yang menutup `if` mana.

Kadang nested `if` bisa diganti dengan `&&`:

```java
int score = 85;
boolean finished = true;

if (finished && score >= 80) {
    System.out.println("Lulus dengan nilai A");
}
```

Pakai `&&` jika kamu hanya butuh satu pilihan. Pakai nested `if` jika setiap kondisi punya pilihan `else` sendiri, seperti pada contoh pertama.

## Loop di dalam loop (nested loop)

```java
for (int level = 1; level <= 2; level++) {
    for (int question = 1; question <= 3; question++) {
        System.out.println("Level " + level + " - Soal " + question);
    }
}
```

Output:

```
Level 1 - Soal 1
Level 1 - Soal 2
Level 1 - Soal 3
Level 2 - Soal 1
Level 2 - Soal 2
Level 2 - Soal 3
```

Untuk setiap putaran loop luar, loop dalam berjalan **sampai selesai**. Loop luar berjalan 2 kali dan loop dalam 3 kali, jadi `println` dijalankan 2 × 3 = 6 kali.

## Ingat

- `if` di dalam `if` hanya diperiksa jika `if` luarnya `true`.
- Setiap `{` harus punya pasangan `}`.
- Jika ada loop di dalam loop, loop dalam berjalan sampai selesai di setiap putaran loop luar.
- Jumlah putaran total = putaran luar × putaran dalam.
