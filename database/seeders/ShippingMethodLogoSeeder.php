<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodLogoSeeder extends Seeder
{
    public function run()
    {
        $logos = [
            'Giao Hàng Nhanh (GHN)' => 'https://vanchuyen.pro/wp-content/uploads/2019/11/logo-ghn.png',
            'Giao Hàng Tiết Kiệm (GHTK)' => 'https://static.vnpay.vn/vnpay-admin-v2/images/logo-ghtk.png',
            'Viettel Post' => 'https://static.vnpay.vn/vnpay-admin-v2/images/logo-viettelpost.png',
            'VNPost (Bưu điện)' => 'https://static.vnpay.vn/vnpay-admin-v2/images/logo-vnpost.png',
            'GrabExpress' => 'https://static.vnpay.vn/vnpay-admin-v2/images/logo-grabexpress.png',
        ];

        foreach ($logos as $name => $url) {
            ShippingMethod::where('name', $name)->update(['logo_url' => $url]);
        }
        
        // Generic update for anything else that might exist
        ShippingMethod::whereNull('logo_url')->where('name', 'like', '%GHN%')->update(['logo_url' => 'https://vanchuyen.pro/wp-content/uploads/2019/11/logo-ghn.png']);
        ShippingMethod::whereNull('logo_url')->where('name', 'like', '%GHTK%')->update(['logo_url' => 'https://static.vnpay.vn/vnpay-admin-v2/images/logo-ghtk.png']);
    }
}
