<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Exception;

/**
 * 传输异常
 */
class HttpException extends AuthException
{
    private int $statusCode;

    /**
     * @param string          $message    错误信息
     * @param int             $statusCode HTTP 状态码
     * @param \Throwable|null $previous   前置异常
     */
    public function __construct(string $message = '', int $statusCode = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $statusCode, $previous);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}