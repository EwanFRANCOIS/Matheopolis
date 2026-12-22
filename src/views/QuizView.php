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
    public function show(string | array $questions): string
    {

        $answer = new Input(
                name: 'reponse',
                type: 'text'
        );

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
                    type: 'submit'
            )
        ]);

        /*
        $resultParagraph = '';
        if ($result !== null) {
            $resultParagraph = new Paragraph([
                "Votre score est : " . htmlspecialchars((string)$result) . "/3"
            ]);
        }
        */

        $quizTypeChoice = [
            new Tile(
                href: null,
                symbol: '10²',
                title: 'puissance',
                description: 'calcul de puissances',
                id: 'quizPuissance'
            ),
            new Tile(
                    href: null,
                    symbol: '2x - 5',
                    title: 'dérivée',
                    description: 'calcul de dérivées',
                    id: 'quizDerivee'
            ),
            new Tile(
                    href: null,
                    symbol: '1 + n',
                    title: 'Suites logiques',
                    description: 'calcul de suite logique',
                    id: 'quizSuiteLogique'
            )
        ];

        ob_start();
        ?>
        
        <h2>Choisir votre type d'exercice</h2>

        <div class="tile-grid">
            <?= implode('', $quizTypeChoice) ?>
        </div>

        <div id="d1" class="card form-area activity-panel" hidden>
            <h2>Questions</h2>
            <?= $choixNombreQuestions ?>
        </div>

        <!-- On affiche les questions gen a partir du controleurs -->
        <div class="card form-area activity-panel">
            <?php
            if ($questions !== []):
            ?>
            <ol>
                <?php
                foreach ($questions as $question): ?>
                <li><?= $question ?><?= $answer ?></li>
                <?php endforeach; ?>
            </ol>
            <?php endif; ?>
        </div>

        <script>
            const btnPuissance = document.getElementById('quizPuissance');
            const quiz = document.getElementById('d1');
            const typeQuiz = document.getElementById('typeQuiz');

            btnPuissance.addEventListener('click', () => {
                quiz.hidden = !quiz.hidden;
                typeQuiz.value = 'puissance';
            })
        </script>

        <?php
        return ob_get_clean();
    }
}