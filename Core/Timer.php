<?php

class Timer
{
    private int $start;
    private int $maxSeconds;

    public function __construct(int $maxSeconds)
    {
        $this->start = time();
        $this->maxSeconds = $maxSeconds;
    }

    public function isExpired(): bool
    {
        return (time() - $this->start) >= $this->maxSeconds;
    }
}
