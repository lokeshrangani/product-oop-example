<?php

namespace App\Models;

use App\Database\Database;

/**
 * Class Book
 *
 * Represents a Book product with a weight attribute (in Kg).
 * Extends the abstract Product class and implements product-specific logic.
 */
class Book extends Product
{
    /**
     * Weight in kilograms
     *
     * @var float
     */
    protected $weight;

    /**
     * Book constructor.
     *
     * @param string $sku
     * @param string $name
     * @param float  $price
     * @param float  $weight Weight in Kg
     */
    public function __construct($sku, $name, $price, $weight)
    {
        parent::__construct($sku, $name, $price);
        $this->setWeight($weight);
    }

    /**
     * Set weight (Kg)
     *
     * @param float $weight
     * @return void
     */
    public function setWeight($weight)
    {
        $this->weight = (float) $weight;
    }

    /**
     * Get weight (Kg)
     *
     * @return float
     */
    public function getWeight()
    {
        return $this->weight;
    }

    /**
     * Save this product to database using Database object.
     *
     * @return void
     */
    public function save()
    {
        $db = new Database();
        $db->saveProduct($this);
    }

    /**
     * Validate Book data.
     *
     * Checks if Book data is valid.
     * Throws an Exception if data is invalid.
     *
     * @throws \Exception If Book data is invalid
     */
    public function validate(): void
    {
        $this->validateBase();

        if (!isset($this->weight) || !is_numeric($this->weight)) {
            throw new \Exception("Book weight must be numeric.");
        }
    }

    /**
     * Return product-specific attribute representation for display/storage.
     *
     * Example: "Weight: 1.2 KG"
     *
     * @return string
     */
    public function display()
    {
        return sprintf('Weight: %s KG', rtrim(rtrim((string)$this->getWeight(), '0'), '.'));
    }
}
