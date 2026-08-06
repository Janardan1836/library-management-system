<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run()
    {
        $books = [
            // Fiction
            [
                'title'          => '1984',
                'author'         => 'George Orwell',
                'category'       => 'Fiction',
                'isbn'           => '978-0-452-28423-4',
                'publisher'      => 'Secker & Warburg',
                'published_year' => 1949,
                'quantity'       => 5,
                'description'    => 'A dystopian novel set in a totalitarian society under the surveillance of Big Brother, exploring themes of propaganda, repression, and the destruction of truth.',
            ],
            [
                'title'          => 'Animal Farm',
                'author'         => 'George Orwell',
                'category'       => 'Fiction',
                'isbn'           => '978-0-452-28424-1',
                'publisher'      => 'Secker & Warburg',
                'published_year' => 1945,
                'quantity'       => 4,
                'description'    => 'An allegorical novella in which farm animals revolt against their farmer, reflecting the events of the Russian Revolution and the rise of Stalinism.',
            ],
            [
                'title'          => 'Harry Potter and the Philosopher\'s Stone',
                'author'         => 'J.K. Rowling',
                'category'       => 'Science Fiction & Fantasy',
                'isbn'           => '978-0-7475-3269-9',
                'publisher'      => 'Bloomsbury',
                'published_year' => 1997,
                'quantity'       => 7,
                'description'    => 'A young boy discovers he is a wizard and begins his journey at Hogwarts School of Witchcraft and Wizardry, uncovering the truth about his past.',
            ],
            [
                'title'          => 'Harry Potter and the Chamber of Secrets',
                'author'         => 'J.K. Rowling',
                'category'       => 'Science Fiction & Fantasy',
                'isbn'           => '978-0-7475-3849-3',
                'publisher'      => 'Bloomsbury',
                'published_year' => 1998,
                'quantity'       => 6,
                'description'    => 'Harry returns to Hogwarts for his second year and must solve the mystery of the Chamber of Secrets before the school is closed forever.',
            ],
            // Non-Fiction / History
            [
                'title'          => 'Sapiens: A Brief History of Humankind',
                'author'         => 'Yuval Noah Harari',
                'category'       => 'History',
                'isbn'           => '978-0-06-231609-7',
                'publisher'      => 'Harper',
                'published_year' => 2011,
                'quantity'       => 6,
                'description'    => 'A sweeping narrative of human history from the Stone Age to the modern era, examining how Homo sapiens came to dominate the planet through shared myths and cooperation.',
            ],
            [
                'title'          => 'Homo Deus: A Brief History of Tomorrow',
                'author'         => 'Yuval Noah Harari',
                'category'       => 'Science & Technology',
                'isbn'           => '978-0-06-246431-6',
                'publisher'      => 'Harper',
                'published_year' => 2015,
                'quantity'       => 4,
                'description'    => 'A provocative look at the future of humanity as artificial intelligence and biotechnology begin to reshape the world, questioning what it means to be human.',
            ],
            [
                'title'          => '21 Lessons for the 21st Century',
                'author'         => 'Yuval Noah Harari',
                'category'       => 'Non-Fiction',
                'isbn'           => '978-0-525-51217-5',
                'publisher'      => 'Spiegel & Grau',
                'published_year' => 2018,
                'quantity'       => 3,
                'description'    => 'An examination of the most pressing questions of our time, from fake news and terrorism to the meaning of life in a technologically disrupted world.',
            ],
            // Mystery
            [
                'title'          => 'Murder on the Orient Express',
                'author'         => 'Agatha Christie',
                'category'       => 'Mystery & Thriller',
                'isbn'           => '978-0-06-207350-4',
                'publisher'      => 'Collins Crime Club',
                'published_year' => 1934,
                'quantity'       => 5,
                'description'    => 'Detective Hercule Poirot investigates a murder aboard the famous Orient Express, where every passenger is a suspect and nothing is quite as it seems.',
            ],
            [
                'title'          => 'And Then There Were None',
                'author'         => 'Agatha Christie',
                'category'       => 'Mystery & Thriller',
                'isbn'           => '978-0-06-207360-3',
                'publisher'      => 'Collins Crime Club',
                'published_year' => 1939,
                'quantity'       => 4,
                'description'    => 'Ten strangers are lured to an isolated island and begin to die one by one, in a masterpiece of suspense with an ending no one sees coming.',
            ],
            // Non-Fiction / Self-Help
            [
                'title'          => 'Outliers: The Story of Success',
                'author'         => 'Malcolm Gladwell',
                'category'       => 'Self-Help & Personal Development',
                'isbn'           => '978-0-316-01792-3',
                'publisher'      => 'Little, Brown and Company',
                'published_year' => 2008,
                'quantity'       => 5,
                'description'    => 'An exploration of the factors behind extraordinary success, arguing that talent alone is not enough and that culture, timing, and environment play decisive roles.',
            ],
            [
                'title'          => 'The Tipping Point',
                'author'         => 'Malcolm Gladwell',
                'category'       => 'Non-Fiction',
                'isbn'           => '978-0-316-34662-7',
                'publisher'      => 'Little, Brown and Company',
                'published_year' => 2000,
                'quantity'       => 4,
                'description'    => 'An investigation into the moment when an idea, trend, or social behaviour crosses a threshold and spreads like wildfire through a population.',
            ],
            // Science
            [
                'title'          => 'A Brief History of Time',
                'author'         => 'Stephen Hawking',
                'category'       => 'Science & Technology',
                'isbn'           => '978-0-553-38016-3',
                'publisher'      => 'Bantam Books',
                'published_year' => 1988,
                'quantity'       => 6,
                'description'    => 'A landmark work that attempts to explain complex cosmological concepts — from the Big Bang and black holes to the nature of time — to a general audience.',
            ],
            [
                'title'          => 'The Universe in a Nutshell',
                'author'         => 'Stephen Hawking',
                'category'       => 'Science & Technology',
                'isbn'           => '978-0-553-80202-3',
                'publisher'      => 'Bantam Books',
                'published_year' => 2001,
                'quantity'       => 3,
                'description'    => 'A visually rich sequel to A Brief History of Time, exploring quantum mechanics, supergravity, and the theory of everything with stunning illustrations.',
            ],
            // Fantasy
            [
                'title'          => 'The Hobbit',
                'author'         => 'J.R.R. Tolkien',
                'category'       => 'Science Fiction & Fantasy',
                'isbn'           => '978-0-261-10221-7',
                'publisher'      => 'George Allen & Unwin',
                'published_year' => 1937,
                'quantity'       => 7,
                'description'    => 'Bilbo Baggins, a comfort-loving hobbit, is swept into an unexpected adventure to help a group of dwarves reclaim their mountain home from a fearsome dragon.',
            ],
            [
                'title'          => 'The Lord of the Rings',
                'author'         => 'J.R.R. Tolkien',
                'category'       => 'Science Fiction & Fantasy',
                'isbn'           => '978-0-261-10235-4',
                'publisher'      => 'George Allen & Unwin',
                'published_year' => 1954,
                'quantity'       => 5,
                'description'    => 'An epic quest to destroy a powerful ring and defeat the Dark Lord Sauron, spanning three volumes of richly imagined world-building and heroic sacrifice.',
            ],
            // Biography
            [
                'title'          => 'Steve Jobs',
                'author'         => 'Walter Isaacson',
                'category'       => 'Biography & Memoir',
                'isbn'           => '978-1-4516-4853-9',
                'publisher'      => 'Simon & Schuster',
                'published_year' => 2011,
                'quantity'       => 5,
                'description'    => 'The authorised biography of Apple co-founder Steve Jobs, based on over forty interviews, revealing the complex personality behind one of history\'s greatest innovators.',
            ],
            [
                'title'          => 'Leonardo da Vinci',
                'author'         => 'Walter Isaacson',
                'category'       => 'Biography & Memoir',
                'isbn'           => '978-1-5011-3915-4',
                'publisher'      => 'Simon & Schuster',
                'published_year' => 2017,
                'quantity'       => 3,
                'description'    => 'A captivating biography of the Renaissance genius, drawing on his notebooks to reveal how his insatiable curiosity and creativity continue to inspire the modern world.',
            ],
            // Philosophy / Self-Help
            [
                'title'          => 'The 48 Laws of Power',
                'author'         => 'Robert Greene',
                'category'       => 'Philosophy',
                'isbn'           => '978-0-670-88146-8',
                'publisher'      => 'Viking Press',
                'published_year' => 1998,
                'quantity'       => 4,
                'description'    => 'A guide to acquiring and maintaining power, drawing on three thousand years of history and the lives of the most powerful rulers, statesmen, and warriors.',
            ],
            [
                'title'          => 'Mastery',
                'author'         => 'Robert Greene',
                'category'       => 'Self-Help & Personal Development',
                'isbn'           => '978-0-670-02496-4',
                'publisher'      => 'Viking Press',
                'published_year' => 2012,
                'quantity'       => 4,
                'description'    => 'An examination of the paths taken by historical and contemporary masters — from Darwin to Mozart — to reveal the principles that lead to true expertise.',
            ],
            // Sci-Fi
            [
                'title'          => 'Dune',
                'author'         => 'Frank Herbert',
                'category'       => 'Science Fiction & Fantasy',
                'isbn'           => '978-0-441-17271-9',
                'publisher'      => 'Chilton Books',
                'published_year' => 1965,
                'quantity'       => 6,
                'description'    => 'Set on the desert planet Arrakis, this epic saga follows Paul Atreides as he navigates politics, religion, and ecology in a battle to control the universe\'s most precious resource.',
            ],
            // Self-Help
            [
                'title'          => 'How to Win Friends and Influence People',
                'author'         => 'Dale Carnegie',
                'category'       => 'Self-Help & Personal Development',
                'isbn'           => '978-0-671-02703-5',
                'publisher'      => 'Simon & Schuster',
                'published_year' => 1936,
                'quantity'       => 8,
                'description'    => 'One of the best-selling self-help books of all time, offering practical advice on communication, leadership, and building lasting relationships.',
            ],
            // Fiction Classics
            [
                'title'          => 'Crime and Punishment',
                'author'         => 'Fyodor Dostoevsky',
                'category'       => 'Fiction',
                'isbn'           => '978-0-14-044913-6',
                'publisher'      => 'The Russian Messenger',
                'published_year' => 1866,
                'quantity'       => 4,
                'description'    => 'A psychological thriller following a tormented student who commits a murder and must wrestle with guilt, morality, and the question of whether extraordinary men are above the law.',
            ],
            [
                'title'          => 'The Brothers Karamazov',
                'author'         => 'Fyodor Dostoevsky',
                'category'       => 'Philosophy',
                'isbn'           => '978-0-14-044924-2',
                'publisher'      => 'The Russian Messenger',
                'published_year' => 1880,
                'quantity'       => 3,
                'description'    => 'Dostoevsky\'s final novel, a profound exploration of faith, doubt, morality, and family through the turbulent lives of the Karamazov brothers.',
            ],
            // Business
            [
                'title'          => 'Think and Grow Rich',
                'author'         => 'Dale Carnegie',
                'category'       => 'Business & Economics',
                'isbn'           => '978-1-58542-433-7',
                'publisher'      => 'The Ralston Society',
                'published_year' => 1937,
                'quantity'       => 5,
                'description'    => 'A classic personal development book based on interviews with successful Americans, presenting thirteen principles for achieving wealth and success through mindset and persistence.',
            ],
            [
                'title'          => 'Blink: The Power of Thinking Without Thinking',
                'author'         => 'Malcolm Gladwell',
                'category'       => 'Non-Fiction',
                'isbn'           => '978-0-316-17232-5',
                'publisher'      => 'Little, Brown and Company',
                'published_year' => 2005,
                'quantity'       => 4,
                'description'    => 'An exploration of snap judgements and intuition, examining how rapid, unconscious decisions can sometimes be more accurate than careful deliberation.',
            ],
        ];

        foreach ($books as $data) {
            $author   = Author::where('name', $data['author'])->first();
            $category = Category::where('name', $data['category'])->first();

            Book::firstOrCreate(
                ['title' => $data['title']],
                [
                    'author_id'      => $author?->id,
                    'category_id'    => $category?->id,
                    'isbn'           => $data['isbn'],
                    'publisher'      => $data['publisher'],
                    'published_year' => $data['published_year'],
                    'quantity'       => $data['quantity'],
                    'description'    => $data['description'],
                    'cover_image'    => null,
                ]
            );
        }
    }
}
