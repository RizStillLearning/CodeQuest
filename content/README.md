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

- `predict_output` and `case_study` questions whose code reads keyboard input have an
  `input` field: what the user types, shown to the learner (for example "Jika pengguna mengetik 7, ...").
- In Java and C questions, `code` shows only the lines inside `main()`, unless the
  question is about the program's structure. Java code assumes `import java.util.Scanner;`.
- From Level 4, code that defines functions shows the functions and `main()` together:
  in Java without the `public class Main { }` around them, and in C without the `#include` lines.
- From Level 8, Java code that defines its own classes is shown in full: `class Player { }`
  followed by `public class Main { }`, in one file.
- C code that is shown without `#include` lines assumes `stdio.h`, `stdbool.h`, `string.h`,
  `ctype.h`, and `stdlib.h`. Java code assumes `import java.util.*;` (Scanner, Arrays, ArrayList, HashMap).
- Answers are compared after trimming whitespace at the start and end.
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
