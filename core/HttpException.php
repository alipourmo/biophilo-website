<?php

declare(strict_types=1);

final class HttpException extends RuntimeException
{
    private int $status;

    public function __construct(int $status, string $message = '')
    {
        $this->status = $status;
        parent::__construct($message);
    }

    public function status(): int
    {
        return $this->status;
    }
}
