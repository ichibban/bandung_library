<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Library;
use App\Models\LibraryBook;
use App\Models\Event;
use App\Models\News;
use App\Models\Badge;
use App\Models\Voucher;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $libraries = [
            [
                'name' => 'Salman Reading Corner',
                'slug' => 'salman-reading-corner',
                'description' => 'A cozy reading space at Salman ITB with a great collection of books and peaceful atmosphere.',
                'address' => 'Masjid Salman ITB, Jl. Ganesha No.7, Bandung',
                'latitude' => -6.891389,
                'longitude' => 107.610278,
                'phone' => '022-2504253',
                'email' => 'info@salmanitb.com',
                'website' => 'https://salmanitb.com',
                'opening_hours' => [
                    'monday' => '08:00-20:00',
                    'tuesday' => '08:00-20:00',
                    'wednesday' => '08:00-20:00',
                    'thursday' => '08:00-20:00',
                    'friday' => '08:00-20:00',
                    'saturday' => '08:00-17:00',
                    'sunday' => 'Closed'
                ],
                'facilities' => ['WiFi', 'AC', 'Prayer Room', 'Cafe', 'Study Area'],
                'vibes' => 'academic',
                'is_active' => true
            ],
            [
                'name' => 'HOWL Library',
                'slug' => 'howl-library',
                'description' => 'Modern library with unique architecture and extensive digital collection.',
                'address' => 'Jl. Cihampelas No.160, Bandung',
                'latitude' => -6.900234,
                'longitude' => 107.609456,
                'phone' => '022-2033456',
                'email' => 'hello@howllibrary.com',
                'website' => 'https://howllibrary.com',
                'opening_hours' => [
                    'monday' => '10:00-22:00',
                    'tuesday' => '10:00-22:00',
                    'wednesday' => '10:00-22:00',
                    'thursday' => '10:00-22:00',
                    'friday' => '10:00-22:00',
                    'saturday' => '10:00-22:00',
                    'sunday' => '10:00-20:00'
                ],
                'facilities' => ['WiFi', 'AC', 'Cafe', 'Co-working Space', 'Events Space', 'Parking'],
                'vibes' => 'modern',
                'is_active' => true
            ],
            [
                'name' => 'Creative Space',
                'slug' => 'creative-space',
                'description' => 'A creative hub for artists, designers, and innovators with inspiring collections.',
                'address' => 'Jl. Braga No.99, Bandung',
                'latitude' => -6.917464,
                'longitude' => 107.609119,
                'phone' => '022-4231234',
                'email' => 'info@creativespace.id',
                'website' => 'https://creativespace.id',
                'opening_hours' => [
                    'monday' => '09:00-21:00',
                    'tuesday' => '09:00-21:00',
                    'wednesday' => '09:00-21:00',
                    'thursday' => '09:00-21:00',
                    'friday' => '09:00-21:00',
                    'saturday' => '10:00-22:00',
                    'sunday' => '10:00-20:00'
                ],
                'facilities' => ['WiFi', 'AC', 'Workshop Area', 'Gallery', 'Cafe', 'Lounge'],
                'vibes' => 'creative',
                'is_active' => true
            ]
        ];

        foreach ($libraries as $libraryData) {
            $library = Library::create($libraryData);
            $this->createBooksForLibrary($library);
            $this->createEventsForLibrary($library);
            $this->createNewsForLibrary($library);
        }

        $badges = [
            [
                'name' => 'First Step',
                'description' => 'Visited your first library',
                'required_visits' => 1,
                'icon' => '🌟'
            ],
            [
                'name' => 'Explorer',
                'description' => 'Visited 2 libraries',
                'required_visits' => 2,
                'icon' => '🗺️'
            ],
            [
                'name' => 'Library Champion',
                'description' => 'Visited all libraries in Bandung',
                'required_visits' => 3,
                'icon' => '🏆'
            ]
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }

        $vouchers = [
            [
                'code' => 'WELCOME10',
                'name' => 'Welcome Voucher',
                'description' => '10% discount at partner cafes',
                'required_visits' => 1,
                'valid_until' => now()->addMonths(6),
                'is_active' => true
            ],
            [
                'code' => 'BOOKWORM20',
                'name' => 'Bookworm Voucher',
                'description' => '20% discount on book purchases',
                'required_visits' => 2,
                'valid_until' => now()->addMonths(6),
                'is_active' => true
            ],
            [
                'code' => 'CHAMPION50',
                'name' => 'Champion Voucher',
                'description' => '50% discount at all partner locations',
                'required_visits' => 3,
                'valid_until' => now()->addYear(),
                'is_active' => true
            ]
        ];

        foreach ($vouchers as $voucher) {
            Voucher::create($voucher);
        }
    }

    protected function createBooksForLibrary($library)
    {
        $books = [
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'category' => 'Fiction', 'quantity' => 3],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'category' => 'Fiction', 'quantity' => 2],
            ['title' => 'Clean Code', 'author' => 'Robert Martin', 'category' => 'Technology', 'quantity' => 5],
            ['title' => 'Design Patterns', 'author' => 'Gang of Four', 'category' => 'Technology', 'quantity' => 2],
            ['title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'category' => 'History', 'quantity' => 4],
        ];

        foreach ($books as $book) {
            LibraryBook::create(array_merge($book, ['library_id' => $library->id]));
        }
    }

    protected function createEventsForLibrary($library)
    {
        $events = [
            [
                'title' => 'Book Discussion: Contemporary Literature',
                'description' => 'Join us for an engaging discussion about modern literature trends.',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(7)->addHours(2),
                'event_type' => 'discussion',
                'max_participants' => 20
            ],
            [
                'title' => 'Creative Writing Workshop',
                'description' => 'Learn the fundamentals of creative writing from experienced authors.',
                'start_date' => now()->addDays(14),
                'end_date' => now()->addDays(14)->addHours(3),
                'event_type' => 'workshop',
                'max_participants' => 15
            ]
        ];

        foreach ($events as $event) {
            Event::create(array_merge($event, ['library_id' => $library->id]));
        }
    }

    protected function createNewsForLibrary($library)
    {
        $news = [
            [
                'title' => 'New Collection Arrival',
                'content' => 'We are excited to announce the arrival of 100+ new books in various categories including fiction, technology, and self-development.',
                'published_at' => now()->subDays(3)
            ],
            [
                'title' => 'Extended Opening Hours',
                'content' => 'Starting next month, we will be extending our opening hours to better serve our community.',
                'published_at' => now()->subDays(7)
            ]
        ];

        foreach ($news as $newsItem) {
            News::create(array_merge($newsItem, ['library_id' => $library->id]));
        }
    }
}