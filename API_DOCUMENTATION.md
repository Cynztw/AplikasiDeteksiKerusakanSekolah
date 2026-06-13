# API Documentation - SMARTFIX

## Authentication

Semua endpoint (kecuali login/register) memerlukan token JWT dalam header:

```
Authorization: Bearer <token>
```

## Endpoints

### Authentication

#### POST /api/auth/login
Login user

**Request:**
```json
{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@smartfix.local",
            "role": "admin"
        }
    }
}
```

#### POST /api/auth/register
Register user baru

**Request:**
```json
{
    "name": "Student Name",
    "email": "student@smartfix.local",
    "password": "password123",
    "role": "student"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Registration successful",
    "data": {
        "user_id": 5,
        "email": "student@smartfix.local"
    }
}
```

#### POST /api/auth/logout
Logout user

**Response:**
```json
{
    "success": true,
    "message": "Logout successful"
}
```

### Reports

#### GET /api/reports
List semua reports (dengan filter opsional)

**Query Parameters:**
- `status` - Filter by status (pending, in_progress, completed)
- `page` - Halaman (default: 1)
- `limit` - Items per page (default: 10)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Pemanas Air Rusak",
            "description": "Pemanas air di kamar mandi tidak panas",
            "status": "pending",
            "priority": "high",
            "reported_by": {
                "id": 2,
                "name": "Budi Santoso",
                "email": "budi@smartfix.local"
            },
            "assigned_to": null,
            "created_at": "2024-01-15T10:30:00Z",
            "updated_at": "2024-01-15T10:30:00Z"
        }
    ],
    "pagination": {
        "page": 1,
        "limit": 10,
        "total": 25
    }
}
```

#### POST /api/reports
Create report baru

**Request:**
```json
{
    "title": "Kaca Pecah",
    "description": "Kaca pintu kamar 101 pecah",
    "location": "Kamar 101",
    "category": "glass",
    "priority": "high",
    "evidence": ["uploaded_file_1.jpg"]
}
```

**Response:**
```json
{
    "success": true,
    "message": "Report created successfully",
    "data": {
        "id": 26,
        "title": "Kaca Pecah",
        "status": "pending"
    }
}
```

#### GET /api/reports/:id
Get detail report

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Pemanas Air Rusak",
        "description": "Pemanas air di kamar mandi tidak panas",
        "location": "Kamar 102",
        "category": "plumbing",
        "priority": "high",
        "status": "in_progress",
        "evidence": [
            {
                "id": 1,
                "filename": "evidence_1.jpg",
                "url": "/public/uploads/evidence/evidence_1.jpg"
            }
        ],
        "timeline": [
            {
                "timestamp": "2024-01-15T10:30:00Z",
                "action": "Report created",
                "by": "Budi Santoso"
            },
            {
                "timestamp": "2024-01-15T11:00:00Z",
                "action": "Assigned to",
                "by": "Admin",
                "assigned_to": "Teknisi Listrik"
            }
        ]
    }
}
```

#### PUT /api/reports/:id
Update report

**Request:**
```json
{
    "title": "Pemanas Air Rusak - Update",
    "status": "in_progress",
    "assigned_to": 3,
    "notes": "Mulai perbaikan hari ini"
}
```

#### DELETE /api/reports/:id
Delete report (admin only)

### Users

#### GET /api/users
List users (admin only)

**Query Parameters:**
- `role` - Filter by role
- `status` - Filter by status (active, inactive)

#### POST /api/users
Create user baru (admin only)

#### PUT /api/users/:id
Update user profile

**Request:**
```json
{
    "name": "Updated Name",
    "phone": "08123456789",
    "department": "Maintenance"
}
```

#### DELETE /api/users/:id
Delete user (admin only)

### Categories

#### GET /api/categories
List all maintenance categories

**Response:**
```json
{
    "success": true,
    "data": [
        {"id": 1, "name": "Electrical", "icon": "⚡"},
        {"id": 2, "name": "Plumbing", "icon": "🔧"},
        {"id": 3, "name": "Glass/Windows", "icon": "🪟"},
        {"id": 4, "name": "HVAC", "icon": "❄️"},
        {"id": 5, "name": "Furniture", "icon": "🛋️"},
        {"id": 6, "name": "Doors/Locks", "icon": "🚪"},
        {"id": 7, "name": "Others", "icon": "📋"}
    ]
}
```

