<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth;

use Cxb\Hyperf\Easeus\Auth\Config\Config;
use Cxb\Hyperf\Easeus\Auth\Exception\GuardNotFoundException;
use Cxb\Hyperf\Easeus\Auth\Parser\JsonResponseParser;
use Hyperf\Contract\ConfigInterface;
use function Hyperf\Support\make;

/**
 * Guard 管理器工厂
 */
class GuardManagerFactory
{
    protected array $config;

    /** @var GuardManager[] 实例化引擎 */
    protected array $guards = [];

    public function __construct(ConfigInterface $config)
    {
        $values = $config->get('auth');
        $this->config = isset($values) && is_array($values) ? $values : [];
    }

    /**
     * 获取所有引擎
     */
    public function guards(): array
    {
        return $this->guards;
    }

    public function config(): array
    {
        return $this->config;
    }

    public function guard(?string $name = null): GuardManager
    {
        $name = $name ?? $this->defaultGuard();

        if (isset($this->guards[$name])) {
            return $this->guards[$name];
        }

        if (!isset($this->config['guards'][$name])) {
            throw new GuardNotFoundException("Does not support this guard: {$name}");
        }

        $config    = new Config($this->config['guards'][$name]);
        $parser    = new JsonResponseParser(0);
        $transport = new GuzzleTransport($config->getAddress());
        $alias     = $this->config['alias'] ?? null;

        return $this->guards[$name] = make(GuardManager::class, [
            'config'    => $config,
            'parser'    => $parser,
            'transport' => $transport,
            'alias'     => $alias,
        ]);
    }

    /**
     * 注册引擎
     */
    public function register(string $name, GuardManager $guard): void
    {
        $this->guards[$name] = $guard;
    }

    public function defaultGuard(): string
    {
        return $this->config['guard'] ?? 'default';
    }
}