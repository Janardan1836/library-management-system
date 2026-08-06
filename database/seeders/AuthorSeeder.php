<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run()
    {
        $authors = [
            [
                'name'        => 'George Orwell',
                'description' => 'English novelist and essayist known for political allegories and dystopian fiction. His works explore themes of totalitarianism, social injustice, and oppressive political systems.',
            ],
            [
                'name'        => 'J.K. Rowling',
                'description' => 'British author best known for the Harry Potter fantasy series. She writes richly detailed worlds full of magic, friendship, and moral dilemmas for readers of all ages.',
            ],
            [
                'name'        => 'Yuval Noah Harari',
                'description' => 'Israeli historian and author who writes sweeping narratives about human history, the future of civilisation, and the impact of technology on society.',
            ],
            [
                'name'        => 'Agatha Christie',
                'description' => 'The Queen of Mystery, best-selling fiction writer of all time. Famous for her detective novels featuring Hercule Poirot and Miss Marple.',
            ],
            [
                'name'        => 'Malcolm Gladwell',
                'description' => 'Canadian journalist and author who writes about the unexpected implications of research in social science. He specialises in making complex ideas accessible and thought-provoking.',
            ],
            [
                'name'        => 'Stephen Hawking',
                'description' => 'Theoretical physicist and cosmologist who wrote accessible works on the nature of the universe, black holes, and the origins of time for a general audience.',
            ],
            [
                'name'        => 'J.R.R. Tolkien',
                'description' => 'English author, poet, and philologist, creator of the high-fantasy world of Middle-earth. His works are foundational texts of modern fantasy literature.',
            ],
            [
                'name'        => 'Walter Isaacson',
                'description' => 'American author and journalist known for authoritative biographies of iconic figures including Steve Jobs, Albert Einstein, and Leonardo da Vinci.',
            ],
            [
                'name'        => 'Robert Greene',
                'description' => 'American author known for books on strategy, power, and human behaviour. He draws on historical examples to reveal timeless patterns of success and failure.',
            ],
            [
                'name'        => 'Frank Herbert',
                'description' => 'American science fiction author best known for the Dune series, an epic saga exploring ecology, religion, politics, and human potential set in a distant future.',
            ],
            [
                'name'        => 'Dale Carnegie',
                'description' => 'American writer and lecturer who developed courses in self-improvement and interpersonal skills. His books have helped millions improve their communication and leadership abilities.',
            ],
            [
                'name'        => 'Fyodor Dostoevsky',
                'description' => 'Russian novelist and philosopher whose works explore the depths of the human psyche, morality, and the struggle between faith and doubt in 19th-century Russia.',
            ],
        ];

        foreach ($authors as $data) {
            Author::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
