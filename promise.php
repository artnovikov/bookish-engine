<?php

class Promise
{
    private array $callbacks = [];
    private bool $isFulfilled = false;
    private mixed $var = null;

    public function resolve(mixed $v): void
    {
        if ($this->isFulfilled) {
            return;
        }

        $this->var = $v;
        $this->isFulfilled = true;

        foreach ($this->callbacks as $cb) {
            $cb($this->var);
        }
    }

    public function then(callable $sc): void
    {
        if ($this->isFulfilled) {
            $sc($this->var);
            return;
        }

        $this->callbacks[] = $sc;
    }
}