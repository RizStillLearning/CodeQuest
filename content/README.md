# CodeQuest Content

Lessons and practice questions for CodeQuest, stored as text files.

## Folder structure

```
content/
└── <language>/                          python, java, c
    └── level-01-basic-programming/      level-02-basic-syntax/, ... (same layout)
        ├── level.yaml                   level settings
        ├── lessons/                     one Markdown file per lesson, in order
        │   ├── 01-introduction.md
        │   ├── 02-variables.md
        │   └── 03-data-types.md
        └── questions.yaml               practice questions for the level
```

## level.yaml

| Field | Meaning |
|---|---|
| `id` | Permanent ID, e.g. `python-l1` |
| `title` | Level name shown to users |
| `order` | Position in the language's learning path |
| `description` | One sentence shown on the level card |
| `unlock.min_score` | % of questions answered correctly to unlock the next level |

## Lessons

Markdown files with front matter:

| Field | Meaning |
|---|---|
| `id` | Permanent ID, e.g. `python-l1-variables` |
| `title` | Lesson title |
| `order` | Position within the level |
| `xp` | XP awarded for finishing the lesson |

Each lesson covers one idea. Start with a runnable code example and its output,
then explain. Use tables instead of long paragraphs where possible.

## Questions

Every question has `id`, `type`, `prompt`, `answer`, `explanation`, and `xp`.

| `type` | Extra fields | `answer` is |
|---|---|---|
| `predict_output` | `code` | the exact output the code prints |
| `fill_in` | `code` with a `____` blank | the text that goes in the blank (`also_accept` lists other correct answers) |
| `multiple_choice` | `options`, optional `code` | one of the options, written exactly the same |
| `case_study` | `scenario`, `options`, optional `code` | one of the options, written exactly the same |
| `write_code` | `solution`, optional `code`, `scenario`, and `check` | the exact output the learner's program must print |

- **`write_code` ("Tulis Kode")**: the learner writes a whole program, runs it on the
  Piston server to see what it prints, and sends it. It's correct when it prints `answer`.
  `code` is the program the editor starts with (a comment, given variables, or code to
  change), and `solution` is one correct program, shown after answering. Both are whole
  programs, run exactly as written: Java inside `public class Main { public static void
  main(String[] args) { } }`, C with its `#include` lines and `int main(void) { }`.
  The prompt says what to print; the page shows `answer` as the expected output.
- **`check`**: when `code` gives values (`coins = 100`) or code to change (lines that
  print), a learner could print the expected output directly, or delete code instead of
  changing it, so add a `check`. It runs the program a second time with other values
  and expects its own `answer`:

  ```yaml
  check:
    replace:
      "coins = 100": "coins = 37"
    answer: "62"
  ```

  Each key in `replace` is text from `code` that appears there exactly once, and the
  check swaps it for its value; write it without `int` or `;` so it reads the same in
  every language. A learner who changes or removes that text is asked to put it back
  before the answer is graded, so a key can also be a line that must stay, such as the
  line to comment out. Text the learner edits is matched only up to the edit: `Quest`,
  not `"Quest"`, when the task adds `\n` inside the quotes. Pick values that change the
  output, and for decimals avoid values that end in 5 at the rounding position (C's
  `%.2f` rounds `7.125` down).
- `predict_output` and `case_study` questions whose code reads keyboard input have an
  `input` field: what the user types, shown to the learner (for example "Jika pengguna mengetik 7, ...").
- In Java and C questions, `code` shows only the lines inside `main()`, unless the
  question is about the program's structure or is a `write_code` question. Java code assumes `import java.util.Scanner;`.
- From Level 4, code that defines functions shows the functions and `main()` together:
  in Java without the `public class Main { }` around them, and in C without the `#include` lines.
- From Level 8, Java code that defines its own classes is shown in full: `class Player { }`
  followed by `public class Main { }`, in one file.
- C code that is shown without `#include` lines assumes `stdio.h`, `stdbool.h`, `string.h`,
  `ctype.h`, and `stdlib.h`. Java code assumes `import java.util.*;` (Scanner, Arrays, ArrayList, HashMap).
- Answers, and what a `write_code` program prints, are compared after trimming whitespace
  at the start and end, and at the end of every line.
- `explanation` is shown after the user answers, whether they were right or wrong.

## Rules

- **Language:** everything learners read is in Indonesian, addressing the reader as
  "kamu": lesson text, prompts, options, explanations, and text printed by example code.
  Code identifiers (variable names) stay in English, and so do IDs, file names, and field names.
- **Write for a complete beginner.** Use everyday words and short sentences, as if
  explaining to a friend. Describe what the learner can see instead of naming it with
  jargon: "baris yang diawali 4 spasi", not "kode yang menjorok". Keep the terms learners
  will meet everywhere (variabel, fungsi, parameter), but explain each one in plain words
  the first time it appears in a language's path, e.g. "**tipe hasil** (return type)", and
  use that same wording afterwards. An English term with no everyday Indonesian word
  (crash, compile) gets a short explanation at its first use, then plain wording after that.
- **Write `explanation` and `scenario` as `>-` blocks** (see the existing files). In plain YAML text,
  ` #` starts a comment and `: ` breaks parsing, so a sentence like
  "Baris yang diawali # adalah komentar" would be silently cut off. A `>-` block also joins
  wrapped lines into one paragraph, while `|-` keeps every line break and the page shows it.
  Leave an empty line where a break should show.
- **IDs are permanent.** Never change, reuse, or renumber an `id`: user progress is
  saved against it. To replace a question, delete it and add a new one with a new `id`.
- **Every question needs an `explanation`.** It's the instant feedback users get.
- **Mix question types in every level** so levels don't feel repetitive.
- **Quote answers and options in YAML** (`"10"`, `"true"`) so they stay text.
- **Run every code example before committing it,** and check that the shown output matches.
  `php artisan content:check-solutions` runs every `write_code` solution on the Piston
  server and checks that it prints its `answer`, and its `check`'s answer with the check's
  values. Piston has older compilers (Python 3.12,
  Java 15, gcc 10), so don't use newer language features.
