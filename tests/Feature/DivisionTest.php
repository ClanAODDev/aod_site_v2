<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia;

describe('Division Pages', function () {
    describe('Division Index', function () {
        it('has correct route name', function () {
            expect(route('division.index'))->toBe(url('/divisions'));
        });

        it('keeps Discord and internal fields out of the shared division list', function () {
            Cache::flush();

            $this->fakeHttp([
                '*/api/v1/divisions' => Http::response(['data' => [[
                    'name' => 'Battlefield',
                    'slug' => 'battlefield',
                    'icon' => 'https://example.com/bf.png',
                    'members_count' => 12,
                    'show_on_site' => true,
                    'guid' => 'abc-123',
                    'forum_app_id' => 99,
                    'officer_channel' => '111111111111111111',
                    'member_channel' => '222222222222222222',
                    'division_channel' => '333333333333333333',
                    'leadership' => [['name' => 'Leader', 'discord_id' => '444444444444444444']],
                ]]], 200),
            ]);

            $response = $this->get(route('home'))->assertOk();

            $response->assertInertia(fn (AssertableInertia $page) => $page
                ->where('divisions.0', fn ($division) => collect($division)->keys()->sort()->values()->all() === ['href', 'icon', 'members_count', 'name', 'slug']));

            expect($response->getContent())
                ->not->toContain('444444444444444444')
                ->not->toContain('111111111111111111')
                ->not->toContain('abc-123');
        });
    });

    describe('Division Show', function () {
        beforeEach(function () {
            Cache::flush();

            $this->fakeHttp([
                '*/api/v1/divisions' => Http::response(['data' => array_map(
                    fn (string $slug) => ['name' => $slug, 'slug' => $slug],
                    ['cod', 'invalid', 'empty', 'error', 'test']
                )], 200),
            ]);
        });

        it('returns 404 for an unknown slug without asking the tracker for it', function () {
            $this->get(route('division.show', 'not-a-division'))->assertNotFound();

            Http::assertNotSent(fn ($request) => str_contains($request->url(), '/divisions/not-a-division'));
        });

        it('caches the division so repeat views do not call the tracker', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $trackerCalls = fn () => Http::recorded()->filter(fn ($pair) => str_contains($pair[0]->url(), '/api/v1/'))->count();

            $this->get(route('division.show', 'cod'))->assertOk();
            $afterFirstView = $trackerCalls();
            $this->get(route('division.show', 'cod'))->assertOk();

            expect($afterFirstView)->toBeGreaterThan(0)
                ->and($trackerCalls())->toBe($afterFirstView);
        });

        it('only sends the fields the division page renders', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);
            $divisionData['data']['division'] += [
                'icon' => 'https://example.com/icon.png',
                'guid' => 'abc-123',
                'officer_channel' => '111111111111111111',
                'member_channel' => '222222222222222222',
                'division_channel' => '333333333333333333',
                'leadership' => [['name' => 'Leader', 'position' => 'Commanding Officer', 'discord_id' => '444444444444444444']],
                'settings' => ['meta_description' => 'Test description', 'officer_channel' => '111111111111111111'],
                'site_content' => 'Content',
                'screenshots' => [['url' => 'https://example.com/a.png', 'caption' => 'A', 'path' => 'internal/a.png']],
            ];

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $response = $this->get(route('division.show', 'cod'))->assertOk();

            $response->assertInertia(fn (AssertableInertia $page) => $page
                ->where('division', fn ($division) => collect($division)->keys()->sort()->values()->all() === ['abbreviation', 'awards', 'backdrop', 'backdropPosition', 'heroImage', 'icon', 'leadership', 'membersCount', 'name', 'screenshots', 'siteContentHtml', 'slug'])
                ->where('division.screenshots', [['url' => 'https://example.com/a.png', 'caption' => 'A']]));

            expect($response->getContent())
                ->not->toContain('444444444444444444')
                ->not->toContain('111111111111111111')
                ->not->toContain('abc-123');
        });

        it('passes the divisions awards through without internal fields', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);
            $divisionData['data']['division'] += [
                'icon' => 'https://example.com/icon.png',
                'screenshots' => [],
                'awards' => [[
                    'name' => 'Loyal Soldier',
                    'description' => 'Years of service',
                    'image' => 'https://example.com/award.png',
                    'rarity' => 'rare',
                    'rarity_label' => 'Rare',
                    'recipients' => 52,
                    'tiers' => null,
                    'id' => 99,
                ]],
            ];

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertInertia(fn (AssertableInertia $page) => $page->where('division.awards', [[
                    'name' => 'Loyal Soldier',
                    'image' => 'https://example.com/award.png',
                    'rarity' => 'rare',
                    'rarityLabel' => 'Rare',
                    'recipients' => 52,
                    'tiers' => null,
                ]]));
        });

        it('asks the tracker for the divisions awards', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $this->get(route('division.show', 'cod'))->assertOk();

            Http::assertSent(fn ($request) => str_contains($request->url(), 'include-awards'));
        });

        it('has no awards when the tracker sends none', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertInertia(fn (AssertableInertia $page) => $page->where('division.awards', []));
        });

        it('unfurls with the widest available image and a matching card', function (array $extra, string $image, string $card) {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);
            $divisionData['data']['division'] = array_merge($divisionData['data']['division'], ['icon' => 'https://example.com/icon.png', 'screenshots' => []], $extra);

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertSee('<meta property="og:image" content="' . $image . '">', false)
                ->assertSee('<meta property="twitter:card" content="' . $card . '">', false);
        })->with([
            'header image' => [['hero_image' => 'https://example.com/hero.jpg', 'screenshots' => [['url' => 'https://example.com/shot.jpg']]], 'https://example.com/hero.jpg', 'summary_large_image'],
            'first screenshot' => [['screenshots' => [['url' => 'https://example.com/shot.jpg']]], 'https://example.com/shot.jpg', 'summary_large_image'],
            'icon only' => [[], 'https://example.com/icon.png', 'summary'],
        ]);

        it('describes a division without SEO text by name and size', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);
            $divisionData['data']['division'] = array_merge($divisionData['data']['division'], ['name' => 'Battlefield', 'members_count' => 1233, 'settings' => ['meta_description' => '']]);

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertSee('<meta property="og:description" content="Play Battlefield with the Angels of Death, a gaming community since 1999. 1,233 members and counting.">', false);
        });

        it('keeps a division\'s own SEO text', function () {
            $divisionData = json_decode(file_get_contents(storage_path('testing/division.json')), true);
            $divisionData['data']['division']['settings'] = ['meta_description' => 'Squad up for Warzone and multiplayer nights.'];

            Http::fake(['*/api/v1/divisions/cod*' => Http::response($divisionData, 200)]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertSee('<meta property="og:description" content="Squad up for Warzone and multiplayer nights.">', false);
        });

        it('drops javascript links from division page content', function () {
            $divisionData = json_decode(
                file_get_contents(storage_path('testing/division.json')),
                true
            );

            $divisionData['data']['division']['site_content'] = '[Join](javascript:alert(1)) and [forums](https://clanaod.net/forums)';

            Http::fake([
                '*/api/v1/divisions/cod*' => Http::response($divisionData, 200),
            ]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertInertia(fn (AssertableInertia $page) => $page
                    ->where('division.siteContentHtml', fn (string $html) => ! str_contains($html, 'javascript:')
                        && str_contains($html, 'href="https://clanaod.net/forums"')));
        });

        it('loads successfully with valid division', function () {
            $divisionData = json_decode(
                file_get_contents(storage_path('testing/division.json')),
                true
            );

            $divisionData['data']['division']['icon'] = 'https://example.com/icon.png';
            $divisionData['data']['division']['settings'] = ['meta_description' => 'Test description'];
            $divisionData['data']['division']['site_content'] = 'Test division content';

            Http::fake([
                '*/api/v1/divisions/cod*' => Http::response($divisionData, 200),
            ]);

            $this->get(route('division.show', 'cod'))
                ->assertOk()
                ->assertInertia(fn (AssertableInertia $page) => $page
                    ->component('next/division')
                    ->has('division')
                    ->where('division.name', 'Jedi Knight'));
        });

        it('returns 404 for invalid division', function () {
            Http::fake([
                '*/api/v1/divisions/invalid*' => Http::response(['data' => null], 200),
            ]);

            $this->get(route('division.show', 'invalid'))->assertNotFound();
        });

        it('returns 404 when API returns empty data', function () {
            Http::fake([
                '*/api/v1/divisions/empty*' => Http::response(['data' => null], 200),
            ]);

            $this->get(route('division.show', 'empty'))->assertNotFound();
        });

        it('returns 503 when the tracker errors', function () {
            Http::fake([
                '*/api/v1/divisions/error*' => Http::response([], 500),
            ]);

            $this->get(route('division.show', 'error'))->assertServiceUnavailable();
        });

        it('includes correct query parameters in API request', function () {
            Http::fake([
                '*/api/v1/divisions/test*' => function ($request) {
                    expect($request->url())->toContain('include-site=1')
                        ->and($request->url())->toContain('include-settings=1');

                    return Http::response([
                        'data' => [
                            'division' => [
                                'name' => 'Test Division',
                                'abbreviation' => 'test',
                                'icon' => 'https://example.com/icon.png',
                                'forum_app_id' => 1,
                                'settings' => ['meta_description' => 'Test description'],
                                'site_content' => 'Test division content',
                            ],
                        ],
                    ], 200);
                },
            ]);

            $this->get(route('division.show', 'test'))->assertOk();
        });

        it('has correct route pattern', function () {
            expect(route('division.show', 'cod'))->toBe(url('/divisions/cod'))
                ->and(route('division.show', 'bf4'))->toBe(url('/divisions/bf4'));
        });
    });
});
