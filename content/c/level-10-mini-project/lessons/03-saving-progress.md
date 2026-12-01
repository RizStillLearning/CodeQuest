---
id: c-l10-saving-progress
title: Menyimpan Progres
order: 3
xp: 20
---

## Coba ini

```c
#include <stdio.h>

int load_xp(char filename[]) {
    FILE *f = fopen(filename, "r");
    if (f == NULL) {
        return 0;
    }
    int xp = 0;
    if (fscanf(f, "%d", &xp) != 1) {
        xp = 0;
    }
    fclose(f);
    return xp;
}

void save_xp(char filename[], int xp) {
    FILE *f = fopen(filename, "w");
    if (f == NULL) {
        printf("Gagal menyimpan progres\n");
        return;
    }
    fprintf(f, "%d\n", xp);
    fclose(f);
}

int main(void) {
    printf("%d\n", load_xp("progress.txt"));
    save_xp("progress.txt", 70);
    printf("%d\n", load_xp("progress.txt"));
    return 0;
}
```

Output:

```
0
70
```

## Memuat dan menyimpan XP

| Fungsi | Tugasnya |
|---|---|
| `load_xp` | membaca XP dari file. Jika file-nya belum ada, atau isinya bukan angka, hasilnya 0. |
| `save_xp` | menulis XP ke file. |

- Saat program pertama kali dijalankan, `progress.txt` belum ada, jadi `fopen` dengan mode `"r"`
  menghasilkan `NULL`. Karena itu `load_xp` memeriksa `NULL` lebih dulu, lalu mengembalikan 0.
- `save_xp` memakai mode `"w"`, bukan `"a"`. File ini hanya menyimpan **satu angka total**,
  jadi isi lamanya memang harus diganti.
- `return;` di dalam fungsi `void` langsung menghentikan fungsinya.

## Program lengkap

Tambahkan `load_xp` dan `save_xp` ke program dari pelajaran sebelumnya, lalu ganti isi `main`:

```c
#include <stdio.h>
#include <string.h>
#include <ctype.h>

#define XP_PER_CORRECT 10
#define BONUS_ALL_CORRECT 20

struct Question {
    char text[100];
    char answer[20];
};

void to_lower(char text[]) {
    for (int i = 0; text[i] != '\0'; i++) {
        text[i] = tolower(text[i]);
    }
}

int check_answer(char user_answer[], char correct_answer[]) {
    to_lower(user_answer);
    return strcmp(user_answer, correct_answer) == 0;
}

int calculate_xp(int score, int total) {
    int xp = score * XP_PER_CORRECT;
    if (score == total) {
        xp += BONUS_ALL_CORRECT;
    }
    return xp;
}

int get_level(int xp) {
    return xp / 100 + 1;
}

int run_quiz(struct Question questions[], int count) {
    int score = 0;
    char answer[20] = "";
    for (int i = 0; i < count; i++) {
        printf("%s ", questions[i].text);
        scanf("%19s", answer);
        if (check_answer(answer, questions[i].answer)) {
            printf("Benar!\n");
            score++;
        } else {
            printf("Salah. Jawabannya: %s\n", questions[i].answer);
        }
    }
    return score;
}

int load_xp(char filename[]) {
    FILE *f = fopen(filename, "r");
    if (f == NULL) {
        return 0;
    }
    int xp = 0;
    if (fscanf(f, "%d", &xp) != 1) {
        xp = 0;
    }
    fclose(f);
    return xp;
}

void save_xp(char filename[], int xp) {
    FILE *f = fopen(filename, "w");
    if (f == NULL) {
        printf("Gagal menyimpan progres\n");
        return;
    }
    fprintf(f, "%d\n", xp);
    fclose(f);
}

int main(void) {
    struct Question questions[3] = {
        {"Apa output dari printf(\"%d\", 2 + 3)?", "5"},
        {"Fungsi untuk menampilkan teks di C?", "printf"},
        {"Tipe data untuk satu karakter?", "char"},
    };
    int count = 3;

    int total_xp = load_xp("progress.txt");
    int old_level = get_level(total_xp);
    printf("XP kamu sekarang: %d (Level %d)\n", total_xp, old_level);

    int score = run_quiz(questions, count);
    int earned = calculate_xp(score, count);
    total_xp += earned;
    save_xp("progress.txt", total_xp);

    printf("Skor: %d/%d, XP didapat: %d\n", score, count, earned);
    printf("Total XP: %d (Level %d)\n", total_xp, get_level(total_xp));
    if (get_level(total_xp) > old_level) {
        printf("Selamat, kamu naik level!\n");
    }
    return 0;
}
```

Output saat dijalankan **pertama kali**, jika semua jawabanmu benar:

```
XP kamu sekarang: 0 (Level 1)
Apa output dari printf("%d", 2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di C? printf
Benar!
Tipe data untuk satu karakter? char
Benar!
Skor: 3/3, XP didapat: 50
Total XP: 50 (Level 1)
```

Saat dijalankan **kedua kali**, XP-nya dimuat dari file, jadi progresnya berlanjut:

```
XP kamu sekarang: 50 (Level 1)
Apa output dari printf("%d", 2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di C? printf
Benar!
Tipe data untuk satu karakter? char
Benar!
Skor: 3/3, XP didapat: 50
Total XP: 100 (Level 2)
Selamat, kamu naik level!
```

Perhatikan urutannya: XP ditambahkan dulu (`total_xp += earned;`), **baru** disimpan.

## Tantangan

Selamat, kamu sudah menyelesaikan semua level! Coba kembangkan proyekmu:

1. Tambahkan 5 soal baru tentang materi yang paling kamu sukai.
2. Simpan soal-soal di file `questions.txt`, satu soal per baris, lalu muat dengan `fgets`.
3. Hitung jumlah soal dengan `sizeof(questions) / sizeof(questions[0])`, seperti di Level 5, agar `count` tidak perlu diubah manual.
4. Simpan XP beberapa pemain di file dengan format `nama xp`, lalu muat ke array of struct.
5. Muat soal ke memori dari `malloc`, agar jumlah soalnya bisa berapa saja, seperti di Level 9.

## Ingat

- Periksa hasil `fopen` sebelum membaca, karena file-nya mungkin belum ada.
- Pakai mode `"w"` untuk file yang hanya menyimpan satu nilai total.
- Tambahkan XP dulu, baru simpan ke file.
- Program besar dibangun dari fungsi-fungsi kecil yang sudah diuji.
