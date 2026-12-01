---
id: java-l10-saving-progress
title: Menyimpan Progres
order: 3
xp: 20
---

## Coba ini

```java
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;

public class Main {
    static int loadXp(String filename) {
        try {
            return Integer.parseInt(Files.readString(Path.of(filename)).trim());
        } catch (IOException e) {
            return 0;
        }
    }

    static void saveXp(String filename, int xp) {
        try {
            Files.writeString(Path.of(filename), String.valueOf(xp));
        } catch (IOException e) {
            System.out.println("Gagal menyimpan progres");
        }
    }

    public static void main(String[] args) {
        System.out.println(loadXp("progress.txt"));
        saveXp("progress.txt", 70);
        System.out.println(loadXp("progress.txt"));
    }
}
```

Output:

```
0
70
```

## Membaca dan menulis file

| Kode | Fungsinya |
|---|---|
| `Path.of("progress.txt")` | menunjuk ke file `progress.txt` |
| `Files.readString(path)` | membaca seluruh isi file sebagai satu `String` |
| `Files.writeString(path, teks)` | menulis teks ke file. Isi lamanya diganti. |

Keduanya butuh `import java.nio.file.Files;` dan `import java.nio.file.Path;`, serta Java 11 atau yang lebih baru.

- Isi file selalu teks, jadi `loadXp` mengubahnya dengan `Integer.parseInt`. `trim()` membuang
  spasi atau baris baru yang mungkin ada di file.
- File ini hanya menyimpan **satu angka total**, jadi isi lamanya memang harus diganti.

## `IOException` wajib ditangani

Membaca dan menulis file bisa gagal, misalnya karena file-nya belum ada. Untuk method seperti
`Files.readString`, Java **mewajibkan** kamu menangani `IOException` dengan `try` dan `catch`.
Jika tidak, kodenya tidak bisa dijalankan.

Saat program pertama kali dijalankan, `progress.txt` belum ada, jadi `readString` melempar
exception. `loadXp` menangkapnya dan mengembalikan 0.

## Program lengkap

Tambahkan `loadXp` dan `saveXp` ke class `Main` dari pelajaran sebelumnya, lalu ganti isi `main`:

```java
import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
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
    static final String PROGRESS_FILE = "progress.txt";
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

    static int loadXp(String filename) {
        try {
            return Integer.parseInt(Files.readString(Path.of(filename)).trim());
        } catch (IOException e) {
            return 0;
        }
    }

    static void saveXp(String filename, int xp) {
        try {
            Files.writeString(Path.of(filename), String.valueOf(xp));
        } catch (IOException e) {
            System.out.println("Gagal menyimpan progres");
        }
    }

    public static void main(String[] args) {
        ArrayList<Question> questions = new ArrayList<>();
        questions.add(new Question("Apa output dari System.out.println(2 + 3)?", "5"));
        questions.add(new Question("Method untuk menampilkan teks lalu pindah baris?", "println"));
        questions.add(new Question("Tipe data untuk true dan false?", "boolean"));

        Scanner input = new Scanner(System.in);
        System.out.print("Siapa namamu? ");
        Player player = new Player(input.nextLine(), loadXp(PROGRESS_FILE));
        int oldLevel = player.getLevel();
        System.out.println("XP kamu sekarang: " + player.getXp() + " (Level " + oldLevel + ")");

        int score = runQuiz(questions, input);
        int earned = calculateXp(score, questions.size());
        player.addXp(earned);
        saveXp(PROGRESS_FILE, player.getXp());

        System.out.println(player.getName() + " mendapat " + earned + " XP");
        System.out.println("Total XP: " + player.getXp() + " (Level " + player.getLevel() + ")");
        if (player.getLevel() > oldLevel) {
            System.out.println("Selamat, kamu naik level!");
        }
    }
}
```

Output saat dijalankan **pertama kali**, jika kamu mengetik `Budi` dan semua jawabanmu benar:

```
Siapa namamu? Budi
XP kamu sekarang: 0 (Level 1)
Apa output dari System.out.println(2 + 3)? 5
Benar!
Method untuk menampilkan teks lalu pindah baris? println
Benar!
Tipe data untuk true dan false? boolean
Benar!
Budi mendapat 50 XP
Total XP: 50 (Level 1)
```

Saat dijalankan **kedua kali**, XP-nya dimuat dari file, jadi progresnya berlanjut:

```
Siapa namamu? Budi
XP kamu sekarang: 50 (Level 1)
Apa output dari System.out.println(2 + 3)? 5
Benar!
Method untuk menampilkan teks lalu pindah baris? println
Benar!
Tipe data untuk true dan false? boolean
Benar!
Budi mendapat 50 XP
Total XP: 100 (Level 2)
Selamat, kamu naik level!
```

## Tantangan

Selamat, kamu sudah menyelesaikan semua level! Coba kembangkan proyekmu:

1. Tambahkan 5 soal baru tentang materi yang paling kamu sukai.
2. Simpan soal-soal di file `questions.txt` dengan format `pertanyaan;jawaban`, lalu muat dengan `Files.readAllLines` dan `split(";")`.
3. Acak urutan soal dengan `Collections.shuffle(questions);`.
4. Simpan XP untuk beberapa pemain sekaligus dengan `HashMap<String, Integer>`, seperti di Level 7.
5. Buat class `MultipleChoiceQuestion extends Question` yang meng-override `check`, seperti di Level 9.

## Ingat

- `Files.readString` dan `Files.writeString` membaca dan menulis file teks.
- Java mewajibkan `IOException` ditangani dengan `try` dan `catch`.
- Ubah teks dari file menjadi angka dengan `Integer.parseInt`.
- Program besar dibangun dari class dan method kecil yang masing-masing punya satu tugas.
