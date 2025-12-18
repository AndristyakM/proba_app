<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Felhasználók létrehozása
        $user1 = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $user2 = User::factory()->create([
            'name' => 'János Kovács',
            'email' => 'janos@example.com',
        ]);

        $user3 = User::factory()->create([
            'name' => 'Nagy Mari',
            'email' => 'mari@example.com',
        ]);

        $user4 = User::factory()->create([
            'name' => 'Szabó Péter',
            'email' => 'peter@example.com',
        ]);

        $user5 = User::factory()->create([
            'name' => 'Tóth Anna',
            'email' => 'anna@example.com',
        ]);

        // Események létrehozása
        $event1 = Event::create([
            'user_id' => $user1->id,
            'name' => 'Laravel 11 Workshop',
            'description' => 'Tanulj meg Laravel-t a legújabb verzióval! Gyakorlati oktatás kezdőktől haladó szintig. Tanuljunk együtt modern web fejlesztést PHP-ben.',
            'event_date' => now()->addDays(7)->setHour(18)->setMinute(0),
            'limit' => 30,
            'image' => null,
        ]);

        $event2 = Event::create([
            'user_id' => $user2->id,
            'name' => 'Vue 3 Masterclass',
            'description' => 'Fedezd fel a Vue 3 legújabb feature-jeit és komponens architektúrát. Composition API, Pinia state management és TypeScript integráció.',
            'event_date' => now()->addDays(14)->setHour(19)->setMinute(30),
            'limit' => 25,
            'image' => null,
        ]);

        $event3 = Event::create([
            'user_id' => $user1->id,
            'name' => 'Database Optimization',
            'description' => 'Megtanuljuk, hogyan optimalizálhatjuk az adatbázis lekérdezéseket és indexeket. N+1 probléma, query optimization, indexelési stratégiák.',
            'event_date' => now()->addDays(21)->setHour(20)->setMinute(0),
            'limit' => 15,
            'image' => null,
        ]);

        $event4 = Event::create([
            'user_id' => $user3->id,
            'name' => 'Full Stack Development',
            'description' => 'Komplett full stack alkalmazás fejlesztése Laravel és Vue.js használatával. REST API, autentikáció, deployment és best practices.',
            'event_date' => now()->addDays(30)->setHour(18)->setMinute(0),
            'limit' => 20,
            'image' => null,
        ]);

        $event5 = Event::create([
            'user_id' => $user4->id,
            'name' => 'Docker és Kubernetes Workshop',
            'description' => 'Containerizáld az alkalmazásaidat Dockerrel és menedzseld őket Kubernetesszel. Gyakorlati példák és best practices.',
            'event_date' => now()->addDays(10)->setHour(17)->setMinute(0),
            'limit' => 18,
            'image' => null,
        ]);

        $event6 = Event::create([
            'user_id' => $user5->id,
            'name' => 'API Development with Laravel',
            'description' => 'RESTful API készítése Laravel Sanctum-mal. API resources, rate limiting, versioning és dokumentáció OpenAPI-val.',
            'event_date' => now()->addDays(18)->setHour(19)->setMinute(0),
            'limit' => 22,
            'image' => null,
        ]);

        $event7 = Event::create([
            'user_id' => $user2->id,
            'name' => 'Git és GitHub Best Practices',
            'description' => 'Verziókezelés profi szinten. Branching stratégiák, merge conflicts megoldása, GitHub Actions CI/CD pipeline.',
            'event_date' => now()->addDays(25)->setHour(18)->setMinute(30),
            'limit' => 35,
            'image' => null,
        ]);

        $event8 = Event::create([
            'user_id' => $user1->id,
            'name' => 'Testing in Laravel',
            'description' => 'Unit tesztek, feature tesztek és browser tesztek Laravel Duskkal. TDD megközelítés és mocking.',
            'event_date' => now()->addDays(12)->setHour(20)->setMinute(0),
            'limit' => 16,
            'image' => null,
        ]);

        $event9 = Event::create([
            'user_id' => $user3->id,
            'name' => 'Tailwind CSS Deep Dive',
            'description' => 'Tailwind CSS utility-first megközelítés, custom komponensek, responsive design és dark mode implementáció.',
            'event_date' => now()->addDays(5)->setHour(18)->setMinute(0),
            'limit' => 28,
            'image' => null,
        ]);

        $event10 = Event::create([
            'user_id' => $user4->id,
            'name' => 'Web Security Fundamentals',
            'description' => 'CSRF, XSS, SQL injection védelem. Authentication, authorization és adatvédelem best practices.',
            'event_date' => now()->addDays(16)->setHour(19)->setMinute(30),
            'limit' => 20,
            'image' => null,
        ]);

        $event11 = Event::create([
            'user_id' => $user5->id,
            'name' => 'Performance Optimization',
            'description' => 'Laravel alkalmazások teljesítmény optimalizálása. Caching stratégiák, eager loading, query optimization és CDN használat.',
            'event_date' => now()->addDays(22)->setHour(20)->setMinute(0),
            'limit' => 24,
            'image' => null,
        ]);

        $event12 = Event::create([
            'user_id' => $user2->id,
            'name' => 'Inertia.js SSR Workshop',
            'description' => 'Server-side rendering Inertia.js-sel. Vue 3 komponensek Laravel backend-del, routing és state management.',
            'event_date' => now()->addDays(28)->setHour(18)->setMinute(30),
            'limit' => 19,
            'image' => null,
        ]);

        $event13 = Event::create([
            'user_id' => $user1->id,
            'name' => 'Microservices Architecture',
            'description' => 'Monolith-ból microservices-be. Service discovery, API gateway és event-driven architecture.',
            'event_date' => now()->addDays(35)->setHour(19)->setMinute(0),
            'limit' => 15,
            'image' => null,
        ]);

        $event14 = Event::create([
            'user_id' => $user3->id,
            'name' => 'GraphQL with Laravel Lighthouse',
            'description' => 'Modern API fejlesztés GraphQL-lel. Schema design, queries, mutations és subscriptions.',
            'event_date' => now()->addDays(8)->setHour(18)->setMinute(0),
            'limit' => 21,
            'image' => null,
        ]);

        $event15 = Event::create([
            'user_id' => $user4->id,
            'name' => 'Payment Integration Masterclass',
            'description' => 'Stripe és PayPal integráció Laravel-be. Subscription billing, webhooks és payment security.',
            'event_date' => now()->addDays(40)->setHour(19)->setMinute(30),
            'limit' => 17,
            'image' => null,
        ]);

        // Jelentkezések (véletlenszerű, de realisztikus)
        $event1->registrations()->attach([$user2->id, $user3->id, $user4->id, $user5->id]);
        $event2->registrations()->attach([$user1->id, $user4->id, $user5->id]);
        $event3->registrations()->attach([$user1->id, $user2->id, $user3->id, $user5->id]);
        $event4->registrations()->attach([$user2->id, $user5->id]);
        $event5->registrations()->attach([$user1->id, $user3->id, $user4->id]);
        $event6->registrations()->attach([$user2->id, $user3->id]);
        $event7->registrations()->attach([$user1->id, $user5->id]);
        $event8->registrations()->attach([$user3->id, $user4->id, $user5->id]);
        $event9->registrations()->attach([$user1->id, $user2->id, $user4->id]);
        $event10->registrations()->attach([$user2->id]);
        $event11->registrations()->attach([$user1->id, $user3->id, $user5->id]);
        $event12->registrations()->attach([$user4->id]);
        $event13->registrations()->attach([$user2->id, $user3->id]);
        $event14->registrations()->attach([$user1->id, $user5->id]);
        $event15->registrations()->attach([$user3->id]);
    }
}
