# Phase 2 API Testing Guide

## Prerequisites
1. XAMPP/WAMP running with Apache and MySQL
2. Database schema imported: `phase2_schema.sql`
3. Existing CMS database with categories and articles

---

## Testing with cURL (Windows PowerShell)

### Test 1: Register Guest User Token
```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/guest/register-token.php `
  -H "Content-Type: application/json" `
  -d '{\"device_type\":\"Android\",\"os\":\"Android 12\",\"platform\":\"app\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "Token generated successfully",
  "data": {
    "browser_token": "VKN_USER_...",
    "session_id": "SESSION_...",
    "message": "Guest user registered successfully"
  }
}
```

**Copy the `browser_token` for next tests!**

---

### Test 2: Get Categories List
```powershell
curl http://localhost/vishwakannadanaadi-public/api/categories/list.php
```

**Expected Response**:
```json
{
  "success": true,
  "data": {
    "categories": [
      {"id": 1, "name": "Politics", "slug": "politics"},
      ...
    ],
    "total": 5
  }
}
```

**Copy category IDs for next test!**

---

### Test 3: Save Category Preferences
Replace `YOUR_TOKEN` with token from Test 1:

```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/guest/save-categories.php `
  -H "Content-Type: application/json" `
  -d '{\"browser_token\":\"YOUR_TOKEN\",\"category_ids\":[1,2,3],\"is_initial\":true,\"platform\":\"app\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "Category preferences saved successfully",
  "data": {
    "categories_saved": 3,
    "is_initial_selection": true
  }
}
```

---

### Test 4: Get Personalized Feed
Replace `YOUR_TOKEN`:

```powershell
curl "http://localhost/vishwakannadanaadi-public/api/articles/feed.php?browser_token=YOUR_TOKEN&page=1&limit=10"
```

**Expected Response**:
```json
{
  "success": true,
  "data": {
    "articles": [...],
    "page": 1,
    "limit": 10,
    "total": 10,
    "recommendation_type": "initial_preferences",
    "category_weights": {...}
  }
}
```

**Copy an article ID for next tests!**

---

### Test 5: Log Article View
Replace `YOUR_TOKEN` and `ARTICLE_ID`:

```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/articles/view.php `
  -H "Content-Type: application/json" `
  -d '{\"browser_token\":\"YOUR_TOKEN\",\"article_id\":ARTICLE_ID,\"platform\":\"app\",\"device_type\":\"Android\",\"os\":\"Android 12\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "Article view logged successfully",
  "data": {
    "article_id": 1,
    "view_count": 125
  }
}
```

---

### Test 6: Like Article
Replace `YOUR_TOKEN` and `ARTICLE_ID`:

```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/articles/like.php `
  -H "Content-Type: application/json" `
  -d '{\"browser_token\":\"YOUR_TOKEN\",\"article_id\":ARTICLE_ID,\"action\":\"like\",\"platform\":\"app\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "Article liked successfully",
  "data": {
    "article_id": 1,
    "action": "like",
    "like_count": 86,
    "is_liked": true
  }
}
```

---

### Test 7: User Registration
```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/user/register.php `
  -H "Content-Type: application/json" `
  -d '{\"name\":\"Test User\",\"email\":\"test@example.com\",\"password\":\"password123\",\"browser_token\":\"YOUR_TOKEN\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user_id": 1,
    "name": "Test User",
    "email": "test@example.com",
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

**Copy the JWT `token` for authenticated requests!**

---

### Test 8: User Login
```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/user/login.php `
  -H "Content-Type: application/json" `
  -d '{\"email\":\"test@example.com\",\"password\":\"password123\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user_id": 1,
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  }
}
```

---

### Test 9: Central Activity Logging
Replace `YOUR_TOKEN`:

```powershell
curl -X POST http://localhost/vishwakannadanaadi-public/api/logging/track.php `
  -H "Content-Type: application/json" `
  -d '{\"browser_token\":\"YOUR_TOKEN\",\"action_type\":\"app_open\",\"platform\":\"app\",\"device_type\":\"Android\",\"os\":\"Android 12\"}'
```

**Expected Response**:
```json
{
  "success": true,
  "message": "Activity logged successfully",
  "data": {
    "log_id": 12345,
    "action_type": "app_open",
    "session_id": "SESSION_..."
  }
}
```

---

## Database Verification

After running tests, verify data in MySQL:

```sql
-- Check guest users
SELECT * FROM browser_users ORDER BY created_at DESC LIMIT 5;

-- Check category preferences
SELECT * FROM user_category_preferences ORDER BY created_at DESC LIMIT 10;

-- Check user activity log
SELECT * FROM user_log ORDER BY created_at DESC LIMIT 20;

-- Check article likes
SELECT * FROM article_likes ORDER BY created_at DESC LIMIT 10;

-- Check article view/like counts
SELECT id, title, view_count, like_count FROM articles ORDER BY created_at DESC LIMIT 10;

-- Check registered users
SELECT * FROM unique_users ORDER BY created_at DESC LIMIT 5;
```

---

## Testing with Postman

### Import Collection
1. Open Postman
2. Create new collection: "VKN Phase 2 APIs"
3. Add requests for each endpoint above
4. Use environment variables:
   - `{{base_url}}` = `http://localhost/vishwakannadanaadi-public/api`
   - `{{browser_token}}` = Token from registration
   - `{{jwt_token}}` = Token from login

### Example Postman Request
**GET Personalized Feed**:
- Method: GET
- URL: `{{base_url}}/articles/feed.php?browser_token={{browser_token}}&page=1&limit=10`
- Headers: None required

---

## Common Errors & Solutions

### Error: "Database connection failed"
**Solution**: Check `api/config/database.php` credentials

### Error: "Method not allowed"
**Solution**: Ensure using correct HTTP method (GET/POST)

### Error: "Missing required fields"
**Solution**: Check request body has all required fields

### Error: "Invalid JSON input"
**Solution**: Verify JSON syntax in request body

### Error: "Article not found or not published"
**Solution**: Use article ID from existing published articles

### Error: "Article already liked"
**Solution**: This is expected - duplicate prevention working correctly

---

## Performance Testing

### Test Recommendation Engine Performance
```sql
-- Insert 1000 test log entries
INSERT INTO user_log (user_type, browser_token, action_type, article_id, category_id, platform, session_id)
SELECT 
    'guest',
    'VKN_USER_PERF_TEST',
    'article_view',
    FLOOR(1 + RAND() * 100),
    FLOOR(1 + RAND() * 5),
    'app',
    CONCAT('SESSION_', UUID())
FROM 
    (SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) t1,
    (SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) t2,
    (SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) t3,
    (SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) t4
LIMIT 1000;

-- Test feed API performance
-- Should return in < 500ms even with 1000 log entries
```

---

## Next Steps

1. ✅ Test all API endpoints
2. ✅ Verify database entries
3. ✅ Check recommendation algorithm
4. 🎯 Build React Native app
5. 🎯 Integrate APIs with mobile app
6. 🎯 Test end-to-end user flows
