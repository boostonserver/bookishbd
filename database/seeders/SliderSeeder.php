<?php

namespace Database\Seeders;

use App\Models\Slider;
use App\Services\SliderService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sliders = [
            [
                'badge' => 'সেরা সেফ ফুড ও প্রি-অর্ডার',
                'title' => 'Organic Dates, Raw Honey, & Sensory Attars.',
                'subtitle' => 'Pure Sidr honey, premium Saudi Ajwa dates, and sweet Cambodian Oud oil carefully bottled for the discerning buyer.',
                'button_text' => 'EXPLORE ORGANIC SPECIALTIES',
                'button_url' => '/categories/safe-food',
                'open_in_new_tab' => false,
                'image' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=1600&q=85',
                'image_alt' => 'Organic food and premium products',
                'sort_order' => 1,
                'is_active' => true,
                'starts_at' => null,
                'ends_at' => null,
            ],
            [
                'badge' => 'প্রিমিয়াম বইয়ের সংগ্রহ',
                'title' => 'Discover Books That Inspire Better Thinking.',
                'subtitle' => 'Explore bestselling books, timeless classics, Islamic literature, business titles, and carefully selected children’s books.',
                'button_text' => 'EXPLORE BOOKS',
                'button_url' => '/categories/books',
                'open_in_new_tab' => false,
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=1600&q=85',
                'image_alt' => 'Premium books collection',
                'sort_order' => 2,
                'is_active' => true,
                'starts_at' => null,
                'ends_at' => null,
            ],
            [
                'badge' => 'বিশেষ অনলাইন অফার',
                'title' => 'Exclusive Deals for Granthobazar Customers.',
                'subtitle' => 'Enjoy special prices, seasonal campaigns, bundle offers, and free delivery on qualifying orders.',
                'button_text' => 'VIEW TODAY’S OFFERS',
                'button_url' => '/offers',
                'open_in_new_tab' => false,
                'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=85',
                'image_alt' => 'Granthobazar special offers',
                'sort_order' => 3,
                'is_active' => true,
                'starts_at' => null,
                'ends_at' => null,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::query()->updateOrCreate(
                [
                    'title' => $slider['title'],
                ],
                $slider
            );
        }

        app(SliderService::class)->clearCache();
    }
}
