<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * "Now playing" widget on the About page. The Spotify credentials stay on
 * the server; the browser only ever sees the song details.
 */
class SpotifyController extends Controller
{
    private const TOKEN_ENDPOINT = 'https://accounts.spotify.com/api/token';

    private const NOW_PLAYING_ENDPOINT = 'https://api.spotify.com/v1/me/player/currently-playing';

    public function __invoke(): JsonResponse
    {
        $song = Cache::remember('spotify.now-playing', 30, function () {
            try {
                return $this->nowPlaying();
            } catch (Throwable $e) {
                Log::warning('Spotify now-playing request failed', ['error' => $e->getMessage()]);

                return null;
            }
        });

        return response()
            ->json($song ?? ['isPlaying' => false])
            ->header('Cache-Control', 'public, max-age=30');
    }

    private function nowPlaying(): ?array
    {
        $token = $this->accessToken();

        if ($token === null) {
            return null;
        }

        $response = Http::withToken($token)->timeout(5)->get(self::NOW_PLAYING_ENDPOINT);

        if ($response->status() === 204 || $response->failed() || ! $response->json('item')) {
            return null;
        }

        return [
            'albumImageUrl' => $response->json('item.album.images.0.url'),
            'artist' => collect($response->json('item.artists', []))->pluck('name')->join(', '),
            'isPlaying' => (bool) $response->json('is_playing'),
            'songUrl' => $response->json('item.external_urls.spotify'),
            'title' => $response->json('item.name'),
        ];
    }

    private function accessToken(): ?string
    {
        $config = config('services.spotify');

        if (empty($config['client_id']) || empty($config['client_secret']) || empty($config['refresh_token'])) {
            return null;
        }

        if ($token = Cache::get('spotify.access-token')) {
            return $token;
        }

        $response = Http::asForm()
            ->withBasicAuth($config['client_id'], $config['client_secret'])
            ->timeout(5)
            ->post(self::TOKEN_ENDPOINT, [
                'grant_type' => 'refresh_token',
                'refresh_token' => $config['refresh_token'],
            ]);

        if ($response->failed() || ! $response->json('access_token')) {
            return null;
        }

        $token = $response->json('access_token');
        $ttl = max(60, (int) $response->json('expires_in', 3600) - 60);
        Cache::put('spotify.access-token', $token, $ttl);

        return $token;
    }
}
