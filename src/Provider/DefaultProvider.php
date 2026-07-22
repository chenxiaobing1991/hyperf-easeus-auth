<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Provider;

use Cxb\Hyperf\Easeus\Auth\Contract\ProviderInterface;
use Cxb\Hyperf\Easeus\Auth\Credentials;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Di\Annotation\Inject;
use Psr\Http\Message\ServerRequestInterface;
use Hyperf\Stringable\Str;

/**
 * 默认凭证契约提供者
 */
class DefaultProvider implements ProviderInterface
{
    protected string $headerName = 'Authorization';

    #[Inject]
    protected ServerRequestInterface $request;

    #[Inject]
    protected ConfigInterface $config;

    /**
     * @return string|null
     */
    protected function parseToken(): ?string
    {
        $header = $this->request->hasHeader($this->headerName)
            ? $this->request->getHeaderLine($this->headerName)
            : null;

        if ($header !== null && Str::startsWith($header, 'Bearer ')) {
            return Str::substr($header, 7);
        }

        return null;
    }

    public function getCredentials(): Credentials
    {
        $authConfig = $this->config->get('auth', []);

        return new Credentials(
            token:       $this->parseToken(),
            appKey:      (string) ($authConfig['app_key'] ?? ''),
            accessToken: (string) ($authConfig['access_token'] ?? ''),
        );
    }
}