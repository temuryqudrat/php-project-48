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

.PHONY: demo-stylish demo-plain demo-json

demo-stylish:
	$(PHP) bin/gendiff tests/fixtures/file1.json tests/fixtures/file2.json

demo-plain:
	$(PHP) bin/gendiff --format plain tests/fixtures/file1.yml tests/fixtures/file2.yaml

demo-json:
	$(PHP) bin/gendiff --format json tests/fixtures/file1.json tests/fixtures/file2.yaml
