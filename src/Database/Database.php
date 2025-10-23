<?php

namespace App\Database;

use App\Models\Product;
use PDO;

class Database
{
    /**
     * @var PDO
     */
    private $conn;

    /**
     * Database constructor.
     * Establishes a PDO connection.
     */
    public function __construct()
    {
        $host = 'localhost';
        $dbname = 'products_db';
        $username = 'root';
        $password = '';

        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

        try {
            $this->conn = new PDO($dsn, $username, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Save any Product to database using polymorphism
     *
     * @param Product $product
     * @return void
     */
    public function saveProduct(Product $product): void
    {
        // Base columns: sku, name, price, attribute
        $columns = ['sku', 'name', 'price', 'attribute'];
        $values  = [
            ':sku' => $product->getSku(),
            ':name' => $product->getName(),
            ':price' => $product->getPrice(),
            ':attribute' => $product->display()
        ];

        // Check if product has dimensions (Furniture)
        if (method_exists($product, 'getDimensions')) {
            $dims = $product->getDimensions();
            $columns = array_merge($columns, ['height', 'width', 'length']);
            $values[':height'] = $dims['height'];
            $values[':width']  = $dims['width'];
            $values[':length'] = $dims['length'];
        }

        // Build dynamic SQL
        $columnList = implode(', ', $columns);
        $placeholders = implode(', ', array_map(fn($c) => ':' . $c, $columns));

        $sql = "INSERT INTO products ($columnList) VALUES ($placeholders)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);
    }

    /**
     * Fetch all products from database
     *
     * @return array
     */
    public function fetchAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
