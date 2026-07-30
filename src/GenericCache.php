<?php

namespace ElfarukLabs\Cache;

/**
 * Class GenericCache
 *
 * A generic, file-based caching system with TTL support and file locking.
 * Supports any data type that can be serialized to JSON.
 *
 * ✅ Features:
 * - TTL-based cache invalidation
 * - Locking mechanism to prevent race conditions (using flock)
 * - Error logging with optional exception throwing
 * - Cache hit/miss tracking
 * - Recursive expired cache cleanup
 * - Works for any entity (users, posts, etc.) based on base directory
 *
 * 💡 Use Case:
 * Ideal for small/medium scale applications where Redis/Memcached is overkill.
 *
 * @package ElfarukLabs\Cache
 * @author Umar Faruk Mustapha
 * @version 1.0.0
 */

class GenericCache {

    /**
     * Current library version.
     */
    const VERSION = '1.0.0';

    private $cacheBase;
    private $ttl;
    private $throwErrors;
    private $logFile;
    private $logging;

    private $hits = 0;
    private $misses = 0;

    /**
     * Constructor
     *
     * @param string|null $base Directory to store cache files
     * @param int $ttl Time to live in seconds
     * @param bool $throwErrors Whether to throw exceptions on errors
     * @param string|null $logFile Path to log file (optional)
     * @param bool $logging Enable or disable logging
     */
    public function __construct(
    $base = null,
    $ttl = 60,
    $throwErrors = false,
    $logFile = null,
    $logging = false
) {
        $this->cacheBase = $base ?: rtrim(getcwd(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'cache';
        $this->ttl = $ttl;
        $this->throwErrors = $throwErrors;
        $this->logFile = $logFile ? $logFile : $this->cacheBase . DIRECTORY_SEPARATOR . 'cache.log';
        $this->logging = $logging;
    }

    /**
     * Log message to file with timestamp.
     *
     * @param string $message
     */
    private function log($message) {
    if (!$this->logging) {
        return;
    }

    $timestamp = date('[Y-m-d H:i:s]');
    file_put_contents($this->logFile, $timestamp . ' ' . $message . "\n", FILE_APPEND);
}

    /**
     * Handle error by logging and optionally throwing.
     *
     * @param string $message
     */
    private function handleError($message) {
        $this->log("ERROR: " . $message);
        if ($this->throwErrors) {
            throw new RuntimeException($message);
        }
    }

    /**
     * Normalize cache key to safe filename.
     *
     * @param mixed $key
     * @return string
     */
    private function normalizeKey($key) {
        if (is_numeric($key)) {
            return (string)$key;
        }
        return preg_replace('/[^a-z0-9_\-]/i', '_', strtolower($key));
    }

    /**
     * Get path to cache file for a given key.
     *
     * @param mixed $key
     * @return string|null
     */
    private function getPath($key) {
    $key = $this->normalizeKey($key);
    $folder = is_numeric($key) ? floor($key / 1000) : substr(md5($key), 0, 2);

    $dir = $this->cacheBase . DIRECTORY_SEPARATOR . $folder;

    if (!is_dir($dir)) {
        if (!mkdir($dir, 0755, true) && !is_dir($dir)) {
            $this->handleError("Unable to create cache directory: {$dir}");
            return null;
        }
    }

    return $dir . DIRECTORY_SEPARATOR . 'item_' . $key . '.json';
}

    /**
     * Get path to lock file for a given key.
     *
     * @param mixed $key
     * @return string|null
     */
    private function getLockPath($key) {
    $path = $this->getPath($key);

    if ($path === null) {
        return null;
    }

    return $path . '.lock';
}

    /**
     * Retrieve data from cache.
     *
     * @param mixed $key
     * @return mixed|null
     */
    public function get($key) {
        $path = $this->getPath($key);

        if (file_exists($path) && (time() - filemtime($path) < $this->ttl)) {
            $json = file_get_contents($path);
            if ($json === false) {
                $this->handleError(
    "Failed to read cache file: {$path} (key: {$key})"
);
                return null;
            }

            $data = json_decode($json, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->handleError(
    "JSON decode error in cache file '{$path}' (key: {$key}): " . json_last_error_msg()
);
                return null;
            }

            $this->hits++;
            $this->log("HIT: $key");
            return $data;
        }

        $this->misses++;
        $this->log("MISS: $key");
        return null;
    }

    /**
     * Store data in cache.
     *
     * @param mixed $key
     * @param mixed $data
     * @return bool
     */
    public function set($key, $data) {
        $path = $this->getPath($key);

if ($path === null) {
    return false;
}

       $tempPath = $path . '.' . uniqid('tmp_', true);

        $json = json_encode($data);
        if ($json === false) {
            $this->handleError(
    "JSON encode error for cache key '{$key}': " . json_last_error_msg()
);
            return false;
        }

        if (file_put_contents($tempPath, $json) === false) {

    if (file_exists($tempPath)) {
        @unlink($tempPath);
    }

    $this->handleError(
        "Failed to write temporary cache file: {$tempPath} (key: {$key})"
    );

    return false;
}
        if (!rename($tempPath, $path)) {

    if (file_exists($tempPath)) {
        @unlink($tempPath);
    }

    $this->handleError(
        "Failed to rename temporary cache file '{$tempPath}' to '{$path}' (key: {$key})"
    );

    return false;
}

        $this->log("SET: $key");
        return true;
    }

    /**
 * Determine whether a valid cache entry exists for the given key.
 *
 * Unlike get(), this method does not update hit/miss statistics
 * or read the cached data.
 *
 * @param mixed $key
 * @return bool
 */
public function has($key) {
    $path = $this->getPath($key);

    if ($path === null) {
        return false;
    }

    return file_exists($path)
        && (time() - filemtime($path) < $this->ttl);
} 
    
    /**
 * Get from cache or generate and store via callback.
 *
 * Uses file locking to ensure only one process regenerates the cache.
 *
 * @param mixed $key
 * @param callable $callback
 * @return mixed|null
 */
public function getOrFetch($key, $callback) {
    $data = $this->get($key);

    if ($data !== null) {
        return $data;
    }

    $lockPath = $this->getLockPath($key);

    if ($lockPath === null) {
        return null;
    }

    $fp = fopen($lockPath, 'c');

    if (!$fp) {
        $this->handleError(
            "Failed to open cache lock file: {$lockPath} (key: {$key})"
        );
        return null;
    }

    if (flock($fp, LOCK_EX)) {
        try {
            // We own the lock, double-check if cache was filled meanwhile
            $data = $this->get($key);

            if ($data !== null) {
                return $data;
            }

            // Generate the cache via callback and store
            $data = $callback($key);

            if ($data !== null) {
                $this->set($key, $data);
            }

            return $data;

        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);

            // Only the lock owner deletes the lock file
            @unlink($lockPath);
        }

    } else {
        // Lock not acquired — don't touch the lock file
        $this->handleError(
            "Failed to acquire cache lock: {$lockPath} (key: {$key})"
        );

        fclose($fp);
        return null;
    }
}

/**
 * Return stale data while allowing one process
 * to regenerate the cache.
 *
 * @param mixed $key
 * @param callable $callback
 * @return mixed|null
 */
public function getOrFetchStale($key, $callback) {
    $path = $this->getPath($key);

    if ($path === null) {
        return null;
    }

    $data = null;

    if (file_exists($path)) {
        $json = file_get_contents($path);

        if ($json !== false) {
            $data = json_decode($json, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                if ((time() - filemtime($path)) > $this->ttl) {
                    $this->log("STALE: $key");
                } else {
                    $this->hits++;
                    $this->log("HIT: $key");
                    return $data;
                }
            }
        }
    }

    // Regenerate the cache only if this request acquires the regeneration lock.
    $lockPath = $this->getLockPath($key);

    if ($lockPath === null) {
        return $data;
    }

    $fp = fopen($lockPath, 'c');

    if ($fp && flock($fp, LOCK_EX | LOCK_NB)) {
        try {
            $this->log("REGENERATE: $key");

            $freshData = $callback($key);

            if ($freshData !== null) {
                $this->set($key, $freshData);
            }

        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);

            // Only the lock owner deletes the lock file
            @unlink($lockPath);
        }

    } else {
        if ($fp) {
            fclose($fp);
        }
    }

    // Always return something if we had anything
    if ($data !== null) {
        return $data; // stale data
    }

    // No cache at all
    return null;
}

