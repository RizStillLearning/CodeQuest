---
id: java-l10-quiz
title: Merancang Kuis
order: 1
xp: 20
---

## Coba ini

```java
import java.util.ArrayList;
import java.util.Scanner;

public class Main {
    public static void main(String[] args) {
        ArrayList<Question> questions = new ArrayList<>();
        questions.add(new Question("Apa output dari System.out.println(2 + 3)?", "5"));
        questions.add(new Question("Method untuk menampilkan teks lalu pindah baris?", "println"));
        questions.add(new Question("Tipe data untuk true dan false?", "boolean"));

        Scanner input = new Scanner(System.in);
        int score = 0;
        for (Question q : questions) {
            System.out.print(q.text + " ");
            String answer = input.nextLine();
            if (q.check(answer)) {
                System.out.println("Benar!");
                score++;
            } else {
                System.out.println("Salah. Jawabannya: " + q.answer);
            }
        }
        System.out.println("Skor kamu: " + score + "/" + questions.size());
    }
}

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
```

Output, jika kamu mengetik `5`, `PRINTLN`, lalu `int`:

```
Apa output dari System.out.println(2 + 3)? 5
Benar!
Method untuk menampilkan teks lalu pindah baris? PRINTLN
Benar!
Tipe data untuk true dan false? int
Salah. Jawabannya: boolean
Skor kamu: 2/3
```

## Proyek akhir: Mini CodeQuest

Di level terakhir ini, kamu akan membuat versi kecil dari CodeQuest sendiri, dalam tiga langkah:

| Pelajaran | Yang dibuat |
|---|---|
| 1. Merancang Kuis | class `Question`, menampilkan soal, dan menghitung skor |
| 2. Pemain, Skor, dan XP | class `Player` dengan XP dan level |
| 3. Menyimpan Progres | menyimpan XP ke file, agar progres tidak hilang |

## Konsep yang dipakai

| Konsep | Dipakai untuk | Dipelajari di |
|---|---|---|
| class dan constructor | `Question` menyimpan teks soal dan jawabannya | Level 8 |
| method milik object | `q.check(answer)` memeriksa jawaban | Level 8 |
| `ArrayList` | menyimpan semua soal | Level 7 |
| for-each | menampilkan soal satu per satu | Level 5 |
| `Scanner` dan `nextLine()` | membaca jawaban | Level 3 |
| `trim()` dan `equalsIgnoreCase()` | menyamakan jawaban sebelum dibandingkan | Level 6 |

## Merancang class `Question`

Setiap soal punya teks dan jawaban, jadi keduanya menjadi field di class `Question`. Cara memeriksa jawaban juga ditulis di dalam class, sebagai method `check`. Dengan begitu, semua yang berhubungan dengan satu soal ada di satu tempat.

`check` memakai `trim().equalsIgnoreCase(answer)`, jadi `PRINTLN`, `Println`, dan `println ` (dengan spasi) sama-sama dianggap benar. Ingat, `String` tidak boleh dibandingkan dengan `==`.

Untuk menambah soal, cukup tambahkan satu baris `questions.add(...)`. Kode perulangannya tidak perlu diubah sama sekali.

## Ingat

- Rancang class-nya dulu: di sini, `Question` dengan field `text` dan `answer`.
- Simpan cara memeriksa jawaban di dalam class, sebagai method `check`.
- Bandingkan jawaban dengan `trim().equalsIgnoreCase(...)`, bukan `==`.
