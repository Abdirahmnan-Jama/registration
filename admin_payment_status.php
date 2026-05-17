<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM students WHERE paymentStatus = 1";
$params = [];

if ($search) {
    $query .= " AND (fullName LIKE ? OR application_id LIKE ? OR phone LIKE ? OR type LIKE ?)";
    $params = array_fill(0, 4, "%$search%");
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

// Calculate payment statistics
$totalPaidCount = count($students);
?>

<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h2><i class="fa-solid fa-credit-card me-2"></i>Paid Students Records</h2>
                <div class="stats">
                    <div class="stat-item">
                        <i class="fa-solid fa-check-circle"></i>
                        <div>
                            <span class="stat-number"><?php echo $totalPaidCount; ?></span>
                            <div class="stat-label">Total Paid Applications</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="payment-card mt-4">
    <div class="search-section">
        <h5><i class="fa-solid fa-search me-2"></i>Filter Paid Records</h5>
        <div class="search-form">
            <form method="GET" class="input-group">
                <input type="hidden" name="page" value="payment_status">
                <input type="text" name="search" class="form-control" placeholder="Search by name, ID, or phone..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off">
                <button type="submit" class="btn">
                    <i class="fa-solid fa-magnifying-glass me-1"></i>Search
                </button>
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <?php if (!empty($students)): ?>
            <div class="results-count">
                <i class="fa-solid fa-list me-1"></i>
                Showing <?php echo count($students); ?> paid student<?php echo count($students) !== 1 ? 's' : ''; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($students)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-credit-card"></i>
                <h5>No Paid Records Found</h5>
                <p><?php echo $search ? 'No paid students match your search criteria.' : 'There are no paid records to display yet.'; ?></p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Application ID</th>
                            <th>Type</th>
                            <th>Phone</th>
                            <th>Payment Status</th>
                            <th>Admission Status</th>
                            <th>Date Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <div class="student-info">
                                    <div class="student-avatar">
                                        <?php echo strtoupper(substr($student['fullName'], 0, 1)); ?>
                                    </div>
                                    <div class="student-details">
                                        <h6><?php echo htmlspecialchars($student['fullName']); ?></h6>
                                        <small><?php echo htmlspecialchars($student['application_id']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($student['application_id']); ?></span>
                            </td>
                            <td><?php echo ucfirst($student['type']); ?></td>
                            <td><?php echo htmlspecialchars($student['phone']); ?></td>
                            <td>
                                <span class="badge bg-success py-2 px-3">
                                    <i class="fa-solid fa-check-circle me-1"></i> Paid
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo $student['admission_status'] === 'accepted' ? 'info' : ($student['admission_status'] === 'rejected' ? 'danger' : 'warning'); ?> py-2 px-3">
                                    <?php echo ucfirst($student['admission_status'] === 'accepted' ? 'Registered' : $student['admission_status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="registered-date"><?php echo date('M d, Y', strtotime($student['created_at'])); ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
</script>