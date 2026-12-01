<?php

class Promise
{
    private mixed $var = null;

    public function resolve(mixed $v): void
    {
        $this->var = $v;
    }

    public function then(callable $sc): void
    {
        $sc($this->var);
    }
}