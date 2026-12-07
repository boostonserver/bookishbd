<?php 
namespace App\Services\Product;

use App\Models\ProductMetric;

class ProductPopularityService
{
    public function calculate(ProductMetric $metric): float
    {
        return
            ($metric->sold_quantity * 10)
            +
            ($metric->orders * 5)
            +
            ($metric->wishlist_adds * 3)
            +
            ($metric->cart_adds * 2)
            +
            ($metric->views * 0.1)
            +
            ($metric->rating_average * 20);
    }


    public function update(ProductMetric $metric): void
    {
        $metric->update([
            'popularity_score' => $this->calculate($metric)
        ]);
    }
}