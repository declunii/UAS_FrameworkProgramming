<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@wisata.test'],
            ['name' => 'Admin Wisata', 'password' => 'password', 'role' => 'admin'],
        );

        $categories = [];
        foreach ([
            'Bahari' => 'Pantai, pulau, dan keindahan bawah laut.',
            'Danau' => 'Danau-danau indah di Sulawesi Utara.',
            'Gunung & Bukit' => 'Wisata alam di dataran tinggi.',
            'Budaya & Sejarah' => 'Warisan budaya dan peninggalan sejarah.',
        ] as $name => $description) {
            $categories[$name] = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                compact('name', 'description'),
            );
        }

        // [judul, kategori, slider, terbit, ringkasan, isi]
        $posts = [
            ['Taman Nasional Bunaken', 'Bahari', true, true, 'Surga bawah laut di lepas pantai Manado.', "Taman Nasional Bunaken dikenal karena terumbu karang dan keanekaragaman ikannya. Kawasan ini menjadi tujuan utama penyelam dan pencinta snorkeling.\n\nPengunjung biasanya menyeberang dengan perahu dari Manado. Jaga kelestarian karang dengan tidak menyentuh atau menginjaknya."],
            ['Danau Linow', 'Danau', true, true, 'Danau di Tomohon yang warnanya dapat berubah.', "Danau Linow berada di Tomohon. Airnya mengandung belerang sehingga warnanya dapat tampak berbeda tergantung cahaya dan sudut pandang.\n\nUdara sejuk membuat tempat ini nyaman untuk bersantai sambil menikmati pemandangan."],
            ['Bukit Kasih Kanonang', 'Gunung & Bukit', true, true, 'Bukit dengan simbol kerukunan antarumat beragama.', "Bukit Kasih di Kanonang, Minahasa, dikenal sebagai simbol kerukunan. Di kawasan ini terdapat rumah ibadah dari beberapa agama.\n\nPengunjung dapat menaiki anak tangga untuk menikmati pemandangan perbukitan dan uap belerang."],
            ['Waruga Sawangan', 'Budaya & Sejarah', true, true, 'Kubur batu leluhur Minahasa.', "Waruga adalah kubur batu peninggalan leluhur orang Minahasa. Di Sawangan, Minahasa Utara, banyak waruga dikumpulkan dalam satu kompleks.\n\nBentuk dan ukirannya memberi gambaran tentang kehidupan masyarakat pada masa lalu."],
            ['Pulau Lihaga', 'Bahari', false, true, 'Pulau kecil berpasir putih di Minahasa Utara.', "Pulau Lihaga menawarkan pasir putih dan air laut yang jernih. Pulau ini cocok untuk berenang dan snorkeling.\n\nBawalah kembali sampah agar pulau tetap bersih."],
            ['Pantai Paal', 'Bahari', false, true, 'Pantai landai di Minahasa Utara.', "Pantai Paal memiliki garis pantai yang panjang dengan pasir yang lembut. Banyak keluarga datang untuk bersantai.\n\nWaktu pagi dan sore nyaman untuk berjalan di tepi pantai."],
            ['Danau Tondano', 'Danau', false, true, 'Danau luas di Kabupaten Minahasa.', "Danau Tondano adalah danau terbesar di Sulawesi Utara. Di sekelilingnya terdapat perbukitan dan permukiman warga.\n\nPengunjung dapat menikmati ikan air tawar di rumah makan tepi danau."],
            ['Gunung Mahawu', 'Gunung & Bukit', false, true, 'Pendakian ringan dengan pemandangan kawah.', "Gunung Mahawu berada di dekat Tomohon. Jalur menuju puncaknya relatif singkat sehingga cocok bagi pendaki pemula.\n\nDari tepi kawah terlihat Gunung Lokon. Periksa informasi aktivitas gunung sebelum berangkat."],
            ['Contoh Artikel Draft', 'Danau', false, false, 'Untuk menguji halaman 404.', "Artikel ini masih draft sehingga tidak bisa dibuka pengunjung."],
        ];

        foreach ($posts as $i => [$title, $category, $featured, $published, $excerpt, $body]) {
            Post::firstOrCreate(['slug' => Str::slug($title)], [
                'category_id' => $categories[$category]->id,
                'user_id' => $admin->id,
                'title' => $title,
                'excerpt' => $excerpt,
                'body' => $body,
                'is_featured' => $featured,
                'is_published' => $published,
                'published_at' => $published ? now()->subHours($i + 1) : null,
            ]);
        }
    }
}
