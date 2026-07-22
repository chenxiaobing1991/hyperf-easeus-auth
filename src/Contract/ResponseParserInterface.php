<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Contract;

use Cxb\GuzzleHttp\ResponseClient;

/**
 * 响应解析器接口
 * 负责校验 HTTP 状态码、解析业务状态码、提取 data 字段
 */
interface ResponseParserInterface
{
    /**
     * 解析 HTTP 响应
     *
     * @param ResponseClient $response 原始 HTTP 响应
     * @return mixed 解析后的业务数据 (data 字段)
     *
     * @throws \Cxb\Hyperf\Easeus\Auth\Exception\HttpException      HTTP 状态码异常
     * @throws \Cxb\Hyperf\Easeus\Auth\Exception\BusinessException  业务状态码异常
     */
    public function parse(ResponseClient $response): mixed;
}