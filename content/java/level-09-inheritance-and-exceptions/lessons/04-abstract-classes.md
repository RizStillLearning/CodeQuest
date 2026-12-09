---
id: java-l9-abstract-classes
title: Abstract Class
order: 4
xp: 20
---

## Coba ini

```java
public class Main {
    public static void main(String[] args) {
        Task[] tasks = {new Lesson("Variabel"), new Quiz("Loop", 4)};
        for (Task t : tasks) {
            System.out.println(t.info());
        }
    }
}

abstract class Task {
    String title;

    Task(String title) {
        this.title = title;
    }

    abstract int xp();

    String info() {
        return title + ": " + xp() + " XP";
    }
}

class Lesson extends Task {
    Lesson(String title) {
        super(title);
    }

    @Override
    int xp() {
        return 20;
    }
}

class Quiz extends Task {
    int correct;

    Quiz(String title, int correct) {
        super(title);
        this.correct = correct;
    }

    @Override
    int xp() {
        return correct * 10;
    }
}
```

Output:

```
Variabel: 20 XP
Loop: 40 XP
```

## Class yang belum lengkap

Setiap tugas di CodeQuest punya judul dan memberi XP, tetapi cara menghitung XP-nya berbeda: pelajaran selalu 20 XP, sedangkan kuis bergantung pada jawaban benar. `Task` tidak bisa tahu XP-nya sendiri, jadi `xp()` ditulis sebagai **abstract method**: method tanpa isi, yang **wajib** ditulis oleh setiap subclass.

Class yang punya abstract method harus ditandai `abstract`, dan disebut **abstract class**.

| | Class biasa | Abstract class |
|---|---|---|
| Boleh dibuat object-nya dengan `new`? | Ya | Tidak |
| Boleh punya abstract method? | Tidak | Ya |
| Boleh punya field, constructor, dan method biasa? | Ya | Ya |

`info()` adalah method biasa milik `Task`, tetapi ia memanggil `xp()`. Saat `info()` dijalankan untuk object `Quiz`, yang dipakai adalah `xp()` milik `Quiz`.

## Hati-hati: dua error yang sering muncul

- `new Task("Kuis")` ditolak dengan error `Task is abstract; cannot be instantiated`. Abstract class hanya menjadi superclass. Buat object dari subclass-nya, seperti `new Lesson("Kuis")`.
- Jika sebuah subclass lupa menulis `xp()`, Java menolak kodenya dengan error `Lesson is not abstract and does not override abstract method xp() in Task`.

## Ingat

- Abstract method ditulis tanpa isi: `abstract int xp();`. Setiap subclass wajib menulis isinya.
- Class yang punya abstract method harus ditulis `abstract class`.
- Abstract class tidak bisa dibuat object-nya dengan `new`, tetapi boleh punya field, constructor, dan method biasa.
- Variabel bertipe abstract class, seperti `Task t`, boleh berisi object subclass-nya.
