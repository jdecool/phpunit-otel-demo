# Makefile: run the PHPUnit suite in Docker, with the OTEL stack.
# Default target: `make` => runs the tests.

DC      := docker compose
RUN_PHP := $(DC) run --rm php

.DEFAULT_GOAL := test
.PHONY: help install test coverage up down grafana logs shell clean

help: ## Show this help
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-12s\033[0m %s\n", $$1, $$2}'

install: ## Install Composer dependencies in the container
	$(RUN_PHP) composer install

test: ## Run the full test suite (telemetry -> OTEL collector)
	$(RUN_PHP) vendor/bin/phpunit

coverage: ## Run the tests with text coverage (PCOV)
	$(RUN_PHP) vendor/bin/phpunit --coverage-text

up: ## Start the observability stack (OTEL collector + Grafana)
	$(DC) up -d otel-collector otel-lgtm

down: ## Stop and remove the containers
	$(DC) down

grafana: ## Open the Grafana dashboard (http://localhost:3000)
	@echo "Grafana -> http://localhost:3000 (admin/admin)"
	@command -v open >/dev/null 2>&1 && open http://localhost:3000 || true

logs: ## Show the OTEL collector logs
	$(DC) logs -f otel-collector

shell: ## Open a shell in the PHP container
	$(RUN_PHP) bash

clean: ## Stop the stack and remove the volumes
	$(DC) down -v
