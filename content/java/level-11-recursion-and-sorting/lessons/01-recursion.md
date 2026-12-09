---
id: java-l11-recursion
title: Rekursi
order: 1
xp: 20
---

## Coba ini

```java
public class Main {
    static void countdown(int n) {
        if (n == 0) {
            System.out.println("Mulai!");
            return;
        }
        System.out.println(n);
        countdown(n - 1);
    }

    public static void main(String[] args) {
        countdown(3);
    }
}
```

Output:

```
3
2
1
Mulai!
```

## Method yang memanggil dirinya sendiri

`countdown` memanggil `countdown` lagi, dengan angka yang lebih kecil. Method yang memanggil dirinya sendiri disebut **rekursi** (recursion). Setiap method rekursif punya dua bagian:

| Bagian | Di contoh | Tugasnya |
|---|---|---|
| **base case** | `if (n == 0)` | kondisi berhenti: kerjakan tanpa memanggil diri sendiri lagi |
| panggilan rekursif | `countdown(n - 1)` | panggil diri sendiri dengan masalah yang **lebih kecil** |

Karena `n` berkurang 1 di setiap panggilan, cepat atau lambat `n` menjadi 0, dan rekursinya berhenti di base case. `return;` di dalam method `void` langsung menghentikan method-nya.

## Rekursi yang mengembalikan nilai

Faktorial dari 4, ditulis 4!, adalah 4 × 3 × 2 × 1 = 24. Perhatikan bahwa 4! sama dengan 4 × 3!. Masalahnya bisa dipecah menjadi masalah yang sama, tetapi lebih kecil:

```java
static int factorial(int n) {
    if (n == 1) {
        return 1;
    }
    return n * factorial(n - 1);
}

public static void main(String[] args) {
    System.out.println(factorial(4));
}
```

Output:

```
24
```

| Panggilan | Mengembalikan |
|---|---|
| `factorial(4)` | `4 * factorial(3)` = 4 × 6 = **24** |
| `factorial(3)` | `3 * factorial(2)` = 3 × 2 = 6 |
| `factorial(2)` | `2 * factorial(1)` = 2 × 1 = 2 |
| `factorial(1)` | `1` (base case) |

Panggilan berjalan dari atas ke bawah sampai base case. Setelah itu, setiap hasil dikembalikan dari bawah ke atas: `factorial(1)` mengembalikan 1 ke `factorial(2)`, yang lalu mengembalikan 2 ke `factorial(3)`, dan seterusnya.

## Hati-hati: lupa base case

```java
static void countdown(int n) {
    System.out.println(n);
    countdown(n - 1);
}
```

Method ini tidak pernah berhenti memanggil dirinya sendiri: 3, 2, 1, 0, -1, -2, dan seterusnya. Setiap panggilan memakai sedikit memori, sampai memorinya habis dan program berhenti dengan `StackOverflowError`. Pastikan selalu ada base case, dan setiap panggilan rekursif bergerak mendekatinya.

## Rekursi atau loop?

`countdown` dan `factorial` juga bisa ditulis dengan loop. Rekursi paling cocok untuk masalah yang bisa dipecah menjadi versi lebih kecil dari masalah yang sama, seperti menghitung faktorial atau menelusuri folder yang berisi folder lain.

## Ingat

- Rekursi adalah method yang memanggil dirinya sendiri.
- Base case adalah kondisi berhenti, yang dikerjakan tanpa memanggil diri sendiri.
- Setiap panggilan rekursif harus membuat masalahnya lebih kecil, agar suatu saat sampai di base case.
- Tanpa base case, program berhenti dengan `StackOverflowError`.
