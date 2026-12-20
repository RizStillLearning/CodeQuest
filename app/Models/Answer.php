<?php

namespace App\Models;

use App\Piston\Run;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = ['question_id', 'answer', 'output', 'error', 'check_output', 'check_error', 'correct'];

    protected function casts(): array
    {
        return [
            'correct' => 'boolean',
            // The question is open again; this wrong answer stays until a new one replaces it.
            'retrying' => 'boolean',
        ];
    }

    /**
     * What a write_code program did when it was graded: the run with the question's
     * input, and the check's, or null when the check didn't run.
     *
     * @return array{Run, ?Run}
     */
    public function runs(): array
    {
        return [
            new Run($this->output, $this->error),
            $this->check_output === null ? null : new Run($this->check_output, $this->check_error),
        ];
    }
}
