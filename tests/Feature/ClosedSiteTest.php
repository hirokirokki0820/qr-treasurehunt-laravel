<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    Http::fake();
    config(['services.kobapp.closed' => true, 'services.kobapp.village_url' => 'https://dev.kobacchi-village.com/']);
});

test('the entrance pages show only the notice while closed', function () {
    foreach ([route('home'), route('guest.home')] as $url) {
        $this->get($url)
            ->assertOk()
            ->assertSee('新規受付を停止しました')
            ->assertSee('href="https://dev.kobacchi-village.com/"', false)
            ->assertDontSee('主催者として始める')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    $this->post(route('guest.switch-to-organizer'))->assertForbidden();
});

test('only the admin can use the organizer pages while closed', function () {
    $free = User::factory()->free()->create();
    $this->actingAs($free)->get(route('events.index'))->assertOk()->assertSee('新規受付を停止しました');
    $this->post(route('events.store'), ['name' => '新しいイベント'])->assertForbidden();
    expect(Event::count())->toBe(0);

    $admin = User::factory()->create();
    $this->actingAs($admin)->get(route('events.index'))->assertOk()->assertDontSee('新規受付を停止しました');
});

test('guests can still reach the kobapp login, and participants can still join the admins events', function () {
    $this->get(route('login'))->assertOk()->assertDontSee('新規受付を停止しました');

    $event = Event::factory()->for(User::factory())->create();
    $this->get(route('join', $event->join_token))->assertOk()->assertDontSee('新規受付を停止しました');
});

test('everything works as usual when not closed', function () {
    config(['services.kobapp.closed' => false]);

    $this->get(route('home'))->assertOk()->assertDontSee('新規受付を停止しました')->assertSee('主催者として始める');
});
