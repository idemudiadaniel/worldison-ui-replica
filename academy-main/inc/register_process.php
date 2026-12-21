<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/csrf.php";
require_once __DIR__ . "/email.php";
require_once __DIR__ . "/auth_functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit;
}

csrf_verify();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password_raw = $_POST['password'] ?? '';

if (!valid_password_policy($password_raw)) {

    echo "<script>
        alert('Password must be at least 8 characters and contain uppercase, lowercase and a number.');
        window.history.back();
    </script>";

    exit;
}

$role = ($_POST['role'] ?? '') === 'instructor'
    ? 'instructor'
    : 'student';

$status = ($role === 'instructor')
    ? 'pending'
    : 'approved';

$password = password_hash($password_raw, PASSWORD_DEFAULT);

try {

    $stmt = $pdo->prepare("
        INSERT INTO users
        (
            name,
            email,
            password,
            role,
            status
        )
        VALUES
        (
            ?,?,?,?,?
        )
    ");

    $stmt->execute([
        $name,
        $email,
        $password,
        $role,
        $status
    ]);

    sendEmail(
        $email,
        "Welcome to Worldison Academy!",
        "<h2>Welcome, {$name}</h2><p>Thank you for joining Worldison Academy.</p>"
    );

    if ($role === 'instructor') {

        $admins = $pdo
            ->query("SELECT email FROM users WHERE role IN ('admin','ceo')")
            ->fetchAll(PDO::FETCH_COLUMN);

        foreach ($admins as $adminEmail) {

            sendEmail(
                $adminEmail,
                "New Instructor Awaiting Approval",
                "Instructor {$name} ({$email}) is awaiting approval."
            );
        }
    }

    echo "<script>
        alert('Registration successful.');
        window.location='../login.php';
    </script>";

} catch (PDOException $e) {

    if ($e->getCode() == 23000) {

        echo "<script>
            alert('Email already exists.');
            window.history.back();
        </script>";

    } else {

        error_log($e->getMessage());

        echo "<script>
            alert('Registration failed.');
            window.history.back();
        </script>";
    }
}