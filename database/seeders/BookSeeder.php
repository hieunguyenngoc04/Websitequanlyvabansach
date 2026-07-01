<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'title' => 'Chí Phèo',
                'author_slug' => 'nam-cao',
                'publisher_slug' => 'nxb-tre',
                'category_slug' => 'van-hoc',
                'original_price' => 50000,
                'selling_price' => 45000,
                'isbn' => '9786041123456',
                'description' => 'Tác phẩm hiện thực kinh điển về người nông dân Việt Nam trước cách mạng.',
            ],
            [
                'title' => 'Tắt Đèn',
                'author_slug' => 'ngo-tat-to',
                'publisher_slug' => 'nxb-kim-dong',
                'category_slug' => 'van-hoc',
                'original_price' => 60000,
                'selling_price' => 54000,
                'isbn' => '9786041123457',
                'description' => 'Khắc họa nỗi cực khổ của chị Dậu dưới chế độ sưu thuế hà khắc.',
            ],
            [
                'title' => 'Dế Mèn Phiêu Lưu Ký',
                'author_slug' => 'to-hoai',
                'publisher_slug' => 'nxb-kim-dong',
                'category_slug' => 'thieu-nhi',
                'original_price' => 85000,
                'selling_price' => 75000,
                'isbn' => '9786041123458',
                'description' => 'Câu chuyện phiêu lưu kỳ thú của chú Dế Mèn qua thế giới loài vật.',
            ],
            [
                'title' => 'Đắc Nhân Tâm',
                'author_slug' => 'dale-carnegie',
                'publisher_slug' => 'first-news',
                'category_slug' => 'ky-nang-song',
                'original_price' => 110000,
                'selling_price' => 99000,
                'isbn' => '9786041123459',
                'description' => 'Cuốn sách nghệ thuật ứng xử nổi tiếng nhất mọi thời đại.',
            ],
            [
                'title' => 'Rừng Na Uy',
                'author_slug' => 'haruki-murakami',
                'publisher_slug' => 'nha-nam',
                'category_slug' => 'van-hoc',
                'original_price' => 150000,
                'selling_price' => 135000,
                'isbn' => '9786041123460',
                'description' => 'Tiểu thuyết với nhịp điệu hoài niệm về tình yêu và cái chết.',
            ],
            [
                'title' => 'Những Ngày Thơ Ấu',
                'author_slug' => 'nguyen-hong',
                'publisher_slug' => 'nxb-tre',
                'category_slug' => 'van-hoc',
                'original_price' => 45000,
                'selling_price' => 40000,
                'isbn' => '9786041123461',
                'description' => 'Hồi ký cảm động về tuổi thơ đầy cay đắng của chính tác giả.',
            ],
        ];

        foreach ($books as $b) {
            $author = Author::where('slug', $b['author_slug'])->first();
            $publisher = Publisher::where('slug', $b['publisher_slug'])->first();
            $category = Category::where('slug', $b['category_slug'])->first();

            $book = Book::updateOrCreate(
                ['isbn' => $b['isbn']],
                [
                    'title' => $b['title'],
                    'slug' => Str::slug($b['title']),
                    'author_id' => $author->id,
                    'publisher_id' => $publisher->id,
                    'original_price' => $b['original_price'],
                    'selling_price' => $b['selling_price'],
                    'stock_quantity' => rand(20, 100),
                    'description' => $b['description'],
                    'is_active' => true,
                ]
            );

            // Link category to book via pivot table
            if ($category) {
                // Check if relationship already exists
                $exists = DB::table('book_category')
                    ->where('book_id', $book->id)
                    ->where('category_id', $category->id)
                    ->exists();
                
                if (!$exists) {
                    DB::table('book_category')->insert([
                        'book_id' => $book->id,
                        'category_id' => $category->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
