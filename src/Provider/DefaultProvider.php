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

    protected ?array $config;

    /**
     * @param ConfigInterface $config
     * @param ServerRequestInterface $request
     */
    public function __construct(ConfigInterface $config, protected ServerRequestInterface $request)
    {
        $this->config = $config->get('auth', []);
    }

    /**
     * @return string|null
     */
    public function parseToken(): ?string
    {
        $header = $this->request->hasHeader($this->headerName)
            ? $this->request->getHeaderLine($this->headerName)
            : null;

        if ($header !== null && Str::startsWith($header, 'Bearer ')) {
            return Str::substr($header, 7);
        }

        return null;
    }

    /**
     * @return Credentials
     */
    public function getCredentials(): Credentials
    {
        return new Credentials(
            $this->parseToken(), (string)($this->config['app_key'] ?? ''),
            (string)($this->config['access_token'] ?? ''),
        );
    }
}