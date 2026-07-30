<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 5);

// Return stale data immediately while refreshing the cache in the background.
$user = $cache->getOrFetchStale(1, function ($id) {

    echo "Refreshing cached data...\n";

    return array(
        'id' => $id,
        'name' => 'John',
        'updated_at' => date('H:i:s')
    );

});

echo "<pre>";
print_r($user);
echo "</pre>";