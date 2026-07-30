# GenericCache API Reference

This document describes every public method available in the `GenericCache` class.

---
# Table of Contents

- [Constructor](#constructor)
- [Cache Operations](#cache-operations)
  - get()
  - set()
  - has()
  - getOrFetch()
  - getOrFetchStale()
  - update()
  - invalidate()
  - delete()
  - invalidateAll()
  - cleanExpired()
- [Utility Methods](#utility-methods)
  - getRemainingTTL()
  - getCachePath()
  - stats()

# Constructor

## __construct()

Creates a new cache instance.

### Syntax

```php
new GenericCache(
    $base = null,
    $ttl = 60,
    $throwErrors = false,
    $logFile = null,
    $logging = false
);
```

### Parameters

| Parameter | Type | Description |
|-----------|------|-------------|
| `$base` | string\|null | Base directory used to store cache files. |
| `$ttl` | int | Default cache lifetime in seconds. |
| `$throwErrors` | bool | Whether runtime errors should throw exceptions. |
| `$logFile` | string\|null | Custom path to the log file. |
| `$logging` | bool | Enable or disable logging. |

### Example

```php
$cache = new GenericCache(
    __DIR__ . '/cache',
    300
);
```

---

# Cache Operations

## get()

Retrieve cached data.

### Syntax

```php
$cache->get($key);
```

### Parameters

| Parameter | Type |
|-----------|------|
| `$key` | mixed |

### Returns

Returns cached data or `null` if the cache does not exist or has expired.

---

## set()

Store data in the cache.

### Syntax

```php
$cache->set($key, $data);
```

### Parameters

| Parameter | Type |
|-----------|------|
| `$key` | mixed |
| `$data` | mixed |

### Returns

Returns `true` on success, otherwise `false`.

---

## getOrFetch()

Retrieve cached data or generate it using a callback.

Only one request regenerates the cache while other requests wait for the lock.

### Syntax

```php
$cache->getOrFetch($key, function ($key) {

    return fetchData($key);

});
```

### Returns

Returns cached or newly generated data.

### Note

If multiple requests ask for the same missing cache entry simultaneously, only one request regenerates the cache. The remaining requests wait until the cache becomes available.

---

## getOrFetchStale()

Returns stale data immediately while one request regenerates the cache in the background.

### Syntax

```php
$cache->getOrFetchStale($key, function ($key) {

    return fetchData($key);

});
```

### Returns

Returns cached, stale, or newly generated data depending on cache state.

### Note

This strategy prioritizes response time by returning stale data immediately while a single request regenerates a fresh cache entry. It is suitable for data that can tolerate brief periods of staleness, such as user profiles, blog posts, or product catalogs.

---

## update()

Replace an existing cache entry.

### Syntax

```php
$cache->update($key, $data);
```
### Returns

Returns `true` on success, otherwise `false`.

---

## invalidate()

Delete a cache entry.

### Syntax

```php
$cache->invalidate($key);
```

---

## delete()

Alias of `invalidate()`.

### Syntax

```php
$cache->delete($key);
```

---

## invalidateAll()

Delete every cache file managed by this cache instance.

### Syntax

```php
$cache->invalidateAll();
```

---

## cleanExpired()

Delete only expired cache files.

### Syntax

```php
$cache->cleanExpired();
```

### Returns

Returns the number of deleted cache files.

---

# Utility Methods

## has()

Determine whether a valid cache entry exists.

### Syntax

```php
$cache->has($key);
```

### Returns

Returns `true` or `false`.

---

## getRemainingTTL()

Retrieve the remaining lifetime of a cache entry.

### Returns

Remaining time in seconds or `0` if expired.

---

## getCachePath()

Return the full cache file path for a key.

### Returns

Absolute cache file path.

---

## stats()

Return cache statistics collected during the current request.

### Returns

```php
array(
    'hits' => 10,
    'misses' => 3
);
```