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

        // On genere les trois questions
        if ($request->session('questions') === null) {
            $questions = [];
            for ($i = 0; $i < 3; $i++) {
                $questions[] = $this->genQuestions();
            }
            $request->setSession('questions', $questions);
            $request->setSession('score', 0);
            $request->setSession('currentQuestion', 0);
        }

        if (!empty($request->post('action'))) {
            $action = $request->post('action');
            $currentQuestion = $request->session('currentQuestion');

            if ($action === 'conversion') {
                //comparaison des codes
                $answer = strtoupper($request->post('code1').$request->post('code2'). $request->post('code3').
                                $request->post('code4').$request->post('code5').$request->post('code6'));
                $code = $request->session('questions')[$currentQuestion]['code'];
                if ($code === $answer) {

                    // MAJ du score et question suivante
                    $score = (int) ($request->session('score') ?? 0);
                    $score++;
                    $currentQuestion++;
                    $request->setSession('score', $score);
                    $request->setSession('currentQuestion', $currentQuestion);
                    // TODO si currentQuestion >= 3 fin du jeu
                    if ($currentQuestion >= 3) {
                        // Fin du jeu
                    }
                }
            }
        }

        $vue = (new ConversionView())->show($request->session('questions'), $request->session('score'), $request->session('currentQuestion'));
        return $this->view->render('Conversion', $vue);
    }

    public function genQuestions(): array
    {
        $nb1 = rand(1, 255); // 8 torches
        $nb2 = rand(16, 4095); // 3 carac hexadecimaux

        // Conversion des nb et ajoute des 0 pour le bon nb de chiffres
        $base2 = str_pad(decbin($nb1), 8, '0', STR_PAD_LEFT);
        $base16 = str_pad(strtoupper(dechex($nb2)), 3, '0', STR_PAD_LEFT);
        $code = str_pad((string) $nb1, 3, '0', STR_PAD_LEFT).str_pad((string) $nb2, 3, '0', STR_PAD_LEFT);

        return [
            'base2' => $base2,
            'base16' => $base16,
            'code' => $code
        ];
    }

}
    