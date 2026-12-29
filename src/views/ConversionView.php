<?php

namespace src\views;

use src\views\components\Button;
use src\views\components\Form;
use src\views\components\Input;
use src\views\components\Paragraph;

class ConversionView
{
    public function show(array | null $questions, string | null $score): string
    {
        $zoneCoffre = new Form('/index.php?action=conversion', [
            new input(
                    name: 'code1',
                    label: 'C1',
                    type: 'text'
            ),
            new Input(
                    name: 'code2',
                    label: 'C2',
                    type: 'text'
            ),
            new Input(
                    name: 'code3',
                    label: 'C3',
                    type: 'text'
            ),
            new Input(
                    name: 'code4',
                    label: 'C4',
                    type: 'text'
            ),
            new Button(
                    label: 'Ouvrir'
            )
        ]);

        $leftArrow = new Button(
                id: 'arrow-left',
                label: '‹',
                class: 'wall-arrow wall-arrow--left',
                type: 'button'
        );

        $rightArrow = new Button(
                id: 'arrow-right',
                label: '›',
                class: 'wall-arrow wall-arrow--right',
                type: 'button'
        );

        $paragrapheTorchQuestion = new Paragraph([
                "Réalisez les trois conversions ci-dessous pour trouver les deux premier chiffres du code !"
        ]);

        $buttonVerif = new Button(
          label: 'Vérifier',
          type: 'submit',
          id: 'boutonVerif'
        );

        ob_start();
        ?>
        
        <h2>Jeu Conversion</h2>


        <div class="conversion-board" id="conversion-board">
            <div id="wall-left" class="wall-view wall-view--left" hidden>
                <p>Mur de gauche</p>
            </div>

            <div id="wall-front" class="door">
                <div class="card conversion-safe">
                    <?= $zoneCoffre ?>
                </div>
            </div>

            <div id="wall-right" class="wall-view wall-view--right" hidden>
                <!-- Question conversion base et torches qui s'allument -->
                <ol>
                    <?php foreach ($questions as $question): ?>
                    <li>
                        <?= $question['enonce'] ?>
                        <?= new Input(
                                name: 'answers',
                                type: 'text',
                                id: 'binary'
                        )?>
                    </li>
                    <?php endforeach; ?>
                    <?= $buttonVerif ?>
                </ol>
            </div>

            <?= $leftArrow ?>
            <?= $rightArrow ?>
        </div>

        <script>
            const frontWall = document.getElementById('wall-front');
            const leftWall = document.getElementById('wall-left');
            const rightWall = document.getElementById('wall-right');

            const buttonRight = document.getElementById('arrow-right');
            const buttonLeft = document.getElementById('arrow-left');

            let currentWall = 'front';

            function showWall(askedWall) {
                frontWall.hidden = askedWall !== 'front'; // hidden est un boolean
                leftWall.hidden = askedWall !== 'left';
                rightWall.hidden = askedWall !== 'right';
                currentWall = askedWall;
            }

            buttonRight.addEventListener('click', () => {
                if (currentWall === 'front') {
                    showWall('right');
                } else if (currentWall === 'left') {
                    showWall('front');
                }
            });

            buttonLeft.addEventListener('click', () => {
                if (currentWall === 'front') {
                    showWall('left');
                } else if (currentWall === 'right') {
                    showWall('front');
                }
            });

            // Accepte que les nombres binaire 0 et 1 pour les questions des torches
            document.querySelectorAll('#wall-right input').forEach((input) => {
               input.addEventListener('input', () => {
                   input.value = input.value.replace(/[^01]/g, '');
               });
            });
        </script>

        <?php
        return ob_get_clean();
    }
}