<?php

namespace PlugRoute\Test\Mock;

class File extends \PlugHttp\Globals\File
{
    public function __construct()
    {
        $_FILES = [
            'test' => [
                'name' => 'Lourenço Maia',
                'age' => 45,
                'email' => 'lourencosantosmaia@gmail.com'
            ]
        ];
        parent::__construct();
    }
}