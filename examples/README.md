# GenericCache Examples

This directory contains runnable examples demonstrating the core features of GenericCache.

These examples are intended to be run directly from the cloned GenericCache repository. They include the library from the `src/` directory using `require_once`.

If you installed GenericCache via Composer, replace the `require_once` statement in each example with Composer's autoloader:

```php
require __DIR__ . '/../vendor/autoload.php';

use ElfarukLabs\Cache\GenericCache;
```

| File | Description |
|------|-------------|
| basic.php | Basic cache creation, storing and retrieving data. |
| has.php | Check whether a cache entry exists. |
| getOrFetch.php | Demonstrates the cache-aside pattern using `getOrFetch()`. |
| getOrFetchStale.php | Demonstrates the stale-while-revalidate pattern using `getOrFetchStale()`. |
| update.php | Update an existing cache entry. |
| invalidate.php | Delete a cache entry. |
| cleanExpired.php | Remove expired cache files. |
| stats.php | Display cache hit/miss statistics. |

## Running the Examples

Run any example from the project root:

```bash
php examples/basic.php
```