<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_events_are_grouped_and_drafts_are_hidden(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 31)->setTime(12, 0));
        DB::table('events')->insert([
            ['title' => 'Past event', 'slug' => 'past', 'starts_at' => '2026-12-01 12:00:00', 'ends_at' => '2026-12-01 14:00:00', 'published' => true],
            ['title' => 'Upcoming event', 'slug' => 'upcoming', 'starts_at' => '2027-01-01 12:00:00', 'ends_at' => '2027-01-01 14:00:00', 'published' => true],
            ['title' => 'Hidden draft', 'slug' => 'draft', 'starts_at' => '2027-01-01 12:00:00', 'ends_at' => '2027-01-01 14:00:00', 'published' => false],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Upcoming events', 'Upcoming event', 'Past events', 'Past event'])
            ->assertDontSee('Hidden draft')
            ->assertSee('/events/upcoming');
        $this->get('/events/draft')->assertNotFound();
        $this->get('/events/upcoming')->assertOk()->assertSee('January 1, 2027 at 7:00 am EST');
    }

    public function test_resources_render_optional_fields_and_never_link_unsafe_urls(): void
    {
        DB::table('resources')->insert([
            ['name' => 'Safe resource', 'url' => 'https://example.org/', 'phone' => '(863) 555-0123', 'email' => 'help@example.org'],
            ['name' => 'Unsafe resource', 'url' => 'javascript:alert(1)', 'phone' => null, 'email' => null],
        ]);

        $this->get('/?page=resources')
            ->assertOk()
            ->assertSee('https://example.org/')
            ->assertSee('tel:8635550123')
            ->assertSee('mailto:help@example.org')
            ->assertSee('Unsafe resource')
            ->assertDontSee('javascript:alert(1)');
    }

    public function test_event_text_is_escaped_and_unknown_pages_are_not_found(): void
    {
        DB::table('events')->insert([
            'title' => '<script>alert(1)</script>',
            'slug' => 'escaping',
            'description' => '<script>alert(2)</script>',
            'starts_at' => '2027-01-01 12:00:00',
            'ends_at' => '2027-01-01 14:00:00',
            'published' => true,
        ]);

        $this->get('/events/escaping')->assertOk()->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<script>alert(2)</script>', false);
        $this->get('/?page=missing')->assertNotFound();
        $this->get('/?page[]=home')->assertNotFound();
    }
}
