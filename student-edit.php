<?php 
include('dbcon.php');
$student_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$student_id || $student_id < 1) { http_response_code(400); exit('Invalid student ID'); }
$stmt = $conn->prepare('SELECT * FROM student WHERE id=:stud_id LIMIT 1');
$stmt->execute([':stud_id' => $student_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { http_response_code(404); exit('Student not found'); }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit & Update data in to database using PDO crud</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-md-12 mt-4">
                <div class="card">

                    <div class="card-header">
                        <h3>Edit & Update in the database using PHP PDO CRUD

                            <a href="index.php
                    " class="btn btn-danger float-end">Back</a>
                        </h3>
                    </div>

                    <div class="card-body">
                        

                        <form action="code.php" method="POST">
                            <input type="hidden" name="student_id" value="<?= htmlspecialchars((string) $row['id'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                            <div class="mb-3">
                                <label>Full Name</label>
                                <input type="text" name="fullname" value="<?= htmlspecialchars((string) $row['fullname'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="text" name="email" value="<?= htmlspecialchars((string) $row['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars((string) $row['phone'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?> "class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Course</label>
                                <input type="text" name="course" value="<?= htmlspecialchars((string) $row['course'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" class="form-control">
                            </div>

                            <div class="mb-3">
                                <button type="submit" name="update_student_btn" class="btn btn-primary">Save
                                    Student</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>