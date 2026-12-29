<?php

namespace src\views;

use src\views\components\Button;
use src\views\components\Form;
use src\views\components\Input;
use src\views\components\Paragraph;
use src\views\components\Link;
use src\views\components\Tile;

class QuizView
{
    public function show(array $questions, ?int $score): string
    {
        $choixNombreQuestions = new Form('/index.php?action=quiz', [
            new Input(
                    name: 'choixQuestion',
                    label: 'Choisissez le nombre de questions que vous voulez générer : ',
                    type: 'text',
                    id: 'choixQuestion'
            ),
            new Input(
                name: 'typeQuiz',
                type: 'hidden'
            ),

            new Button(
                    label: 'Envoyer',
                    type: 'submit',
                    name: 'quizAction',
                    value: 'generate'
            ),
        ]);

        $quizTypeChoice = [
            new Tile(
                    href: null,
                    symbol: 'Conversion',
                    title: 'Conversion',
                    description: 'jeu de conversion',
                    id: 'jeuConversion'
            )
        ];

        ob_start();
        ?>
        
        <h2>Choisir votre type d'exercice</h2>

        <div class="tile-grid">
            <?= implode('', $quizTypeChoice) ?>
        </div>

        <script>

        </script>

        <?php
        return ob_get_clean();
    }
}
