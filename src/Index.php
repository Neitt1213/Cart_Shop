<?php

require_once 'Product.php';
require_once 'Cart.php';

echo "<h2>Simulador de Carrinho de Compras</h2>";

$products = [
    new Product(1, "Camiseta", 59.90, 10),
    new Product(2, "Calça Jeans", 129.90, 5),
    new Product(3, "Tênis", 199.90, 3)
];

$cart = new Cart($products);

function showStock(Cart $cart)
{
    echo "<strong>Estoque:</strong><ul>";
    foreach ($cart->getStock() as $item) {
        echo "<li>{$item['name']}: {$item['stock']} unidade(s)</li>";
    }
    echo "</ul>";
}

function showCart(Cart $cart)
{
    $items = $cart->listItems();
    if (empty($items)) {
        echo "<p>Carrinho vazio.</p>";
        return;
    }
    echo "<strong>Itens no carrinho:</strong><ul>";
    foreach ($items as $item) {
        echo "<li>{$item['name']} (x{$item['quantity']}) - Subtotal: R$ " . number_format($item['subtotal'], 2, ',', '.') . "</li>";
    }
    echo "</ul>";
    echo "<strong>Total: R$ " . number_format($cart->calculateTotal(), 2, ',', '.') . "</strong><br>";
}

showStock($cart);

echo "<h3>Adicionar produtos</h3>";
echo "<p>" . $cart->addItem(1, 2) . "</p>";
echo "<p>" . $cart->addItem(2, 1) . "</p>";
showCart($cart);

echo "<h3>Tentar adicionar além do estoque</h3>";
echo "<p>" . $cart->addItem(3, 10) . "</p>";

echo "<h3>Remover produto</h3>";
echo "<p>" . $cart->removeItem(1, 1) . "</p>";
showCart($cart);

echo "<h3>Aplicar cupom de desconto</h3>";
echo "<p>" . $cart->applyDiscount('DESCONTO10') . "</p>";
echo "<p>" . $cart->applyDiscount('CUPOMINVALIDO') . "</p>";

echo "<h3>Estoque final</h3>";
showStock($cart);

echo "<h3>Logs:</h3><ul>";
foreach ($cart->getLogs() as $log) {
    echo "<li>{$log}</li>";
}
echo "</ul>";