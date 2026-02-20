<?php

use Application\Product\Dto\ProductData;
use Application\Product\SyncSingleProductUseCase;
use Domain\Product\Exceptions\InvalidProductStateException;

it('throws on domain violation so job can retry and others continue', function () {
    $useCase = app(SyncSingleProductUseCase::class);
    $badData = new ProductData('sid-1', '  ', '10.00', true); // empty title

    $useCase->execute($badData);
})->throws(InvalidProductStateException::class);
