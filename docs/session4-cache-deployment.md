# Session 4 Cache and Deployment Notes

## Overview

In this laboratory session, the Laravel and Vue task management application was extended with Redis caching and Docker-based deployment. The application now runs with Docker Compose and includes four main services: Nginx frontend, Laravel backend, PostgreSQL database, and Redis cache.

The application is reachable at:

http://127.0.0.1:8080

## Cached Data

The backend caches the task list endpoint using the cache key:

tasks.index

This key stores the result of the GET /api/tasks endpoint. The purpose of caching this endpoint is to reduce repeated database reads when the task list has not changed.

The cache is created in the index method of TaskController by using Laravel Cache::remember.

## Cache Invalidation

The cache must be cleared whenever task data changes. For this reason, the store, update, and destroy methods call:

Cache::forget('tasks.index')

This ensures that when a task is created, updated, or deleted, the old cached task list is removed. The next GET /api/tasks request creates a fresh cache entry.

## Purpose of Redis

Redis is used as the cache storage for the Laravel backend. It stores temporary key-value data, such as the cached task list. In this project, Laravel connects to Redis through the Predis client.

## Purpose of Nginx

Nginx serves the built Vue frontend files and works as a reverse proxy for backend API requests. Requests to /api/ are forwarded to the Laravel backend container.

The /health endpoint is handled by Nginx and returns ok. The /api/health endpoint is forwarded to Laravel and returns a JSON backend health response.

## Docker Compose Services

The Docker Compose stack includes:

- web: Nginx frontend service
- backend: Laravel backend service
- db: PostgreSQL database service
- redis: Redis cache service

All services were started with Docker Compose and verified with health checks.

## Verification Commands

The stack was built and started with:

docker compose build
docker compose up -d
docker compose ps

Database migrations and seed data were applied with:

docker compose exec backend php artisan migrate --force
docker compose exec backend php artisan db:seed --force

Health checks were verified with:

curl http://127.0.0.1:8080/health
curl http://127.0.0.1:8080/api/health
docker compose ps

The Nginx health endpoint returned ok, the Laravel health endpoint returned JSON, and all Docker services were healthy.

## Redis Verification

Redis connectivity was verified with:

docker compose exec redis redis-cli PING

The result was:

PONG

Redis cache population was verified with:

docker compose exec redis redis-cli -n 1 DBSIZE
curl http://127.0.0.1:8080/api/tasks
docker compose exec redis redis-cli -n 1 DBSIZE

Before the task endpoint was called, Redis DB 1 had no cache entry. After GET /api/tasks was called, Redis DB 1 contained one cache entry.

The cache key was checked with:

docker compose exec redis redis-cli -n 1 KEYS "*"

The key included:

laravel-database-laravel-cache-tasks.index

## Cache Invalidation Test

A POST request was used to create a new task and verify cache invalidation:

curl -X POST http://127.0.0.1:8080/api/tasks -H "Content-Type: application/json" -d "{\"album_number\":\"78745\",\"title\":\"Cache invalidation proof\",\"description\":\"POST request clears tasks.index cache\",\"status\":\"todo\",\"priority\":\"medium\"}"

After the POST request, the task was created successfully and the cache was invalidated. A later GET /api/tasks request created the cache again.

## Cold and Warm Read Check

The Redis cache database was cleared first:

docker compose exec redis redis-cli -n 1 FLUSHDB

Then the task endpoint was tested twice:

time curl -s http://127.0.0.1:8080/api/tasks > /dev/null
time curl -s http://127.0.0.1:8080/api/tasks > /dev/null

Observed results:

Cold read: real 0m0.142s
Warm read: real 0m0.144s

The times were close because the dataset is small and the application runs locally. However, Redis cache behavior was confirmed with DBSIZE and cache key checks.

## Conclusion

The project was successfully extended with Redis caching, Docker Compose deployment, Nginx reverse proxy configuration, PostgreSQL persistence, and health checks. The backend task list endpoint now uses cache-aside reads, and the cache is explicitly invalidated when task data changes.
