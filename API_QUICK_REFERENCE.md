# Phase 2 Backend APIs - Quick Reference

## API Endpoints Summary

| Endpoint | Method | Purpose | Auth Required |
|----------|--------|---------|---------------|
| `/api/guest/register-token.php` | POST | Generate guest user token | No |
| `/api/guest/save-categories.php` | POST | Save category preferences | Token/User ID |
| `/api/user/register.php` | POST | Register new user | No |
| `/api/user/login.php` | POST | User login | No |
| `/api/categories/list.php` | GET | Get all categories | No |
| `/api/articles/feed.php` | GET | Personalized article feed | Token/User ID |
| `/api/articles/view.php` | POST | Log article view | Token/User ID |
| `/api/articles/like.php` | POST | Like/unlike article | Token/User ID |
| `/api/logging/track.php` | POST | Log any user action | Token/User ID |

## Quick Test Commands

### 1. Register Guest Token
```bash
curl -X POST http://localhost/vishwakannadanaadi-public/api/guest/register-token.php \
  -H "Content-Type: application/json" \
  -d '{"device_type":"Android","os":"Android 12","platform":"app"}'
```

### 2. Get Categories
```bash
curl http://localhost/vishwakannadanaadi-public/api/categories/list.php
```

### 3. Save Categories
```bash
curl -X POST http://localhost/vishwakannadanaadi-public/api/guest/save-categories.php \
  -H "Content-Type: application/json" \
  -d '{"browser_token":"YOUR_TOKEN","category_ids":[1,2,3],"is_initial":true}'
```

### 4. Get Feed
```bash
curl "http://localhost/vishwakannadanaadi-public/api/articles/feed.php?browser_token=YOUR_TOKEN&page=1&limit=10"
```

### 5. View Article
```bash
curl -X POST http://localhost/vishwakannadanaadi-public/api/articles/view.php \
  -H "Content-Type: application/json" \
  -d '{"browser_token":"YOUR_TOKEN","article_id":1,"platform":"app"}'
```

### 6. Like Article
```bash
curl -X POST http://localhost/vishwakannadanaadi-public/api/articles/like.php \
  -H "Content-Type: application/json" \
  -d '{"browser_token":"YOUR_TOKEN","article_id":1,"action":"like"}'
```

## Database Tables

- `browser_users` - Guest user tokens
- `unique_users` - Registered users
- `user_log` - All user interactions
- `user_category_preferences` - Category selections
- `article_likes` - Article likes (modified)

## Files Created

**Total**: 16 files (15 PHP + 1 SQL)

**Config**: `database.php`, `cors.php`
**Utils**: `response.php`, `token.php`, `auth.php`
**APIs**: 10 endpoint files

See `PHASE2_IMPLEMENTATION_SUMMARY.md` for complete documentation.
