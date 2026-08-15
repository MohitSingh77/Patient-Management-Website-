<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO patients (patient_name, age, sex, address, contact, doctor_name, bed_type, relative_name, relative_contact, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssssssi", 
        $_POST['patient_name'], $_POST['age'], $_POST['sex'], $_POST['address'], 
        $_POST['contact'], $_POST['doctor_name'], $_POST['bed_type'], 
        $_POST['relative_name'], $_POST['relative_contact'], $_SESSION['user_id']
    );
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5" style="max-width: 700px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white"><h5>New Patient Admission</h5></div>
        <div class="card-body">
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Patient Name</label>
                        <input type="text" name="patient_name" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sex</label>
                        <select name="sex" class="form-select" required>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred Doctor</label>
                        <input type="text" name="doctor_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bed Type</label>
                        <select name="bed_type" class="form-select" required>
                            <option>General</option>
                            <option>Private</option>
                            <option>VIP</option>
                            <option>VVIP</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Relative Name</label>
                        <input type="text" name="relative_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Relative Contact</label>
                        <input type="text" name="relative_contact" class="form-control" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" required></textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Admit Patient</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
