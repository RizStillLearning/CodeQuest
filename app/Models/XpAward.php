<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XpAward extends Model
{
    /** content_id is a lesson id: earned the first time the lesson is completed. */
    public const LESSON = 'lesson';

    /** content_id is a question id: earned the first time the question is answered correctly. */
    public const QUESTION = 'question';

    protected $fillable = ['type', 'content_id', 'xp'];

    protected function casts(): array
    {
        return [
            'xp' => 'integer',
        ];
    }
}
