<?php
/*
 * Ce fichier sert uniquement pour les torches sur le mur de gauche
 * pour le jeu des conversions, il a été réalisé car cela serait plus
 * facil de manipuler les torches en cas de besoin.
 *
 * Sinon, il fonctionne comme un bouton classique mais différents des autres boutons.
 * Cela permet ainsi d'éviter de casser tout les autres boutons quand on veut faire des modifications
 * sur les torches
 */


namespace src\views\components;

final class Torch extends Component {
    public function __construct(
        private readonly string $type = 'button',
        private readonly string $class = 'torch',
        private readonly string $id = 'torch'
    ) {}

    public function render(): string {
        $html = '<button type="' . $this->e($this->type) . '" class="' . $this->e($this->class)
                . '" id="' . $this->e($this->id) .'">'
                . '<span class="flamme"></span>'
                . '<span class="tete"></span>'
                . '<span class="manche"></span>'
                . '</button>';

        return $html;
    }
}
