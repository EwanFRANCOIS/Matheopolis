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
        $typeQuiz = null;

        // Mettre toutes les questions qui seront gen dans un tableau
        $questions = [];
        $score = null;

        if ($request->method === 'POST') {
            $nombreQuestion = trim((string)$request->post('choixQuestion'));
            $typeQuiz = trim((string)$request->post('typeQuiz'));

            // recuperer le bouton de verification
            $boutonVerif = trim((string)$request->post('$verifReponse'));
        }

        if ($typeQuiz === 'puissance') {
            for ($i = 0; $i < $nombreQuestion; $i++) {
                $questions[] = $this->genererQuestion();
            }

            $nbQuestionsGen = count($questions);

            // Recup le calcul avec l'operation et fait la verif pour le score / la note
            for ($i = 0; $i < $nbQuestionsGen; $i++) {
                $question = $questions[$i];
                // On prend le "resultat" sous forme de calcul
                $result = $question['operateur'] === '*'
                    ? $question['b'] + $question['c']
                    : $question['c'] - $question['b'];
            }
        }


        // Compter le nombre de bonne réponses
        $answers = $request->post('reponses', []);

        foreach ($questions as $i => $question) {
            $waitedAnswer = $question['operateur'] === '*'
                ? $question['b'] + $question['c']
                : $question['c'] - $question['b'];

            $answer = filter_var($answers[$i] ?? null, FILTER_SANITIZE_NUMBER_INT);

            if ($answer !== false && $answer === $waitedAnswer) {
                $score ++;
            }
        }

        $vue = (new QuizView())->show($questions, $score);
        return $this->view->render('Quiz', $vue);
    }

    public function genererQuestion(): array
    {
        // principe de puissance => a**c * a**b = a**b+c
        // a**c / a**b = a**c-b
        $a = 10;
        $b = rand(1, 50);
        $c = rand(1, 50);

        // Prend juste un operateur random entre * et /
        $randomizer = new Randomizer();
        $calculPuissance = $randomizer->getBytesFromString("*/", 1);

        return [
            'question' => "$a<sup>$c</sup>" . " " . "$calculPuissance" . " " . "$a<sup>$b</sup>",
            'operateur' => $calculPuissance,
            'b' => $b,
            'c' => $c,
        ];
    }
} 
