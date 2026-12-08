<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MitetakiController extends Controller
{
    public function index()
    {
        $KEDAI = [
            'nama'            => 'Mitetaki',
            'tagline'         => 'ruang cerita',
            'slogan'          => 'Karena kita bukan cuman jual kopi!',
            'semboyan'        => 'Mitetaki — ruang pulang setelah hari yang panjang.',
            'sejak'           => '2022',
            'deskripsi'       => 'Mitetaki adalah kedai kopi kecil di Jalan Masjid Raya, Ende, Flores. Tempat berkumpulnya anak muda, kopi Bajawa manual brew, dan malam-malam slow living dengan api unggun.',
            'alamat'          => 'Jl. Masjid Raya, Ende, Nusa Tenggara Timur',
            'alamat_full'     => "Jl. Masjid Raya, Kota Ende\nKab. Ende, NTT",
            'jam_buka'        => 'Setiap hari · 15.00 – 23.00 WITA',
            'jam_operasional' => [
                ['Senin – Jumat', '15.00 – 23.00 WITA'],
                ['Sabtu – Minggu', '15.00 – 00.00 WITA'],
            ],
            'catatan_jam'     => 'Buka sore hingga malam agar pas untuk santai, diskusi, maupun nongkrong api unggun.',
            'maps_link'       => 'https://maps.google.com/?q=Jl.+Masjid+Raya+Ende',
            'maps_query'      => 'Jl. Masjid Raya, Ende',
            'whatsapp'        => '6281234567890',
            'whatsapp_text'   => 'Halo Mitetaki, saya ingin bertanya tentang menu & tempat duduk.',
            'instagram'       => 'https://instagram.com/mitetaki.ende',
            'ig_handle'       => '@mitetaki.ende',
            'ig_followers'    => '1.2RB',
            'ig_posts'        => '84',
        ];

        $wa_link = 'https://wa.me/' . $KEDAI['whatsapp'] . '?text=' . urlencode($KEDAI['whatsapp_text']);
        $maps_embed = 'https://www.google.com/maps?q=' . urlencode($KEDAI['maps_query']) . '&output=embed';

        $NAV_ITEMS = [
            '#beranda' => 'Home',
            '#cerita'  => 'Cerita',
            '#tim'     => 'Tim',
            '#menu'    => 'Menu',
            '#acara'   => 'Acara',
            '#galeri'  => 'Galeri',
            '#kontak'  => 'Kontak',
        ];

        // Ganti URL foto slide 1 di bawah jika punya file gambar lampu kedai sendiri di public/
        $HERO_SLIDES = [
            [
                'caption'    => 'Mitetaki',
                'subcaption' => 'Kedai Kopi & Ruang Cerita di Jantung Kota Ende',
                'img'        => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80',
                'alt'        => 'Suasana malam lampu gantung di Kedai Kopi Mitetaki Ende',
            ],
            [
                'caption'    => 'Kopi Bajawa',
                'subcaption' => 'Seduhan manual brew hangat untuk teman obrolan malam di Ende',
                'img'        => asset('mitetaki.jpg'),
                'alt'        => 'Kopi Bajawa manual brew Mitetaki Ende',
            ],
            [
                'caption'    => 'Api Unggun',
                'subcaption' => 'Malam-malam slow living dan cerita yang mengalir pelan',
                'img'        => asset('mitetaki.jpg'),
                'alt'        => 'Suasana malam slow living Mitetaki Ende',
            ],
            [
                'caption'    => 'Ruang Cerita',
                'subcaption' => 'Tempat berkumpulnya anak muda di Jalan Masjid Raya, Ende',
                'img'        => asset('mitetaki.jpg'),
                'alt'        => 'Ruang kumpul Mitetaki Ende',
            ],
        ];

        $NILAI = [
            [
                'icon'  => 'coffee',
                'title' => 'Kopi Lokal',
                'desc'  => 'Mengangkat cita rasa kopi Flores yang diseduh fresh setiap hari.',
            ],
            [
                'icon'  => 'heart',
                'title' => 'Ruang Hangat',
                'desc'  => 'Tempat duduk nyaman untuk ngobrol, kerja, dan saling menguatkan.',
            ],
            [
                'icon'  => 'clock',
                'title' => 'Slow Living',
                'desc'  => 'Menikmati waktu pelan-pelan tanpa terburu-buru di tengah kota.',
            ],
        ];

        $OWNERS_MITETAKI = [
            [
                'name'  => 'Nama Owner (Suami)',
                'role'  => 'Founder & Owner',
                'quote' => 'Mitetaki kami bangun agar anak muda Ende punya ruang duduk yang akrab.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Owner Suami Mitetaki',
            ],
            [
                'name'  => 'Nama Owner (Istri)',
                'role'  => 'Co-Founder & Owner',
                'quote' => 'Suasana hangat dan cerita jujur selalu kami rawat di setiap sudut kedai.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Owner Istri Mitetaki',
            ],
        ];

        $OWNER_MITETAKI = $OWNERS_MITETAKI[0];

        $KARYAWAN_MITETAKI = [
            [
                'name'  => 'Karyawan 1',
                'role'  => 'Barista & Manual Brew',
                'quote' => 'Menyapa tamu dengan seduhan kopi Bajawa yang pas.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Karyawan 1 Mitetaki',
            ],
            [
                'name'  => 'Karyawan 2',
                'role'  => 'Barista',
                'quote' => 'Menjaga rasa di tiap cangkir agar tetap konsisten.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Karyawan 2 Mitetaki',
            ],
            [
                'name'  => 'Karyawan 3',
                'role'  => 'Kitchen & Snack',
                'quote' => 'Menyiapkan camilan hangat untuk teman ngobrol malam.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Karyawan 3 Mitetaki',
            ],
            [
                'name'  => 'Karyawan 4',
                'role'  => 'Kasir & Pelayanan',
                'quote' => 'Sambutan ramah sejak langkah pertama masuk kedai.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Karyawan 4 Mitetaki',
            ],
            [
                'name'  => 'Karyawan 5',
                'role'  => 'Operasional & Acara',
                'quote' => 'Menata ruang duduk dan malam akustik agar nyaman.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Karyawan 5 Mitetaki',
            ],
            [
                'name'  => 'Karyawan 6',
                'role'  => 'Barista & Crew',
                'quote' => 'Ikut merawat tawa dan cerita yang lahir di meja kedai.',
                'img'   => 'https://z-cdn.chatglm.cn/image-search-mcp/images-ppt/a84dc0e69519.jpg',
                'alt'   => 'Foto Karyawan 6 Mitetaki',
            ],
        ];

        $formatMenuItem = function ($row, string $defaultImg, string $defaultCategory = 'Kopi'): array {
            $rawImg = $row->img ?? $row->image ?? $row->foto ?? $row->photo ?? '';
            $imgUrl = Str::startsWith($rawImg, ['http://', 'https://'])
                ? $rawImg
                : (! empty($rawImg) ? asset(ltrim($rawImg, '/')) : $defaultImg);

            $rawPrice = $row->price ?? $row->harga ?? 0;
            $numericPrice = is_numeric($rawPrice)
                ? (int) $rawPrice
                : (int) preg_replace('/[^0-9]/', '', (string) $rawPrice);

            $isAvailable = true;
            if (isset($row->is_available)) {
                $isAvailable = (bool) $row->is_available;
            } elseif (isset($row->available)) {
                $isAvailable = (bool) $row->available;
            } elseif (isset($row->status)) {
                $isAvailable = strtolower((string) $row->status) !== 'habis';
            }

            $categoryName = $row->category_name
                ?? ($row->category->name ?? $row->category->nama ?? null)
                ?? $defaultCategory;

            return [
                'id'        => $row->id ?? '',
                'img'       => $imgUrl,
                'name'      => $row->name ?? $row->nama ?? 'Menu Mitetaki',
                'category'  => $categoryName,
                'price'     => $numericPrice,
                'price_fmt' => 'Rp ' . number_format($numericPrice, 0, ',', '.'),
                'badge'     => $row->badge ?? '',
                'desc'      => $row->description ?? $row->deskripsi ?? $row->desc ?? '',
                'available' => $isAvailable,
            ];
        };

                        $BESTSELLER_MENU = [];
            $MENU_CATEGORIES = [];

            try {
                if (class_exists(Menu::class) && Schema::hasTable('menus')) {
                    $hasBestseller = Schema::hasColumn('menus', 'is_bestseller');
                    $hasBestSeller = Schema::hasColumn('menus', 'is_best_seller');

                    $menuQuery = Menu::query();
                    if ($hasBestseller) {
                        $menuQuery->where('is_bestseller', true);
                    } elseif ($hasBestSeller) {
                        $menuQuery->where('is_best_seller', true);
                    }

                    $BESTSELLER_MENU = $menuQuery->latest()->take(3)->get()->map(function ($row) use ($formatMenuItem) {
                        return $formatMenuItem($row, asset('mitetaki.jpg'), 'Best Seller');
                    })->all();
                }

                if (class_exists(Category::class) && Schema::hasTable('categories')) {
                    $catQuery = Category::query();
                    if (class_exists(Menu::class) && method_exists(Category::class, 'menus')) {
                        $catQuery->with('menus');
                    }

                    $MENU_CATEGORIES = $catQuery->get()->map(function ($cat) use ($formatMenuItem) {
                        $catName = $cat->name ?? $cat->nama ?? 'Kategori';
                        $catId   = $cat->slug ?? Str::slug($catName ?: 'kategori-' . ($cat->id ?? 'item'));
                        $catNote = $cat->description ?? $cat->deskripsi ?? $cat->note ?? 'Pilihan menu dari kategori ini.';

                        $rawMenus = method_exists($cat, 'menus') ? ($cat->menus ?? collect()) : collect();
                        $items = collect($rawMenus)->map(function ($row) use ($formatMenuItem, $catName) {
                            return $formatMenuItem($row, asset('mitetaki.jpg'), $catName);
                        })->all();

                        return [
                            'id'    => $catId,
                            'label' => $catName,
                            'note'  => $catNote,
                            'items' => $items,
                        ];
                    })->all();
                }
            } catch (\Throwable $e) {
                $BESTSELLER_MENU = [];
                $MENU_CATEGORIES = [];
            }



            $INSTAGRAM = [
            ['img' => asset('mitetaki.jpg'), 'caption' => 'Suasana hangat di Mitetaki Ende',     'likes' => 84,  'comments' => 7],
            ['img' => asset('mitetaki.jpg'), 'caption' => 'Seduhan sore favorit pengunjung',    'likes' => 112, 'comments' => 11],
            ['img' => asset('mitetaki.jpg'), 'caption' => 'Sudut duduk nyaman untuk bercerita', 'likes' => 95,  'comments' => 6],
        ];

        return view('home', compact(
            'KEDAI',
            'wa_link',
            'maps_embed',
            'NAV_ITEMS',
            'HERO_SLIDES',
            'NILAI',
            'OWNERS_MITETAKI',
            'OWNER_MITETAKI',
            'KARYAWAN_MITETAKI',
            'BESTSELLER_MENU',
            'MENU_CATEGORIES',
            'INSTAGRAM'
        ));
    }
}