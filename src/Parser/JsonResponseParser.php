<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Parser;

use Cxb\Hyperf\Easeus\Auth\Contract\ResponseParserInterface;
use Cxb\Hyperf\Easeus\Auth\Exception\BusinessException;
use Cxb\Hyperf\Easeus\Auth\Exception\HttpException;
use Cxb\GuzzleHttp\ResponseClient;

/**
 * JSON 响应解析器
 * 适用于 code/data/message 格式的 JSON 响应
 */
class JsonResponseParser implements ResponseParserInterface
{
    /** @var int 业务成功状态码 */
    private int $successCode;

    /**
     * @param int $successCode 业务成功状态码，默认为 0
     */
    public function __construct(int $successCode = 0)
    {
        $this->successCode = $successCode;
    }

    /**
     * {@inheritDoc}
     */
    public function parse(ResponseClient $response): mixed
    {
        // 1. 校验 HTTP 状态码
        if ($response->statusCode != 200) {
            throw new HttpException(
                $response->error ?? 'HTTP request failed',
                $response->statusCode
            );
        }

        // 2. 解析 JSON
        $body = json_decode($response->body, true);

        if (!is_array($body)) {
            throw new HttpException(
                'Invalid JSON response',
                $response->statusCode
            );
        }

        // 3. 校验业务状态码
        $code = $body['code'] ?? null;

        if ($code !== $this->successCode) {
            throw new BusinessException(
                $body['message'] ?? 'Unknown business error',
                (int) ($code ?? -1)
            );
        }

        // 4. 返回业务数据
        return $body['data'] ?? null;
    }
}