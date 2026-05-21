<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\EventItem;
use App\Models\ForumCategory;
use App\Models\ForumPost;
use App\Models\GalleryItem;
use App\Models\MchongoEntry;
use App\Models\NewsItem;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\WeatherReport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['phone' => '0760184537'], [
            'name' => 'MCGT Admin',
            'email' => 'admin@mkonekt.mcgt.co.tz',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'location' => 'Dodoma, Tanzania',
            'language' => 'sw',
            'is_verified' => true,
            'phone_verified_at' => now(),
        ]);

        $farmer = User::updateOrCreate(['phone' => '0712345678'], [
            'name' => 'Hassan Mwamba',
            'email' => 'hassan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'farmer',
            'location' => 'Dodoma, Tanzania',
            'language' => 'sw',
            'is_verified' => true,
            'phone_verified_at' => now(),
        ]);

        $buyer = User::updateOrCreate(['phone' => '0723456789'], [
            'name' => 'Amina Farms Ltd',
            'email' => 'amina@example.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'location' => 'Iringa, Tanzania',
            'language' => 'sw',
            'is_verified' => true,
            'phone_verified_at' => now(),
        ]);

        $seller2 = User::updateOrCreate(['phone' => '0734567890'], [
            'name' => 'Kileo Livestock Farm',
            'password' => Hash::make('password123'),
            'role' => 'seller',
            'location' => 'Arusha, Tanzania',
            'language' => 'sw',
            'is_verified' => true,
            'phone_verified_at' => now(),
        ]);

        $categories = [
            ['slug' => 'crops', 'label' => 'Mazao', 'emoji' => '🌾', 'description' => 'Nafaka na mazao mengine ya shambani'],
            ['slug' => 'vegetables', 'label' => 'Mboga', 'emoji' => '🥬', 'description' => 'Mboga mboga safi'],
            ['slug' => 'fruits', 'label' => 'Matunda', 'emoji' => '🍎', 'description' => 'Matunda ya msimu na biashara'],
            ['slug' => 'livestock', 'label' => 'Mifugo', 'emoji' => '🐄', 'description' => 'Ngombe, mbuzi, kondoo na mifugo mingine'],
            ['slug' => 'fish', 'label' => 'Samaki', 'emoji' => '🐟', 'description' => 'Samaki wabichi na waliokaushwa'],
            ['slug' => 'dairy', 'label' => 'Maziwa', 'emoji' => '🥛', 'description' => 'Maziwa na bidhaa zake'],
            ['slug' => 'poultry', 'label' => 'Kuku', 'emoji' => '🐔', 'description' => 'Kuku na mayai'],
            ['slug' => 'inputs', 'label' => 'Pembejeo', 'emoji' => '🌿', 'description' => 'Mbegu, mbolea, dawa na pembejeo'],
            ['slug' => 'equipment', 'label' => 'Vifaa', 'emoji' => '🚜', 'description' => 'Zana na vifaa vya kilimo'],
        ];

        foreach ($categories as $i => $category) {
            ProductCategory::updateOrCreate(['slug' => $category['slug']], $category + ['sort_order' => $i + 1, 'is_active' => true]);
        }

        $productRows = [
            ['user' => $farmer, 'category' => 'crops', 'title' => 'Mahindi ya Njano (Bulk)', 'description' => 'Mahindi bora ya njano yaliyovunwa kwenye mazingira mazuri ya Dodoma. Ubora wa daraja la kwanza.', 'price' => 650, 'unit' => 'kg', 'location' => 'Dodoma, Tanzania', 'image_urls' => ['https://picsum.photos/seed/maize1/600/400'], 'stock_quantity' => 5000, 'rating' => 4.6, 'review_count' => 28],
            ['user' => $buyer, 'category' => 'vegetables', 'title' => 'Nyanya Mzuri (Grade A)', 'description' => 'Nyanya safi za hali ya juu kutoka Iringa. Zinapatikana kwa wingi.', 'price' => 1200, 'unit' => 'debe', 'location' => 'Iringa, Tanzania', 'image_urls' => ['https://picsum.photos/seed/tomato1/600/400'], 'stock_quantity' => 200, 'is_organic' => true, 'rating' => 4.8, 'review_count' => 41],
            ['user' => $seller2, 'category' => 'livestock', 'title' => "Ng'ombe wa Maziwa (Friesian)", 'description' => "Ng'ombe bora wa maziwa, afya njema, chanjo zote zimefanywa.", 'price' => 2500000, 'unit' => 'kichwa', 'location' => 'Arusha, Tanzania', 'image_urls' => ['https://picsum.photos/seed/cow1/600/400'], 'stock_quantity' => 12, 'rating' => 4.9, 'review_count' => 7],
            ['user' => $admin, 'category' => 'inputs', 'title' => 'Mbolea ya Urea (50kg)', 'description' => 'Mbolea bora ya urea kwa ajili ya kupandisha rutuba ya udongo.', 'price' => 85000, 'unit' => 'mfuko', 'location' => 'Dar es Salaam, Tanzania', 'image_urls' => ['https://picsum.photos/seed/fert1/600/400'], 'stock_quantity' => 500, 'rating' => 4.4, 'review_count' => 63],
            ['user' => $seller2, 'category' => 'fish', 'title' => 'Samaki Sato Kavu', 'description' => 'Samaki sato waliokauswa jua kutoka Ziwa Victoria.', 'price' => 12000, 'unit' => 'kg', 'location' => 'Mwanza, Tanzania', 'image_urls' => ['https://picsum.photos/seed/fish1/600/400'], 'stock_quantity' => 800, 'rating' => 4.7, 'review_count' => 19],
            ['user' => $farmer, 'category' => 'fruits', 'title' => 'Ndizi Mzigo (Cavendish)', 'description' => 'Ndizi bora kutoka Kilimanjaro, zinatoka shambani moja kwa moja.', 'price' => 35000, 'unit' => 'mzigo', 'location' => 'Kilimanjaro, Tanzania', 'image_urls' => ['https://picsum.photos/seed/banana1/600/400'], 'stock_quantity' => 80, 'is_organic' => true, 'rating' => 4.5, 'review_count' => 33],
        ];

        foreach ($productRows as $row) {
            $category = ProductCategory::where('slug', $row['category'])->first();
            Product::updateOrCreate(['title' => $row['title']], [
                'user_id' => $row['user']->id,
                'category_id' => $category->id,
                'description' => $row['description'],
                'price' => $row['price'],
                'unit' => $row['unit'],
                'location' => $row['location'],
                'image_urls' => $row['image_urls'],
                'stock_quantity' => $row['stock_quantity'],
                'is_organic' => $row['is_organic'] ?? false,
                'rating' => $row['rating'],
                'review_count' => $row['review_count'],
                'status' => 'active',
            ]);
        }

        $campaigns = [
            ['slug' => 'shamba-konekt', 'name' => 'Shamba Konekt', 'stage' => 'Hatua ya Uzalishaji', 'summary' => 'Elimu na uunganishaji wa huduma za kuandaa shamba, udongo, mbegu na pembejeo.', 'official_activity' => 'Kuandaa shamba, kujua afya ya udongo, kupanda kulingana na aina ya mazao na pembejeo husika, kupalilia.', 'cross_activity' => 'Kupuliza dawa za kuua wadudu.'],
            ['slug' => 'mavuno-konekt', 'name' => 'Mavuno Konekt', 'stage' => 'Hatua ya Uchakataji', 'summary' => 'Huduma na elimu kuhusu kuvuna, kuanika, kupanga ubora na kufungasha mazao.', 'official_activity' => 'Kuvuna mazao.', 'cross_activity' => 'Uanikaji, uchambuzi wa ubora hatua ya kwanza, kufungasha na kusafirisha mazao kwenda maghala.'],
            ['slug' => 'ghala-konekt', 'name' => 'Ghala Konekt', 'stage' => 'Hatua ya Uhifadhi', 'summary' => 'Uhifadhi bora wa mazao, vipimo, ubora na dawa maalumu za kuhifadhi.', 'official_activity' => 'Uchambuzi wa ubora hatua ya pili, kufungasha, kupima uzito, upulizaji dawa maalumu za kuhifadhia.', 'cross_activity' => 'Uchambuzi wa ubora kulingana na mahitaji ya soko na mlaji wa mwisho.'],
            ['slug' => 'usafirishaji-konekt', 'name' => 'Usafirishaji Konekt', 'stage' => 'Hatua ya Usafirishaji', 'summary' => 'Uunganishaji wa usafirishaji wa mazao kwa maji, anga, reli na barabara.', 'official_activity' => 'Usafirishaji mazao kutoka maghala hadi sokoni.', 'cross_activity' => 'Upimaji uzito, taarifa za gharama, hali ya hewa na miundombinu.'],
            ['slug' => 'masoko-konekt', 'name' => 'Masoko Konekt', 'stage' => 'Hatua ya Masoko', 'summary' => 'Kupata taarifa sahihi za mahitaji ya soko, bei, ubora, vipimo na umbali.', 'official_activity' => 'Utafutaji na ufikiaji masoko.', 'cross_activity' => 'Taarifa sahihi kuhusu mahitaji ya soko na mlaji wa mwisho.'],
            ['slug' => 'biashara-konekt', 'name' => 'Biashara Konekt', 'stage' => 'Hatua ya Biashara', 'summary' => 'Elimu ya kufanya biashara, malipo, makubaliano na utunzaji wa ripoti.', 'official_activity' => 'Wakati sahihi wa mkulima kufanya biashara ya mazao yake.', 'cross_activity' => 'Taarifa za bei, ubora, mifumo ya malipo, matumizi ya fedha na akiba.'],
            ['slug' => 'mkopo-konekt', 'name' => 'Mkopo Konekt', 'stage' => 'Huduma Mtambuka', 'summary' => 'Uwezeshaji na uunganishaji wa wakulima na taasisi za kifedha.', 'official_activity' => 'Uwezeshaji na uunganishaji.', 'cross_activity' => 'Elimu kuhusu mikopo, matumizi ya fedha, taarifa na semina.'],
            ['slug' => 'mchongo-pembejeo', 'name' => 'Mchongo Pembejeo', 'stage' => 'Kampeni ya Elimu', 'summary' => 'Kampeni ya elimu na hamasa kuhusu pembejeo, ufahamu wa kilimo na matumizi ya mfumo.', 'official_activity' => 'Maswali ya elimu, ushiriki wa kampeni na ufuatiliaji wa matokeo.', 'cross_activity' => 'Elimu ya pembejeo, matumizi ya mfumo na uhamasishaji wa wakulima.'],
        ];

        foreach ($campaigns as $i => $campaign) {
            Campaign::updateOrCreate(['slug' => $campaign['slug']], $campaign + [
                'body' => $campaign['summary'].' '.$campaign['official_activity'].' '.$campaign['cross_activity'],
                'image_url' => 'https://picsum.photos/seed/'.$campaign['slug'].'/800/500',
                'status' => 'active',
                'sort_order' => $i + 1,
            ]);
        }

        $forumCategories = [
            ['slug' => 'mafanikio-ya-wakulima', 'name' => 'Mafanikio ya Wakulima', 'emoji' => '🌟', 'description' => 'Shiriki hadithi za mafanikio yako'],
            ['slug' => 'masoko-na-bei', 'name' => 'Masoko na Bei', 'emoji' => '📊', 'description' => 'Habari za bei na masoko ya mazao'],
            ['slug' => 'teknolojia-ya-kilimo', 'name' => 'Teknolojia ya Kilimo', 'emoji' => '🔬', 'description' => 'Mbinu mpya na kisasa za kilimo'],
            ['slug' => 'changamoto-na-ufumbuzi', 'name' => 'Changamoto na Ufumbuzi', 'emoji' => '💡', 'description' => 'Shiriki matatizo na upate msaada'],
            ['slug' => 'hali-ya-hewa-na-kilimo', 'name' => 'Hali ya Hewa na Kilimo', 'emoji' => '🌦️', 'description' => 'Jinsi hali ya hewa inavyoathiri kilimo'],
            ['slug' => 'pembejeo-na-zana', 'name' => 'Pembejeo na Zana', 'emoji' => '🌿', 'description' => 'Mbolea, mbegu, na vifaa vya kilimo'],
        ];
        foreach ($forumCategories as $i => $cat) {
            ForumCategory::updateOrCreate(['slug' => $cat['slug']], $cat + ['sort_order' => $i + 1, 'is_active' => true]);
        }

        $masoko = ForumCategory::where('slug', 'masoko-na-bei')->first();
        $challenge = ForumCategory::where('slug', 'changamoto-na-ufumbuzi')->first();
        ForumPost::updateOrCreate(['title' => 'Bei za mazao siku ya leo - Masoko ya Dodoma'], [
            'forum_category_id' => $masoko->id,
            'user_id' => $farmer->id,
            'body' => 'Habari wakulima wenzangu. Bei za leo katika soko la Dodoma: Mahindi - TZS 680/kg, Maharage - TZS 2,200/kg. Tupendekeze masoko mengine yenye bei nzuri.',
            'likes_count' => 38,
            'replies_count' => 7,
            'status' => 'active',
        ]);
        ForumPost::updateOrCreate(['title' => 'Wadudu wanashambulia mazao yangu - Ninahitaji msaada'], [
            'forum_category_id' => $challenge->id,
            'user_id' => $buyer->id,
            'body' => 'Nimekuwa na changamoto ya wadudu kwa wiki mbili. Naomba ushauri wa kitaalamu na uzoefu kutoka kwa wakulima wengine.',
            'likes_count' => 22,
            'replies_count' => 19,
            'status' => 'active',
        ]);

        $news = [
            ['title' => 'Bei za Mahindi Zapanda Dodoma', 'summary' => 'Bei za mahindi zimepanda katika mikoa ya kati ya Tanzania kutokana na ongezeko la mahitaji.', 'category' => 'Masoko'],
            ['title' => 'Mvua Nzuri Inatarajiwa Ukanda wa Kaskazini', 'summary' => 'Taarifa za hali ya hewa zinaonyesha uwezekano wa mvua zitakazofaa kwa kilimo.', 'category' => 'Hali ya Hewa'],
            ['title' => 'MCGT Inazindua Kampeni Mpya ya Mafunzo', 'summary' => 'M-Konekt inazindua mafunzo kwa wakulima kuhusu teknolojia za kisasa na masoko.', 'category' => 'Elimu'],
        ];
        foreach ($news as $i => $item) {
            NewsItem::updateOrCreate(['slug' => Str::slug($item['title'])], [
                'title' => $item['title'],
                'summary' => $item['summary'],
                'body' => $item['summary'].' Endelea kufuatilia M-Konekt kwa taarifa zaidi.',
                'category' => $item['category'],
                'image_url' => 'https://picsum.photos/seed/news'.($i + 1).'/800/400',
                'published_at' => now()->subDays($i),
                'status' => 'published',
            ]);
        }

        EventItem::updateOrCreate(['title' => 'Warsha ya Utambulisho wa M-Konekt'], [
            'description' => 'Warsha ya siku moja kwa wakulima, wazalishaji, wadau wa kilimo na watoa huduma kujadili matumizi ya mfumo.',
            'location' => 'Dodoma, Tanzania',
            'start_at' => now()->addWeeks(2)->setTime(9, 0),
            'end_at' => now()->addWeeks(2)->setTime(16, 0),
            'image_url' => 'https://picsum.photos/seed/workshop/800/400',
            'status' => 'published',
        ]);

        foreach ([
            ['region' => 'Dodoma', 'condition' => 'Jua na mawingu kiasi', 'temperature_c' => 30, 'humidity' => 48, 'wind_speed_kph' => 14, 'rainfall_probability' => 20, 'advisory' => 'Endelea kumwagilia mazao asubuhi au jioni.'],
            ['region' => 'Iringa', 'condition' => 'Mawingu na uwezekano wa mvua', 'temperature_c' => 24, 'humidity' => 68, 'wind_speed_kph' => 10, 'rainfall_probability' => 55, 'advisory' => 'Panga shughuli za upandaji kulingana na unyevunyevu wa udongo.'],
            ['region' => 'Mwanza', 'condition' => 'Joto kiasi', 'temperature_c' => 29, 'humidity' => 60, 'wind_speed_kph' => 12, 'rainfall_probability' => 35, 'advisory' => 'Hifadhi mazao sehemu kavu.'],
        ] as $weather) {
            WeatherReport::updateOrCreate(['region' => $weather['region'], 'forecast_date' => now()->toDateString()], $weather + ['forecast_date' => now()->toDateString()]);
        }

        Testimonial::updateOrCreate(['name' => 'Amina Juma'], [
            'role' => 'Mkulima',
            'location' => 'Morogoro',
            'message' => 'M-Konekt imenisaidia kupata taarifa za masoko na kuuza mazao yangu kwa bei nzuri.',
            'avatar_url' => 'https://picsum.photos/seed/amina/200/200',
            'status' => 'published',
        ]);

        foreach (range(1, 6) as $i) {
            GalleryItem::updateOrCreate(['title' => 'M-Konekt Gallery '.$i], [
                'caption' => 'Picha ya shughuli na matukio ya M-Konekt.',
                'type' => 'image',
                'url' => 'https://picsum.photos/seed/mkonekt-gallery-'.$i.'/900/600',
                'thumbnail_url' => 'https://picsum.photos/seed/mkonekt-gallery-'.$i.'/400/250',
                'event_date' => now()->subDays($i)->toDateString(),
                'status' => 'published',
            ]);
        }

        $mchongo = Campaign::where('slug', 'mchongo-pembejeo')->first();
        MchongoEntry::updateOrCreate(['user_id' => $farmer->id, 'campaign_id' => $mchongo->id], [
            'answers' => ['sample' => 'Ushiriki wa mfano'],
            'score' => 85,
            'status' => 'reviewed',
            'is_winner' => true,
            'admin_note' => 'Mshiriki wa mfano kwa ajili ya testing.',
        ]);
    }
}
