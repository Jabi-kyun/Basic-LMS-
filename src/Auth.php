<?php
class Auth
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function registerUser($email, $password, $role)
    {
        $allowed_roles = ['student', 'teacher', 'admin'];
        if (!in_array($role, $allowed_roles, true)) {
            throw new Exception("Invalid role selected.");
        }

        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception("Email already registered.");
        }

        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("INSERT INTO users (email, password_hash, role) VALUES (?, ?, ?)");
        $stmt->execute([$email, $password_hash, $role]);

        return true;
    }

    public function loginUser($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT id, email, password_hash, role FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            throw new Exception("Invalid email or password.");
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        return $user;
    }

    public function enrollStudent(int $userId, int $courseId): bool
    {
        $stmt = $this->pdo->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$userId, $courseId]);
        if ($stmt->fetch()) {
            throw new Exception("You are already enrolled in this course.");
        }

        $stmt = $this->pdo->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $courseId]);
    }
}