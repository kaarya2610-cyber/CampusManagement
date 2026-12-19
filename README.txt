CAMPUS MANAGEMENT SYSTEM (PHP + MySQL REST API)

REQUIREMENTS
- WAMP or XAMPP with Apache, PHP and MySQL
- A browser

INSTALLATION (WAMP)
1. Copy the CampusManagement folder into C:\wamp64\www\
2. Start WAMP and make sure Apache and MySQL are running.
3. Open http://localhost/phpmyadmin
4. Select Import and import database.sql from this folder.
   This creates campus_db and sample courses/announcement records.
5. Check config.php. Default WAMP MySQL settings are often:
   username=root, password=blank. Change if your setup differs.
6. Open http://localhost/CampusManagement/

API ENDPOINTS
- GET    api/index.php?resource=students
- GET    api/index.php?resource=students&id=1
- POST   api/index.php?resource=students
- PUT    api/index.php?resource=students&id=1
- DELETE api/index.php?resource=students&id=1
- GET    api/index.php?resource=courses
- POST   api/index.php?resource=courses
- GET    api/index.php?resource=announcements
- POST   api/index.php?resource=announcements

POST STUDENT JSON
{
  "name": "Rahul Sharma",
  "email": "rahul@example.com",
  "course": "MCA",
  "semester": 1
}

POST COURSE JSON
{
  "course_name": "Master of Computer Applications",
  "course_code": "MCA",
  "duration": "2 Years"
}

POST ANNOUNCEMENT JSON
{
  "title": "Exam Notice",
  "message": "Internal examinations begin next week."
}

TESTING
Open the home page to add/list/delete students and view courses and announcements.
For PUT and POST API tests, use Postman or another API client and set Content-Type to application/json.

NOTES
- The browser interface currently demonstrates student create/list/delete and course/announcement listing.
- The API also supports student update (PUT), course creation (POST), and announcement creation (POST).
- This is an educational demo. Before public deployment, add login/role permissions, CSRF protection where applicable, rate limiting, HTTPS, backups, and restrict CORS to the actual frontend domain.
