<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Person;
use App\Models\PersonPhoto;
use App\Models\UserLike;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Person::factory()->count(41)->create()->each(function (Person $person) {
            PersonPhoto::factory()->count(rand(1, 3))->for($person)->create();
        });

        Person::factory()->count(9)->create()->each(function (Person $person) {
            PersonPhoto::factory()->count(rand(1, 3))->for($person)->create();
            for ($i = 0; $i < 49; $i++) {
                UserLike::create([
                    'user_id' => 'seed-user-' . Str::uuid()->toString(),
                    'person_id' => $person->id,
                ]);
            }
            $person->like_count = 50;
            $person->save();
        });
    }
}
