<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth;

/**
 * 凭证值对象
 * 封装鉴权所需的 token、appKey、accessToken
 */
class Credentials
{
    /**
     * @param string|null $token       Bearer Token
     * @param string      $appKey      应用密钥
     * @param string      $accessToken 通用授权令牌
     */
    public function __construct(
        private ?string $token = null,
        private string $appKey = '',
        private string $accessToken = '',
    ) {
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getAppKey(): string
    {
        return $this->appKey;
    }

    public function getAccessToken(): string
    {
        return $this->accessToken;
    }

    /**
     * 将凭证转换为 HTTP 请求头数组，自动过滤空值
     *
     * @return array<string, string>
     */
    public function toHeaders(): array
    {
        $headers = [];

        if ($this->token !== null && $this->token !== '') {
            $headers['Authorization'] = 'Bearer ' . $this->token;
        }

        if ($this->appKey !== '') {
            $headers['app-key'] = $this->appKey;
        }

        if ($this->accessToken !== '') {
            $headers['AccessToken'] = $this->accessToken;
        }

        return $headers;
    }
}