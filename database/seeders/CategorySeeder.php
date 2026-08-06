<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name'        => 'Fiction',
                'description' => 'Imaginative narratives not based on real events, spanning novels and short stories.',
            ],
            [
                'name'        => 'Non-Fiction',
                'description' => 'Factual works based on real events, people, and information.',
            ],
            [
                'name'        => 'Science & Technology',
                'description' => 'Books covering scientific principles, discoveries, and technological advancements.',
            ],
            [
                'name'        => 'History',
                'description' => 'Accounts of past events, civilisations, and influential figures.',
            ],
            [
                'name'        => 'Biography & Memoir',
                'description' => 'Life stories of notable individuals, written by themselves or others.',
            ],
            [
                'name'        => 'Philosophy',
                'description' => 'Explorations of fundamental questions about existence, knowledge, and ethics.',
            ],
            [
                'name'        => 'Self-Help & Personal Development',
                'description' => 'Guides to improving mindset, habits, productivity, and well-being.',
            ],
            [
                'name'        => 'Mystery & Thriller',
                'description' => 'Suspenseful stories involving crime, investigation, and unexpected twists.',
            ],
            [
                'name'        => 'Science Fiction & Fantasy',
                'description' => 'Speculative worlds featuring futuristic technology, magic, and alternate realities.',
            ],
            [
                'name'        => 'Business & Economics',
                'description' => 'Books on entrepreneurship, finance, management, and economic theory.',
            ],
        ];

        foreach ($categories as $data) {
            Category::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
