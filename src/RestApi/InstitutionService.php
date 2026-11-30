<?php

declare(strict_types=1);

namespace Bybit\RestApi;

final class InstitutionService extends BaseService
{
    /**
     * Query Institutional Connection Limits
     *
     * GET /v5/ins/connection-limit
     *
     * @param array $options
     * @return array Bybit V5 ApiResponse envelope (retCode / retMsg / result / retExtInfo / time).
     * @see https://bybit-exchange.github.io/docs/v5/ins/connection-limit
     */
    public function queryConnectionLimit(array $options = []): array
    {
        return $this->session->signRequest('GET', '/v5/ins/connection-limit', $options);
    }

}
