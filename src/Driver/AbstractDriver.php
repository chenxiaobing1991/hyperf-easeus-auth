<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Driver;

use Cxb\Hyperf\Easeus\Auth\Config\Config;
use Cxb\Hyperf\Easeus\Auth\Contract\DriverInterface;
use Cxb\Hyperf\Easeus\Auth\Contract\ResponseParserInterface;
use Cxb\Hyperf\Easeus\Auth\Contract\TransportInterface;
use Cxb\Hyperf\Easeus\Auth\GuardManager;

/**
 * 抽象驱动基类
 */
abstract class AbstractDriver implements DriverInterface
{
    public function __construct(
        protected GuardManager            $app,
        protected Config                  $config,
        protected TransportInterface      $transport,
        protected ResponseParserInterface $parser,
    )
    {
    }

    /**
     * 发送 HTTP 请求并解析响应
     *
     * @param string $uri 请求路径 (不含 baseUri)
     * @param string $method HTTP 方法
     * @param mixed $params 请求参数
     * @param array $header 额外的请求头
     * @return mixed 解析后的业务数据
     */
    protected function request(string $uri, string $method, mixed $params = null, array $header = []): mixed
    {
        // 1. 组装鉴权请求头（凭证 + 自定义）
        $headers = array_merge($this->config->getProvider()->getCredentials()->toHeaders(), $header);

        $response = $this->transport->send($method, $uri, $params, $headers);
        return $this->parser->parse($response);
    }
}