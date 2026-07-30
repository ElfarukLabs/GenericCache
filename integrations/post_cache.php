<?php

require_once __DIR__ . '/../src/GenericCache.php';

use ElfarukLabs\Cache\GenericCache;

function getPost($postId)
{
    return array(
        'id' => $postId,
        'title' => 'Hello World',
        'content' => 'This is a cached blog post.'
    );
}

$cache = new GenericCache(__DIR__ . '/../cache/posts', 600);

$post = $cache->getOrFetch(1, function ($id) {
    return getPost($id);
});

echo "<pre>";
print_r($post);
echo "</pre>";