<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();

            // Stable identifier across locales, used in code/routes (e.g. "about")
            $table->string('key')->unique();

            // Optional: choose a blade template (e.g. "about")
            $table->string('template')->default('default');

            // Translatable fields (JSON: {"tr":"...","en":"..."})
            $table->json('hero_title')->nullable();
            $table->json('hero_breadcrumb')->nullable();

            $table->json('story_title')->nullable();
            $table->json('story_body')->nullable(); // can contain HTML

            $table->json('why_title')->nullable();
            $table->json('why_text')->nullable();

            $table->json('trusted_title')->nullable();
            $table->json('trusted_text')->nullable();

            // Media/config for template
            $table->string('hero_image')->nullable();
            $table->json('slider_images')->nullable(); // array of image paths/urls
            $table->string('video_bg_image')->nullable();
            $table->string('video_url')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed a default "about" page so frontend doesn't break.
        // Admin can edit TR content and generate translations afterwards.
        DB::table('pages')->insert([
            'key' => 'about',
            'template' => 'about',
            'hero_title' => json_encode(['en' => 'About Us', 'tr' => 'Hakkımızda'], JSON_UNESCAPED_UNICODE),
            'hero_breadcrumb' => json_encode(['en' => 'About', 'tr' => 'Hakkımızda'], JSON_UNESCAPED_UNICODE),
            'story_title' => json_encode(['en' => 'Our Story Journey', 'tr' => 'Hikayemiz'], JSON_UNESCAPED_UNICODE),
            'story_body' => json_encode([
                'en' => '<p>At FurnXar, our story is one of passion, craftsmanship, and a relentless pursuit of excellence.</p><p>Over the years, our dedication to innovation and customer satisfaction has fueled our growth and earned us a reputation for excellence.</p>',
                'tr' => '<p>Markamızın hikayesi; tutku, ustalık ve mükemmellik arayışıyla başladı.</p><p>Yıllar içinde yenilik ve müşteri memnuniyeti odağıyla büyümeye devam ettik.</p>',
            ], JSON_UNESCAPED_UNICODE),
            'why_title' => json_encode(['en' => 'Why You Choose Us', 'tr' => 'Neden Bizi Seçmelisiniz'], JSON_UNESCAPED_UNICODE),
            'why_text' => json_encode([
                'en' => 'Choose us for exceptional quality. We prioritize your satisfaction by offering premium products and a seamless shopping experience.',
                'tr' => 'Üstün kalite ve sorunsuz alışveriş deneyimi için bizi tercih edin.',
            ], JSON_UNESCAPED_UNICODE),
            'trusted_title' => json_encode(['en' => 'Trusted Partner', 'tr' => 'Güvenilir İş Ortağı'], JSON_UNESCAPED_UNICODE),
            'trusted_text' => json_encode([
                'en' => 'Count on our trusted partnerships to deliver excellence.',
                'tr' => 'Güvenilir iş ortaklarımızla en iyisini sunarız.',
            ], JSON_UNESCAPED_UNICODE),
            'hero_image' => 'assets/img/shortcode/breadcumb.jpg',
            'slider_images' => json_encode([
                'assets/img/about/about-banner-01.jpg',
                'assets/img/about/about-banner-02.jpg',
                'assets/img/about/about-banner-03.jpg',
            ], JSON_UNESCAPED_UNICODE),
            'video_bg_image' => 'assets/img/about/video-bg.jpg',
            'video_url' => 'https://vimeo.com/360496931',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};

