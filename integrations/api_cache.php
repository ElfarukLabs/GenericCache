<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

 function fetchApiResponse()
{
    return array(
        'status' => 'success',
        'time' => date('Y-m-d H:i:s')
    );
}

$cache = new GenericCache(__DIR__ . '/../cache/api', 60);

$response = $cache->getOrFetch('status', function () {
    return fetchApiResponse();
});

print_r($response);