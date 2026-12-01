---
id: c-l10-functions-xp
title: Fungsi, Skor, dan XP
order: 2
xp: 20
---

## Coba ini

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

int main(void) {
    struct Question questions[3] = {
        {"Apa output dari printf(\"%d\", 2 + 3)?", "5"},
        {"Fungsi untuk menampilkan teks di C?", "printf"},
        {"Tipe data untuk satu karakter?", "char"},
    };
    int count = 3;

    int score = run_quiz(questions, count);
    int xp = calculate_xp(score, count);
    printf("Skor: %d/%d, XP didapat: %d (Level %d)\n", score, count, xp, get_level(xp));
    return 0;
}
```

Output, jika semua jawabanmu benar:

```
Apa output dari printf("%d", 2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di C? printf
Benar!
Tipe data untuk satu karakter? char
Benar!
Skor: 3/3, XP didapat: 50 (Level 1)
```

## Aturan XP

| Aturan | XP |
|---|---|
| setiap jawaban benar | 10 |
| bonus jika semua jawaban benar | 20 |
| naik level | setiap 100 XP |

`#define XP_PER_CORRECT 10` membuat **konstanta**: sebelum di-compile, setiap
`XP_PER_CORRECT` di dalam kode diganti dengan `10`. Namanya ditulis dengan huruf kapital
agar mudah dikenali, dan baris `#define` **tidak** diakhiri titik koma. Jika aturannya
berubah, kamu cukup mengubah satu baris.

## Satu fungsi, satu tugas

| Fungsi | Tugasnya |
|---|---|
| `to_lower` | mengubah teks menjadi huruf kecil |
| `check_answer` | memeriksa apakah satu jawaban benar. Hasilnya 1 (benar) atau 0 (salah). |
| `calculate_xp` | menghitung XP dari skor |
| `get_level` | menghitung level dari XP |
| `run_quiz` | menjalankan kuis, lalu mengembalikan skornya |

`get_level` memakai pembagian `int` dari Level 1: `150 / 100` hasilnya `1`, jadi levelnya 2.

Dengan fungsi-fungsi kecil, setiap bagian bisa **diuji sendiri-sendiri** tanpa menjalankan
seluruh kuis:

```c
#define XP_PER_CORRECT 10
#define BONUS_ALL_CORRECT 20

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

int main(void) {
    printf("%d\n", calculate_xp(3, 3));
    printf("%d\n", calculate_xp(2, 3));
    printf("%d\n", get_level(99));
    printf("%d\n", get_level(250));
    return 0;
}
```

Output:

```
50
20
1
3
```

Biasakan menguji fungsi dengan beberapa contoh seperti ini, termasuk angka di batas
seperti `99` dan `100`.

## Ingat

- Simpan aturan yang mungkin berubah sebagai konstanta dengan `#define`, tanpa titik koma.
- Pecah program menjadi fungsi-fungsi kecil yang masing-masing punya satu tugas.
- Uji setiap fungsi dengan beberapa contoh, termasuk angka di batas.
