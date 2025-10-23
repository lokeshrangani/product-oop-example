<?php

namespace App\Models;

use App\Database\Database;

/**
 * Class Furniture
 *
 * Represents a Furniture product with dimensions (Height x Width x Length in cm).
 * Extends the abstract Product class and implements product-specific logic.
 */
class Furniture extends Product
{
    /**
     * Dimensions array [height, width, length] in centimeters
     *
     * @var array
     */
    protected $dimensions = [];

    /**
     * Furniture constructor.
     *
     * @param string $sku
     * @param string $name
     * @param float  $price
     * @param array  $dimensions Array with keys: height, width, length
     */
    public function __construct($sku, $name, $price, array $dimensions)
    {
        parent::__construct($sku, $name, $price);
        $this->setDimensions($dimensions);
    }

    /**
     * Set dimensions
     *
     * @param array $dimensions Array with keys: height, width, length
     * @return void
     */
    public function setDimensions(array $dimensions)
    {
        $this->dimensions = [
            'height' => isset($dimensions['height']) ? (float)$dimensions['height'] : 0.0,
            'width' => isset($dimensions['width']) ? (float)$dimensions['width'] : 0.0,
            'length' => isset($dimensions['length']) ? (float)$dimensions['length'] : 0.0,
        ];
    }

    /**
     * Get dimensions
     *
     * @return array
     */
    public function getDimensions(): array
    {
        return $this->dimensions;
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
     * Validates Furniture data.
     *
     * Checks if Furniture data is valid.
     * Throws an Exception if data is invalid.
     *
     * @throws \Exception If Furniture data is invalid
     */
    public function validate(): void
    {
        $this->validateBase();

        foreach (['height', 'width', 'length'] as $dim) {
            if (!isset($this->dimensions[$dim]) || !is_numeric($this->dimensions[$dim])) {
                throw new \Exception("Furniture dimension '$dim' must be numeric.");
            }
        }
    }

    /**
     * Return product-specific attribute representation for display/storage.
     *
     * Example: "Dimensions: 120x60x80 cm"
     *
     * @return string
     */
    public function display()
    {
        $dims = $this->getDimensions();
        return sprintf(
            'Dimensions: %sx%sx%s cm',
            rtrim(rtrim((string)$dims['height'], '0'), '.'),
            rtrim(rtrim((string)$dims['width'], '0'), '.'),
            rtrim(rtrim((string)$dims['length'], '0'), '.')
        );
    }
}
