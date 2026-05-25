<?php
namespace App\Cart;

interface CartInterface
{
    public function add(int $productId): void;
    public function remove(int $productId): void;
    public function getItems(): array;
    public function clear(): void;
}
