<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 300);

$cache->set(1, array(
    'id' => 1,
    'name' => 'John'
));

// Check whether the cache entry exists.
if ($cache->has(1)) {
    echo "Cache exists.\n";
} else {
    echo "Cache does not exist.\n";
}