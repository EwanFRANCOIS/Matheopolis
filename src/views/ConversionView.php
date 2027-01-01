<?php

namespace src\views;

use src\views\components\Button;
use src\views\components\Form;
use src\views\components\Input;
use src\views\components\Torch;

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
                label: 'Ouvrir',
                name: 'submit'
            )
        ]);

        $leftArrow = new Button(
                label: '‹',
                type: 'button',
                class: 'wall-arrow wall-arrow--left',
                id: 'arrow-left'
        );

        $rightArrow = new Button(
                label: '›',
                type: 'button',
                class: 'wall-arrow wall-arrow--right',
                id: 'arrow-right'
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
                <div class="zone-torches-haut">
                    <?php for ($i = 0; $i < 4; $i++): ?>
                        <?= new Torch(
                            isLit: ($base2[$i] ?? '0') === '1',
                            id: 'torch-' . $i
                        ) ?>
                    <?php endfor; ?>
                </div>
                <div class="zone-torches-bas">
                    <?php for ($i = 4; $i < 8; $i++): ?>
                        <?= new Torch(
                            isLit: ($base2[$i] ?? '0') === '1',
                            id: 'torch-' . $i
                        ) ?>
                    <?php endfor; ?>
                </div>
            </div>

            <div id="wall-right" class="wall-view wall-view--right" hidden>
                <!-- Pour lire les notes et faire la conversion, ils doivent lire les caracteres de haut en bas -->
                <img class="img-notes" src="/Images/Notes.png" alt="Notes mur droite">
                <!-- Placer les codes hexa gen aleatoirement -->
                <div class="Note a"><?= $base16[0] ?></div>
                <div class="Note b"><?= $base16[1] ?></div>
                <div class="Note c"><?= $base16[2] ?></div>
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