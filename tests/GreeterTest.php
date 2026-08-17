<?php

namespace Kata\Tests;

use Kata\Greeter;
use PHPUnit\Framework\TestCase;

final class GreeterTest extends TestCase
{
    public function testGreetsTheWorld(): void
    {
        self::assertSame('Hello, world!', Greeter::greet());
    }
}
