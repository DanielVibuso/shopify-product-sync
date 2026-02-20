<?php

namespace Application\Product;

/**
 * Port for managing transactions. Abstracts framework-specific transaction logic.
 */
interface TransactionManagerInterface
{
    /**
     * Execute a callback within a transaction.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function transaction(callable $callback): mixed;
}
