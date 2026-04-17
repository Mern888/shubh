<?php
require_once 'db.php';

$error = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

// Fetch existing student
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php?msg=Student not found!");
    exit;
}

$student = $result->fetch_assoc();
$stmt->close();

// Handle form submission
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
        $stmt = $conn->prepare("UPDATE students SET prn = ?, name = ?, email = ?, phone = ?, course = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $prn, $name, $email, $phone, $course, $id);

        if ($stmt->execute()) {
            header("Location: index.php?msg=Student updated successfully!");
            exit;
        } else {
            $error = "Error: Could not update student.";
        }
        $stmt->close();
    }

    // Keep submitted values in form
    $student['prn']    = $prn;
    $student['name']   = $name;
    $student['email']  = $email;
    $student['phone']  = $phone;
    $student['course'] = $course;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="nav">
    <a href="index.php">All Students</a>
    <a href="create.php">Add Student</a>
</div>

<div class="container">
    <h2>Edit Student Details</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form action="edit.php?id=<?php echo $id; ?>" method="POST">
            <div class="form-group">
                <label>PRN Number</label>
                <input type="text" name="prn" value="<?php echo htmlspecialchars($student['prn']); ?>" maxlength="16" pattern="\d{16}" title="PRN must be exactly 16 digits" required>
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
            </div>
            <div class="form-group">
                <label>Course</label>
                <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="index.php" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>
