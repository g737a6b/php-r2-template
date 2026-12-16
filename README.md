# R2Template ![main](https://github.com/g737a6b/php-r2-template/workflows/main/badge.svg)

A lightweight PHP template library with no external dependencies.

## Usage Examples

Create `templates/echo_vars.php` and escape the values for HTML output.

```php
<?= htmlspecialchars($var1) ?> <?= htmlspecialchars($var2) ?>
```

### Display a template

```php
<?php
require __DIR__ . "/vendor/autoload.php";

$R2Template = new R2Template\R2Template(__DIR__ . "/templates");
$R2Template->set("var1", "foo");
$R2Template->set("var2", "bar");
$R2Template->display("echo_vars.php"); // foo bar
```

### Get the rendered content as a string

```php
$content = $R2Template->getContents("echo_vars.php"); // "foo bar"
```

### Pass variables when rendering

Variables passed to `display()` or `getContents()` override values assigned with `set()` for that render only.

```php
$R2Template->display("echo_vars.php", ["var2" => "baz"]); // foo baz
$R2Template->display("echo_vars.php"); // foo bar
```

## Installation

### Composer

The library requires PHP 8.3 or later.

Add a dependency to your project's `composer.json` file.

```json
{
	"require": {
		"g737a6b/php-r2-template": "*"
	}
}
```

## Development

### Install dependencies

```sh
docker run -it --rm -v "$(pwd):/app" composer/composer:2.11.4 install
```

### Run tests

CI checks the production install, renders a template and runs PHPUnit on PHP 8.3, 8.4, 8.5 and 8.6.

Composer resolves dependencies for PHP 8.3.0 to keep the development tools compatible with the minimum supported version.

The test image installs `mbstring` for PHPUnit if the PHP image does not include it.

```sh
docker build -f .github/php-test.Dockerfile -t php-r2-template-test .github
docker run -it --rm -v "$(pwd):/app" -w /app php-r2-template-test ./vendor/bin/phpunit ./tests
```

### Format code

```sh
docker run -it --rm -v "$(pwd):/app" -w /app php:8.3-cli ./vendor/bin/php-cs-fixer fix ./src
```

## License

[The MIT License](http://opensource.org/licenses/MIT)

Copyright (c) 2017-2026 [Hiroyuki Suzuki](https://mofg-in-progress.com)
