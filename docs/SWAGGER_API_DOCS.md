# TalentHub API Documentation with Swagger

## Overview
This document provides information about the auto-generated API documentation using L5-Swagger for the TalentHub platform.

## Access Documentation

### Main Documentation UI
- **V1 API**: http://localhost/api/documentation
- **V2 API**: http://localhost/api/documentation/v2

### JSON/YAML Endpoints
- **V1 JSON**: http://localhost/api/documentation/docs.json
- **V2 JSON**: http://localhost/api/documentation/v2/docs.json

## Authentication in Swagger UI

### How to Authenticate
1. Go to http://localhost/api/documentation
2. Click the "Authorize" button (lock icon) at the top right
3. Enter your Bearer token in the format: `Bearer {your-token}`
4. Click "Authorize"
5. Now you can test protected endpoints

### Getting Authentication Tokens

#### Admin Token
```bash
curl -X POST http://localhost/api/v1/admin/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@talenthub.com",
    "password": "password"
  }'
```

#### Customer Token
```bash
curl -X POST http://localhost/api/v1/customer/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "customer@example.com",
    "password": "password"
  }'
```

## API Structure

### Authentication Endpoints
- `POST /api/v1/admin/login` - Admin login
- `POST /api/v1/customer/login` - Customer login
- `POST /api/v1/instructor/login` - Instructor login
- `POST /api/v1/vendor/login` - Vendor login

### Protected Endpoints
All protected endpoints require Bearer authentication:
```
Authorization: Bearer {token}
```

## Swagger Annotations Examples

### Controller Level Annotations
```php
/**
 * @OA\Info(
 *     title="TalentHub API",
 *     version="1.0.0",
 *     description="AI-Powered Resume Builder with Job Marketplace and LMS"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
```

### Method Level Annotations
```php
/**
 * @OA\Post(
 *     path="/api/v1/admin/login",
 *     tags={"Admin Authentication"},
 *     summary="Admin login",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email", "password"},
 *             @OA\Property(property="email", type="string", format="email"),
 *             @OA\Property(property="password", type="string", format="password")
 *         )
 *     ),
 *     @OA\Response(response=200, description="Login successful"),
 *     @OA\Response(response=401, description="Invalid credentials")
 * )
 */
```

### Schema Definitions
```php
/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email")
 * )
 */
```

## API Tags Organization

### Authentication Tags
- **Admin Authentication** - Admin login/logout/profile
- **Customer Authentication** - Customer login/logout/profile
- **Instructor Authentication** - Instructor login/logout/profile
- **Vendor Authentication** - Vendor login/logout/profile

### Service Tags
- **Admin Management** - User management, analytics, system admin
- **Customer Services** - Resume building, job applications, learning
- **Instructor Services** - Course management, student tracking, earnings
- **Vendor Services** - Job posting, candidate management, hiring

## Response Format Examples

### Success Response
```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "errors": null,
  "meta": {
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "request_id": "unique-request-id",
    "version": "v1"
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Validation failed",
  "data": null,
  "errors": {
    "email": ["The email field is required."]
  },
  "meta": {
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "request_id": "unique-request-id",
    "version": "v1"
  }
}
```

### Paginated Response
```json
{
  "success": true,
  "message": "Success",
  "data": [
    {"id": 1, "name": "Item 1"},
    {"id": 2, "name": "Item 2"}
  ],
  "errors": null,
  "meta": {
    "timestamp": "2024-01-01T00:00:00.000000Z",
    "request_id": "unique-request-id",
    "version": "v1",
    "pagination": {
      "current_page": 1,
      "last_page": 10,
      "per_page": 15,
      "total": 150,
      "from": 1,
      "to": 15,
      "has_more_pages": true
    }
  }
}
```

## Testing Endpoints in Swagger UI

### 1. Authentication Flow
1. Use login endpoint to get token
2. Copy the token from response
3. Click "Authorize" button
4. Enter token with "Bearer " prefix
5. Test protected endpoints

### 2. Common Parameters
- **page**: Page number for pagination
- **per_page**: Items per page (max 100)
- **search**: Search term for filtering
- **sort_by**: Field to sort by
- **sort_order**: asc or desc

