<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $quizzes = Quiz::all();
        
        $cProgrammingQuestions = [
            [
                'question' => 'What is the correct syntax to declare a variable in C?',
                'answers' => [
                    ['answer' => 'int x;', 'is_correct' => true],
                    ['answer' => 'variable int x;', 'is_correct' => false],
                    ['answer' => 'declare int x;', 'is_correct' => false],
                    ['answer' => 'int x = declare;', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'Which header file is required for printf() function?',
                'answers' => [
                    ['answer' => '#include <stdio.h>', 'is_correct' => true],
                    ['answer' => '#include <stdlib.h>', 'is_correct' => false],
                    ['answer' => '#include <string.h>', 'is_correct' => false],
                    ['answer' => '#include <math.h>', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'What is the size of int data type in C (on most systems)?',
                'answers' => [
                    ['answer' => '4 bytes', 'is_correct' => true],
                    ['answer' => '2 bytes', 'is_correct' => false],
                    ['answer' => '8 bytes', 'is_correct' => false],
                    ['answer' => '1 byte', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'Which operator is used to access the address of a variable?',
                'answers' => [
                    ['answer' => '&', 'is_correct' => true],
                    ['answer' => '*', 'is_correct' => false],
                    ['answer' => '->', 'is_correct' => false],
                    ['answer' => '.', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'What does the following code print: printf("%d", 5 + 3 * 2);',
                'answers' => [
                    ['answer' => '11', 'is_correct' => true],
                    ['answer' => '16', 'is_correct' => false],
                    ['answer' => '13', 'is_correct' => false],
                    ['answer' => '10', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'Which loop is guaranteed to execute at least once?',
                'answers' => [
                    ['answer' => 'do-while loop', 'is_correct' => true],
                    ['answer' => 'for loop', 'is_correct' => false],
                    ['answer' => 'while loop', 'is_correct' => false],
                    ['answer' => 'nested loop', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'What is the correct way to declare a pointer in C?',
                'answers' => [
                    ['answer' => 'int *ptr;', 'is_correct' => true],
                    ['answer' => 'int ptr*;', 'is_correct' => false],
                    ['answer' => 'pointer int ptr;', 'is_correct' => false],
                    ['answer' => 'int &ptr;', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'Which function is used to allocate memory dynamically in C?',
                'answers' => [
                    ['answer' => 'malloc()', 'is_correct' => true],
                    ['answer' => 'alloc()', 'is_correct' => false],
                    ['answer' => 'memory()', 'is_correct' => false],
                    ['answer' => 'new()', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'What is the return type of main() function in C?',
                'answers' => [
                    ['answer' => 'int', 'is_correct' => true],
                    ['answer' => 'void', 'is_correct' => false],
                    ['answer' => 'char', 'is_correct' => false],
                    ['answer' => 'float', 'is_correct' => false],
                ]
            ],
            [
                'question' => 'Which of the following is NOT a valid C identifier?',
                'answers' => [
                    ['answer' => '2variable', 'is_correct' => true],
                    ['answer' => 'variable2', 'is_correct' => false],
                    ['answer' => '_variable', 'is_correct' => false],
                    ['answer' => 'variable_2', 'is_correct' => false],
                ]
            ]
        ];
        
        foreach ($quizzes as $quiz) {
            // Create 5 questions per quiz
            for ($i = 0; $i < 5; $i++) {
                $questionData = $cProgrammingQuestions[$i % count($cProgrammingQuestions)];
                
                $question = Question::create([
                    'quiz_id' => $quiz->id,
                    'question' => $questionData['question'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Create answers for this question
                foreach ($questionData['answers'] as $answerData) {
                    Answer::create([
                        'question_id' => $question->id,
                        'answer' => $answerData['answer'],
                        'is_correct' => $answerData['is_correct'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}