    /**
 * Delete a specific cache item.
 *
 * @param mixed $key
 */
public function invalidate($key) {
    $path = $this->getPath($key);

    if ($path === null) {
        return;
    }

    if (file_exists($path)) {
        if (!unlink($path)) {
            $this->handleError(
                "Failed to delete cache file: {$path} (key: {$key})"
            );
            return;
        }

        $this->log("INVALIDATE: $key");
    }
}

     /**
 * Delete a specific cache item.
 *
 * Alias of invalidate().
 *
 * @param mixed $key
 */
public function delete($key) {
    $this->invalidate($key);
}

    /**
     * Update cache by overwriting the existing item.
     *
     * @param mixed $key
     * @param mixed $data
     * @return bool
     */
    public function update($key, $data) {
        $this->invalidate($key);
        return $this->set($key, $data);
    }

   /**
     * Delete all cache files.
     */
    public function invalidateAll() {
        $this->deleteFolder($this->cacheBase);
        $this->log("INVALIDATE ALL");
    }
    
    /**
     * Clean only expired cache entries.
     *
     * @return int Number of deleted files
     */
    public function cleanExpired() {
        return $this->cleanFolder($this->cacheBase);
    }

    /**
     * Recursively clean expired files from folder.
     *
     * @param string $folder
     * @return int
     */
     private function cleanFolder($folder) {
    $deleted = 0;

    if (!is_dir($folder)) {
        return 0;
    }

    $files = scandir($folder);

    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $fullPath = $folder . DIRECTORY_SEPARATOR . $file;

        if (is_dir($fullPath)) {
            $deleted += $this->cleanFolder($fullPath);
        } elseif (
            substr($fullPath, -5) === '.json' &&
            (time() - filemtime($fullPath) > $this->ttl)
        ) {
            if (!unlink($fullPath)) {
                $this->handleError(
                    "Failed to delete expired cache file: {$fullPath}"
                );
                continue;
            }

            $deleted++;
            $this->log("CLEAN: Deleted expired {$fullPath}");
        }
    }

