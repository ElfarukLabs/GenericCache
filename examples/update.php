<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 300);

$cache->set(1, array(
    'id' => 1,
    'name' => 'John'
));

// Update the cached data.
$cache->update(1, array(
    'id' => 1,
    'name' => 'Jane'
));

print_r($cache->get(1));