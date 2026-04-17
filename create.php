<?php
require_once 'db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prn    = trim($_POST['prn'] ?? '');
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if (empty($prn) || empty($name) || empty($email) || empty($phone) || empty($course)) {
        $error = "All fields are required!";
    } elseif (!preg_match('/^\d{16}$/', $prn)) {
        $error = "PRN Number must be exactly 16 digits!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (prn, name, email, phone, course) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $prn, $name, $email, $phone, $course);

        if ($stmt->execute()) {
            header("Location: index.php?msg=Student registered successfully!");
            exit;
        } else {
            $error = "Error: Could not register student.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="nav">
    <a href="index.php">All Students</a>
    <a href="create.php">Add Student</a>
</div>

<div class="container">
    <h2>Register New Student</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form action="create.php" method="POST">
            <div class="form-group">
                <label>PRN Number</label>
                <input type="text" name="prn" placeholder="Enter 16-digit PRN number" value="<?php echo htmlspecialchars($prn ?? ''); ?>" maxlength="16" pattern="\d{16}" title="PRN must be exactly 16 digits" required>
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter student name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter email address" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter phone number" value="<?php echo htmlspecialchars($phone ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Course</label>
                <input type="text" name="course" placeholder="Enter course name" value="<?php echo htmlspecialchars($course ?? ''); ?>" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Register Student</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
