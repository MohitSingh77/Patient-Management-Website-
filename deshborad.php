<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM patients WHERE patient_name LIKE ? OR id = ? ORDER BY id DESC";
$search_param = "%$search%";
$search_id = is_numeric($search) ? (int)$search : 0;

$stmt = $conn->prepare($query);
$stmt->bind_param("si", $search_param, $search_id);
$stmt->execute();
$patients = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
    <a class="navbar-brand font-weight-bold" href="dashboard.php">🏥 Patient Management System</a>
    <div class="ms-auto text-white">
        Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong> (<?= ucfirst($_SESSION['role']) ?>) |
        <a href="logout.php" class="btn btn-sm btn-light ms-2">Logout</a>
    </div>
</nav>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form class="d-flex w-50" method="GET">
            <input type="text" name="search" class="form-control me-2" placeholder="Search by Patient ID or Name..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-primary" type="submit">Search</button>
        </form>
        <div>
            <a href="add_patient.php" class="btn btn-success">+ Admit New Patient</a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="manage_staff.php" class="btn btn-warning text-white">Manage Staff</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age/Sex</th>
                        <th>Doctor</th>
                        <th>Bed</th>
                        <th>Status</th>
                        <th>Admitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $patients->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><strong><?= htmlspecialchars($row['patient_name']) ?></strong></td>
                        <td><?= $row['age'] ?> / <?= $row['sex'] ?></td>
                        <td>Dr. <?= htmlspecialchars($row['doctor_name']) ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row['bed_type'] ?></span></td>
                        <td>
                            <span class="badge bg-<?= $row['status'] === 'Admitted' ? 'success' : 'secondary' ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td><?= date('M d, Y h:i A', strtotime($row['admit_date'])) ?></td>
                        <td>
                            <a href="print_patient.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-outline-dark">Print</a>
                            <?php if ($row['status'] === 'Admitted'): ?>
                                <a href="discharge.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Discharge patient?')">Discharge</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
