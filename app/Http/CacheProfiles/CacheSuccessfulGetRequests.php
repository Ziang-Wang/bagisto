<?php

namespace App\Http\CacheProfiles;

use Spatie\ResponseCache\CacheProfiles\CacheAllSuccessfulGetRequests;
use Symfony\Component\HttpFoundation\Response;

/**
 * Full-page cache profile that stores 2xx pages only.
 *
 * Spatie's default profile stores redirects as well. Redirects depend on the
 * request that produced them (a search that fails validation redirects back
 * to that request's Referer), so serving one to every later visitor of the
 * same URL is wrong. Redirects the store means to give (URL rewrites, search
 * term redirects) are answered by the cache middleware before this profile is
 * consulted, so they are unaffected.
 */
class CacheSuccessfulGetRequests extends CacheAllSuccessfulGetRequests
{
    public function hasCacheableResponseCode(Response $response): bool
    {
        return $response->isSuccessful();
    }
}
