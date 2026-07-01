<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run()
    {
        Promotion::updateOrCreate(
            ['code' => 'TRITHUC10'],
            [
                'description' => 'Giảm ngay 10% cho đơn hàng đầu tiên',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'min_order_value' => 0,
                'max_discount_amount' => null,
                'usage_limit' => null,
                'used_count' => 0,
                'start_date' => '2026-01-01',
                'end_date' => '2030-12-31',
                'is_active' => 1
            ]
        );

        Promotion::updateOrCreate(
            ['code' => 'CLASSIC50'],
            [
                'description' => 'Giảm tối đa 50k cho đơn từ 200k',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'min_order_value' => 200000,
                'max_discount_amount' => 50000,
                'usage_limit' => null,
                'used_count' => 0,
                'start_date' => '2026-01-01',
                'end_date' => '2030-12-31',
                'is_active' => 1
            ]
        );

        Promotion::updateOrCreate(
            ['code' => 'FREESHIP'],
            [
                'description' => 'Áp dụng cho mọi đơn hàng toàn quốc',
                'discount_type' => 'fixed',
                'discount_value' => 0,
                'min_order_value' => 0,
                'max_discount_amount' => 0,
                'usage_limit' => null,
                'used_count' => 0,
                'start_date' => '2026-01-01',
                'end_date' => '2030-12-31',
                'is_active' => 1
            ]
        );
    }
}