### Statistics

#### GET /api/statistics
Get dashboard statistics (admin only)

**Response:**
```json
{
    "success": true,
    "data": {
        "total_reports": 150,
        "pending": 23,
        "in_progress": 12,
        "completed": 115,
        "total_users": 45,
        "average_resolution_time": "2.5 days",
        "priority_distribution": {
            "urgent": 5,
            "high": 18,
            "medium": 45,
            "low": 82
        }
    }
}
```

## Error Responses

### 400 Bad Request
```json
{
    "success": false,
    "message": "Validation error",
    "errors": {
        "email": "Email is required",
        "password": "Password must be at least 8 characters"
    }
}
```

### 401 Unauthorized
```json
{
    "success": false,
    "message": "Invalid credentials or token expired"
}
```

### 403 Forbidden
```json
{
    "success": false,
    "message": "You don't have permission to access this resource"
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Resource not found"
}
```

### 500 Server Error
```json
{
    "success": false,
    "message": "Internal server error",
    "error": "Detailed error message (production: hidden)"
}
```

## Rate Limiting

- API dibatasi pada 100 requests per minute per IP
- Rate limit info tersedia di response headers:
  - `X-RateLimit-Limit`: 100
  - `X-RateLimit-Remaining`: 95
  - `X-RateLimit-Reset`: 1705309200

## Pagination

Default pagination adalah 10 items per page. Ubah dengan query parameter `limit` (max 100).

Response pagination format:
```json
{
    "pagination": {
        "page": 1,
        "limit": 10,
        "total": 150,
        "pages": 15
    }
}
```

## File Upload

Upload evidence untuk reports menggunakan `multipart/form-data`:

```bash
curl -X POST http://localhost/SMARTFIX/api/reports/1/evidence \
  -H "Authorization: Bearer <token>" \
  -F "file=@evidence.jpg"
```

File size limit: 5MB per file
Format yang didukung: JPG, PNG, GIF, PDF

## Webhook Events

Subscribe ke webhook untuk real-time updates:

```
POST /api/webhooks/subscribe

{
    "url": "https://your-app.com/webhook",
    "events": ["report.created", "report.updated", "report.completed"]
}
```

Events:
- `report.created` - Report baru dibuat
- `report.updated` - Report diupdate
- `report.assigned` - Report di-assign
- `report.completed` - Report selesai
- `comment.added` - Komentar ditambahkan
- `user.created` - User baru dibuat

## Rate Limits & Best Practices

1. **Caching**: Cache GET requests untuk 5 menit
2. **Pagination**: Selalu gunakan pagination untuk list endpoints
3. **Compression**: Request besar akan di-gzip
4. **Retry**: Gunakan exponential backoff untuk retry (3x retry recommended)
5. **Timeout**: Set timeout minimum 30 detik untuk request

## SDK/Libraries

### JavaScript/Node.js
```javascript
const smartfix = require('smartfix-sdk');

const client = new smartfix.Client({
    apiKey: 'your-api-key',
    baseUrl: 'http://localhost/SMARTFIX/api'
});

// Login
const auth = await client.auth.login('user@example.com', 'password');

// Get reports
const reports = await client.reports.list({
    status: 'pending',
    page: 1
});

// Create report
const report = await client.reports.create({
    title: 'Issue Title',
    description: 'Issue Description'
});
```

### Python
```python
from smartfix import SmartfixClient

client = SmartfixClient(
    api_key='your-api-key',
    base_url='http://localhost/SMARTFIX/api'
)

# Login
auth = client.auth.login('user@example.com', 'password')

# Get reports
reports = client.reports.list(status='pending', page=1)

# Create report
report = client.reports.create(
    title='Issue Title',
    description='Issue Description'
)
```

## Version History

### v1.0.0 (Current)
- Initial release
- Basic CRUD operations
- JWT authentication
- File upload support
- Webhook support

---

**API Base URL**: `http://localhost/SMARTFIX/api`  
**Version**: 1.0.0  
**Last Updated**: January 2024
