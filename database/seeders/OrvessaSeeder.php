<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Collection;
use App\Models\ContentBlock;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\PromoCode;
use App\Models\Setting;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class OrvessaSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensurePlaceholderImages();

        User::query()->updateOrCreate(
            ['email' => 'admin@orvessa.com'],
            [
                'name' => 'ORVESSA Admin',
                'phone' => '+20 100 000 0000',
                'locale' => 'en',
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'customer@orvessa.com'],
            [
                'name' => 'Layla Hassan',
                'phone' => '+20 101 111 1111',
                'locale' => 'en',
                'password' => 'password',
                'is_admin' => false,
            ],
        );

        $categories = [
            ['slug' => 'dresses', 'name_en' => 'Dresses', 'name_ar' => 'فساتين', 'nav_key' => 'dresses', 'image' => 'products/cat-dresses.svg'],
            ['slug' => 'tailoring', 'name_en' => 'Tailoring', 'name_ar' => 'تفصيل', 'nav_key' => 'tailoring', 'image' => 'products/cat-tailoring.svg'],
            ['slug' => 'knitwear', 'name_en' => 'Knitwear', 'name_ar' => 'تريكو', 'nav_key' => 'knitwear', 'image' => 'products/cat-knitwear.svg'],
            ['slug' => 'outerwear', 'name_en' => 'Outerwear', 'name_ar' => 'معاطف', 'nav_key' => 'outerwear', 'image' => 'products/cat-outerwear.svg'],
            ['slug' => 'accessories', 'name_en' => 'Accessories', 'name_ar' => 'إكسسوارات', 'nav_key' => 'accessories', 'image' => 'products/cat-accessories.svg'],
            ['slug' => 'new-in', 'name_en' => 'New In', 'name_ar' => 'وصل حديثاً', 'nav_key' => 'new-in', 'image' => 'products/cat-new.svg'],
        ];

        $categoryModels = [];
        foreach ($categories as $i => $row) {
            $categoryModels[$row['slug']] = Category::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name_en' => $row['name_en'],
                    'name_ar' => $row['name_ar'],
                    'description_en' => 'Quiet luxury '.$row['name_en'].' for the modern wardrobe.',
                    'description_ar' => 'قطع فاخرة هادئة من '.$row['name_ar'].'.',
                    'nav_key' => $row['nav_key'],
                    'image_path' => $row['image'],
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ],
            );
        }

        $essentials = Collection::query()->updateOrCreate(
            ['slug' => 'essentials'],
            [
                'name_en' => 'The Essentials',
                'name_ar' => 'الأساسيات',
                'description_en' => 'Timeless pieces in Soft Ivory, Warm Taupe, and Deep Espresso.',
                'description_ar' => 'قطع خالدة بألوان العاج والرمادي الدافئ والإسبريسو.',
                'image_path' => 'products/collection-essentials.svg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
        );

        $evening = Collection::query()->updateOrCreate(
            ['slug' => 'evening'],
            [
                'name_en' => 'Evening Edit',
                'name_ar' => 'مختارات المساء',
                'description_en' => 'Refined silhouettes for dusk gatherings.',
                'description_ar' => 'قصات راقية لأمسيات خاصة.',
                'image_path' => 'products/collection-evening.svg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
        );

        $products = [
            ['sku' => 'ORV-DRS-001', 'slug' => 'ivory-column-dress', 'name_en' => 'Ivory Column Dress', 'name_ar' => 'فستان عمودي عاجي', 'cat' => 'dresses', 'price' => 4800, 'featured' => true, 'new' => true, 'img' => 'p1'],
            ['sku' => 'ORV-DRS-002', 'slug' => 'champagne-slip-dress', 'name_en' => 'Champagne Slip Dress', 'name_ar' => 'فستان سليب شمبانيا', 'cat' => 'dresses', 'price' => 4200, 'featured' => true, 'new' => true, 'img' => 'p2'],
            ['sku' => 'ORV-TLR-001', 'slug' => 'espresso-blazer', 'name_en' => 'Espresso Tailored Blazer', 'name_ar' => 'بليزر إسبريسو مفصل', 'cat' => 'tailoring', 'price' => 5600, 'featured' => true, 'new' => false, 'img' => 'p3'],
            ['sku' => 'ORV-TLR-002', 'slug' => 'taupe-wide-trouser', 'name_en' => 'Taupe Wide Trouser', 'name_ar' => 'بنطلون واسع رمادي دافئ', 'cat' => 'tailoring', 'price' => 3100, 'featured' => false, 'new' => true, 'img' => 'p4'],
            ['sku' => 'ORV-KNT-001', 'slug' => 'cashmere-crew', 'name_en' => 'Cashmere Crew Neck', 'name_ar' => 'كنزة كشمير دائرية', 'cat' => 'knitwear', 'price' => 2900, 'featured' => true, 'new' => false, 'img' => 'p5'],
            ['sku' => 'ORV-KNT-002', 'slug' => 'olive-rib-cardigan', 'name_en' => 'Olive Rib Cardigan', 'name_ar' => 'كارديجان زيتوني مضلع', 'cat' => 'knitwear', 'price' => 2700, 'featured' => false, 'new' => true, 'img' => 'p6'],
            ['sku' => 'ORV-OUT-001', 'slug' => 'camel-wool-coat', 'name_en' => 'Camel Wool Coat', 'name_ar' => 'معطف صوف جملي', 'cat' => 'outerwear', 'price' => 7800, 'featured' => true, 'new' => true, 'img' => 'p7'],
            ['sku' => 'ORV-OUT-002', 'slug' => 'ivory-trench', 'name_en' => 'Ivory Soft Trench', 'name_ar' => 'ترينش عاجي ناعم', 'cat' => 'outerwear', 'price' => 6500, 'featured' => false, 'new' => false, 'img' => 'p8'],
            ['sku' => 'ORV-ACC-001', 'slug' => 'leather-mini-bag', 'name_en' => 'Espresso Mini Bag', 'name_ar' => 'حقيبة إسبريسو صغيرة', 'cat' => 'accessories', 'price' => 2400, 'featured' => true, 'new' => true, 'img' => 'p9'],
            ['sku' => 'ORV-ACC-002', 'slug' => 'silk-scarf', 'name_en' => 'Champagne Silk Scarf', 'name_ar' => 'وشاح حرير شمبانيا', 'cat' => 'accessories', 'price' => 1200, 'featured' => false, 'new' => true, 'img' => 'p10'],
            ['sku' => 'ORV-DRS-003', 'slug' => 'muted-olive-midi', 'name_en' => 'Muted Olive Midi', 'name_ar' => 'فستان ميدي زيتوني خافت', 'cat' => 'dresses', 'price' => 4500, 'featured' => true, 'new' => false, 'img' => 'p11'],
            ['sku' => 'ORV-TLR-003', 'slug' => 'ivory-waistcoat', 'name_en' => 'Ivory Waistcoat', 'name_ar' => 'صدرية عاجية', 'cat' => 'tailoring', 'price' => 2600, 'featured' => false, 'new' => true, 'img' => 'p12'],
        ];

        $colors = [
            ['en' => 'Ivory', 'ar' => 'عاجي', 'hex' => '#E9E2D7'],
            ['en' => 'Espresso', 'ar' => 'إسبريسو', 'hex' => '#302A24'],
            ['en' => 'Taupe', 'ar' => 'رمادي دافئ', 'hex' => '#B9AA96'],
        ];
        $sizes = ['XS', 'S', 'M', 'L'];

        $productIds = [];
        foreach ($products as $i => $row) {
            $product = Product::query()->updateOrCreate(
                ['sku' => $row['sku']],
                [
                    'category_id' => $categoryModels[$row['cat']]->id,
                    'slug' => $row['slug'],
                    'name_en' => $row['name_en'],
                    'name_ar' => $row['name_ar'],
                    'description_en' => 'A quietly luxurious silhouette crafted for everyday elegance. Soft structure, refined finishing, and enduring proportions.',
                    'description_ar' => 'قصة فاخرة هادئة مصممة للأناقة اليومية. بنية ناعمة وتشطيب راقٍ ونسب خالدة.',
                    'care_en' => 'Dry clean only. Store on padded hanger.',
                    'care_ar' => 'تنظيف جاف فقط. يُحفظ على شماعة مبطنة.',
                    'price' => $row['price'],
                    'compare_at_price' => null,
                    'is_featured' => $row['featured'],
                    'is_new' => $row['new'],
                    'is_active' => true,
                    'meta_title_en' => $row['name_en'].' | ORVESSA',
                    'meta_title_ar' => $row['name_ar'].' | ORVESSA',
                    'meta_description_en' => 'Shop '.$row['name_en'].' in EGP with Cash on Delivery across Egypt.',
                    'meta_description_ar' => 'تسوقي '.$row['name_ar'].' بالجنيه المصري مع الدفع عند الاستلام في مصر.',
                    'sort_order' => $i + 1,
                ],
            );

            ProductImage::query()->where('product_id', $product->id)->delete();
            ProductImage::query()->create([
                'product_id' => $product->id,
                'path' => 'products/'.$row['img'].'.svg',
                'alt_en' => $row['name_en'],
                'alt_ar' => $row['name_ar'],
                'sort_order' => 0,
                'is_primary' => true,
            ]);
            ProductImage::query()->create([
                'product_id' => $product->id,
                'path' => 'products/'.$row['img'].'-b.svg',
                'alt_en' => $row['name_en'].' detail',
                'alt_ar' => $row['name_ar'].' تفصيلة',
                'sort_order' => 1,
                'is_primary' => false,
            ]);

            ProductVariant::query()->where('product_id', $product->id)->delete();
            $v = 1;
            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    ProductVariant::query()->create([
                        'product_id' => $product->id,
                        'sku' => $row['sku'].'-'.$color['en'].'-'.$size,
                        'color_en' => $color['en'],
                        'color_ar' => $color['ar'],
                        'color_hex' => $color['hex'],
                        'size' => $size,
                        'stock' => 8,
                        'is_active' => true,
                    ]);
                    $v++;
                }
            }

            $productIds[] = $product->id;
        }

        $essentials->products()->sync(array_slice($productIds, 0, 6));
        $evening->products()->sync(array_slice($productIds, 0, 4));

        $zones = [
            ['code' => 'CAI', 'name_en' => 'Cairo', 'name_ar' => 'القاهرة', 'fee' => 60],
            ['code' => 'GIZ', 'name_en' => 'Giza', 'name_ar' => 'الجيزة', 'fee' => 60],
            ['code' => 'ALX', 'name_en' => 'Alexandria', 'name_ar' => 'الإسكندرية', 'fee' => 80],
            ['code' => 'DELTA', 'name_en' => 'Delta', 'name_ar' => 'الدلتا', 'fee' => 90],
            ['code' => 'UPPER', 'name_en' => 'Upper Egypt', 'name_ar' => 'صعيد مصر', 'fee' => 110],
            ['code' => 'CANAL', 'name_en' => 'Suez Canal Cities', 'name_ar' => 'مدن القناة', 'fee' => 95],
            ['code' => 'REDSEA', 'name_en' => 'Red Sea', 'name_ar' => 'البحر الأحمر', 'fee' => 130],
        ];

        foreach ($zones as $i => $zone) {
            ShippingZone::query()->updateOrCreate(
                ['code' => $zone['code']],
                [
                    'name_en' => $zone['name_en'],
                    'name_ar' => $zone['name_ar'],
                    'fee' => $zone['fee'],
                    'estimated_days_min' => 2,
                    'estimated_days_max' => 5,
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ],
            );
        }

        PromoCode::query()->updateOrCreate(
            ['code' => 'ORVESSA10'],
            [
                'type' => 'percent',
                'value' => 10,
                'min_order' => 1500,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => true,
            ],
        );

        $contentDir = storage_path('app/public/content');
        File::ensureDirectoryExists($contentDir);
        $heroSource = public_path('brand/orvessa-brand-board.jpg');
        if (File::exists($heroSource)) {
            File::copy($heroSource, $contentDir.'/home-hero.jpg');
        }

        ContentBlock::query()->updateOrCreate(
            ['key' => 'home_hero'],
            [
                'type' => 'hero',
                'title_en' => 'ORVESSA',
                'title_ar' => 'ORVESSA',
                'body_en' => 'Quiet luxury for the contemporary wardrobe. Crafted for Egypt.',
                'body_ar' => 'فخامة هادئة لخزانة معاصرة. صُممت لمصر.',
                'cta_label_en' => 'Shop Now',
                'cta_label_ar' => 'تسوقي الآن',
                'cta_url' => '/new-in',
                'image_path' => File::exists($contentDir.'/home-hero.jpg') ? 'content/home-hero.jpg' : null,
                'is_active' => true,
                'sort_order' => 1,
            ],
        );

        $pages = [
            [
                'slug' => 'about',
                'title_en' => 'About ORVESSA',
                'title_ar' => 'عن ORVESSA',
                'body_en' => "ORVESSA is a quiet luxury womenswear house designed for Egypt.\n\nWe craft contemporary silhouettes in Soft Ivory, Deep Espresso, Warm Taupe, Muted Olive, and Antique Champagne — pieces meant to feel timeless, exclusive, and effortless.",
                'body_ar' => "ORVESSA دار أزياء نسائية فاخرة هادئة صُممت لمصر.\n\nنصمم قصات معاصرة بألوان العاج والإسبريسو والرمادي الدافئ والزيتوني الخافت والشمبانيا العتيقة — قطع خالدة وحصرية وسهلة الارتداء.",
            ],
            [
                'slug' => 'contact',
                'title_en' => 'Contact',
                'title_ar' => 'تواصلي معنا',
                'body_en' => "Email: hello@orvessa.com\nPhone: +20 100 000 0000\n\nClient care hours: Sunday–Thursday, 10:00–18:00 Cairo time.",
                'body_ar' => "البريد: hello@orvessa.com\nالهاتف: +20 100 000 0000\n\nساعات خدمة العملاء: الأحد–الخميس، 10:00–18:00 بتوقيت القاهرة.",
            ],
            [
                'slug' => 'shipping-returns',
                'title_en' => 'Shipping & Returns',
                'title_ar' => 'الشحن والإرجاع',
                'body_en' => "We ship within Egypt only. Delivery fees vary by governorate and are calculated at checkout.\n\nCash on Delivery is available nationwide in Egypt.\n\nReturns are accepted within 14 days for unworn items with tags attached. Contact client care to start a return.",
                'body_ar' => "الشحن داخل مصر فقط. تختلف رسوم التوصيل حسب المحافظة وتُحسب عند إتمام الطلب.\n\nالدفع عند الاستلام متاح في جميع أنحاء مصر.\n\nيمكن الإرجاع خلال 14 يوماً للمنتجات غير المستخدمة مع البطاقات. تواصلي مع خدمة العملاء لبدء الإرجاع.",
            ],
            [
                'slug' => 'privacy',
                'title_en' => 'Privacy',
                'title_ar' => 'الخصوصية',
                'body_en' => "ORVESSA collects only the information needed to fulfill your orders and improve your experience.\n\nWe never sell personal data. Contact hello@orvessa.com for privacy requests.",
                'body_ar' => "تجمع ORVESSA فقط المعلومات اللازمة لتنفيذ طلباتك وتحسين تجربتك.\n\nلا نبيع البيانات الشخصية. راسلينا على hello@orvessa.com لطلبات الخصوصية.",
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    ...$page,
                    'is_published' => true,
                ],
            );
        }

        Setting::setValue('store_name', 'ORVESSA');
        Setting::setValue('currency', 'EGP');
        Setting::setValue('default_locale', 'en');
        Setting::setValue('cod_enabled', true);
        Setting::setValue('shipping_scope', 'egypt_local');
        Setting::setValue('support_email', 'hello@orvessa.com');
        Setting::setValue('support_phone', '+20 100 000 0000');
    }

    private function ensurePlaceholderImages(): void
    {
        $dir = storage_path('app/public/products');
        File::ensureDirectoryExists($dir);

        $palette = [
            ['#E9E2D7', '#B9AA96'],
            ['#B6A18A', '#77776B'],
            ['#302A24', '#B9AA96'],
            ['#F5F2ED', '#B6A18A'],
            ['#77776B', '#E9E2D7'],
            ['#B9AA96', '#302A24'],
            ['#B6A18A', '#302A24'],
            ['#E9E2D7', '#77776B'],
            ['#302A24', '#E9E2D7'],
            ['#B6A18A', '#E9E2D7'],
            ['#77776B', '#B9AA96'],
            ['#F2EDE4', '#302A24'],
        ];

        foreach ($palette as $i => [$a, $b]) {
            $n = $i + 1;
            $this->writeSvg($dir."/p{$n}.svg", $a, $b, "ORVESSA {$n}");
            $this->writeSvg($dir."/p{$n}-b.svg", $b, $a, "ORVESSA {$n}B");
        }

        foreach ([
            'cat-dresses' => ['#B6A18A', '#E9E2D7'],
            'cat-tailoring' => ['#302A24', '#B9AA96'],
            'cat-knitwear' => ['#77776B', '#F5F2ED'],
            'cat-outerwear' => ['#B9AA96', '#302A24'],
            'cat-accessories' => ['#E9E2D7', '#77776B'],
            'cat-new' => ['#F2EDE4', '#B6A18A'],
            'collection-essentials' => ['#302A24', '#B9AA96'],
            'collection-evening' => ['#B6A18A', '#302A24'],
        ] as $name => [$a, $b]) {
            $this->writeSvg($dir."/{$name}.svg", $a, $b, Str::headline($name));
        }
    }

    private function writeSvg(string $path, string $from, string $to, string $label): void
    {
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="900" height="1200" viewBox="0 0 900 1200">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="{$from}"/>
      <stop offset="100%" stop-color="{$to}"/>
    </linearGradient>
  </defs>
  <rect width="900" height="1200" fill="url(#g)"/>
  <text x="450" y="600" text-anchor="middle" fill="#302A24" fill-opacity="0.35" font-family="Georgia, serif" font-size="42" letter-spacing="12">ORVESSA</text>
</svg>
SVG;
        File::put($path, $svg);
    }
}
