---
id: java-l6-methods
title: Method String
order: 2
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        String answer = "  PyThOn  ";
        String clean = answer.trim().toLowerCase();

        System.out.println(clean);
        System.out.println(clean.equals("python"));
    }
}
```

Output:

```
python
true
```

## Method untuk mengolah string

| Method | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `toUpperCase()` | semua huruf menjadi kapital | `"kuis".toUpperCase()` | `KUIS` |
| `toLowerCase()` | semua huruf menjadi kecil | `"KUIS".toLowerCase()` | `kuis` |
| `trim()` | membuang spasi di awal dan akhir | `"  hai  ".trim()` | `hai` |
| `replace(a, b)` | mengganti `a` dengan `b` | `"saya suka C".replace("C", "Java")` | `saya suka Java` |
| `contains(x)` | apakah string berisi `x` | `"CodeQuest".contains("Quest")` | `true` |
| `indexOf(x)` | indeks pertama `x`, atau `-1` jika tidak ada | `"CodeQuest".indexOf("Q")` | `4` |
| `equalsIgnoreCase(x)` | sama dengan `x`, tanpa peduli huruf besar/kecil | `"JAVA".equalsIgnoreCase("java")` | `true` |

`answer.trim().toLowerCase()` menjalankan dua method berurutan: buang spasi dulu, lalu ubah menjadi huruf kecil. Ini cara yang bagus untuk memeriksa jawaban kuis, karena pengguna sering mengetik spasi atau huruf kapital tanpa sengaja.

## Hati-hati: method tidak mengubah string aslinya

```java
String word = "kuis";
word.toUpperCase();
System.out.println(word); // kuis, bukan KUIS

word = word.toUpperCase();
System.out.println(word); // KUIS
```

Isi `String` tidak bisa diubah. Method seperti `toUpperCase()` dan `trim()` selalu menghasilkan **String baru**, dan string aslinya tetap sama. Simpan hasilnya ke variabel jika ingin memakainya.

## Ingat

- `toUpperCase()`, `toLowerCase()`, dan `trim()` membantu menyamakan string sebelum dibandingkan.
- `contains()` dan `indexOf()` mencari string di dalam string lain.
- `equalsIgnoreCase()` membandingkan tanpa peduli huruf besar atau kecil.
- Method String menghasilkan String baru. Simpan hasilnya: `word = word.toUpperCase();`.
