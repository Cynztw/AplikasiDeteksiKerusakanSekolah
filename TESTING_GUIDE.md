# SMARTFIX - Testing & Verification Guide

## Pre-Launch Checklist

### Infrastructure ✓
- [ ] Database created dan schema imported
- [ ] All folder structure created
- [ ] File permissions set correctly
- [ ] config/database.php configured
- [ ] config/constants.php set to correct DB_DRIVER

### Authentication ✓
- [ ] Login page accessible
- [ ] Can login with admin@smartfix.local / admin123
- [ ] Can login with budi@smartfix.local / student123
- [ ] Can login with teknisi.listrik@smartfix.local / maint123
- [ ] Logout works properly
- [ ] Expired session redirects to login
- [ ] Invalid credentials show error message

### Student Features ✓
- [ ] Dashboard loads correctly
- [ ] KPI cards show correct data
- [ ] Can create new report
- [ ] Report form validates required fields
- [ ] File upload works (JPG, PNG)
- [ ] Report appears in "My Reports"
- [ ] Can view report detail
- [ ] Can rate completed report
- [ ] Leaderboard displays top contributors
- [ ] Can change password
- [ ] Points awarded for valid report

### Admin Features ✓
- [ ] Admin dashboard loads
- [ ] Statistics show correct counts
- [ ] Can view all reports
- [ ] Can filter reports by status/priority
- [ ] Can verify report
- [ ] Can reject report with reason
- [ ] Can view heatmap
- [ ] Can view repeated damage analysis
- [ ] Can manage locations
- [ ] Can manage categories
- [ ] Can manage staff
- [ ] Change password works

### Maintenance Features ✓
- [ ] Dashboard shows assigned tasks
- [ ] Can view task detail
- [ ] Can start repair (status changes)
- [ ] Can upload before photo
- [ ] Can upload after photo
- [ ] Can add notes
- [ ] Can complete task
- [ ] Can change password

### UI/UX ✓
- [ ] All pages responsive (test on mobile)
- [ ] Dark mode toggle works
- [ ] Dark mode preference persists
- [ ] All buttons have proper styling
- [ ] Forms have validation feedback
- [ ] Alerts display properly
- [ ] Tables are readable
- [ ] Navigation works on all pages
- [ ] Sidebar collapses on mobile

### Security ✓
- [ ] CSRF tokens in all POST forms
- [ ] Cannot bypass role restrictions
- [ ] Student cannot access admin pages
- [ ] Maintenance cannot access student reports
- [ ] No sensitive data in URLs
- [ ] Passwords are hashed (not plaintext)
- [ ] Session timeout works
- [ ] SQL injection prevention (test with special chars)

### Database ✓
- [ ] All tables created
- [ ] Sample data loaded
- [ ] Foreign keys working
- [ ] Cascading deletes work
- [ ] No orphaned records
- [ ] Constraints are enforced

### File Operations ✓
- [ ] File upload works
- [ ] File size limits enforced
- [ ] File type validation works
- [ ] Uploaded files accessible
- [ ] Files deleted when report deleted
- [ ] No directory traversal possible

### API/AJAX ✓
- [ ] Get subcategories AJAX works
- [ ] Submit rating AJAX works
- [ ] Start repair AJAX works
- [ ] Verify report AJAX works
- [ ] Reject report AJAX works
- [ ] No console errors
- [ ] Responses are valid JSON

## Manual Testing Scenarios

### Scenario 1: Complete Report Flow
```
1. Login as student (budi@smartfix.local)
2. Click "Create Report"
3. Fill form:
   - Location: Kamar 101
   - Category: Listrik
   - Subcategory: Lampu Mati
   - Title: "Lampu Ruang Kelas Rusak"
   - Description: "Lampu depan tidak menyala"
   - Upload: test image
4. Click Submit
5. Verify report appears in "My Reports"
6. Check points awarded (should be +10)
7. Logout
```

### Scenario 2: Admin Verification
```
1. Login as admin (admin@smartfix.local)
2. Go to "Kelola Laporan"
3. Find the report from Scenario 1
4. Click "Verifikasi" button
5. Verify status changes to "Diproses"
6. Check student receives notification
7. Verify report auto-assigned to maintenance team
```

### Scenario 3: Maintenance Completion
```
1. Login as maintenance (teknisi.listrik@smartfix.local)
2. Check "Dashboard" - should show 1 active task
3. Click on the task
4. Click "Mulai Perbaikan"
5. Verify status changes to "Perbaikan"
6. Upload before photo
7. Upload after photo
8. Add notes: "Lampu sudah diganti"
9. Click "Selesaikan Task"
10. Verify status changes to "Selesai"
```

### Scenario 4: Student Rating
```
1. Login as student (budi@smartfix.local)
2. Go to "My Reports"
3. Click on completed report
4. Fill rating form:
   - Rating: 5 stars
   - Comment: "Sangat cepat, terima kasih"
5. Submit
6. Verify points awarded (+5)
7. Check rating appears in report detail
```

### Scenario 5: Leaderboard
```
1. Login as student
2. Click "Leaderboard"
3. Verify:
   - Budi Santoso (who reported) appears
   - Points displayed correctly
   - Ranking correct (1st, 2nd, etc.)
4. Check top 3 have medals (🥇🥈🥉)
```

### Scenario 6: Dark Mode
```
1. Open any page
2. Click theme toggle button (top-right)
3. Verify page changes to dark mode
4. Check colors look correct
5. Refresh page - dark mode should persist
6. Click toggle again
7. Verify back to light mode
8. Refresh - light mode should persist
9. Test on multiple pages
```

