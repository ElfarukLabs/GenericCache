# GenericCache Architecture

## Overview

GenericCache is a lightweight, file-based caching library designed to provide reliable caching without requiring external services.

The library focuses on:

- Simplicity
- Reliability
- Portability
- Cache consistency
- Safe concurrent access

---

## Why File-Based Caching?

GenericCache intentionally uses the local filesystem as its storage backend.

The goal was to provide a caching solution that works in virtually any PHP environment without requiring additional services or extensions.

A file-based approach offers several advantages:

- Works on shared hosting and VPS environments.
- Requires no Redis, Memcached, or external infrastructure.
- Simple to deploy and maintain.
- Suitable for small to medium-sized PHP applications.
- Keeps application dependencies minimal.

---

## Cache Directory Structure

Cache entries are stored as JSON files.

Example:

```text
cache/
└── profile/
    └── 0/
        └── item_1.json
```

Numeric keys are grouped into folders.

Example:

```text
item_1.json
item_15.json
item_900.json

↓

cache/profile/0/

item_1001.json

↓

cache/profile/1/
```
This prevents thousands of files from accumulating in a single directory.

---

## Cache Keys

Cache keys are normalized before creating filenames.

Examples

| Cache Key | Filename |
|-----------|----------|
| `1` | `item_1.json` |
| `"profile"` | `item_profile.json` |
| `"User #15"` | `item_user__15.json` |

---

## Cache Expiration (TTL)

Every cache entry has a configurable Time-To-Live (TTL).

Instead of storing expiration metadata inside the file, GenericCache currently uses the file's modification time (`filemtime()`) to determine whether a cache entry has expired.

This keeps the cache format simple while avoiding additional metadata.

---

## Atomic Writes

GenericCache never writes directly to the final cache file.

Instead:

1. Write data to a temporary file.
2. Verify the write succeeds.
3. Rename the temporary file to the final cache file.

Because the rename operation is atomic on the same filesystem, applications never read partially written cache files.

---

## File Locking

When multiple requests attempt to regenerate the same missing cache entry, GenericCache uses `flock()` to ensure that only one process generates the cache.

This prevents duplicate database queries and race conditions.

Only the process that successfully acquires the lock regenerates the cache, writes the refreshed cache file, and releases the lock. Other requests follow the behavior defined by the selected cache strategy.

---

## Cache Strategies

### Cache Aside

Used by:

`getOrFetch()`

When the requested cache entry is missing or expired, the cache is regenerated and stored before being returned. 
If multiple requests attempt to regenerate the same cache entry simultaneously, only one request performs the regeneration while the others wait for the refreshed cache.

Flow:

```text
Request
    ↓
Read cache
    ↓
Cache miss
    ↓
Acquire lock
    ↓
Generate data
    ↓
Store cache
    ↓
Return data
```

---

### Stale While Revalidate

Used by:

`getOrFetchStale()`

When an expired cache entry exists, the stale value is returned immediately while the cache is regenerated. If multiple requests attempt regeneration simultaneously, only one request performs the regeneration, while the others continue receiving the stale cache until the refreshed cache becomes available.

Flow:

```text
Request
    ↓
Expired cache
    ↓
Return stale data immediately
    ↓
One process regenerates cache
    ↓
Next requests receive fresh cache
```
---

> **Example**
>
> Imagine thousands of users request the same profile page at the moment its cache expires.
>
> Without file locking, every request could regenerate the cache independently, resulting in thousands of unnecessary database queries.
>
> With GenericCache, only one request regenerates the cache. The remaining requests follow the selected cache strategy:
>
> - **`getOrFetch()`** waits for the refreshed cache.
> - **`getOrFetchStale()`** immediately returns the existing stale cache while regeneration occurs.
>
> This significantly reduces duplicate work and unnecessary database load, making GenericCache beneficial for both shared hosting environments and larger PHP applications.

---

## Cleanup

Expired cache files can be removed without deleting valid entries.

cleanExpired()

performs recursive cleanup throughout the cache directory.

---

## Statistics

GenericCache tracks cache hits and misses during the current request.

This information can be used for debugging or measuring cache effectiveness.

---

## Design Philosophy

GenericCache was designed by solving practical caching problems encountered during PHP application development rather than by reproducing an existing caching implementation.

The goal was to build a reusable library that remains simple to deploy while incorporating reliable techniques such as file locking, atomic writes, and multiple cache retrieval strategies.


## Limitations

- Uses the local filesystem and is intended for a single server.
- Cache entries are JSON-encoded by default.
- Expiration is based on file modification time.
- Distributed caching across multiple servers is outside the scope of the project.