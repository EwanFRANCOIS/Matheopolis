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

        $a = rand(1, 50);
        $b = rand(1, 50);
        $c = rand(1, 50);
        $d = rand(1, 50);

        $question1 = '';
        $question2 = '';
        $question3 = '';


        if ($request->method === 'POST') {
            $question1 = trim((string)$request->post('question1'));
            $question2 = trim((string)$request->post('question2'));
            $question3 = trim((string)$request->post('question3'));
        }
        $score = 0;

        if ($question1 === ($a / $b) + ($c / $d)) {
            $score++;
        }

        if ($question2 === ($a / $b) * ($c / $d)) {
            $score++;
        }

        if ($question3 === ($a / $b) / ($c / $d)) {
            $score++;
        }
        
        $vue = (new QuizView())->show($a, $b, $c, $d, $score);
        return $this->view->render('Quiz', $vue);
    }
} 
    