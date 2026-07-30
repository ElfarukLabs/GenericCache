<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 300);

// Generate one cache hit and one cache miss.
$cache->set(1, array(
    'id' => 1,
    'name' => 'John'
));

$cache->get(1);

$cache->get(2);

echo "<pre>";
print_r($cache->stats());
echo "</pre>";