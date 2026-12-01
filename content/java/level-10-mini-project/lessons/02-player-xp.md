---
id: java-l10-player-xp
title: Pemain, Skor, dan XP
order: 2
xp: 20
---

## Coba ini

```java
import java.util.ArrayList;
import java.util.Scanner;

class Question {
    String text;
    String answer;

    Question(String text, String answer) {
        this.text = text;
        this.answer = answer;
    }

    boolean check(String userAnswer) {
        return userAnswer.trim().equalsIgnoreCase(answer);
    }
}

class Player {
    private String name;
    private int xp;

    Player(String name, int xp) {
        this.name = name;
        this.xp = xp;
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

    int getLevel() {
        return xp / 100 + 1;
    }
}

public class Main {
    static final int XP_PER_CORRECT = 10;
    static final int BONUS_ALL_CORRECT = 20;

    static int calculateXp(int score, int total) {
        int xp = score * XP_PER_CORRECT;
        if (score == total) {
            xp += BONUS_ALL_CORRECT;
        }
        return xp;
    }

    static int runQuiz(ArrayList<Question> questions, Scanner input) {
        int score = 0;
        for (Question q : questions) {
            System.out.print(q.text + " ");
            if (q.check(input.nextLine())) {
                System.out.println("Benar!");
                score++;
            } else {
                System.out.println("Salah. Jawabannya: " + q.answer);
            }
        }
        return score;
    }

    public static void main(String[] args) {
        ArrayList<Question> questions = new ArrayList<>();
        questions.add(new Question("Apa output dari System.out.println(2 + 3)?", "5"));
        questions.add(new Question("Method untuk menampilkan teks lalu pindah baris?", "println"));
        questions.add(new Question("Tipe data untuk true dan false?", "boolean"));

        Scanner input = new Scanner(System.in);
        System.out.print("Siapa namamu? ");
        Player player = new Player(input.nextLine(), 0);

        int score = runQuiz(questions, input);
        int earned = calculateXp(score, questions.size());
        player.addXp(earned);

        System.out.println(player.getName() + " mendapat " + earned + " XP");
        System.out.println("Level " + player.getLevel() + ", total " + player.getXp() + " XP");
    }
}
```

Output, jika kamu mengetik `Budi`, lalu menjawab semua soal dengan benar:

```
Siapa namamu? Budi
Apa output dari System.out.println(2 + 3)? 5
Benar!
Method untuk menampilkan teks lalu pindah baris? println
Benar!
Tipe data untuk true dan false? boolean
Benar!
Budi mendapat 50 XP
Level 1, total 50 XP
```

## Aturan XP

| Aturan | XP |
|---|---|
| setiap jawaban benar | 10 |
| bonus jika semua jawaban benar | 20 |
| naik level | setiap 100 XP |

`static final int XP_PER_CORRECT = 10;` adalah **konstanta**: `final` berarti nilainya
tidak bisa diubah lagi. Namanya ditulis dengan huruf kapital agar mudah dikenali. Jika
aturannya berubah, kamu cukup mengubah satu baris.

## Pembagian tugas

| Bagian | Tugasnya |
|---|---|
| class `Question` | menyimpan satu soal dan memeriksa jawabannya |
| class `Player` | menyimpan nama dan XP, dan menjaga agar XP hanya bertambah lewat `addXp` |
| `calculateXp` | menghitung XP dari skor |
| `runQuiz` | menjalankan kuis, lalu mengembalikan skornya |

`xp` di `Player` dibuat `private`, seperti di Level 8, jadi XP pemain hanya bisa berubah
lewat `addXp`, yang menolak jumlah negatif. `getLevel()` memakai pembagian `int` dari
Level 1: `150 / 100` hasilnya `1`, jadi levelnya 2.

`runQuiz` menerima `Scanner` sebagai parameter, agar seluruh program memakai **satu**
`Scanner` yang sama.

## Ingat

- Simpan aturan yang mungkin berubah sebagai konstanta: `static final int NAMA = nilai;`.
- Bagi tugas ke beberapa class dan method, yang masing-masing punya satu tugas.
- Lindungi data penting, seperti XP, dengan `private` dan method yang memeriksa aturannya.
