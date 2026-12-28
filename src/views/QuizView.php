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
            <form action="/index.php?action=quiz" method="post">
                <input type="hidden" name="quizAction" value="verify">
                <p>Entrez la puissance de 10 en résultat</p>
                <ol>
                    <?php foreach ($questions as $i => $question): ?>
                    <li>
                        <?= $question['question'] ?>
                        <?= new Input(
                            name: 'reponses[' . $i . ']',
                            type: 'number'
                        ) ?>
                    </li>
                    <?php endforeach; ?>
                </ol>
                <?= new Button(label: 'Vérifier réponses', type: 'submit') ?>
            </form>
            <?php if ($score !== null): ?>
                <p>Votre score : <?= $score ?>/<?= count($questions) ?></p>
            <?php endif; ?>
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
