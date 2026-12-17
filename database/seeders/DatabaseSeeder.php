<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use App\Support\Photos;
use Illuminate\Support\Facades\Storage;

/**
 * Demo data for Tailmates. Every person, clinic and animal here is invented.
 * Photos are searched on Wikimedia Commons (freely licensed) when the machine is online,
 * and each listing keeps a link to its Commons file page as the photo credit. Without a
 * connection listings fall back to the "no photo" block.
 */
class DatabaseSeeder extends Seeder
{
    private const CATEGORIES = [
        [110, 'Dogs', 'dogs', 'Puppies to seniors, every size.', 'dog'],
        [120, 'Cats', 'cats', 'Kittens, lap cats and independent types.', 'cat'],
        [130, 'Rabbits', 'rabbits', 'Often in bonded pairs.', 'rabbit'],
        [140, 'Birds', 'birds', 'Budgies, cockatiels, parrots.', 'bird'],
        [150, 'Small pets', 'small-pets', 'Guinea pigs, hamsters, rats.', ''],
        [160, 'Reptiles', 'reptiles', 'Tortoises, geckos, snakes.', ''],
    ];

    public function run(): void
    {
        $categories = collect(self::CATEGORIES)->mapWithKeys(fn ($c) => [$c[2] => Category::create([
            'code' => $c[0], 'name' => $c[1], 'slug' => $c[2], 'blurb' => $c[3],
        ])]);
        $photoTags = collect(self::CATEGORIES)->mapWithKeys(fn ($c) => [$c[2] => $c[4]]);

        $demo = User::create(['name' => 'Demo Adopter', 'email' => 'adopter@tailmates.test', 'password' => 'password', 'city' => 'Portland']);
        $listers = collect([
            ['Maya Okafor', 'maya@tailmates.test', 'Portland'],
            ['Second Chance Rescue', 'rescue@tailmates.test', 'Austin'],
            ['Jonas Weber', 'jonas@tailmates.test', 'Denver'],
            ['Paws Haven Shelter', 'pawshaven@tailmates.test', 'Chicago'],
        ])->map(fn ($u) => User::create(['name' => $u[0], 'email' => $u[1], 'password' => 'password', 'city' => $u[2]]));

        // Two of the listers are organisations: give them shelter accounts and public profiles.
        foreach ([
            'rescue@tailmates.test' => ['rescue', '210 Cedar St', 'Tue–Sun 11:00–18:00', 'A volunteer-run rescue. Most of our animals live in foster homes, so we can tell you how they behave in a real house.'],
            'pawshaven@tailmates.test' => ['shelter', '1450 W Grand Ave', 'Mon–Sat 10:00–17:00', 'A small shelter with kennels, a cattery and a quiet room for rabbits. Visits by appointment so the animals are not overwhelmed.'],
        ] as $email => [$kind, $address, $hours, $about]) {
            $org = $listers->firstWhere('email', $email);
            $org->update(['role' => User::ROLE_SHELTER]);
            $org->shelterProfile()->create([
                'name' => $org->name, 'kind' => $kind, 'city' => $org->city, 'address' => $address,
                'phone' => '555-02'.rand(10, 99), 'opening_hours' => $hours, 'about' => $about,
            ]);
        }

        $animals = [
            ['dogs', 'Biscuit', 'Beagle', 'male', 26, 'medium', 120, [1, 1, 1, 1], 'Nose-first explorer who loves a long sniffy walk and then a long nap. House trained, knows sit and paw, and is fine with the cat next door.'],
            ['dogs', 'Atlas', 'Greyhound', 'male', 62, 'large', 0, [1, 1, 1, 0], 'Retired racer who is calmer than you would think. Two short walks a day and a soft bed is all he asks. Walks nicely on a lead; needs a home without small furries.'],
            ['dogs', 'Juniper', 'Border Collie mix', 'female', 9, 'medium', 180, [1, 0, 1, 1], 'Very clever and very busy. Juniper needs an active family who will keep up training and give her a job to do. Great with older kids.'],
            ['dogs', 'Pickle', 'Dachshund', 'female', 104, 'small', 60, [1, 1, 0, 0], 'A dignified senior lady who likes routine, blankets and being the only pet. Slight back stiffness; no stairs please.'],
            ['dogs', 'Rocco', 'Staffordshire Terrier', 'male', 40, 'medium', 90, [1, 1, 1, 0], 'Big smile, big heart. Rocco is a cuddle monster with people and is learning manners around other dogs. Crate trained.'],
            ['dogs', 'Luna', 'Labrador', 'female', 4, 'large', 250, [1, 0, 1, 1], 'Playful yellow Lab puppy, first vaccinations done. Will need puppy classes and lots of chew toys.'],
            ['cats', 'Miso', 'Tabby', 'female', 8, 'small', 60, [1, 1, 1, 1], 'Litter trained and very chatty. Miso will follow you from room to room and sleep on whatever you are reading.'],
            ['cats', 'Earl Grey', 'British Shorthair', 'male', 74, 'medium', 80, [1, 1, 1, 0], 'Calm, plush and a little shy for the first week. Prefers a quiet adult home and a sunny windowsill.'],
            ['cats', 'Nori & Wasabi', 'Domestic shorthair', 'female', 14, 'small', 100, [1, 1, 1, 1], 'Two sisters who must go together. They play chase at night and groom each other all day. Fee covers both.'],
            ['cats', 'Pumpkin', 'Ginger domestic', 'male', 120, 'medium', 0, [1, 1, 1, 1], 'Senior gentleman looking for a retirement home. Needs a daily thyroid tablet, which he takes in a treat without fuss.'],
            ['cats', 'Pixel', 'Siamese mix', 'male', 3, 'small', 90, [1, 0, 1, 1], 'Tiny, loud and fearless. Pixel is used to dogs and children and climbs everything.'],
            ['rabbits', 'Pepper & Salt', 'Lop rabbit', 'female', 13, 'small', 40, [1, 1, 1, 0], 'Bonded pair of lop sisters. Need a large indoor pen or a secure run and plenty of hay. Gentle when handled.'],
            ['rabbits', 'Clover', 'Netherland Dwarf', 'male', 20, 'small', 30, [1, 1, 0, 1], 'Small but bold. Clover is litter trained and would love to be bonded with a neutered female.'],
            ['birds', 'Kiwi', 'Cockatiel', 'male', 30, 'small', 50, [0, 0, 1, 1], 'Whistles the first bars of three songs and wants to learn more. Comes with his cage and perches.'],
            ['birds', 'Sunny & Sky', 'Budgerigar', 'female', 18, 'small', 25, [0, 0, 1, 1], 'A pair of friendly budgies, finger tame. Looking for a home with time for daily free-flight indoors.'],
            ['small-pets', 'Waffles', 'Guinea pig', 'male', 10, 'small', 15, [0, 1, 1, 1], 'Squeaks loudly at the sound of a fridge door. Would love to live with another neutered boar.'],
            ['small-pets', 'Bean', 'Syrian hamster', 'female', 5, 'small', 10, [0, 0, 0, 1], 'Night owl who loves her wheel. Handled daily and does not nip. Cage and wheel included.'],
            ['reptiles', 'Gus', 'Hermann tortoise', 'male', 180, 'small', 150, [0, 0, 1, 1], 'Fifteen years old and many more to go. Comes with a tortoise table, UV lamp and his diet sheet.'],
            ['reptiles', 'Mango', 'Leopard gecko', 'female', 36, 'small', 70, [0, 0, 1, 0], 'Easy-going gecko, great first reptile. Full vivarium setup included.'],
        ];

        if (! Photos::usesBlob()) {
            Storage::disk('public')->makeDirectory('animals');
        }

        foreach ($animals as $i => [$cat, $name, $breed, $sex, $age, $size, $fee, $flags, $desc]) {
            $listers[$i % $listers->count()]->animals()->create([
                'category_id' => $categories[$cat]->id,
                'name' => $name,
                'breed' => $breed,
                'sex' => $sex,
                'age_months' => $age,
                'size' => $size,
                'city' => $listers[$i % $listers->count()]->city,
                'fee' => $fee,
                'vaccinated' => (bool) $flags[0],
                'neutered' => (bool) $flags[1],
                'good_with_kids' => (bool) $flags[2],
                'good_with_pets' => (bool) $flags[3],
                'description' => $desc,
                ...$this->downloadPhoto(trim("{$breed} {$photoTags[$cat]}"), $i + 1),
                'created_at' => now()->subHours($i * 7),
            ]);
        }

        // One request from the demo adopter so the dashboard isn't empty.
        Animal::where('name', 'Biscuit')->first()->adoptionRequests()->create([
            'user_id' => $demo->id,
            'message' => 'We have a fenced garden, work from home three days a week and walk twice a day. Biscuit sounds like a great fit.',
        ]);

        $this->seedVets();
    }

