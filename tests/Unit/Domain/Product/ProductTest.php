<?php

use Domain\Product\Exceptions\InvalidPriceException;
use Domain\Product\Exceptions\InvalidProductStateException;
use Domain\Product\Product;

describe('Product invariants', function () {
    it('throws when price is negative', function () {
        Product::create('sid-1', 'Valid Title', '-10.00', true);
    })->throws(InvalidPriceException::class);

    it('throws when title is empty', function () {
        Product::create('sid-1', '  ', '10.00', true);
    })->throws(InvalidProductStateException::class);

    it('accepts zero price', function () {
        $p = Product::create('sid-1', 'Title', '0', true);
        expect($p->price())->toBe('0');
    });

    it('changePrice is idempotent when same value', function () {
        $p = Product::create('sid-1', 'Title', '10.00', true);
        $p->changePrice('10.00');
        expect($p->price())->toBe('10.00');
    });

    it('rename is idempotent when same value', function () {
        $p = Product::create('sid-1', 'Title', '10.00', true);
        $p->rename('Title');
        expect($p->title())->toBe('Title');
    });

    it('activate is idempotent when already active', function () {
        $p = Product::create('sid-1', 'Title', '10.00', true);
        $p->activate();
        expect($p->isActive())->toBeTrue();
    });

    it('deactivate is idempotent when already inactive', function () {
        $p = Product::create('sid-1', 'Title', '10.00', false);
        $p->deactivate();
        expect($p->isActive())->toBeFalse();
    });

    it('changePrice updates when different', function () {
        $p = Product::create('sid-1', 'Title', '10.00', true);
        $p->changePrice('20.00');
        expect($p->price())->toBe('20.00');
    });

    it('reconstitute enforces invariants', function () {
        Product::reconstitute(1, 'sid-1', 'Title', '-1', true);
    })->throws(InvalidPriceException::class);
});
