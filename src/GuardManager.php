<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth;

use Cxb\Hyperf\Easeus\Auth\Config\Config;
use Cxb\Hyperf\Easeus\Auth\Contract\DriverInterface;
use Cxb\Hyperf\Easeus\Auth\Contract\ResponseParserInterface;
use Cxb\Hyperf\Easeus\Auth\Contract\TransportInterface;
use Cxb\Hyperf\Easeus\Auth\Driver\MyDriver;
use Cxb\Hyperf\Easeus\Auth\Driver\UserDriver;
use Cxb\Hyperf\Easeus\Auth\Driver\PermissionDriver;
use Cxb\Hyperf\Easeus\Auth\Driver\RoleDriver;
use Cxb\Hyperf\Easeus\Auth\Driver\UserRoleDriver;
use Cxb\Hyperf\Easeus\Auth\Exception\DriverNotFoundException;
use function Hyperf\Support\make;

/**
 * 中间件调度引擎
 * @property $permission
 */
class GuardManager
{
    protected array $alias = [
        'self' => MyDriver::class,
        'user' => UserDriver::class,
        'role' => RoleDriver::class,
        'permission' => PermissionDriver::class,//我的权限校验
        'user_role' => UserRoleDriver::class,
    ];

    protected array $drivers = [];

    public function __construct(
        private Config                  $config,
        private TransportInterface      $transport,
        private ResponseParserInterface $parser,
        ?array                          $alias = null,
    )
    {
        if ($alias !== null) {
            $this->alias = array_merge($this->alias, $alias);
        }
    }

    /**
     * 解析类名
     */
    protected function resolveClass(string $name): ?string
    {
        return class_exists($name) ? $name : ($this->alias[$name] ?? null);
    }

    /**
     * @param string $name
     * @return DriverInterface
     */
    public function get(string $name): DriverInterface
    {
        if (isset($this->drivers[$name])) {
            return $this->drivers[$name];
        }
        $className = $this->resolveClass($name);
        if ($className === null) {
            throw new DriverNotFoundException("不存在的引擎: {$name}");
        }
        return $this->drivers[$name] = make($className, [
            'app' => $this,
            'config' => $this->config,
            'transport' => $this->transport,
            'parser' => $this->parser,
        ]);
    }

    /**
     * @param string $name
     * @return DriverInterface
     */
    public function __get(string $name): DriverInterface
    {
        return $this->get($name);
    }

    /**
     * 获取传输层
     */
    public function transport(): TransportInterface
    {
        return $this->transport;
    }

    /**
     * 获取响应解析器
     */
    public function parser(): ResponseParserInterface
    {
        return $this->parser;
    }

    public function config(): Config
    {
        return $this->config;
    }
}