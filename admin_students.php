<?php
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'total';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];

$query = "SELECT * FROM students WHERE admission_status != 'draft'";

if ($filter === 'local') {
    $query .= " AND type = 'local'";
} elseif ($filter === 'regional') {
    $query .= " AND (type = 'regional' OR type = 'international')";
}

if ($search) {
    $query .= " AND (fullName LIKE ? OR application_id LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

$page_title = "Total Students";
$page_desc = "Manage and view all registered students";
if ($filter === 'local') {
    $page_title = "Local Students";
    $page_desc = "Manage and view students from the local region";
} elseif ($filter === 'regional') {
    $page_title = "Regional Students";
    $page_desc = "Manage and view regional and international students";
}
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-1 fw-bold" style="color: var(--amoud-green);">
                <i class="fa-solid fa-<?php 
                    if ($filter === 'local') echo 'location-dot';
                    elseif ($filter === 'regional') echo 'globe';
                    else echo 'users';
                ?> me-2"></i><?php echo $page_title; ?>
            </h1>
            <p class="text-muted mb-0"><?php echo $page_desc; ?></p>
        </div>
        <div class="text-end">
            <small class="text-muted"><?php echo count($students); ?> students found</small>
        </div>
    </div>
</div>

<div class="table-card mt-4">
    <div class="card-header bg-white border-bottom-0 py-3">
        <form method="GET" class="d-flex gap-3 align-items-center">
            <input type="hidden" name="page" value="students">
            <input type="hidden" name="filter" value="<?php echo $filter; ?>">
            <div class="input-group" style="max-width: 400px;">
                <span class="input-group-text"><i class="fa-solid fa-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by name, ID, or phone..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-amoud">Search</button>
            </div>
            <?php if ($search): ?>
                <a href="?page=students&filter=<?php echo $filter; ?>" class="btn btn-outline-secondary btn-sm">Clear Search</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Application ID</th>
                        <th>Student</th>
                        <th>Type</th>
                        <th>Phone</th>
                        <th>Payment</th>
                        <th>Registered At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <code class="bg-light px-2 py-1 rounded"><?php echo htmlspecialchars($student['application_id']); ?></code>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3">
                                        <?php echo strtoupper(substr($student['fullName'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($student['fullName']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($student['age']); ?> years old</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $student['type'] == 'local' ? 'success' : 'info'; ?>">
                                    <i class="fa-solid fa-<?php echo $student['type'] == 'local' ? 'location-dot' : 'globe'; ?> me-1"></i>
                                    <?php echo ucfirst($student['type']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($student['phone']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $student['paymentStatus'] ? 'success' : 'secondary'; ?>">
                                    <i class="fa-solid fa-<?php echo $student['paymentStatus'] ? 'check-circle' : 'times-circle'; ?> me-1"></i>
                                    <?php echo $student['paymentStatus'] ? 'Paid' : 'Unpaid'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="text-muted small">
                                    <?php echo date('M d, Y', strtotime($student['created_at'])); ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-info" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $student['id']; ?>" title="View Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <?php if ($student['admission_status'] === 'pending'): ?>
                                        <form method="POST" action="admin_process.php" class="d-inline-block">
                                            <input type="hidden" name="action" value="accept">
                                            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success" style="border-radius: 8px; font-weight: 600;" onclick="return confirm('Approve this application?');">
                                                <i class="fa-solid fa-check me-1"></i>Accept
                                            </button>
                                        </form>
                                        <form method="POST" action="admin_process.php" class="d-inline-block">
                                            <input type="hidden" name="action" value="reject">
                                            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px; font-weight: 600;" onclick="return confirm('Reject this application?');">
                                                <i class="fa-solid fa-xmark me-1"></i>Reject
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge bg-<?php echo $student['admission_status'] === 'accepted' ? 'success' : 'danger'; ?> py-2 px-3">
                                            <?php echo ucfirst($student['admission_status']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <a href="?page=messaging&student_id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 8px;" title="Message Student">
                                        <i class="fa-solid fa-envelope"></i>
                                    </a>
                                </div>

                                <!-- View Details Modal -->
                                <div class="modal fade" id="viewModal<?php echo $student['id']; ?>" tabindex="-1" aria-labelledby="viewModalLabel<?php echo $student['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content text-start text-wrap">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title" id="viewModalLabel<?php echo $student['id']; ?>">Student Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-4">
                                                    <!-- Basic Information -->
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Full Name</p>
                                                        <h6 class="mb-0 fs-5"><?php echo htmlspecialchars($student['fullName']); ?></h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Application ID</p>
                                                        <h6 class="mb-0"><code class="bg-light px-2 py-1 fs-6 rounded border"><?php echo htmlspecialchars($student['application_id']); ?></code></h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Age</p>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($student['age']); ?> Years</h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Phone Number</p>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($student['phone']); ?></h6>
                                                    </div>
                                                    
                                                    <div class="col-12"><hr class="my-2"></div>
                                                    
                                                    <!-- Parent Information -->
                                                    <div class="col-12">
                                                        <h6 class="mb-0 w-100 fw-bold text-primary"><i class="fa-solid fa-users me-2"></i>Parent / Guardian Information</h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Parent Name</p>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($student['parentName']); ?></h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Parent Phone</p>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($student['parentPhone']); ?></h6>
                                                    </div>

                                                    <div class="col-12"><hr class="my-2"></div>
                                                    
                                                    <!-- Academic Information -->
                                                    <div class="col-12">
                                                        <h6 class="mb-0 w-100 fw-bold text-primary"><i class="fa-solid fa-graduation-cap me-2"></i>Academic Information</h6>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Student Type</p>
                                                        <h6 class="mb-0">
                                                            <span class="badge bg-<?php echo $student['type'] == 'local' ? 'success' : 'info'; ?> px-3 py-2">
                                                                <i class="fa-solid fa-<?php echo $student['type'] == 'local' ? 'location-dot' : 'globe'; ?> me-1"></i>
                                                                <?php echo ucfirst($student['type']); ?>
                                                            </span>
                                                        </h6>
                                                    </div>

                                                    <?php if ($student['type'] === 'local'): ?>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Somaliland Roll Number</p>
                                                        <h6 class="mb-0 fs-5"><strong><?php echo htmlspecialchars($student['rollNumber'] ?? 'N/A'); ?></strong></h6>
                                                    </div>
                                                    <?php else: ?>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted small text-uppercase fw-bold">Previous School Name</p>
                                                        <h6 class="mb-0"><?php echo htmlspecialchars($student['schoolName'] ?? 'N/A'); ?></h6>
                                                    </div>
                                                    <div class="col-12">
                                                        <p class="mb-2 text-muted small text-uppercase fw-bold">Uploaded Certificate</p>
                                                        <?php if (!empty($student['certificateFile'])): ?>
                                                            <?php $certLink = strpos($student['certificateFile'], 'uploads/') === 0 ? $student['certificateFile'] : 'uploads/' . $student['certificateFile']; ?>
                                                            <div class="d-flex gap-2">
                                                                <a href="<?php echo htmlspecialchars($certLink); ?>" target="_blank" class="btn btn-outline-primary shadow-sm">
                                                                    <i class="fa-solid fa-eye me-2"></i>View Certificate
                                                                </a>
                                                                <a href="<?php echo htmlspecialchars($certLink); ?>" download class="btn btn-primary shadow-sm">
                                                                    <i class="fa-solid fa-download me-2"></i>Download
                                                                </a>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="alert alert-warning mb-0 py-2 d-inline-block">
                                                                <i class="fa-solid fa-triangle-exclamation me-2"></i>No certificate uploaded
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php endif; ?>
                                                    
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fa-solid fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">No students found matching your criteria.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
