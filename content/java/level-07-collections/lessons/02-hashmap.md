---
id: java-l7-hashmap
title: HashMap
order: 2
xp: 20
---

## Coba ini

```java
import java.util.HashMap;

public class Main {
    public static void main(String[] args) {
        HashMap<String, Integer> xp = new HashMap<>();
        xp.put("Budi", 120);
        xp.put("Siti", 95);

        System.out.println(xp.get("Budi"));
        xp.put("Siti", 100);
        System.out.println(xp.get("Siti"));
        System.out.println(xp.size());
    }
}
```

Output:

```
120
100
2
```

## Apa itu HashMap?

**HashMap** menyimpan data **berpasangan**: setiap **key** (kunci) punya sebuah
**value** (nilai). `HashMap<String, Integer>` berarti key-nya `String` dan value-nya `Integer`.

| Key | Value |
|---|---|
| `"Budi"` | `120` |
| `"Siti"` | `95` |

ArrayList mengambil nilai dengan **indeks** (`get(0)`), sedangkan HashMap mengambil
nilai dengan **key** (`get("Budi")`). HashMap cocok untuk data seperti "XP milik siapa".

## Method HashMap

| Method | Fungsinya |
|---|---|
| `put(key, value)` | menambah pasangan baru, atau mengganti value jika key-nya sudah ada |
| `get(key)` | mengambil value milik key itu |
| `getOrDefault(key, x)` | mengambil value, atau `x` jika key-nya tidak ada |
| `containsKey(key)` | apakah key itu ada |
| `remove(key)` | menghapus key beserta value-nya |
| `size()` | jumlah pasangan |

Setiap key hanya boleh muncul **sekali**. Pada contoh di atas, `put("Siti", 100)` mengganti
nilai Siti, bukan menambah Siti kedua.

## Hati-hati: key yang tidak ada

`get()` untuk key yang tidak ada menghasilkan `null` (artinya "tidak ada nilai"):

```java
HashMap<String, Integer> xp = new HashMap<>();
xp.put("Budi", 120);
System.out.println(xp.get("Dewi"));              // null
System.out.println(xp.getOrDefault("Dewi", 0));  // 0
```

Jika `null` itu disimpan ke variabel `int`, programnya berhenti dengan
`NullPointerException`. Pakai `getOrDefault` jika key-nya mungkin tidak ada.

## Hati-hati: HashMap tidak menyimpan urutan

Saat HashMap ditelusuri atau ditampilkan, urutannya **bisa berbeda** dari urutan `put`.
Jangan menulis program yang bergantung pada urutan isi HashMap.

## Ingat

- `HashMap<Key, Value> nama = new HashMap<>();` menyimpan pasangan key dan value.
- `put` menambah atau mengganti, dan `get` mengambil nilai dengan key.
- `get` untuk key yang tidak ada menghasilkan `null`. Pakai `getOrDefault` agar aman.
- Urutan isi HashMap tidak dijamin.
