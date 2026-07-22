<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Driver;

/**
 * 用户驱动
 */
class UserDriver extends AbstractDriver
{
    /**
     * 获取员工账号
     */
    public function info(mixed $id): mixed
    {
        return $this->request('/api/v2/base/user/info?' . http_build_query(['user_id' => $id]), 'get');
    }

    /**
     * 员工列表
     */
    public function list(array $map = []): mixed
    {
        return $this->request('/api/v2/base/user/list?' . http_build_query($map), 'get');
    }

    /**
     * 获取在职树状员工
     */
    public function tree(): mixed
    {
        return $this->regularTree(10);
    }

    /**
     * 获取树状员工(通用)
     */
    public function regularTree(?int $status = null): mixed
    {
        return $this->request('/api/v2/base/user/regular-tree?status=' . $status, 'get');
    }
}