### Scenario 7: Mobile Responsive
```
1. Open application in browser
2. Press F12 (Developer Tools)
3. Toggle Device Toolbar
4. Test devices:
   - iPhone 12 (390x844)
   - iPad (768x1024)
   - Desktop (1920x1080)
5. Verify:
   - Sidebar collapses
   - Text readable
   - Forms work properly
   - Buttons clickable
   - No horizontal scrolling
```

### Scenario 8: Error Handling
```
1. Try SQL injection in search: ' OR '1'='1
   - Should be escaped/safe
2. Try invalid file upload (exe, zip)
   - Should be rejected
3. Try file > 10MB
   - Should be rejected
4. Try accessing /admin/ directly as student
   - Should redirect to dashboard
5. Try modifying JWT token
   - Should be invalid
```

## Performance Testing

### Load Testing
```bash
# Using Apache Bench
ab -n 1000 -c 10 http://localhost/SMARTFIX/public/index.php?page=dashboard

# Expected results:
# - Response time < 200ms
# - No timeout errors
# - No 500 errors
```

### Database Performance
```sql
-- Check slow queries
SELECT * FROM reports WHERE user_id = 1 LIMIT 10;  -- Should < 10ms

-- Check index usage
EXPLAIN SELECT * FROM reports 
WHERE status = 'completed' AND created_at > DATE_SUB(NOW(), INTERVAL 30 DAY);
```

### Memory Usage
```php
// Check memory at end of request
echo "Memory used: " . memory_get_usage() / 1024 / 1024 . " MB";
// Should be < 50MB

// Check peak memory
echo "Peak memory: " . memory_get_peak_usage() / 1024 / 1024 . " MB";
// Should be < 100MB
```

## Browser Compatibility

### Desktop Browsers
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)

### Mobile Browsers
- [ ] Chrome Mobile
- [ ] Safari iOS
- [ ] Firefox Mobile

### Screen Sizes
- [ ] 320px (small mobile)
- [ ] 768px (tablet)
- [ ] 1024px (laptop)
- [ ] 1920px (desktop)

## Accessibility Testing

### Keyboard Navigation
```
- Tab through all elements
- Shift+Tab to go backward
- Enter to activate buttons
- Space to check checkboxes
- Arrow keys for selects
- All elements reachable
```

### Screen Reader
```
- Use NVDA (Windows) or JAWS
- Test:
  - Form labels read correctly
  - Button text clear
  - Headings hierarchical (h1, h2, h3)
  - Links have descriptive text (not "click here")
  - Images have alt text
```

### Color Contrast
```
- Minimum WCAG AA (4.5:1 for normal text)
- Test using: WebAIM Contrast Checker
- Especially important for:
  - Text on buttons
  - Status badges
  - Links
  - Form inputs
```

## Security Testing

### OWASP Top 10

1. **Injection** ✓
   - [ ] SQL Injection: Test with `'; DROP TABLE users; --`
   - [ ] Command Injection: Test with `| cat /etc/passwd`

2. **Broken Authentication** ✓
   - [ ] Session hijacking
   - [ ] Brute force protection

3. **Broken Access Control** ✓
   - [ ] Test direct object reference: `?id=2` (other user's data)
   - [ ] Role bypass: Access admin page as student

4. **Sensitive Data Exposure** ✓
   - [ ] Check HTTPS enforced
   - [ ] Check passwords hashed
   - [ ] Check no sensitive data in logs

5. **XML External Entities (XXE)**
   - [ ] Upload malicious XML
   - [ ] Should be rejected

6. **Broken Access Control** ✓
   - [ ] Test horizontal escalation
   - [ ] Test vertical escalation

7. **Cross-Site Scripting (XSS)**
   - [ ] Test `<script>alert('xss')</script>` in forms
   - [ ] Should be escaped

8. **Insecure Deserialization**
   - [ ] Test object injection
   - [ ] Should be safe

9. **Using Components with Known Vulnerabilities**
   - [ ] Run security audit: `composer audit`

10. **Insufficient Logging**
    - [ ] Check all actions logged
    - [ ] Check logs not exposed

## Load & Stress Testing

### Database Connection Pool
```
- Simulate 100 concurrent users
- Check connection pool doesn't overflow
- Expected: < 20 connections
```

### File Upload Stress
```
- Upload multiple large files (9MB each)
- Verify disk space management
- Check no corruption
```

### Session Management
```
- Create 1000 sessions
- Verify garbage collection works
- Check no session collision
```

## Regression Testing

After updates, verify:

1. [ ] All previous tests still pass
2. [ ] No new bugs introduced
3. [ ] Performance not degraded
4. [ ] No new security issues

## Test Results Documentation

Create `TEST_RESULTS.md`:

```markdown
# Test Results - Version 1.0

## Date: January 15, 2024
## Tester: QA Team
## Environment: Local (MySQL + Apache)

### Summary
- Total Tests: 50
- Passed: 50 ✓
- Failed: 0
- Skipped: 0
- Coverage: 95%

### Critical Tests
- [x] Authentication flow
- [x] Report creation
- [x] Report verification
- [x] SQL injection prevention
- [x] Session management

### Known Issues
None

### Recommendations
1. Implement automated testing
2. Setup continuous integration
3. Schedule monthly security audits

### Sign-off
Approved for production deployment
Signature: _________________
Date: January 15, 2024
```

## Automated Testing (Future)

### Unit Tests
```bash
# Run tests
phpunit --coverage-html=coverage/

# Expected: 80%+ coverage
```

### Integration Tests
```bash
# Test API endpoints
php -S localhost:8000
# Run Postman/Insomnia tests
```

### End-to-End Tests
```bash
# Test using Selenium/Playwright
npm run e2e:test
```

---

**Testing Checklist Version**: 1.0  
**Last Updated**: January 2024
