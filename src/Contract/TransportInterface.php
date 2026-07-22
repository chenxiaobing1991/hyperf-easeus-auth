<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Contract;

use Cxb\GuzzleHttp\ResponseClient;

/**
 * HTTP 传输接口
 */
interface TransportInterface
{
    /**
     * 发送 HTTP 请求
     *
     * @param string $method  HTTP 方法
     * @param string $uri     请求路径
     * @param mixed  $params  请求参数
     * @param array  $headers 请求头
     * @return ResponseClient
     */
    public function send(string $method, string $uri, mixed $params = null, array $headers = []): ResponseClient;
}