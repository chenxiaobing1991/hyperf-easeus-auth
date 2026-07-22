<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Driver;

/**
 * 权限模块驱动
 */
class PermissionDriver extends AbstractDriver
{
    /**
     * 权限用户列表
     */
    public function users(array $map = []): mixed
    {
        return $this->request('/api/v2/permission/role-user/list?' . http_build_query($map), 'GET');
    }

    /**
     * 权限菜单
     */
    public function menus(): mixed
    {
        return $this->request('/api/v2/permission/menus', 'GET');
    }

    /**
     * 我的角色
     */
    public function roles(): mixed
    {
        return $this->request('/api/v2/permission/roles', 'GET');
    }
}