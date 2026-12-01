---
id: c-l10-quiz
title: Merancang Kuis
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>
#include <string.h>
#include <ctype.h>

struct Question {
    char text[100];
    char answer[20];
};

void to_lower(char text[]) {
    for (int i = 0; text[i] != '\0'; i++) {
        text[i] = tolower(text[i]);
    }
}

int main(void) {
    struct Question questions[3] = {
        {"Apa output dari printf(\"%d\", 2 + 3)?", "5"},
        {"Fungsi untuk menampilkan teks di C?", "printf"},
        {"Tipe data untuk satu karakter?", "char"},
    };
    int count = 3;
    int score = 0;
    char answer[20] = "";

    for (int i = 0; i < count; i++) {
        printf("%s ", questions[i].text);
        scanf("%19s", answer);
        to_lower(answer);
        if (strcmp(answer, questions[i].answer) == 0) {
            printf("Benar!\n");
            score++;
        } else {
            printf("Salah. Jawabannya: %s\n", questions[i].answer);
        }
    }
    printf("Skor kamu: %d/%d\n", score, count);
    return 0;
}
```

Output, jika kamu mengetik `5`, `PRINTF`, lalu `int`:

```
Apa output dari printf("%d", 2 + 3)? 5
Benar!
Fungsi untuk menampilkan teks di C? PRINTF
Benar!
Tipe data untuk satu karakter? int
Salah. Jawabannya: char
Skor kamu: 2/3
```

## Proyek akhir: Mini CodeQuest

Di level terakhir ini, kamu akan membuat versi kecil dari CodeQuest sendiri, dalam tiga langkah:

| Pelajaran | Yang dibuat |
|---|---|
| 1. Merancang Kuis | menampilkan soal, membaca jawaban, dan menghitung skor |
| 2. Fungsi, Skor, dan XP | merapikan kode ke dalam fungsi, lalu menghitung XP dan level |
| 3. Menyimpan Progres | menyimpan XP ke file, agar progres tidak hilang |

## Konsep yang dipakai

| Konsep | Dipakai untuk | Dipelajari di |
|---|---|---|
| `struct` dan array of struct | menyimpan semua soal | Level 7 |
| `for` | menampilkan soal satu per satu | Level 2 |
| `scanf("%19s", ...)` | membaca jawaban satu kata | Level 3 |
| `tolower` | menyamakan huruf jawaban | Level 6 |
| `strcmp` | membandingkan jawaban | Level 6 |
| fungsi yang menerima array | `to_lower` mengubah isi `answer` | Level 4 dan Level 8 |

## Merancang data soal

Setiap soal punya teks dan jawaban, jadi keduanya dikelompokkan dalam `struct Question`,
dan semua soal disimpan dalam array of struct.

Jawaban di dalam data ditulis dengan **huruf kecil semua**. Jawaban pengguna juga diubah
menjadi huruf kecil dengan `to_lower`, jadi `PRINTF`, `Printf`, dan `printf` sama-sama
dianggap benar. `to_lower` bisa mengubah isi `answer` milik `main` karena array dikirim
sebagai alamat, seperti yang kamu pelajari di Level 8.

Di dalam teks soal, `\"` dipakai untuk menulis tanda kutip dua di dalam teks.

## Ingat

- Rancang datanya dulu: di sini, `struct Question` dengan `text` dan `answer`.
- Simpan jawaban dalam huruf kecil, dan ubah jawaban pengguna dengan `to_lower` sebelum `strcmp`.
- Untuk menambah soal, tambahkan elemen ke array dan ubah `count`.
