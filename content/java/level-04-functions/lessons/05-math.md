---
id: java-l4-math
title: Class Math
order: 5
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        System.out.println(Math.max(70, 85));
        System.out.println(Math.abs(-15));
        System.out.println(Math.pow(2, 10));
        System.out.println(Math.sqrt(49));
    }
}
```

Output:

```
85
15
1024.0
7.0
```

## Method siap pakai dari `Math`

Java punya class `Math` yang berisi method-method untuk menghitung. Class ini sudah tersedia tanpa `import`, dan method-nya dipanggil lewat nama class-nya: `Math.max(70, 85)`.

| Method | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `Math.max(a, b)` | nilai yang lebih besar | `Math.max(70, 85)` | `85` |
| `Math.min(a, b)` | nilai yang lebih kecil | `Math.min(70, 85)` | `70` |
| `Math.abs(x)` | nilai tanpa tanda minus | `Math.abs(-15)` | `15` |
| `Math.pow(a, b)` | `a` pangkat `b` | `Math.pow(2, 10)` | `1024.0` |
| `Math.sqrt(x)` | akar kuadrat | `Math.sqrt(49)` | `7.0` |

`Math.pow` dan `Math.sqrt` selalu menghasilkan `double`, jadi hasilnya ditampilkan dengan `.0`.

## Membulatkan

| Method | Fungsinya | Contoh | Hasil |
|---|---|---|---|
| `Math.round(x)` | ke bilangan bulat terdekat | `Math.round(7.5)` | `8` |
| `Math.floor(x)` | ke bawah | `Math.floor(7.8)` | `7.0` |
| `Math.ceil(x)` | ke atas | `Math.ceil(7.2)` | `8.0` |

`Math.ceil` berguna saat sisa sekecil apa pun tetap butuh tempat. Misalnya 23 soal yang dibagi ke halaman berisi 5 soal butuh 5 halaman:

```java
int questions = 23;
int pages = (int) Math.ceil(questions / 5.0);
System.out.println(pages);
```

Output:

```
5
```

`(int)` mengubah hasil `Math.ceil`, yaitu `5.0`, menjadi `int`.

## Hati-hati: pembagian `int` sebelum dibulatkan

`Math.ceil(23 / 5)` menghasilkan `4.0`, bukan `5.0`. `23 / 5` adalah pembagian dua `int`, jadi hasilnya sudah 4 sebelum sampai ke `Math.ceil`. Tulis salah satunya sebagai `double`, seperti `23 / 5.0`, agar hasil pembagiannya 4.6.

## Angka acak: `Math.random()`

```java
int dice = (int) (Math.random() * 6) + 1;
System.out.println(dice);
```

Contoh output (angkanya bisa berbeda setiap kali dijalankan):

```
4
```

`Math.random()` menghasilkan `double` acak dari 0 sampai sebelum 1. Dikali 6, hasilnya dari 0 sampai sebelum 6. `(int)` membuang desimalnya menjadi 0 sampai 5, lalu ditambah 1 menjadi 1 sampai 6.

## Ingat

- `Math` tersedia tanpa `import`. Panggil method-nya dengan `Math.namaMethod()`.
- `Math.max`, `Math.min`, `Math.abs`, `Math.pow`, dan `Math.sqrt` membantu menghitung.
- `Math.round` membulatkan ke terdekat, `Math.floor` ke bawah, dan `Math.ceil` ke atas.
- Hati-hati dengan pembagian `int` sebelum membulatkan: tulis `5.0`, bukan `5`.
