<?php

declare(strict_types=1);

namespace Cxb\Hyperf\Easeus\Auth\Contract;

use Cxb\Hyperf\Easeus\Auth\Credentials;

/**
 * 凭证提供者契约
 */
interface ProviderInterface
{
    /**
     * 获取凭证
     */
    public function getCredentials(): Credentials;


    public function parseToken(): ?string;
}