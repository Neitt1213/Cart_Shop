<?php

class Cart
{
    private array $items = [];
    private array $products = [];
    private array $logs = [];

    public function __construct(array $products)
    {
        $this->products = $products;
    }

    public function addItem(int $productId, int $quantity): string
    {
        if ($msg = $this->validateAdd($productId, $quantity)) {
            $this->log($msg);
            return $msg;
        }

        $product = $this->findProductById($productId);

        $this->items[$productId]['quantity'] = ($this->items[$productId]['quantity'] ?? 0) + $quantity;
        $this->items[$productId]['product_id'] = $productId;

        $this->updateProductStock($productId, -$quantity);
        $msg = "Sucesso: Adicionado {$quantity}x '{$product->name}' ao carrinho";
        $this->log($msg);
        return "Produto adicionado ao carrinho";
    }

   
    public function removeItem(int $productId, int $quantity): string
    {
        if ($msg = $this->validateRemove($productId, $quantity)) {
            $this->log($msg);
            return $msg;
        }

        $currentQty = $this->items[$productId]['quantity'];
        $product = $this->findProductById($productId);

        if ($quantity >= $currentQty) {
            $this->updateProductStock($productId, $currentQty);
            unset($this->items[$productId]);
            $msg = "Sucesso: Removido '{$product->name}' do carrinho";
            $this->log($msg);
            return "Produto removido do carrinho";
        }

        $this->items[$productId]['quantity'] -= $quantity;
        $this->updateProductStock($productId, $quantity);
        $msg = "Sucesso: Removido {$quantity}x '{$product->name}' do carrinho";
        $this->log($msg);
        return "Quantidade removida do carrinho";
    }

    public function listItems(): array
    {
        $result = [];
        foreach ($this->items as $item) {
            if ($product = $this->findProductById($item['product_id'])) {
                $result[] = [
                    'name' => $product->name,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->price * $item['quantity']
                ];
            }
        }
        return $result;
    }

    public function calculateTotal(): float
    {
        $total = 0;
        foreach ($this->items as $item) {
            if ($product = $this->findProductById($item['product_id'])) {
                $total += $product->price * $item['quantity'];
            }
        }
        return $total;
    }

    public function applyDiscount(string $coupon): string
    {
        $discounts = [
            'DESCONTO10' => 0.10,
            'SUPERPROMO' => 0.20
        ];
        $total = $this->calculateTotal();

        if (!isset($discounts[$coupon])) {
            $msg = "Cupom inválido: {$coupon}";
            $this->log($msg);
            return "Cupom inválido";
        }

        $discount = $total * $discounts[$coupon];
        $newTotal = $total - $discount;
        $msg = "Cupom '{$coupon}' aplicado. Desconto: R$ " . number_format($discount, 2, ',', '.');
        $this->log($msg);
        return "Desconto aplicado! Novo total: R$ " . number_format($newTotal, 2, ',', '.');
    }

    public function getLogs(): array
    {
        return $this->logs;
    }

    public function getStock(): array
    {
        return array_map(fn($p) => ['name' => $p->name, 'stock' => $p->stock], $this->products);
    }


    private function validateAdd(int $productId, int $quantity): ?string
    {
        if (!$product = $this->findProductById($productId)) {
            return "Produto não encontrado";
        }
        if ($quantity <= 0) {
            return "Quantidade deve ser maior que zero";
        }
        if ($product->stock < $quantity) {
            return "Estoque insuficiente";
        }
        return null;
    }

    private function validateRemove(int $productId, int $quantity): ?string
    {
        if (!isset($this->items[$productId])) {
            return "Produto não está no carrinho";
        }
        if ($quantity <= 0) {
            return "Quantidade deve ser maior que zero";
        }
        return null;
    }

    private function findProductById(int $productId): ?Product
    {
        foreach ($this->products as $product) {
            if ($product->id === $productId) {
                return $product;
            }
        }
        return null;
    }

    private function updateProductStock(int $productId, int $change): void
    {
        foreach ($this->products as $product) {
            if ($product->id === $productId) {
                $product->stock += $change;
                break;
            }
        }
    }

    private function log(string $msg): void
    {
        $this->logs[] = date('Y-m-d H:i:s') . " - " . $msg;
    }
}