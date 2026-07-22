<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Driver;

/**
 * 角色驱动
 */
class RoleDriver extends AbstractDriver
{
    /**
     * 角色详情
     */
    public function info(mixed $id): mixed
    {
        return $this->request('/api/v2/base/role/info?' . http_build_query(['role_id' => $id]), 'get');
    }

    /**
     * 角色列表
     */
    public function list(array $map = []): mixed
    {
        return $this->request('/api/v2/base/role/role-list?' . http_build_query($map), 'get');
    }
}