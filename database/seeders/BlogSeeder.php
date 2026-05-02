<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    public function run()
    {
        // 🔥 Foreign key kontrolünü kapat
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // ---- Sırayla silme ----
        DB::table('blog_comments')->delete();
        DB::table('blog_tag_pivot')->delete();
        DB::table('blog_tags')->delete();
        DB::table('blogs')->delete();
        DB::table('blog_categories')->delete();

        // 🔥 Tekrar foreign key aktif et
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        // ------------ Categories ------------
        $categories = [
            ['name' => 'Interior', 'slug' => 'interior'],
            ['name' => 'Art & Design', 'slug' => 'art-design'],
            ['name' => 'Furniture', 'slug' => 'furniture'],
        ];
        DB::table('blog_categories')->insert($categories);

        // ------------ Tags ------------
        $tags = [
            ['name' => 'Chair', 'slug' => 'chair'],
            ['name' => 'Table', 'slug' => 'table'],
            ['name' => 'Lamp', 'slug' => 'lamp'],
            ['name' => 'Mirror', 'slug' => 'mirror'],
            ['name' => 'Vases', 'slug' => 'vases'],
        ];
        DB::table('blog_tags')->insert($tags);

        // ------------ Blogs ------------
        $blogs = [];

        for ($i = 1; $i <= 3; $i++) {

            $title = "Sample Blog Post Title $i";

            $blogs[] = [
                'category_id'   => rand(1, 3),
                'title'         => $title,
                'slug'          => Str::slug($title),
                'author_name'   => "Author $i",
                'author_image'  => 'assets/img/testimonial/tmnl-0' . rand(1,3) . '.jpg',
                'featured_image' => 'assets/img/thumb/blog-details.jpg',
                'content'       => "<p>This is a sample blog content for post $i. Fully dynamic.</p>",
                'published_at'  => now()->subDays(rand(1, 10)),
                'is_active'     => 1,
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        DB::table('blogs')->insert($blogs);

        // ------------ Blog ↔ Tags Pivot ------------
        for ($i = 1; $i <= 3; $i++) {
            DB::table('blog_tag_pivot')->insert([
                [
                    'blog_id' => $i,
                    'tag_id'  => rand(1, 5)
                ],
                [
                    'blog_id' => $i,
                    'tag_id'  => rand(1, 5)
                ]
            ]);
        }

        // ------------ Comments ------------
        for ($i = 1; $i <= 3; $i++) {
            DB::table('blog_comments')->insert([
                'blog_id'    => $i,
                'name'       => fake()->name(),
                'email'      => fake()->safeEmail(),
                'comment'    => fake()->sentence(12),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
