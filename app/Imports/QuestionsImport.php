<?php

namespace App\Imports;

use App\Models\Question;
use App\Models\Option;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class QuestionsImport implements ToModel, WithStartRow, SkipsEmptyRows
{
    public function startRow(): int
    {
        return 2; // Skip CSV header row
    }

    public function model(array $row)
    {
        // Defensive guard (VERY IMPORTANT)
        if (count($row) < 4) {
            return null;
        }

        return DB::transaction(function () use ($row) {

            $question = Question::create([
                'question' => trim($row[0]),
                'type' => trim($row[1]),
                'skill' => trim($row[2]),
                'expected_format' => null,
                'ai_rubric' => 'Technical accuracy, completeness, clarity',
            ]);

            if ($row[1] === 'mcq') {

                $optionPairs = explode(';', $row[3]);
                $correctCount = 0;

                foreach ($optionPairs as $order => $optionData) {
                    [$text, $isCorrect] = array_pad(explode('|', $optionData), 2, 0);

                    $isCorrect = (int) $isCorrect;
                    $correctCount += $isCorrect;

                    $cleanText = preg_replace('/^[A-Z]\)\s*/', '', trim($text));

                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $cleanText,
                        'is_correct' => $isCorrect,
                        'order' => $order,
                    ]);
                }

                if ($correctCount !== 1) {
                    throw new \Exception('Each MCQ must have exactly one correct option.');
                }
            }

            return $question;
        });
    }
}
