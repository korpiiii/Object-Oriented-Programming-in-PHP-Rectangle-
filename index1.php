<?php

class Rectangle
{
    private float $width;
    private float $height;

    public function __construct(float $width = 7, float $height = 11)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea(): float
    {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float
    {
        return 2 * ($this->width + $this->height);
    }
}
