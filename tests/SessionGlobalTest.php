<?php

namespace PlugRoute\Test;

use PHPUnit\Framework\TestCase;
use PlugHttp\Globals\Session;

class SessionGlobalTest extends TestCase
{
	private Session $instance;

    private array $data;

	public function setUp()
	{
		$this->data = [
			'name' => 'Lourenço Maia',
			'age' => 45,
			'email' => 'lourencosantosmaia@gmail.com'
		];

		$this->instance = new \PlugRoute\Test\Mock\Session();

        foreach ($this->data as $key => $value) {
            $this->instance->add($key, $value);
        }
	}

    public function testGet()
    {
        $expected = 'Lourenço Maia';
        self::assertEquals($expected, $this->instance->get('name'));
    }

	public function testAll()
	{
		$expected = ['name' => 'Lourenço Maia', 'age' => 45, 'email' => 'lourencosantosmaia@gmail.com'];
		self::assertEquals($expected, $this->instance->all());
	}

	public function testExcept()
	{
		$expected = ['email' => 'lourencosantosmaia@gmail.com'];
		self::assertEquals($expected, $this->instance->except(['name', 'age']));
	}

    public function testOnly()
    {
        $expected = ['name' => 'Lourenço Maia', 'age' => 45];
        self::assertEquals($expected, $this->instance->only(['name', 'age']));
    }

	public function testHas()
	{
		self::assertEquals(true, $this->instance->has('age'));
	}

	public function testRemove()
	{
		$_SESSION['key'] = 'value';
		$expected = [
			'name' => 'Lourenco Maia',
			'email' => 'lourencosantosmaia@gmail.com'
		];
		self::assertEquals($expected, $this->instance->remove('age')->all());
	}
}