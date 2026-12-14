<?php

namespace src\views;

use src\views\components\Button;
use src\views\components\Form;
use src\views\components\Input;
use src\views\components\Paragraph;

class QuizView
{
    public function show(int $a, int $b, int $c, int $d, string|float|null $result = null): string
    {
        $FractionQuiz = new Form('/index.php?action=quiz', [
            new Input('question1', "$a/$b + $c/$d", 'text', '', '', false),
            new Input('question2', "$a/$b * $c/$d", 'text', '', '', false),
            new Input('question3', "$a/$b / $c/$d", 'text', '', '', false),
            new Paragraph([
                new Button('Soumettre', 'submit'),
            ]),
        ]);

        $resultParagraph = '';
        if ($result !== null) {
            $resultParagraph = new Paragraph([
                "Votre score est : " . htmlspecialchars((string)$result) . "/3"
            ]);
        }

        ob_start();
        ?>
        
        <h2>Quiz Example</h2>
        <?= $FractionQuiz ?>

        <?= $resultParagraph ?>

        <?php
        return ob_get_clean();
    }
}