### 3. File Uploads
For endpoints that accept file uploads:
- Use multipart/form-data content type
- Upload files through Swagger UI file picker

## Versioning

### V1 API (Current)
- Base path: `/api/v1/`
- Documentation: `/api/documentation`
- Features: Full authentication, CRUD operations, file uploads

### V2 API (Future)
- Base path: `/api/v2/`
- Documentation: `/api/documentation/v2`
- Features: Enhanced features, improved performance

## Configuration

### L5-Swagger Config
Located at `config/l5-swagger.php`:

```php
'documentations' => [
    'v1' => [
        'api' => [
            'title' => 'TalentHub API V1',
            'version' => 'v1',
        ],
        'routes' => [
            'api' => 'api/documentation',
            'docs' => 'api/documentation/docs.json',
        ],
        'paths' => [
            'docs' => storage_path('api-docs/v1'),
            'annotations' => [
                app_path(),
                base_path('routes'),
            ],
        ],
    ],
]
```

### Security Configuration
```php
'security_definitions' => [
    'bearerAuth' => [
        'type' => 'http',
        'scheme' => 'bearer',
        'bearerFormat' => 'JWT',
    ],
],
```

## Development Workflow

### 1. Adding New Endpoints
1. Create controller method with Swagger annotations
2. Add route in appropriate route file
3. Run `php artisan l5-swagger:generate`
4. Test in Swagger UI

### 2. Updating Documentation
1. Modify annotations in controllers/resources
2. Run `php artisan l5-swagger:generate`
3. Refresh Swagger UI

### 3. Schema Definitions
1. Add @OA\Schema annotations to Resources
2. Reference schemas in controller annotations
3. Regenerate documentation

## Best Practices

### 1. Annotation Organization
- Keep main API info in base Controller
- Group related endpoints with tags
- Use consistent naming conventions

### 2. Response Documentation
- Document all possible response codes
- Include example responses
- Use schema references for consistency

### 3. Parameter Documentation
- Document all query parameters
- Include examples and constraints
- Specify required vs optional parameters

### 4. Security Documentation
- Clearly mark protected endpoints
- Document authentication requirements
- Include authorization examples

## Troubleshooting

### Common Issues

1. **Documentation not generating**
   ```bash
   php artisan config:clear
   php artisan l5-swagger:generate
   ```

2. **Annotations not recognized**
   - Check annotation syntax
   - Ensure proper namespacing
   - Verify file paths in config

3. **Authentication not working**
   - Check token format (Bearer prefix)
   - Verify token is valid and not expired
   - Ensure proper security scheme configuration

### Debug Commands
```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Regenerate documentation
php artisan l5-swagger:generate

# Check routes
php artisan route:list --path=api
```

## Production Considerations

### 1. Security
- Disable auto-generation in production
- Use HTTPS for all API calls
- Implement proper CORS policies

### 2. Performance
- Cache generated documentation
- Use CDN for static assets
- Implement rate limiting

### 3. Documentation Updates
- Version control documentation changes
- Use CI/CD for automatic generation
- Maintain changelog for API versions

## Integration Examples

### JavaScript/Axios
```javascript
// Login
const response = await axios.post('/api/v1/customer/login', {
  email: 'customer@example.com',
  password: 'password'
});

// Use token for authenticated requests
const token = response.data.data.token;
axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

// Make authenticated request
const resumes = await axios.get('/api/v1/customer/resumes');
```

### PHP/Guzzle
```php
$client = new GuzzleHttp\Client();

// Login
$response = $client->post('http://localhost/api/v1/customer/login', [
    'json' => [
        'email' => 'customer@example.com',
        'password' => 'password'
    ]
]);

$token = json_decode($response->getBody())->data->token;

// Authenticated request
$response = $client->get('http://localhost/api/v1/customer/resumes', [
    'headers' => [
        'Authorization' => 'Bearer ' . $token
    ]
]);
```

This comprehensive documentation system provides developers with interactive API testing capabilities and detailed endpoint documentation for the TalentHub platform.