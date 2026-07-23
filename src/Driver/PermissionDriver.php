<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Driver;


/**
 * 我的权限模块驱动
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

    /**
     * 验证路由权限
     * @param string $path
     * @param string $verb
     * @return bool
     */
    public function checkRoute(string $path, string $verb): bool
    {
        return $this->request('/api/v2/permission/check-route', 'POST',
            json_encode(['path' => $path, 'verb' => $verb]),
            ['Content-Type' => 'application/json']
        );
    }

    /**
     * 获取单个权限
     * @param string|int $menuId
     * @return string
     */
    public function checkMenuDataScope(string|int $menu_id): ?array
    {
        return $this->request('/api/v2/permission/data-scope-check', 'POST',
            json_encode(['menu_id' => $menu_id]),
            ['Content-Type' => 'application/json']
        );
    }

    /**
     * 批量权限校验
     * @param array $menu_ids
     * @return mixed
     */
    public function batchCheckMenuDataScope(array $menu_ids): ?array
    {
        return $this->request('/api/v2/permission/batch-data-scope-check', 'POST',
            json_encode(['menu_ids' => $menu_ids]),
            ['Content-Type' => 'application/json']
        );
    }
}