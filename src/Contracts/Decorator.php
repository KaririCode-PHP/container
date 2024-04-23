<?php

namespace KaririCode\Container\Contracts;

interface Decorator
{
    public function decorate(object $objectDecorated): object;
}
