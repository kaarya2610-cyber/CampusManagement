const API = "api/index.php";

async function apiRequest(resource, method = "GET", data = null, id = null) {
  const params = new URLSearchParams({ resource });
  if (id !== null) params.set("id", id);
  const options = { method, headers: {} };
  if (data !== null) {
    options.headers["Content-Type"] = "application/json";
    options.body = JSON.stringify(data);
  }
  const response = await fetch(`${API}?${params.toString()}`, options);
  const result = await response.json();
  if (!response.ok || result.status !== "success") {
    throw new Error(result.message || "Request failed.");
  }
  return result;
}

function safeText(value) {
  return String(value ?? "").replace(/[&<>"']/g, char => ({
    "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#039;"
  })[char]);
}

async function loadStudents() {
  const body = document.getElementById("studentsBody");
  try {
    const result = await apiRequest("students");
    if (!result.students.length) {
      body.innerHTML = '<tr><td colspan="6">No student records found.</td></tr>';
      return;
    }
    body.innerHTML = result.students.map(student => `
      <tr>
        <td>${student.id}</td>
        <td>${safeText(student.name)}</td>
        <td>${safeText(student.email)}</td>
        <td>${safeText(student.course)}</td>
        <td>${student.semester}</td>
        <td><button class="delete" data-id="${student.id}">Delete</button></td>
      </tr>`).join("");
  } catch (error) {
    body.innerHTML = `<tr><td colspan="6">${safeText(error.message)}</td></tr>`;
  }
}

async function loadCourses() {
  const container = document.getElementById("coursesList");
  try {
    const result = await apiRequest("courses");
    container.innerHTML = result.courses.length ? result.courses.map(course => `
      <div class="list-item"><strong>${safeText(course.course_name)}</strong>
      <small>${safeText(course.course_code)} · ${safeText(course.duration)}</small></div>`).join("") : "<p>No courses available.</p>";
  } catch (error) { container.textContent = error.message; }
}

async function loadAnnouncements() {
  const container = document.getElementById("announcementsList");
  try {
    const result = await apiRequest("announcements");
    container.innerHTML = result.announcements.length ? result.announcements.map(item => `
      <div class="list-item"><strong>${safeText(item.title)}</strong>
      <small>${safeText(item.message)}<br>${safeText(item.published_on)}</small></div>`).join("") : "<p>No announcements available.</p>";
  } catch (error) { container.textContent = error.message; }
}

document.getElementById("studentForm").addEventListener("submit", async event => {
  event.preventDefault();
  const form = event.currentTarget;
  const data = Object.fromEntries(new FormData(form).entries());
  data.semester = Number(data.semester);
  const message = document.getElementById("studentMessage");
  try {
    const result = await apiRequest("students", "POST", data);
    message.textContent = result.message;
    form.reset();
    form.elements.semester.value = 1;
    await loadStudents();
  } catch (error) { message.textContent = error.message; }
});

document.getElementById("studentsBody").addEventListener("click", async event => {
  const button = event.target.closest("button[data-id]");
  if (!button) return;
  if (!confirm("Are you sure you want to delete this student?")) return;
  try {
    await apiRequest("students", "DELETE", null, button.dataset.id);
    document.getElementById("studentMessage").textContent = "Student deleted successfully.";
    await loadStudents();
  } catch (error) {
    document.getElementById("studentMessage").textContent = error.message;
  }
});

loadStudents();
loadCourses();
loadAnnouncements();
