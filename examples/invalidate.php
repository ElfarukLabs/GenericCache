<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 300);

$cache->set(1, array(
    'id' => 1,
    'name' => 'John'
));

echo "Before invalidate:\n";
var_dump($cache->has(1));

$cache->invalidate(1);

echo "After invalidate:\n";
var_dump($cache->has(1));