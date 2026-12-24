.PHONY: install lint test test-coverage

PHP ?= php
COVERAGE_MIN ?= 80

install:
	composer install

lint:
	$(PHP) vendor/bin/phpcs --standard=PSR12 src tests scripts bin/gendiff

test:
	$(PHP) vendor/bin/phpunit

test-coverage:
	XDEBUG_MODE=coverage $(PHP) vendor/bin/phpunit --fail-on-warning --coverage-clover build/coverage.xml
	$(PHP) scripts/check-coverage.php build/coverage.xml "$(COVERAGE_MIN)"
