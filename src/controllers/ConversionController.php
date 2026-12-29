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

        
        $vue = (new ConversionView())->show();
        return $this->view->render('Conversion', $vue);
    }
} 
    