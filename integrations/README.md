# Integration Examples

These examples demonstrate how GenericCache can be integrated into real-world PHP applications.

Unlike the examples in `examples/`, these files simulate common application scenarios such as database queries and external API requests.

These examples are intended to be run directly from the cloned GenericCache repository. They include the library from the `src/` directory using `require_once`.

If you installed GenericCache via Composer, replace the `require_once` statement in each example with Composer's autoloader:

```php
require __DIR__ . '/../vendor/autoload.php';

use ElfarukLabs\Cache\GenericCache;
```

| File | Description |
|------|-------------|
| profile_cache.php | Cache user profile data retrieved from a database. |
| post_cache.php | Cache blog post data. |
| api_cache.php | Cache responses from an external API. |

All examples simulate their data sources to keep them self-contained, portable, and easy to run.

## Running the Examples

Run any integration example from the project root:

```bash
php integrations/profile_cache.php
```