    private function seedVets(): void
    {
        $vets = [
            ['Dr. Lena Park', 'lena@tailmates.test', 'Riverside Veterinary Clinic', 'Portland', '412 Riverside Ave', 'Mon–Fri 8:00–18:00, Sat 9:00–13:00', 'Dogs, cats, rabbits',
                'Small-animal practice with an in-house lab and a quiet cat-only waiting room.', [
                    ['General health check', 'Full nose-to-tail exam and weight check.', 45, 30],
                    ['Vaccination (annual booster)', 'Core vaccines for dogs or cats.', 60, 20],
                    ['Microchipping', 'Includes registration.', 30, 15],
                    ['Spay / neuter', 'Pre-op check, surgery and one follow-up.', 220, 120],
                ]],
            ['Dr. Omar Haddad', 'omar@tailmates.test', 'Exotics & Avian Care', 'Austin', '88 Lamar Blvd', 'Tue–Sat 9:00–17:00', 'Birds, reptiles, small pets',
                'One of the few clinics in town that sees birds, reptiles and small mammals every day.', [
                    ['Exotic pet consultation', 'For birds, reptiles and small mammals.', 55, 30],
                    ['Beak and nail trim', 'Birds and tortoises.', 25, 15],
                    ['Reptile husbandry review', 'Bring photos of your setup; we check heat, UV and diet.', 40, 30],
                ]],
            ['Dr. Sofia Marin', 'sofia@tailmates.test', 'Mile High Mobile Vet', 'Denver', 'Home visits across Denver', 'Mon–Sun 10:00–19:00', 'Dogs, cats',
                'We come to you. Ideal for anxious animals, seniors and multi-pet households.', [
                    ['Home visit check-up', 'Exam at your home, travel included.', 85, 40],
                    ['New adopter visit', 'First check after adoption, with diet and behaviour advice.', 70, 45],
                    ['Senior pet wellness', 'Bloods, mobility and dental review.', 130, 60],
                ]],
        ];

        foreach ($vets as [$name, $email, $clinic, $city, $address, $hours, $species, $bio, $services]) {
            $user = User::create(['name' => $name, 'email' => $email, 'password' => 'password', 'role' => User::ROLE_VET, 'city' => $city]);
            $profile = $user->vetProfile()->create([
                'clinic_name' => $clinic, 'city' => $city, 'address' => $address, 'phone' => '555-01'.rand(10, 99),
                'opening_hours' => $hours, 'species_treated' => $species, 'bio' => $bio,
            ]);
            foreach ($services as [$sName, $sDesc, $price, $mins]) {
                $profile->services()->create(['name' => $sName, 'description' => $sDesc, 'price' => $price, 'duration_minutes' => $mins]);
            }
        }
    }

