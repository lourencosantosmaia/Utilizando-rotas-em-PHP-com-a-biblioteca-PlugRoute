<?php

namespace PlugRoute\Test\Mock;

class Session extends \PlugHttp\Globals\Session
{
    public function __construct()
    {
        $_SESSION = [
            'name' => 'Lourenço Maia',
            'age' => 45,
            'email' => 'lourencosantosmaia@gmail.com'
        ];
        parent::__construct();
    }
}