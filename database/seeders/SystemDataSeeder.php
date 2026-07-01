<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class SystemDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('vi_VN');

        // 1. Wipe old data
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Review::truncate();
        OrderItem::truncate();
        Order::truncate();
        DB::table('book_category')->truncate();
        Book::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Ensure we have customers
        $customers = User::where('role', 'customer')->get();
        if ($customers->count() < 10) {
            for ($i = 0; $i < 10; $i++) {
                User::create([
                    'name' => $faker->name,
                    'email' => "khachhang{$i}" . rand(100, 999) . "@gmail.com",
                    'password' => bcrypt('password'),
                    'role' => 'customer',
                    'phone' => '09' . rand(10000000, 99999999),
                    'address' => $faker->address,
                    'is_active' => true,
                ]);
            }
            $customers = User::where('role', 'customer')->get();
        }

        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();

        // 3. Define Real Vietnamese Books
        $realBooks = [
            // Văn học
            ['title' => 'Mắt Biếc', 'category' => 'van-hoc', 'author' => 'Nam Cao', 'publisher' => 'nxb-tre', 'price' => 110000],
            ['title' => 'Cánh Đồng Bất Tận', 'category' => 'van-hoc', 'author' => 'Nam Cao', 'publisher' => 'nxb-tre', 'price' => 95000],
            ['title' => 'Tuổi Thơ Dữ Dội', 'category' => 'van-hoc', 'author' => 'Ngô Tất Tố', 'publisher' => 'nxb-kim-dong', 'price' => 125000],
            ['title' => 'Dế Mèn Phiêu Lưu Ký', 'category' => 'thieu-nhi', 'author' => 'Tô Hoài', 'publisher' => 'nxb-kim-dong', 'price' => 75000],
            ['title' => 'Bản Sắc Việt Nam', 'category' => 'lich-su-dia-ly', 'author' => 'Ngô Tất Tố', 'publisher' => 'nxb-tre', 'price' => 150000],
            
            // Nước ngoài
            ['title' => 'Nhà Giả Kim', 'category' => 'van-hoc', 'author' => 'Haruki Murakami', 'publisher' => 'nha-nam', 'price' => 89000],
            ['title' => 'Mật Mã Da Vinci', 'category' => 'van-hoc', 'author' => 'Dale Carnegie', 'publisher' => 'nha-nam', 'price' => 185000],
            ['title' => 'Hoàng Tử Bé', 'category' => 'van-hoc', 'author' => 'Dale Carnegie', 'publisher' => 'nha-nam', 'price' => 65000],
            ['title' => 'Bố Già', 'category' => 'van-hoc', 'author' => 'Dale Carnegie', 'publisher' => 'nha-nam', 'price' => 145000],
            ['title' => 'Rừng Na Uy', 'category' => 'van-hoc', 'author' => 'Haruki Murakami', 'publisher' => 'nha-nam', 'price' => 135000],

            // Kỹ năng
            ['title' => 'Đắc Nhân Tâm', 'category' => 'ky-nang-song', 'author' => 'Dale Carnegie', 'publisher' => 'first-news', 'price' => 99000],
            ['title' => 'Quẳng Gánh Lo Đi Và Vui Sống', 'category' => 'ky-nang-song', 'author' => 'Dale Carnegie', 'publisher' => 'first-news', 'price' => 88000],
            ['title' => 'Đời Thay Đổi Khi Chúng Ta Thay Đổi', 'category' => 'ky-nang-song', 'author' => 'Dale Carnegie', 'publisher' => 'first-news', 'price' => 115000],
            ['title' => 'Hạt Giống Tâm Hồn', 'category' => 'ky-nang-song', 'author' => 'Dale Carnegie', 'publisher' => 'first-news', 'price' => 55000],

            // Kinh tế
            ['title' => 'Cha Giàu Cha Nghèo', 'category' => 'kinh-te', 'author' => 'Dale Carnegie', 'publisher' => 'nxb-tre', 'price' => 120000],
            ['title' => 'Chiến Tranh Tiền Tệ', 'category' => 'kinh-te', 'author' => 'Dale Carnegie', 'publisher' => 'nxb-tre', 'price' => 195000],
            ['title' => 'Tư Duy Nhanh Và Chậm', 'category' => 'kinh-te', 'author' => 'Dale Carnegie', 'publisher' => 'nha-nam', 'price' => 245000],
            ['title' => 'Người Giàu Nhất Thành Babylon', 'category' => 'kinh-te', 'author' => 'Dale Carnegie', 'publisher' => 'first-news', 'price' => 75000],
            ['title' => 'Kinh Tế Học Hài Hước', 'category' => 'kinh-te', 'author' => 'Dale Carnegie', 'publisher' => 'nha-nam', 'price' => 135000],
        ];

        foreach ($realBooks as $b) {
            $cat = Category::where('slug', $b['category'])->first();
            $author = Author::where('name', $b['author'])->first() ?? Author::first();
            $publisher = Publisher::where('slug', $b['publisher'])->first() ?? Publisher::first();

            $book = Book::create([
                'author_id' => $author->id,
                'publisher_id' => $publisher->id,
                'title' => $b['title'],
                'slug' => Str::slug($b['title']),
                'sku' => 'SKU-' . strtoupper(Str::random(6)),
                'isbn' => '978' . rand(1000000000, 9999999999),
                'summary' => "Tác phẩm được yêu thích của " . $author->name . ". Một trong những cuốn sách bán chạy nhất tại Tri Thức Books.",
                'description' => "Cuốn sách " . $b['title'] . " mang lại nhiều giá trị sâu sắc cho người đọc. Với phong cách viết lôi cuốn, tác giả " . $author->name . " đã khắc họa thành công những thông điệp ý nghĩa.",
                'original_price' => $b['price'] + 15000,
                'selling_price' => $b['price'],
                'stock_quantity' => rand(10, 50),
                'is_active' => true,
            ]);

            if ($cat) {
                DB::table('book_category')->insert([
                    'book_id' => $book->id,
                    'category_id' => $cat->id,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }

        $allBooks = Book::all();

        // 4. Create Real Vietnamese Reviews
        $realReviews = [
            "Sách rất hay, đóng gói cẩn thận. Giao hàng nhanh hơn dự kiến.",
            "Nội dung cực kỳ ý nghĩa, đã đọc xong trong một đêm không ngủ.",
            "Bìa sách đẹp, giấy chất lượng, chữ in rõ nét không bị nhòe.",
            "Shipper nhiệt tình, sách mới tinh không một vết xước góc nào.",
            "Một cuốn sách gối đầu giường của mình. Cảm ơn Tri Thức Books!",
            "Rất hài lòng với dịch vụ chăm sóc khách hàng của shop.",
            "Sách nội dung sâu sắc, phù hợp cho những ai đang tìm hướng đi mới.",
            "Mua làm quà tặng rất sang trọng, người nhận rất thích.",
            "Giá cả hợp lý, chất lượng sách tuyệt vời so với tầm giá.",
            "Cuốn này mình tìm mãi mới thấy shop có, mừng quá trời!",
        ];

        for ($i = 0; $i < 30; $i++) {
            Review::create([
                'user_id' => $customers->random()->id,
                'book_id' => $allBooks->random()->id,
                'rating' => rand(4, 5),
                'comment' => $realReviews[array_rand($realReviews)],
                'is_approved' => rand(0, 1),
                'is_read' => ($i < 10) ? false : true, // 10 unread reviews
                'created_at' => now()->subDays(rand(1, 15)),
            ]);
        }

        // 5. Create Realistic Orders
        for ($i = 0; $i < 20; $i++) {
            $customer = $customers->random();
            $status = ($i < 8) ? 'pending' : 'delivered'; // 8 pending orders

            $order = Order::create([
                'user_id' => $customer->id,
                'order_code' => 'ORD-' . strtoupper(Str::random(8)),
                'sub_total' => 0, 'total_amount' => 0,
                'status' => $status,
                'shipping_name' => $customer->name,
                'shipping_phone' => $customer->phone,
                'shipping_address' => $customer->address,
                'created_at' => now()->subDays(rand(1, 10)),
            ]);

            $total = 0;
            $itemsCount = rand(1, 2);
            $orderBooks = $allBooks->random($itemsCount);

            foreach ($orderBooks as $book) {
                $qty = rand(1, 2);
                $subTotal = $qty * $book->selling_price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $qty,
                    'unit_price' => $book->selling_price,
                    'total_price' => $subTotal,
                ]);
                $total += $subTotal;
            }
            $order->update(['sub_total' => $total, 'total_amount' => $total]);
        }
    }
}
