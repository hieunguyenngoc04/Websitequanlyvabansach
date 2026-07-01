<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Author;
use App\Models\Publisher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        // 1. Categories
        $categories = [
            ['name' => 'Văn học', 'slug' => 'van-hoc', 'description' => 'Các tác phẩm văn học trong và ngoài nước'],
            ['name' => 'Kinh tế', 'slug' => 'kinh-te', 'description' => 'Sách về quản trị, khởi nghiệp, đầu tư'],
            ['name' => 'Kỹ năng sống', 'slug' => 'ky-nang-song', 'description' => 'Phát triển bản thân, kỹ năng giao tiếp'],
            ['name' => 'Thiếu nhi', 'slug' => 'thieu-nhi', 'description' => 'Sách dành cho trẻ em, truyện tranh'],
            ['name' => 'Lịch sử - Địa lý', 'slug' => 'lich-su-dia-ly', 'description' => 'Kiến thức về lịch sử và địa lý'],
            ['name' => 'Ngoại ngữ', 'slug' => 'ngoai-ngu', 'description' => 'Sách học tiếng Anh, Nhật, Trung...'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat + ['is_active' => true]);
        }

        // 2. Authors
        $authors = [
            ['name' => 'Nam Cao', 'slug' => 'nam-cao', 'nationality' => 'Việt Nam', 'biography' => 'Nhà văn hiện thực xuất sắc của văn học Việt Nam.'],
            ['name' => 'Ngô Tất Tố', 'slug' => 'ngo-tat-to', 'nationality' => 'Việt Nam', 'biography' => 'Tác giả của tác phẩm Tắt đèn nổi tiếng.'],
            ['name' => 'Tô Hoài', 'slug' => 'to-hoai', 'nationality' => 'Việt Nam', 'biography' => 'Tác giả của Dế Mèn Phiêu Lưu Ký.'],
            ['name' => 'Dale Carnegie', 'slug' => 'dale-carnegie', 'nationality' => 'Mỹ', 'biography' => 'Tác giả của Đắc Nhân Tâm.'],
            ['name' => 'Haruki Murakami', 'slug' => 'haruki-murakami', 'nationality' => 'Nhật Bản', 'biography' => 'Nhà văn nổi tiếng thế giới với phong cách hiện thực huyền ảo.'],
            ['name' => 'Nguyên Hồng', 'slug' => 'nguyen-hong', 'nationality' => 'Việt Nam', 'biography' => 'Tác giả của Những ngày thơ ấu.'],
        ];

        foreach ($authors as $author) {
            Author::updateOrCreate(['slug' => $author['slug']], $author);
        }

        // 3. Publishers
        $publishers = [
            ['name' => 'NXB Trẻ', 'slug' => 'nxb-tre', 'email' => 'info@nxbtre.com.vn', 'address' => '161 Lý Chính Thắng, Quận 3, TP.HCM'],
            ['name' => 'NXB Kim Đồng', 'slug' => 'nxb-kim-dong', 'email' => 'info@nxbkimdong.com.vn', 'address' => '55 Quang Trung, Hai Bà Trưng, Hà Nội'],
            ['name' => 'Nhã Nam', 'slug' => 'nha-nam', 'email' => 'contact@nhanam.vn', 'address' => '59 Đỗ Quang, Trung Hòa, Cầu Giấy, Hà Nội'],
            ['name' => 'First News - Trí Việt', 'slug' => 'first-news', 'email' => 'triviet@firstnews.com.vn', 'address' => '11H Nguyễn Thị Minh Khai, Quận 1, TP.HCM'],
        ];

        foreach ($publishers as $pub) {
            Publisher::updateOrCreate(['slug' => $pub['slug']], $pub + ['phone' => '0281234567']);
        }
    }
}
