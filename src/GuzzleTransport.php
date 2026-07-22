<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth;

use Cxb\GuzzleHttp\ClientFactory;
use Cxb\GuzzleHttp\RequestClient;
use Cxb\GuzzleHttp\ResponseClient;
use Cxb\Hyperf\Easeus\Auth\Contract\TransportInterface;

/**
 * 基于 Guzzle 的 HTTP 传输实现
 */
class GuzzleTransport implements TransportInterface
{
    /** @var string 基础 URL（不含尾部斜杠） */
    private string $baseUri;

    /**
     * @param string $baseUri 基础 URL
     */
    public function __construct(string $baseUri)
    {
        $this->baseUri = rtrim($baseUri, '/');
    }

    /**
     * {@inheritDoc}
     */
    public function send(string $method, string $uri, mixed $params = null, array $headers = []): ResponseClient
    {
        $url = $this->baseUri . $uri;

        $body = is_array($params) ? json_encode($params, JSON_UNESCAPED_UNICODE) : $params;

        $request = new RequestClient($method, $url, $body, $headers);

        return ClientFactory::send($request);
    }
}