---
id: java-l9-interfaces
title: Interface
order: 5
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        Scorable[] items = {new Quiz(8), new Challenge(true)};
        int total = 0;
        for (Scorable s : items) {
            total += s.score();
        }
        System.out.println(total);
    }
}

interface Scorable {
    int score();
}

class Quiz implements Scorable {
    int correct;

    Quiz(int correct) {
        this.correct = correct;
    }

    public int score() {
        return correct * 10;
    }
}

class Challenge implements Scorable {
    boolean won;

    Challenge(boolean won) {
        this.won = won;
    }

    public int score() {
        if (won) {
            return 50;
        }
        return 0;
    }
}
```

Output:

```
130
```

## Daftar method yang wajib dimiliki

**Interface** adalah daftar method yang **wajib dimiliki** oleh setiap class yang memakainya, seperti sebuah janji. `interface Scorable` berjanji bahwa setiap class yang memakainya punya method `int score()`.

`class Quiz implements Scorable` berarti `Quiz` menepati janji itu dengan menulis isi `score()`. `Quiz` dan `Challenge` tidak punya hubungan superclass, tetapi keduanya bisa disimpan di array `Scorable[]`, karena keduanya punya `score()`.

## Interface atau abstract class?

| | Abstract class | Interface |
|---|---|---|
| Dipakai dengan | `extends` | `implements` |
| Banyaknya per class | hanya satu | boleh beberapa, dipisahkan koma |
| Boleh punya field dan constructor? | Ya | Tidak |
| Cocok untuk | class-class yang sejenis dan berbagi kode | class-class berbeda yang punya kemampuan yang sama |

Sebuah class hanya boleh `extends` satu class, tetapi boleh `implements` beberapa interface sekaligus, misalnya `class Quiz extends Task implements Scorable, Printable`.

## Hati-hati: lupa `public`

Method di dalam interface selalu `public`, walaupun tidak ditulis. Jadi class yang memakainya juga harus menulis `public`:

```java
class Quiz implements Scorable {
    int score() { // Error: score() in Quiz cannot implement score() in Scorable
        return 10;
    }
}
```

Di bawah error itu, Java menulis alasannya: `attempting to assign weaker access privileges; was public`, artinya method aslinya `public`, tetapi versi di `Quiz` tidak. Tulis `public int score()`, seperti pada contoh di atas.

## Ingat

- Interface adalah daftar method yang wajib dimiliki oleh class yang memakainya.
- `class Quiz implements Scorable` berarti `Quiz` menulis isi semua method milik `Scorable`.
- Sebuah class hanya boleh `extends` satu class, tetapi boleh `implements` beberapa interface.
- Method dari interface harus ditulis `public` di class yang memakainya.
