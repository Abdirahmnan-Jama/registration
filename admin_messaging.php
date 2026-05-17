<?php
$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : null;

if ($student_id) {
    // Fetch student details
    $stmt_student = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt_student->execute([$student_id]);
    $student = $stmt_student->fetch();

    // Fetch messages for this student
    $stmt_messages = $pdo->prepare("SELECT * FROM messages WHERE student_id = ? ORDER BY created_at ASC");
    $stmt_messages->execute([$student_id]);
    $messages = $stmt_messages->fetchAll();

    // Handle sending message
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
        $message = trim($_POST['message']);
        if ($message) {
            $stmt_insert = $pdo->prepare("INSERT INTO messages (student_id, message, from_admin) VALUES (?, ?, 1)");
            $stmt_insert->execute([$student_id, $message]);
            header("Location: ?page=messaging&student_id=$student_id");
            exit;
        }
    }
} else {
    // Fetch all students with their last message date in one query (Resolves N+1 problem)
    $stmt_students = $pdo->query("
        SELECT s.id, s.fullName, s.application_id, MAX(m.created_at) as last_message_at 
        FROM students s 
        LEFT JOIN messages m ON s.id = m.student_id 
        WHERE s.admission_status != 'draft'
        GROUP BY s.id 
        ORDER BY last_message_at DESC, s.fullName ASC
    ");
    $students = $stmt_students->fetchAll();
}
?>

<div class="page-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col">
                <h2><i class="fa-solid fa-envelope me-2"></i>Messaging Center</h2>
                <?php if ($student_id): ?>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="?page=messaging">Messaging</a></li>
                            <li class="breadcrumb-item active">Conversation</li>
                        </ol>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($student_id && $student): ?>
    <div class="conversation-card">
        <div class="conversation-header">
            <h5>
                <div class="student-avatar">
                    <?php echo strtoupper(substr($student['fullName'], 0, 1)); ?>
                </div>
                <?php echo htmlspecialchars($student['fullName']); ?>
                <small class="ms-2 opacity-75">(<?php echo htmlspecialchars($student['application_id']); ?>)</small>
            </h5>
            <a href="?page=messaging" class="btn btn-sm btn-back ms-auto">
                <i class="fa-solid fa-arrow-left me-1"></i>Back to Students
            </a>
        </div>

        <div class="messages-container" id="messages-container">
            <?php if (empty($messages)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-comments"></i>
                    <h6>No messages yet</h6>
                    <p>Start the conversation by sending a message below.</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $message): ?>
                    <div class="message <?php echo $message['from_admin'] ? 'admin' : 'student'; ?>">
                        <div class="avatar">
                            <?php echo $message['from_admin'] ? 'A' : strtoupper(substr($student['fullName'], 0, 1)); ?>
                        </div>
                        <div class="content">
                            <div class="timestamp">
                                <?php echo $message['from_admin'] ? 'Admin' : htmlspecialchars($student['fullName']); ?> •
                                <?php echo date('M d, H:i', strtotime($message['created_at'])); ?>
                            </div>
                            <div class="bubble">
                                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="message-input-area">
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your message here..." required autocomplete="off" style="padding: 1rem 1.5rem; border-radius: 12px 0 0 12px;">
                    <button type="submit" class="btn btn-amoud px-4" style="border-radius: 0 12px 12px 0;">
                        <i class="fa-solid fa-paper-plane me-2"></i>Send
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="table-card">
        <div class="card-header bg-white border-bottom-0 py-4 px-5">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 fw-bold"><i class="fa-solid fa-comments me-2 text-primary"></i>Messaging Center</h5>
                    <p class="text-muted small mb-0">Select a student to start or continue a conversation.</p>
                </div>
                <form method="GET" class="d-flex gap-2" style="max-width: 350px;">
                    <input type="hidden" name="page" value="messaging">
                    <input type="text" name="search" class="form-control" placeholder="Search student name..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button type="submit" class="btn btn-amoud py-1 px-3">Search</button>
                </form>
            </div>
            
            <ul class="nav nav-tabs mt-4 border-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo !isset($_GET['tab']) || $_GET['tab'] == 'recent' ? 'active fw-bold border-bottom border-primary border-3' : ''; ?>" 
                       href="?page=messaging&tab=recent" style="border:none; color:<?php echo !isset($_GET['tab']) || $_GET['tab'] == 'recent' ? 'var(--amoud-green)' : '#888'; ?>">
                       <i class="fa-solid fa-clock-rotate-left me-2"></i>Recent Chats
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo isset($_GET['tab']) && $_GET['tab'] == 'all' ? 'active fw-bold border-bottom border-primary border-3' : ''; ?>" 
                       href="?page=messaging&tab=all" style="border:none; color:<?php echo isset($_GET['tab']) && $_GET['tab'] == 'all' ? 'var(--amoud-green)' : '#888'; ?>">
                       <i class="fa-solid fa-user-plus me-2"></i>New Conversation
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <?php 
            $tab = $_GET['tab'] ?? 'recent';
            $search = $_GET['search'] ?? '';
            
            if ($search) {
                // If searching, search across ALL students regardless of tab
                $display_students = array_filter($students, function($s) use ($search) {
                    return stripos($s['fullName'], $search) !== false || stripos($s['application_id'], $search) !== false;
                });
            } elseif ($tab == 'recent') {
                // Filter only students who HAVE messages
                $display_students = array_filter($students, function($s) {
                    return $s['last_message_at'] !== null;
                });
            } else {
                // Show ALL students to allow new chats
                $display_students = $students;
            }
            ?>
            <?php if (empty($display_students)): ?>
                <div class="text-center py-5">
                    <i class="fa-solid fa-magnifying-glass fa-3x text-muted mb-3"></i>
                    <h6><?php echo $search ? 'No students found matching "'.htmlspecialchars($search).'"' : ($tab == 'recent' ? 'No active conversations found.' : 'No students found.'); ?></h6>
                    <?php if ($search): ?>
                        <p class="text-muted">Try searching with a different name or ID.</p>
                    <?php elseif ($tab == 'recent'): ?>
                        <p class="text-muted">Go to "New Conversation" to start messaging students.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="px-5">Student Name</th>
                                <th>Application ID</th>
                                <th>Last Message</th>
                                <th class="px-5 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($display_students as $stud): ?>
                                <tr>
                                    <td class="px-5">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3">
                                                <?php echo strtoupper(substr($stud['fullName'], 0, 1)); ?>
                                            </div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($stud['fullName']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="bg-light px-2 py-1 rounded"><?php echo htmlspecialchars($stud['application_id']); ?></code>
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            <?php if ($stud['last_message_at']): ?>
                                                <i class="fa-solid fa-clock-rotate-left me-1"></i>
                                                <?php echo date('M d, Y', strtotime($stud['last_message_at'])); ?>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted fw-normal border">New Chat</span>
                                            <?php endif; ?>
                                        </span>
                                    </td>
                                    <td class="px-5 text-end">
                                        <a href="?page=messaging&student_id=<?php echo $stud['id']; ?>" class="btn btn-amoud btn-sm">
                                            <i class="fa-solid fa-comment-dots me-2"></i><?php echo $stud['last_message_at'] ? 'Continue' : 'Start Chat'; ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const messagesContainer = document.getElementById('messages-container');
    if (messagesContainer) {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
});
</script>