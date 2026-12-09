---
id: java-l6-stringbuilder
title: StringBuilder
order: 4
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        StringBuilder sb = new StringBuilder();
        for (int i = 1; i <= 3; i++) {
            sb.append("Soal ");
            sb.append(i);
            if (i < 3) {
                sb.append(", ");
            }
        }
        System.out.println(sb.toString());
    }
}
```

Output:

```
Soal 1, Soal 2, Soal 3
```

## Kenapa `StringBuilder`?

Kamu sudah tahu bahwa isi `String` tidak bisa diubah. Jadi setiap kali kamu menulis `text += "..."`, Java sebenarnya membuat `String` baru, lalu membuang yang lama. Untuk beberapa kali saja tidak masalah, tetapi di dalam loop yang berjalan ribuan kali, cara ini lambat.

**`StringBuilder`** adalah tempat menyusun teks yang isinya **bisa diubah langsung**. Tambahkan potongan-potongannya dengan `append`, lalu ubah hasilnya menjadi `String` dengan `toString()`.

| Method | Fungsinya | Contoh (isi awal `"kuis"`) | Isi setelahnya |
|---|---|---|---|
| `append(x)` | menambahkan `x` di akhir | `sb.append("!")` | `kuis!` |
| `insert(i, x)` | menyisipkan `x` di indeks `i` | `sb.insert(0, "a")` | `akuis` |
| `reverse()` | membalik urutannya | `sb.reverse()` | `siuk` |
| `deleteCharAt(i)` | menghapus karakter di indeks `i` | `sb.deleteCharAt(0)` | `uis` |
| `length()` | banyaknya karakter | `sb.length()` | (hasilnya `4`) |
| `toString()` | mengubahnya menjadi `String` | `sb.toString()` | (hasilnya `"kuis"`) |

`append` bisa menerima teks, angka, atau `char`.

## Membalik teks

```java
String word = "katak";
String reversed = new StringBuilder(word).reverse().toString();
System.out.println(reversed);
System.out.println(word.equals(reversed));
```

Output:

```
katak
true
```

`new StringBuilder(word)` membuat `StringBuilder` yang isinya sama dengan `word`. Kata yang tetap sama saat dibalik, seperti katak, disebut **palindrom**.

## Hati-hati: bandingkan setelah `toString()`

`sb.equals("kuis")` selalu bernilai `false`, walaupun isinya `kuis`, karena `sb` adalah `StringBuilder`, bukan `String`. Ubah dulu menjadi `String`: `sb.toString().equals("kuis")`.

## Ingat

- `StringBuilder` menyusun teks yang isinya bisa diubah langsung, cocok untuk menyusun teks di dalam loop.
- `append` menambah di akhir, `insert` menyisipkan, dan `reverse` membalik isinya.
- `toString()` mengubah `StringBuilder` menjadi `String`.
- Bandingkan isinya dengan `sb.toString().equals(...)`.
