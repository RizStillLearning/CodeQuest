<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Languages
    |--------------------------------------------------------------------------
    |
    | Languages offered to learners, in display order. A language only shows
    | up when content/<key>/ has at least one level. `file` is the example
    | file name shown above code samples; its extension is the language badge.
    | `piston` is the language's name on the Piston server that runs the code
    | learners write.
    |
    */

    'languages' => [
        'python' => [
            'name' => 'Python',
            'file' => 'main.py',
            'piston' => 'python',
            'tagline' => 'Sintaksnya ringkas dan mudah dibaca, cocok untuk langkah pertama. Banyak dipakai untuk data, otomasi, dan AI.',
        ],
        'java' => [
            'name' => 'Java',
            'file' => 'Main.java',
            'piston' => 'java',
            'tagline' => 'Banyak diajarkan di kampus dan dipakai untuk aplikasi Android serta sistem perusahaan.',
        ],
        'c' => [
            'name' => 'C',
            'file' => 'main.c',
            'piston' => 'c',
            'tagline' => 'Kenali cara kerja komputer dari dekat. Banyak bahasa modern meminjam sintaksnya dari C.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Homepage
    |--------------------------------------------------------------------------
    |
    | `demo_question` is the id of the question visitors can try on the
    | homepage without an account. Any question id from content/ works.
    |
    */

    'home' => [
        'demo_question' => 'python-l1-q06',
    ],

    /*
    |--------------------------------------------------------------------------
    | Learners' timezone
    |--------------------------------------------------------------------------
    |
    | Where a day starts and ends when the progress page counts XP per day.
    | Times are still stored in the app timezone (UTC, config/app.php).
    |
    */

    'timezone' => 'Asia/Jakarta',

    /*
    |--------------------------------------------------------------------------
    | User testing
    |--------------------------------------------------------------------------
    |
    | With `unlock_all`, every lesson, practice, and level is open, so testers
    | can jump anywhere. Finished steps, XP, and the practice's minimum score
    | still count as usual. On by default on the user-testing branch; set
    | CODEQUEST_UNLOCK_ALL=false to test the unlock order.
    |
    */

    'unlock_all' => env('CODEQUEST_UNLOCK_ALL', true),

];
