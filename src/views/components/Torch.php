<?php
/*
 * Composant représentant une torche, qui peut être allumée ou éteinte.
 */

namespace src\views\components;

final class Torch extends Component
{
    public function __construct(
        private readonly bool $isLit = false,
        private readonly string $id = 'torch'
    ) {}

    public function render(): string
    {
        $src = $this->isLit ? 'Images/torch-lit.svg' : 'Images/torch-off.svg';
        $alt = $this->isLit ? 'Torche allumée' : 'Torche éteinte';

        return '<img class="torch" id="' . $this->e($this->id) . '" src="' . $src . '" alt="' . $alt . '">';
    }
}