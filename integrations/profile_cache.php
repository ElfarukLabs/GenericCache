<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

function getUserFromDatabase($userId)
{
    // Simulate a database query.
    return array(
        'id' => $userId,
        'name' => 'John Doe',
        'email' => 'john@example.com'
    );
}

$cache = new GenericCache(__DIR__ . '/../cache/profile', 300);

$user = $cache->getOrFetch(1, function ($id) {
    return getUserFromDatabase($id);
});

echo "<pre>";
print_r($user);
echo "</pre>";