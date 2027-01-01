---
title: Installation
nav_order: 2
parent: Getting Started
published: true
---

# Installation

To use Mini Persistence, you need PHP 8.3 or later within the PHP 8 series and the PDO PHP extension. Composer is the recommended way to install it, but it is not required: you can also download and include the library manually.

## Installing with Composer

Open a terminal, change to your PHP project's directory, and run this command:

```bash
composer require steffengrahl/mini-persistence
```

Composer downloads Mini Persistence to the `vendor` directory and sets up the autoloader. Include it in the PHP file that starts your website, for example `index.php`:

```php
require_once __DIR__ . '/vendor/autoload.php';
```

If your project already uses Composer, the command adds the library as a dependency and updates the Composer files. The advantage over a manual download is that Composer manages the installed version together with the project's dependencies and provides the autoloader. Later installations, for example on another development or server system, can reproduce the dependencies based on the Composer files.

## Manual download

If you do not use Composer yet, you can download Mini Persistence from the [GitHub repository](https://github.com/steffengrahl/mini-persistence). Download the repository as a ZIP archive, extract it, and copy the `src` directory into your project, for example to `lib/mini-persistence/src`. The library has no additional runtime dependencies, but still requires PHP 8.3 or later within the PHP 8 series and PDO.

In the PHP file that starts your website (for example `index.php`), add a `require_once` line for each file in `src`. Use the lines in this order:

```php
require_once __DIR__ . '/lib/mini-persistence/src/EntityInterface.php';
require_once __DIR__ . '/lib/mini-persistence/src/EntityTrait.php';
require_once __DIR__ . '/lib/mini-persistence/src/IdentifierQuoter.php';
require_once __DIR__ . '/lib/mini-persistence/src/MySqlIdentifierQuoter.php';
require_once __DIR__ . '/lib/mini-persistence/src/StandardIdentifierQuoter.php';
require_once __DIR__ . '/lib/mini-persistence/src/OrderDirection.php';
require_once __DIR__ . '/lib/mini-persistence/src/BaseRepository.php';
```

If you put the `src` directory somewhere else, update the path in each line. With this installation method, you are responsible for downloading new versions and replacing the PHP files when needed. Composer manages the files and dependencies for you, which is why it is more convenient for most projects.

[Introduction]({{ site.baseurl }}/en/getting-started/introduction/) • Installation • [Quick Start]({{ site.baseurl }}/en/getting-started/quick_start/)
{: .center }
