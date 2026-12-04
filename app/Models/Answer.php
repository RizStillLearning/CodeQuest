<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = ['question_id', 'answer', 'output', 'error', 'check_output', 'check_error', 'correct'];

    protected function casts(): array
    {
        return [
            'correct' => 'boolean',
        ];
    }

    /**
     * Whether a write_code program printed the expected output but failed the check run
     * with other starting values, which only runs after the first output is right.
     */
    public function failedCheck(): bool
    {
        return ! $this->correct && $this->check_output !== null;
    }
}
