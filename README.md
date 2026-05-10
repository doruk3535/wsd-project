
## Project 5 – API Versioning and Standardization

### API Version

Current API version:

/api/78741/v1

Task endpoints:

GET /api/78741/v1/tasks  
POST /api/78741/v1/tasks  
GET /api/78741/v1/tasks/{id}  
PATCH /api/78741/v1/tasks/{id}  
PUT /api/78741/v1/tasks/{id}  
DELETE /api/78741/v1/tasks/{id}

Health endpoint:

GET /api/health

### Standard Response Format

Successful task list response:

{
  "items": []
}

Standard error response:

{
  "error": {
    "status": 404,
    "message": "Resource not found",
    "path": "/api/78741/v1/tasks/99999"
  }
}

### Status Codes

200 OK – successful read or update  
201 Created – resource created  
204 No Content – resource deleted  
404 Not Found – missing resource  
422 Unprocessable Content – validation error  

### Validation Errors

Validation errors return a consistent JSON structure with status 422. For example, sending an empty POST request returns missing field messages for required fields such as album_number and title.

### Cache Behavior

Redis caching still works after API versioning. The GET /api/78741/v1/tasks endpoint populates the Redis cache, and create/update/delete operations invalidate the cached task list.

## Project 6 – URL Shortener Module

The project now includes a simple URL shortener module.

### Current endpoints

POST /api/78741/v1/short-links  
GET /api/78741/v1/short-links  
GET /api/78741/v1/short-links/{id}  
GET /r/{code}

### Technical design

The module uses PostgreSQL for persistent storage, Redis for caching the list endpoint, and Base62 encoding for generating short codes from numeric database IDs.

The redirect endpoint uses HTTP 302 Found and forwards the user from /r/{code} to the original long URL. Each successful redirect increments click_count.

## Project 7 – Restaurant Nearby Search Module

The project now includes a restaurant API with nearby search.

### Current endpoints

GET /api/78741/v1/restaurants  
POST /api/78741/v1/restaurants  
GET /api/78741/v1/restaurants/{restaurant}  
PATCH /api/78741/v1/restaurants/{restaurant}  
DELETE /api/78741/v1/restaurants/{restaurant}  
GET /api/78741/v1/restaurants/nearby?lat=50.2649&lng=19.0238&radius=10

### Technical design

The module stores restaurants in PostgreSQL with latitude and longitude values. The nearby endpoint uses the Haversine formula to calculate distance between the user location and each restaurant.

Redis is used to cache nearby search results for repeated read-heavy queries. Restaurant create, update, and delete operations flush the cache to avoid stale results.

The restaurants/nearby route is registered before the restaurants resource route so Laravel does not interpret nearby as a restaurant ID.
