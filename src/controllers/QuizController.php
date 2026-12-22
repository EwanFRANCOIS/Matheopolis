<?php

namespace src\controllers;

use src\core\Request;
use src\core\Response;
use src\core\View;
use src\views\QuizView;
use Random\Randomizer;

class QuizController
{
    public function __construct(private readonly View $view)
    {
    }

    public function execute(Request $request): Response
    {

        $error = null;

        $choixQuestion = '';

        // Mettre toutes les questions qui seront gen dans un tableau
        $questions = [];

        if ($request->method === 'POST') {
            $nombreQuestion = trim((string)$request->post('choixQuestion'));
            $typeQuiz = trim((string)$request->post('typeQuiz'));
        }
        $score = 0;

        if ($nombreQuestion !== '') {
            if ($typeQuiz === 'puissance') {
                for ($i = 0; $i < $nombreQuestion; $i++) {
                    $questions[] = $this->genererQuestion($typeQuiz);
                }
            }
        }
        
        $vue = (new QuizView())->show($questions);
        return $this->view->render('Quiz', $vue);
    }

    public function genererQuestion(string $typeQuiz): string {
        // principe de puissance => a**c * a**b = a**b+c
        // a**c / a**b = a**c-b
        $a = 10;
        $b = rand(1, 50);
        $c = rand(1, 50);

        $randomizer = new Randomizer();
        $calculPuissance = $randomizer->getBytesFromString("*/", 1);

        return "$a<sup>$c</sup>" . " " . "$calculPuissance" . " " . "$a<sup>$b</sup>";
    }
} 
    