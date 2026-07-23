<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Config;

use Cxb\Hyperf\Easeus\Auth\Contract\ProviderInterface;
use Cxb\Hyperf\Easeus\Auth\Provider\DefaultProvider;
use function Hyperf\Support\make;

/**
 *
 */
class Config
{
    private ?ProviderInterface $provider;

    /**
     * @param array $config
     */
    public function __construct(private array $config)
    {
        $this->provider = null;
    }

    /**
     * 获取凭证提供者
     */
    public function getProvider(): ProviderInterface
    {
        if ($this->provider !== null) {
            return $this->provider;
        }
        $providerClass = $this->get('provider');
        if (is_string($providerClass) && $providerClass !== '' && class_exists($providerClass)) {
            $instance = make($providerClass);
            if ($instance instanceof ProviderInterface) {
                return $this->provider = $instance;
            }
        }

        return $this->provider = make(DefaultProvider::class);
    }

    /**
     * 获取 API 基础地址（去除尾部斜杠）
     */
    public function getAddress(): string
    {
        return rtrim((string)$this->get('address'), '/');
    }

    /**
     * 通用配置读取
     *
     * @param string $name 配置项名称
     * @param mixed $default 默认值
     * @return mixed
     */
    public function get(string $name, mixed $default = null): mixed
    {
        return $this->config[$name] ?? $default;
    }
}