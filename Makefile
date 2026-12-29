COVERAGE_MIN ?= 80

.PHONY: install lint test test-coverage

install:
	composer install

lint:
	vendor/bin/phpcs

test:
	vendor/bin/phpunit

test-coverage:
	mkdir -p build/logs
	rm -f build/logs/clover.xml
	XDEBUG_MODE=coverage vendor/bin/phpunit --coverage-clover build/logs/clover.xml
	php scripts/check-coverage.php build/logs/clover.xml "$(COVERAGE_MIN)"