    /** @return array{photo_path: ?string, photo_credit: ?string} */
    private function downloadPhoto(string $query, int $n): array
    {
        $none = ['photo_path' => null, 'photo_credit' => null];

        try {
            usleep(1_500_000); // Be polite to Commons: it rate-limits bursts of requests.
            $http = Http::timeout(20)->retry(3, 4000, throw: false)
                ->withUserAgent('TailmatesSeeder/1.0 (school project demo data)');
            $pages = $http->get('https://commons.wikimedia.org/w/api.php', [
                'action' => 'query', 'generator' => 'search', 'gsrnamespace' => 6, 'gsrlimit' => 8,
                'gsrsearch' => "filetype:bitmap {$query}", 'prop' => 'imageinfo',
                'iiprop' => 'url|mime', 'iiurlwidth' => 800, 'format' => 'json',
            ])->json('query.pages', []);

            $pick = collect($pages)->sortBy('index')->first(function ($page) {
                $info = $page['imageinfo'][0] ?? [];

                return ($info['mime'] ?? '') === 'image/jpeg' && ($info['thumbheight'] ?? 0) >= 0.6 * ($info['thumbwidth'] ?? 1);
            });
            if (! $pick) {
                return $none;
            }

            $image = $http->get($pick['imageinfo'][0]['thumburl']);
            if (! $image->successful()) {
                return $none;
            }

            $path = Photos::put('animals/seed-'.$n.'-'.str($query)->slug().'.jpg', $image->body());

            return ['photo_path' => $path, 'photo_credit' => $pick['imageinfo'][0]['descriptionurl']];
        } catch (\Throwable) {
            return $none; // Offline: the listing shows the "no photo" block instead.
        }
    }
}
