<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SpotifyTest extends TestCase
{
    public function test_returns_offline_when_credentials_are_missing(): void
    {
        config(['services.spotify' => ['client_id' => null, 'client_secret' => null, 'refresh_token' => null]]);
        Http::fake();

        $this->getJson('/api/spotify')->assertOk()->assertExactJson(['isPlaying' => false]);

        Http::assertNothingSent();
    }

    public function test_returns_the_current_song_without_leaking_credentials(): void
    {
        config(['services.spotify' => [
            'client_id' => 'id',
            'client_secret' => 'super-secret',
            'refresh_token' => 'refresh-token',
        ]]);

        Http::fake([
            'accounts.spotify.com/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
            'api.spotify.com/*' => Http::response([
                'is_playing' => true,
                'item' => [
                    'name' => 'Song',
                    'album' => ['images' => [['url' => 'https://i.scdn.co/image/cover']]],
                    'artists' => [['name' => 'A'], ['name' => 'B']],
                    'external_urls' => ['spotify' => 'https://open.spotify.com/track/1'],
                ],
            ]),
        ]);

        $response = $this->getJson('/api/spotify')->assertOk()->assertExactJson([
            'albumImageUrl' => 'https://i.scdn.co/image/cover',
            'artist' => 'A, B',
            'isPlaying' => true,
            'songUrl' => 'https://open.spotify.com/track/1',
            'title' => 'Song',
        ]);

        $this->assertStringNotContainsString('super-secret', $response->getContent());
        $this->assertStringNotContainsString('refresh-token', $response->getContent());
    }

    public function test_returns_offline_when_nothing_is_playing(): void
    {
        config(['services.spotify' => ['client_id' => 'id', 'client_secret' => 's', 'refresh_token' => 'r']]);

        Http::fake([
            'accounts.spotify.com/*' => Http::response(['access_token' => 'token', 'expires_in' => 3600]),
            'api.spotify.com/*' => Http::response(null, 204),
        ]);

        $this->getJson('/api/spotify')->assertOk()->assertExactJson(['isPlaying' => false]);
    }
}
