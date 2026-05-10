# Session 7 – Restaurant Nearby Search Module

## Purpose of the module

This module adds a restaurant API and a nearby search endpoint. Users can store restaurants with latitude and longitude, then search for restaurants within a selected radius.

## Functional requirements

The system allows creating, listing, showing, updating, and deleting restaurants.
Each restaurant stores name, latitude, longitude, category, rating, and album number.
The nearby endpoint accepts latitude, longitude, and radius.
The backend calculates distances between the user location and restaurants.
The system returns only restaurants inside the selected radius.
The results are sorted by distance.

## Non-functional requirements

The nearby search should be fast.
Repeated nearby searches should use Redis cache.
The API should return consistent JSON responses.
The system should use correct HTTP status codes.
The route order must prevent nearby from being interpreted as a restaurant ID.

## Haversine distance calculation

The nearby endpoint uses the Haversine formula. This formula calculates the approximate distance between two geographical points using latitude and longitude. It is useful for proximity search because restaurant relevance depends on physical distance from the user.

## Redis cache

The nearby endpoint stores repeated search results in Redis for 60 seconds. This avoids recalculating the same distance query repeatedly. When restaurant data changes, the cache is flushed.

## Endpoints

GET /api/78741/v1/restaurants
POST /api/78741/v1/restaurants
GET /api/78741/v1/restaurants/{restaurant}
PATCH /api/78741/v1/restaurants/{restaurant}
DELETE /api/78741/v1/restaurants/{restaurant}
GET /api/78741/v1/restaurants/nearby?lat=50.2649&lng=19.0238&radius=10

## Testing evidence

The implementation was tested with successful restaurant creation, list retrieval, nearby search, Redis cache verification, validation error handling, and delete operation.

Successful POST request returned 201 Created.
GET list request returned 200 OK.
Nearby search returned restaurants with distance_km.
Invalid latitude returned 422 validation error.
DELETE request returned 204 No Content.
Redis DBSIZE confirmed that nearby search results were cached.
