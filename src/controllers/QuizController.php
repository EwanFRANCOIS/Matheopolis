<?php

namespace src\controllers;

use src\core\Request;
use src\core\Response;
use src\core\View;
use src\views\QuizView;

class QuizController
{
    public function __construct(private readonly View $view)
    {
    }

    public function execute(Request $request): Response
    {

        $error = null;

        $choixQuestion = '';

        if ($request->method === 'POST') {
            $choixQuestion = trim((string)$request->post('choixQuestion'));
            $typeQuiz = trim((string)$request->post('typeQuiz'));
        }
        $score = 0;

        if ($choixQuestion !== '') {
            if ($typeQuiz === 'puissance') {
                $a = 10;
                $b = 10;
                $c = rand(1, 50);
                $d = rand(1, 50);


            }
        }
        
        $vue = (new QuizView())->show($score);
        return $this->view->render('Quiz', $vue);
    }
} 
    