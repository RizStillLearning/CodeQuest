---
id: c-l6-characters
title: Teks sebagai Array char
order: 1
xp: 20
---

## Coba ini

```c
#include <stdio.h>
#include <string.h>

int main(void) {
    char word[] = "CodeQuest";
    int length = strlen(word);

    printf("%s\n", word);
    printf("%c\n", word[0]);
    printf("%d\n", length);
    return 0;
}
```

Output:

```
CodeQuest
C
9
```

## Teks adalah array `char`

C tidak punya tipe khusus untuk teks. Teks disimpan sebagai **array `char`**: setiap elemen berisi satu karakter, dengan indeks yang dimulai dari 0.

| Indeks | 0 | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 | 9 |
|---|---|---|---|---|---|---|---|---|---|---|
| Isi | C | o | d | e | Q | u | e | s | t | `\0` |

Di akhir setiap teks, C menambahkan karakter khusus `'\0'` (**penanda akhir teks**). Dari situlah `printf("%s")` dan fungsi lain tahu di mana teksnya berakhir.

## Panjang teks: `strlen`

| Kode | Hasil | Keterangan |
|---|---|---|
| `strlen(word)` | `9` | jumlah karakter, **tanpa** `'\0'` |
| `sizeof(word)` | `10` | ukuran array, **termasuk** `'\0'` |

`strlen` berasal dari `string.h`, jadi tambahkan `#include <string.h>` di paling atas. Karena ada `'\0'`, array untuk teks harus selalu 1 lebih besar dari jumlah hurufnya: teks `"Halo"` butuh `char name[5]`.

Mulai dari sini, contoh tidak menampilkan baris `#include`.

## Menelusuri karakter

```c
char word[] = "kuis";
for (int i = 0; word[i] != '\0'; i++) {
    printf("%c\n", word[i]);
}
```

Output:

```
k
u
i
s
```

Perulangan berjalan sampai menemukan `'\0'`, jadi tidak perlu tahu panjang teksnya lebih dulu.

## Mengubah karakter

Karena teks adalah array, karakternya boleh diganti satu per satu:

```c
char word[] = "Code";
word[0] = 'M';
printf("%s\n", word); // Mode
```

## Ingat

- Teks disimpan sebagai array `char`, dan diakhiri penanda `'\0'`.
- `strlen(teks)` menghitung jumlah karakter tanpa `'\0'`. Butuh `#include <string.h>`.
- Array untuk teks harus 1 lebih besar dari jumlah hurufnya.
- Karakter di dalam array `char` boleh diganti: `word[0] = 'M';`.
