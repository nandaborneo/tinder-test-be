<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Person;
use App\Models\UserLike;
use Illuminate\Support\Facades\Mail;
use App\Mail\PopularPersonAlertMail;

class PeopleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_people(): void
    {
        Person::factory()->count(5)->create();

        $response = $this->getJson('/api/people');
        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data', 'current_page', 'last_page'
                 ]);
        $this->assertNotEmpty($response->json('data'));
    }

    public function test_like_person_increments_like_count_and_prevents_duplicates(): void
    {
        $person = Person::factory()->create();

        $response1 = $this->postJson("/api/people/{$person->id}/like", [], ['X-User-Id' => 'user1']);
        $response1->assertStatus(200);
        $person->refresh();
        $this->assertEquals(1, $person->like_count);

        $response2 = $this->postJson("/api/people/{$person->id}/like", [], ['X-User-Id' => 'user1']);
        $response2->assertStatus(200);
        $person->refresh();
        $this->assertEquals(1, $person->like_count, 'Like count should not increment on duplicate like');
    }

    public function test_dislike_removes_like_and_does_not_go_below_zero(): void
    {
        $person = Person::factory()->create();
        $this->postJson("/api/people/{$person->id}/like", [], ['X-User-Id' => 'user2'])->assertStatus(200);
        $person->refresh();
        $this->assertEquals(1, $person->like_count);

        $this->postJson("/api/people/{$person->id}/dislike", [], ['X-User-Id' => 'user2'])->assertStatus(200);
        $person->refresh();
        $this->assertEquals(0, $person->like_count);

        $this->postJson("/api/people/{$person->id}/dislike", [], ['X-User-Id' => 'user2'])->assertStatus(200);
        $person->refresh();
        $this->assertEquals(0, $person->like_count);
    }

    public function test_liked_list_returns_only_liked_people(): void
    {
        $people = Person::factory()->count(3)->create();
        $likedIds = [$people[0]->id, $people[2]->id];

        foreach ($likedIds as $id) {
            $this->postJson("/api/people/{$id}/like", [], ['X-User-Id' => 'user3'])->assertStatus(200);
        }

        $response = $this->getJson('/api/people/liked', ['X-User-Id' => 'user3']);
        $response->assertStatus(200);
        $returnedIds = collect($response->json('data'))->pluck('id')->all();

        sort($likedIds);
        sort($returnedIds);
        $this->assertEquals($likedIds, $returnedIds);
    }

    public function test_notify_popular_command_marks_notified_and_sends_mail(): void
    {
        Mail::fake();

        $person = Person::factory()->create(['like_count' => 100, 'notified' => false]);

        $this->artisan('notify:popular')
            ->assertExitCode(0);

        $person->refresh();
        $this->assertTrue((bool) $person->notified, 'Person should be marked notified after command runs');

        Mail::assertSent(PopularPersonAlertMail::class, function ($mail) use ($person) {
            return $mail->person->is($person);
        });
    }
}
