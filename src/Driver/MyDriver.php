<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Driver;

/**
 * 我的信息驱动
 */
class MyDriver extends AbstractDriver
{
    /**
     * 获取个人信息
     */
    public function info(): mixed
    {
        return $this->request('/api/v2/my/info', 'GET');
    }
}