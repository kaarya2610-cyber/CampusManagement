<?php
require_once __DIR__ . "/../config.php";

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

$resource = $_GET["resource"] ?? "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$method = $_SERVER["REQUEST_METHOD"];

$allowed = ["students", "courses", "announcements"];
if (!in_array($resource, $allowed, true)) {
    respond(["status" => "error", "message" => "Unknown resource. Use students, courses or announcements."], 404);
}

$input = json_decode(file_get_contents("php://input"), true);
if ($method === "POST" || $method === "PUT") {
    if (!is_array($input)) {
        respond(["status" => "error", "message" => "Request body must contain valid JSON."], 400);
    }
}

try {
    if ($resource === "students") {
        if ($method === "GET") {
            if ($id > 0) {
                $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
                $stmt->execute([$id]);
                $student = $stmt->fetch();
                $student ? respond(["status" => "success", "student" => $student]) : respond(["status" => "error", "message" => "Student not found."], 404);
            }
            respond(["status" => "success", "students" => $pdo->query("SELECT * FROM students ORDER BY id DESC")->fetchAll()]);
        }

        if ($method === "POST") {
            $name = trim($input["name"] ?? "");
            $email = trim($input["email"] ?? "");
            $course = trim($input["course"] ?? "");
            $semester = (int)($input["semester"] ?? 1);
            if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $course === "" || $semester < 1 || $semester > 8) {
                respond(["status" => "error", "message" => "Enter a name, valid email, course and semester (1-8)."], 422);
            }
            $stmt = $pdo->prepare("INSERT INTO students (name,email,course,semester) VALUES (?,?,?,?)");
            $stmt->execute([$name, $email, $course, $semester]);
            respond(["status" => "success", "message" => "Student added successfully.", "student_id" => (int)$pdo->lastInsertId()], 201);
        }

        if ($method === "PUT") {
            if ($id < 1) respond(["status" => "error", "message" => "Student ID is required."], 400);
            $name = trim($input["name"] ?? "");
            $email = trim($input["email"] ?? "");
            $course = trim($input["course"] ?? "");
            $semester = (int)($input["semester"] ?? 1);
            if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $course === "" || $semester < 1 || $semester > 8) {
                respond(["status" => "error", "message" => "Enter a name, valid email, course and semester (1-8)."], 422);
            }
            $stmt = $pdo->prepare("UPDATE students SET name=?, email=?, course=?, semester=? WHERE id=?");
            $stmt->execute([$name, $email, $course, $semester, $id]);
            $stmt->rowCount() ? respond(["status" => "success", "message" => "Student updated successfully."]) : respond(["status" => "error", "message" => "Student not found or no changes made."], 404);
        }

        if ($method === "DELETE") {
            if ($id < 1) respond(["status" => "error", "message" => "Student ID is required."], 400);
            $stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
            $stmt->execute([$id]);
            $stmt->rowCount() ? respond(["status" => "success", "message" => "Student deleted successfully."]) : respond(["status" => "error", "message" => "Student not found."], 404);
        }
    }

    if ($resource === "courses") {
        if ($method === "GET") {
            if ($id > 0) {
                $stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
                $stmt->execute([$id]);
                $item = $stmt->fetch();
                $item ? respond(["status" => "success", "course" => $item]) : respond(["status" => "error", "message" => "Course not found."], 404);
            }
            respond(["status" => "success", "courses" => $pdo->query("SELECT * FROM courses ORDER BY id")->fetchAll()]);
        }
        if ($method === "POST") {
            $name = trim($input["course_name"] ?? "");
            $code = trim($input["course_code"] ?? "");
            $duration = trim($input["duration"] ?? "");
            if ($name === "" || $code === "" || $duration === "") respond(["status" => "error", "message" => "All course fields are required."], 422);
            $stmt = $pdo->prepare("INSERT INTO courses (course_name,course_code,duration) VALUES (?,?,?)");
            $stmt->execute([$name,$code,$duration]);
            respond(["status" => "success", "message" => "Course added.", "course_id" => (int)$pdo->lastInsertId()], 201);
        }
    }

    if ($resource === "announcements") {
        if ($method === "GET") {
            respond(["status" => "success", "announcements" => $pdo->query("SELECT * FROM announcements ORDER BY published_on DESC")->fetchAll()]);
        }
        if ($method === "POST") {
            $title = trim($input["title"] ?? "");
            $message = trim($input["message"] ?? "");
            if ($title === "" || $message === "") respond(["status" => "error", "message" => "Title and message are required."], 422);
            $stmt = $pdo->prepare("INSERT INTO announcements (title,message) VALUES (?,?)");
            $stmt->execute([$title,$message]);
            respond(["status" => "success", "message" => "Announcement published.", "announcement_id" => (int)$pdo->lastInsertId()], 201);
        }
    }

    respond(["status" => "error", "message" => "Method not allowed for this resource."], 405);
} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        respond(["status" => "error", "message" => "This email or course code already exists."], 409);
    }
    respond(["status" => "error", "message" => "A database operation failed."], 500);
}
