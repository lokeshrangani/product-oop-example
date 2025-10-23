<?php

namespace App\Models;

use App\Database\Database;

class DVD extends Product
{
    /**
     * Size in MB
     *
     * @var float
     */
    protected $size;

    /**
     * DVD constructor.
     *
     * @param string $sku
     * @param string $name
     * @param float $price
     * @param float $size Size in MB
     */
    public function __construct($sku, $name, $price, $size)
    {
        parent::__construct($sku, $name, $price);
        $this->setSize($size);
    }

    /**
     * Set size (MB)
     *
     * @param float $size
     * @return void
     */
    public function setSize($size)
    {
        // basic normalization / casting
        $this->size = (float) $size;
    }

    /**
     * Get size (MB)
     *
     * @return float
     */
    public function getSize()
    {
        return $this->size;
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
     * Validates DVD data.
     *
     * Checks if DVD data is valid.
     * Throws an Exception if data is invalid.
     *
     * @throws \Exception If DVD data is invalid
     */
    public function validate(): void
    {
        $this->validateBase();

        if (!isset($this->weight) || !is_numeric($this->size)) {
            throw new \Exception("DVD size must be numeric.");
        }
    }


    /**
     * Return product-specific attribute representation for display/storage.
     *
     * Example: "Size: 700 MB"
     *
     * @return string
     */
    public function display()
    {
        // Keep format consistent with other product types
        return sprintf('Size: %s MB', rtrim(rtrim((string)$this->getSize(), '0'), '.'));
    }
}
