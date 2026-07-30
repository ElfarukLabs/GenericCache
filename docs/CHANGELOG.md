# Changelog

All notable changes to this project will be documented in this file.

The format is inspired by "Keep a Changelog" and follows Semantic Versioning where practical.

---

## [1.0.0] - Initial Release

### Added

- File-based caching
- Configurable TTL (Time-To-Live)
- Atomic file writes
- File locking using `flock()`
- Cache Aside strategy (`getOrFetch()`)
- Stale While Revalidate strategy (`getOrFetchStale()`)
- Cache hit and miss statistics
- Recursive cleanup of expired cache files
- Cache invalidation utilities
- Utility methods for cache inspection and debugging
- Library version constant (`GenericCache::VERSION`)
- Runnable examples
- Integration examples
- Comprehensive project documentation

### Changed

- Stabilized the public API for the initial release.
- Renamed `getOrFetch1()` to `getOrFetchStale()`.
- Removed experimental methods and unused code.

### Fixed

- Improved cache directory creation error handling.
- Improved cache error messages with full file paths.
- Added optional logging control.