<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 300);

// Retrieve from cache or generate fresh data if missing.
$user = $cache->getOrFetch(1, function ($id) {

    echo "Generating fresh data...\n";

    return array(
        'id' => $id,
        'name' => 'John'
    );

});

echo "<pre>";
print_r($user);
echo "</pre>";