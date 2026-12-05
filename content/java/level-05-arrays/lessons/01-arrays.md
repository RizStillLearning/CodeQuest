---
id: java-l5-arrays
title: Membuat Array
order: 1
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        int[] scores = {80, 95, 70};

        System.out.println(scores[0]);
        System.out.println(scores[2]);
        System.out.println(scores.length);
    }
}
```

Output:

```
80
70
3
```

## Apa itu array?

**Array** menyimpan banyak nilai dalam satu variabel. Setiap nilai di dalam array disebut **elemen**, dan semua elemennya harus bertipe sama.

| Kode | Artinya |
|---|---|
| `int[]` | array berisi `int` |
| `{80, 95, 70}` | elemen-elemennya, dipisahkan koma |
| `scores.length` | jumlah elemen (tanpa tanda kurung) |

## Indeks dimulai dari 0

Setiap elemen punya nomor posisi yang disebut **indeks**. Ambil elemen dengan menulis indeksnya di dalam kurung siku: `scores[0]`.

| Indeks | 0 | 1 | 2 |
|---|---|---|---|
| Elemen | 80 | 95 | 70 |

Elemen pertama ada di indeks **0**, bukan 1. Elemen terakhir ada di indeks `scores.length - 1`, yaitu 2.

## Mengubah elemen dan membuat array kosong

```java
int[] scores = new int[3];
scores[0] = 80;
scores[2] = 70;
System.out.println(scores[0]);
System.out.println(scores[1]);
```

Output:

```
80
0
```

`new int[3]` membuat array berisi 3 elemen. Elemen yang belum diisi bernilai `0`.

Ukuran array **tetap**: array berisi 3 elemen tidak bisa ditambah menjadi 4. Untuk daftar yang ukurannya bisa berubah, Java punya `ArrayList`, yang akan kamu pelajari di level selanjutnya.

## Hati-hati: indeks di luar array

```java
int[] scores = {80, 95, 70};
System.out.println(scores[3]); // Error: ArrayIndexOutOfBoundsException
```

Array berisi 3 elemen punya indeks 0, 1, dan 2. Indeks 3 tidak ada.

## Hati-hati: menampilkan array secara langsung

```java
int[] scores = {80, 95, 70};
System.out.println(scores);                  // teks aneh, misalnya [I@6d06d69c
System.out.println(Arrays.toString(scores)); // [80, 95, 70]
```

`println` tidak menampilkan isi array. Pakai `Arrays.toString()`, dan tambahkan `import java.util.Arrays;` di paling atas.

## Ingat

- `int[] scores = {80, 95, 70};` membuat array. Semua elemennya bertipe sama.
- Indeks dimulai dari 0. Elemen terakhir ada di indeks `scores.length - 1`.
- Ukuran array tetap. `new int[n]` membuat array berisi `n` elemen bernilai 0.
- Tampilkan isi array dengan `Arrays.toString(array)`.
