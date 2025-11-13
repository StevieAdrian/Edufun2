<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Article::insert([
            [
                'title' => 'Pattern Software Design',
                'short_description' => 'Halo halo bandung ibu kota periangan',
                'description' => 'Halo halo bandung ibu kota periangan Halo halo bandung ibu kota periangan Halo halo bandung ibu kota periangan Halo halo bandung ibu kota periangan Halo halo bandung ibu kota periangan',
                'view_count' => 12,
                'publish_date' => '14 May 2022',
                'photo' => 'psd-photo.png',
                'category_id' => '2',
                'writer_id' => '1',
            ],
            [
                'title' => 'UI/UX',
                'short_description' => 'Fruit tea enaknya bikin coli ',
                'description' => 'Fruit tea enaknya bikin coli Fruit tea enaknya bikin coli Fruit tea enaknya bikin coli Fruit tea enaknya bikin coli Fruit tea enaknya bikin coli ',
                'view_count' => 9,
                'publish_date' => '14 May 2024',
                'photo' => 'uiux-photo.png',
                'category_id' => '1',
                'writer_id' => '3',
            ],
            [
                'title' => 'Code Reenginering',
                'short_description' => 'Le ding ding bong obng ',
                'description' => 'Le ding ding bong obng Le ding ding bong obng Le ding ding bong obng Le ding ding bong obng ',
                'view_count' => 24,
                'publish_date' => '14 May 2022',
                'photo' => 'cr-photo.png',
                'category_id' => '1',
                'writer_id' => '2',
            ],
            [
                'title' => 'Agile Software',
                'short_description' => 'Linkin park parkir mobil di binus alam sutra ',
                'description' => 'Linkin park parkir mobil di binus alam sutra Linkin park parkir mobil di binus alam sutra Linkin park parkir mobil di binus alam sutra Linkin park parkir mobil di binus alam sutra Linkin park parkir mobil di binus alam sutra ',
                'view_count' => 5,
                'publish_date' => '1 Jan 2022',
                'photo' => 'agile-photo.png',
                'category_id' => '1',
                'writer_id' => '1',
            ],
            [
                'title' => 'HCI',
                'short_description' => 'Hachummmm testest kopi minyak kayu puthi ',
                'description' => 'Hachummmm testest kopi minyak kayu puthi Hachummmm testest kopi minyak kayu puthi Hachummmm testest kopi minyak kayu puthi Hachummmm testest kopi minyak kayu puthi ',
                'view_count' => 17,
                'publish_date' => '14 May 2022',
                'photo' => 'psd-photo.png',
                'category_id' => '2',
                'writer_id' => '3',
            ],
        ]);
    }
}
