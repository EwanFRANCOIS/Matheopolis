<?php

namespace src\views;

use src\views\components\Button;
use src\views\components\Form;
use src\views\components\Input;
use src\views\components\Paragraph;

class ConversionView
{
    public function show(array $questions, ?int $score, ?int $currentQuestion): string
    {
        $base2 = $questions[$currentQuestion]['base2'];
        $base16 = $questions[$currentQuestion]['base16'];

        $zoneCoffre = new Form('/index.php?action=conversion', [
            new Input(
                name: 'code1',
                label: 'C1',
                type: 'text',
                maxlength: 1
            ),
            new Input(
                name: 'code2',
                label: 'C2',
                type: 'text',
                maxlength: 1
            ),
            new Input(
                name: 'code3',
                label: 'C3',
                type: 'text',
                maxlength: 1
            ),
            new Input(
                name: 'code4',
                label: 'C4',
                type: 'text',
                maxlength: 1
            ),
            new Input(
                name: 'code5',
                label: 'C5',
                type: 'text',
                maxlength: 1
            ),
            new Input(
                name: 'code6',
                label: 'C6',
                type: 'text',
                maxlength: 1
            ),
            new Button(
                name: 'submit',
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

        ob_start();
        ?>
        
        <h2>Jeu Conversion</h2>


        <div class="conversion-board" id="conversion-board">

            <div id="wall-front" class="door">
                <div class="card conversion-safe">
                    <?= $zoneCoffre ?>
                </div>
            </div>

            <div id="wall-left" class="wall-view wall-view--left" hidden>
                <p>Mur de gauche</p>
                <!-- base 2 pour l'instant puis torches -->
                <?= $base2 ?>
            </div>

            <div id="wall-right" class="wall-view wall-view--right" hidden>
                <p>Mur de droite</p>
                <!-- base 16 pour l'instant puis note sur le mur -->
                <?= $base16 ?>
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
        </script>

        <?php
        return ob_get_clean();
    }
}