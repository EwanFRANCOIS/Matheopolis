<?php

namespace src\controllers;

use src\core\Request;
use src\core\Response;
use src\core\View;
use src\views\ConversionView;

class ConversionController
{
    public function __construct(private readonly View $view)
    {
    }

    public function execute(Request $request): Response
    {

        $error = null;
        $questions = [];
        $score = null;

        if ($request->method === 'POST') {
            $question1 = trim((string)$request->post('question1'));
            $question2 = trim((string)$request->post('question2'));
            $question3 = trim((string)$request->post('question3'));
            $boutonVerif = trim((string)$request->post('boutonVerif'));
        }

        // On genere les trois questions
        for ($i = 0; $i < 3; $i++) {
            $questions[] = $this->genQuestions();
        }

        /*
        // result et calcul du score
        for ($i = 0; $i < count($questions); $i++) {
            $question = $questions[$i];
            $result = $base10 === decbin($base10);
        }


        if () {
            if ($result === $questions[1]) {
                $score++;
            } else if ()
        }

        */

        $vue = (new ConversionView())->show($questions, $score);
        return $this->view->render('Conversion', $vue);
    }

    public function genQuestions(): array {
        // de base 10 en base 2
        $base10 = rand(1, 255);
        $base2 = decbin($base10);
        return [
            'enonce' => "Convertissez " . $base10 . " en base 2.",
            'reponse' => $base2
        ];
    }
}
    