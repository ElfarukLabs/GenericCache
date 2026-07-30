<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 5);

$cache->set(1, array(
    'id' => 1,
    'name' => 'John'
));

// Wait for the cache entry to expire.
sleep(6);

$deleted = $cache->cleanExpired();

echo "Deleted {$deleted} expired cache file(s).\n";