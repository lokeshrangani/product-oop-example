<?php
require __DIR__ . '/vendor/autoload.php';

$requestData = $_POST ?: [
    'type' => 'furniture',
    'sku' => 'FUR001',
    'name' => 'Office Desk',
    'price' => '249.99',
    'attribute' => [
        'height' => 75,
        'width'  => 120,
        'length' => 60
    ]
];

// Example input (from POST, ideally)
$type = $_POST['type']; // e.g., 'book'

// No if-else here -- use polymorphism through class mapping
$class = 'App\\Models\\' . ucfirst(strtolower($type));
if (!class_exists($className)) {
    throw new Exception("Product type '$productType' not found.");
}

$args = [];
foreach ($constructorArgsMap[$productType] as $key) {
    $args[] = $requestData[$key];
}


$product = new $class(...$args);
$product->validate();
$product->save();

echo json_encode([
    'status'  => 'success',
    'message' => "$productType saved successfully.",
    'data' => [
        'sku' => $product->getSku(),
        'name' => $product->getName(),
        'price' => $product->getPrice(),
        'attribute' => $product->display()
    ]
]);
