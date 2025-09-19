<?php

/**
 * Copyright © OXID eSales AG. All rights reserved.
 * See LICENSE file for license details.
 */

declare(strict_types=1);

namespace OxidEsales\EshopCommunity\Internal\Framework\Database\Logger;

use Doctrine\DBAL\Logging\SQLLogger;

/**
 * @internal
 */
class NullLogger implements SQLLogger
{

    /**
     * Executed SQL queries.
     *
     * @var array<int, array<string, mixed>>
     */
    public $query = [];

    /** @var float|null */
    public $start = null;

    public function isEnabled(): bool
    {
        if ($_COOKIE['SQL_LOG']) {
            return true;
        }
        return false;
    }

    public function startQuery($query, ?array $params = null, ?array $types = null): void
    {
        if (!$this->isEnabled()) {
            return;
        }
        $this->start = microtime(true);

        $this->query = [
            'sql' => $query,
            'params' => json_encode($params),
            'executionMS' => 0,
        ];
    }

    public function stopQuery(): void
    {
        if (!$this->isEnabled()) {
            return;
        }
        $this->query['executionMS'] = number_format(microtime(true) - $this->start, 5);

        $sql = str_replace(["\n", "\r", PHP_EOL], ' ',$this->query['sql']);
        $sql = preg_replace('/\s+/', ' ',  $sql);
        $params = $this->query['params'];
        //dont add params if username/password is in sql
        if ( stripos( $sql,'oxusername') !== false || stripos( $sql,'oxpassword') !== false ) {
            $params = 'anonym';
        }
        $message = '[' . date('Y-m-d H:i:s') . '] ' . $this->query['executionMS'] . ' ' . $sql . ' ' . $params . PHP_EOL;

        error_log($message, 3, getShopBasePath() . 'log/sql_' . date('Ymd') . '.log');
    }
}
