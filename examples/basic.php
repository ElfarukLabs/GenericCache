<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

$cache = new GenericCache(__DIR__ . '/cache', 300);

$cache->set('user_1', array(
    'id' => 1,
    'name' => 'John'
));

print_r($cache->get('user_1'));