    return $deleted;
}

    /**
     * Recursively delete entire cache folder.
     *
     * @param string $folder
     */
    private function deleteFolder($folder) {
    if (!is_dir($folder)) {
        return;
    }

    $files = scandir($folder);

    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $fullPath = $folder . DIRECTORY_SEPARATOR . $file;

        if (is_dir($fullPath)) {
            $this->deleteFolder($fullPath);
        } else {
            if (!unlink($fullPath)) {
                $this->handleError(
                    "Failed to delete cache file: {$fullPath}"
                );
            }
        }
    }

    if (!rmdir($folder)) {
        $this->handleError(
            "Failed to remove cache directory: {$folder}"
        );
            }
        }

/**
 * Get the remaining lifetime of a cache entry.
 *
 * Returns the number of seconds until the cache expires.
 * Returns 0 if the cache does not exist or has already expired.
 *
 * @param mixed $key
 * @return int
 */
public function getRemainingTTL($key) {
    $path = $this->getPath($key);

   if ($path === null || !file_exists($path)) {
    return 0;
}

    $remaining = $this->ttl - (time() - filemtime($path));

    return ($remaining > 0) ? $remaining : 0;
}

/**
 * Get the full cache file path for a given key.
 *
 * Useful for debugging and testing.
 *
 * @param mixed $key
 * @return string|null
 */
public function getCachePath($key) {
    return $this->getPath($key);
} 

   /**
     * Get hit/miss statistics.
     *
     * @return array
     */
    public function stats() {
        return array(
            'hits' => $this->hits,
            'misses' => $this->misses
        );
      }
  }
