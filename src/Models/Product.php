<?php

namespace App\Models;

abstract class Product
{
    protected $sku;
    protected $name;
    protected $price;

    public function __construct($sku, $name, $price)
    {
        $this->setSku($sku);
        $this->setName($name);
        $this->setPrice($price);
    }

    /**
     * Validates the base product properties.
     *
     * Checks if the SKU, name, and price are valid.
     * Throws an Exception if any of the properties are invalid.
     *
     * @throws \Exception If any of the base product properties are invalid
     */
    protected function validateBase(): void
    {
        if (empty($this->sku)) {
            throw new \Exception("SKU is required.");
        }
        if (empty($this->name)) {
            throw new \Exception("Name is required.");
        }
        if (!is_numeric($this->price)) {
            throw new \Exception("Price must be numeric.");
        }
    }

    abstract public function validate(): void;
    abstract public function save();
    abstract public function display();

    // Getters and Setters
    public function getSku()
    {
        return $this->sku;
    }
    public function setSku($sku)
    {
        $this->sku = $sku;
    }

    public function getName()
    {
        return $this->name;
    }
    public function setName($name)
    {
        $this->name = $name;
    }

    public function getPrice()
    {
        return $this->price;
    }
    public function setPrice($price)
    {
        $this->price = $price;
    }
}
