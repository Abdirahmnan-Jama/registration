<?php
// Fetch stats
// Optimized single query for all statistics
$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total_registered,
        SUM(CASE WHEN type = 'local' THEN 1 ELSE 0 END) AS local_students,
        SUM(CASE WHEN type IN ('regional', 'international') THEN 1 ELSE 0 END) AS regional_students,
        SUM(CASE WHEN paymentStatus = 1 THEN 1 ELSE 0 END) AS paid_students,
        SUM(CASE WHEN admission_status = 'accepted' THEN 1 ELSE 0 END) AS accepted_students,
        SUM(CASE WHEN admission_status = 'pending' THEN 1 ELSE 0 END) AS pending_apps
    FROM students
    WHERE admission_status != 'draft'"
)->fetch();

$total_registered = $stats['total_registered'];
$local_students = $stats['local_students'];
$regional_students = $stats['regional_students'];
$paid_students = $stats['paid_students'];
$accepted_students = $stats['accepted_students'];
$pending_apps = $stats['pending_apps'];

// Maintain compatibility with registration_summary usage below
$registration_summary = [
    'total' => $total_registered,
    'paid' => $paid_students,
    'registered' => $accepted_students,
    'pending' => $pending_apps
];

$paid_rate = $total_registered > 0 ? round(($paid_students / $total_registered) * 100) : 0;
$registered_rate = $total_registered > 0 ? round(($accepted_students / $total_registered) * 100) : 0;

function getStudentStatusBadge($student) {
    if ($student['admission_status'] === 'accepted') {
        return ['info', 'Registered'];
    }
    if ($student['paymentStatus']) {
        return ['success', 'Paid'];
    }
    return ['warning', 'Pending'];
}
?>

<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-1 fw-bold" style="color: var(--amoud-green);">Dashboard Overview</h1>
            <p class="text-muted mb-0">Welcome back! Here's what's happening with your students.</p>
        </div>
        <div class="text-end">
            <small class="text-muted">Last updated: <?php echo date('M d, Y H:i'); ?></small>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card text-center">
            <div class="card-icon bg-success text-white mx-auto">
                <i class="fa-solid fa-users"></i>
            </div>
            <h4 class="mb-1"><?php echo $total_registered; ?></h4>
            <p class="text-muted mb-0 fw-semibold">Total Registered</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card text-center">
            <div class="card-icon bg-warning text-white mx-auto">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <h4 class="mb-1"><?php echo $local_students; ?></h4>
            <p class="text-muted mb-0 fw-semibold">Local Students</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card text-center">
            <div class="card-icon bg-info text-white mx-auto">
                <i class="fa-solid fa-globe"></i>
            </div>
            <h4 class="mb-1"><?php echo $regional_students; ?></h4>
            <p class="text-muted mb-0 fw-semibold">Regional Students</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stats-card text-center">
            <div class="card-icon bg-primary text-white mx-auto">
                <i class="fa-solid fa-credit-card"></i>
            </div>
            <h4 class="mb-1"><?php echo $paid_students; ?></h4>
            <p class="text-muted mb-0 fw-semibold">Paid Students</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="admin-card">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div>
                    <h5 class="mb-1 fw-bold" style="color: var(--amoud-green);">Registration Statistics</h5>
                    <p class="text-muted mb-0">A quick growth summary of registrations, payments and approvals.</p>
                </div>
                <span class="badge badge-info py-2 px-3">Live summary</span>
            </div>
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="stats-card summary-stat text-start">
                        <small class="text-uppercase text-muted letter-spacing-1">Applications</small>
                        <h3 class="mb-2"><?php echo $registration_summary['total']; ?></h3>
                        <small class="text-muted">Total applicants in the system</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card summary-stat text-start">
                        <small class="text-uppercase text-muted letter-spacing-1">Paid</small>
                        <h3 class="mb-2"><?php echo $registration_summary['paid']; ?></h3>
                        <small class="text-muted"><?php echo $paid_rate; ?>% have completed payment</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card summary-stat text-start">
                        <small class="text-uppercase text-muted letter-spacing-1">Registered</small>
                        <h3 class="mb-2"><?php echo $registration_summary['registered']; ?></h3>
                        <small class="text-muted"><?php echo $registered_rate; ?>% admitted</small>
                    </div>
                </div>
                <div class="col-12">
                    <div class="chart-placeholder">
                        <div>
                            <i class="fa-solid fa-chart-line fa-2x text-secondary mb-3"></i>
                            <h6 class="fw-bold mb-2">Growth chart placeholder</h6>
                            <p class="text-muted mb-0">Show monthly registration momentum here once analytics are connected.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="admin-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-bold" style="color: var(--amoud-green);">
                    <i class="fa-solid fa-envelope me-2"></i>Message Activity
                </h5>
                <a href="?page=messaging" class="btn btn-sm btn-admin-secondary text-white">View Messages</a>
            </div>
            <?php
            $message_stats = $pdo->query("SELECT COUNT(*) as total_messages, COUNT(DISTINCT student_id) as active_conversations FROM messages WHERE created_at >= datetime('now', '-30 days')")->fetch();
            ?>
            <div class="row text-center mb-4">
                <div class="col-6">
                    <div class="p-3">
                        <h3 class="text-dark mb-1"><?php echo $message_stats['total_messages']; ?></h3>
                        <small class="text-muted">Messages (30 days)</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3">
                        <h3 class="text-dark mb-1"><?php echo $message_stats['active_conversations']; ?></h3>
                        <small class="text-muted">Active conversations</small>
                    </div>
                </div>
            </div>
            <hr>
            <div>
                <h6 class="fw-bold mb-3" style="color: var(--amoud-green);">Quick Actions</h6>
                <div class="d-grid gap-3">
                    <a href="?page=students&filter=total" class="btn quick-action-btn btn-amoud w-100">
                        <i class="fa-solid fa-users me-2"></i>Manage Students
                    </a>
                    <a href="?page=payment_status" class="btn quick-action-btn btn-admin-secondary w-100">
                        <i class="fa-solid fa-credit-card me-2"></i>Process Payments
                    </a>
                    <a href="?page=messaging" class="btn quick-action-btn btn-amoud w-100">
                        <i class="fa-solid fa-envelope me-2"></i>Send Messages
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="table-card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold" style="color: var(--amoud-green);">
                        <i class="fa-solid fa-clock me-2"></i>Recent Applications
                    </h5>
                    <a href="?page=students&filter=total" class="btn btn-sm btn-admin-secondary text-white">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php
                $recent_students = $pdo->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll();
                if (count($recent_students) > 0):
                ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_students as $student):
                                list($statusClass, $statusLabel) = getStudentStatusBadge($student);
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            <?php echo strtoupper(substr($student['fullName'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($student['fullName']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($student['application_id']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary text-white"><?php echo ucfirst($student['type']); ?></span></td>
                                <td><span class="badge badge-<?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span></td>
                                <td><?php echo date('M d', strtotime($student['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-users fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No students registered yet.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
