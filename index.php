<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campus Management System</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="header">
    <div>
      <p class="eyebrow">CAMPUS PORTAL</p>
      <h1>Campus Management System</h1>
      <p class="subheading">Manage student records, courses and announcements.</p>
    </div>
    <span class="api-pill">REST API · JSON</span>
  </header>

  <main class="container">
    <section class="panel">
      <div class="section-heading">
        <div><p class="eyebrow">STUDENT RECORDS</p><h2>Add a student</h2></div>
      </div>
      <form id="studentForm" class="student-form">
        <label>Student name<input name="name" required maxlength="100" placeholder="Enter full name"></label>
        <label>Email address<input name="email" type="email" required placeholder="name@example.com"></label>
        <label>Course<input name="course" required placeholder="e.g. MCA"></label>
        <label>Semester<input name="semester" type="number" min="1" max="8" value="1" required></label>
        <button type="submit" class="primary">Add student</button>
      </form>
      <p id="studentMessage" class="message" role="status"></p>
      <div class="table-wrap">
        <table>
          <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Semester</th><th>Action</th></tr></thead>
          <tbody id="studentsBody"><tr><td colspan="6">Loading students...</td></tr></tbody>
        </table>
      </div>
    </section>

    <div class="two-columns">
      <section class="panel">
        <p class="eyebrow">AVAILABLE PROGRAMS</p><h2>Courses</h2>
        <div id="coursesList" class="list"><p>Loading courses...</p></div>
      </section>
      <section class="panel">
        <p class="eyebrow">CAMPUS UPDATES</p><h2>Announcements</h2>
        <div id="announcementsList" class="list"><p>Loading announcements...</p></div>
      </section>
    </div>
    <p class="footer-note">Demo project · PHP + MySQL + JavaScript Fetch API</p>
  </main>
  <script src="assets/script.js"></script>
</body>
</html>
