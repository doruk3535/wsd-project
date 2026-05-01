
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
