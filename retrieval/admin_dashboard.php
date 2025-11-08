<?php
// admin_dashboard.php
require_once 'config.php';

// Check for session to ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.html');
    exit;
}

// ===================================
// 1. Handle AJAX Status Update (LOGIC REMAINS THE SAME - AUTO-NOTIFICATION ACTIVE)
// ===================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];

    $request_id = $_POST['request_id'] ?? 0;
    $new_status = strtolower(trim($_POST['new_status'] ?? ''));

    if (empty($request_id) || !in_array($new_status, ['pending', 'approved', 'ready', 'collected', 'rejected'])) {
        $response['message'] = "Invalid status or request ID.";
        echo json_encode($response);
        exit;
    }

    try {
        // Fetch current data for logging and notification check
        $stmt = $pdo->prepare("
            SELECT r.status, r.notified, r.request_ref, s.fullname, s.email 
            FROM requests r
            JOIN students s ON r.student_id = s.id
            WHERE r.id = :id
        ");
        $stmt->execute(['id' => $request_id]);
        $data = $stmt->fetch();

        if (!$data) {
            $response['message'] = "Request not found.";
            echo json_encode($response);
            exit;
        }

        $current_notified = $data['notified'];

        // Update the status
        $update_stmt = $pdo->prepare("
            UPDATE requests 
            SET status = :new_status, updated_at = NOW()
            WHERE id = :id
        ");
        $update_stmt->execute(['new_status' => $new_status, 'id' => $request_id]);

        $notification_message = "Status updated to **{$new_status}**.";

        // --- AUTO-NOTIFICATION LOGIC ---
        if ($new_status === 'ready' && $current_notified == 0) {
            // Note: send_notification must be defined in config.php and requires PHPMailer setup
            if (function_exists('send_notification')) {
                 $email_sent = send_notification(
                    $data['email'], 
                    $data['fullname'], 
                    $data['request_ref'], 
                    $new_status
                );

                if ($email_sent) {
                    // Set notified flag
                    $update_notify_stmt = $pdo->prepare("UPDATE requests SET notified = 1 WHERE id = :id");
                    $update_notify_stmt->execute(['id' => $request_id]);
                    $notification_message .= " **Email notification sent.**";
                } else {
                    $notification_message .= " **ERROR: Email failed to send!** (Check config.php).";
                }
            } else {
                $notification_message .= " **WARNING: send_notification function missing (PHPMailer not configured).**";
            }
        }
        
        $response['success'] = true;
        $response['message'] = $notification_message;

    } catch (PDOException $e) {
        error_log("Admin update error: " . $e->getMessage());
        $response['message'] = "Database error during update.";
    }

    echo json_encode($response);
    exit; 
}

// ===================================
// 2. Dashboard Display Logic
// ===================================

// Fetch all requests, joining student details
$sql = "SELECT r.*, s.fullname, s.matric_no, s.email, s.phone 
        FROM requests r
        JOIN students s ON r.student_id = s.id
        ORDER BY FIELD(r.status, 'pending', 'approved', 'ready', 'rejected', 'collected'), r.requested_at DESC";

$stmt = $pdo->query($sql);
$requests = $stmt->fetchAll();

// Fetch summary stats
$stats_sql = "SELECT status, COUNT(*) as count FROM requests GROUP BY status";
$stats_stmt = $pdo->query($stats_sql);
$stats = $stats_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$total_requests = array_sum($stats);

// HTML Generation below:
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Abia Poly Records</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
       
        
        :root {
            --admin-primary: #4a148c; 
            --admin-secondary: #ab47bc; 
            --admin-bg: #f3e5f5; 
            --text-dark: #333;
            --card-bg: white;
            --shadow-strong: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

     
        body { background-color: var(--admin-bg); }
        .header { 
            background-color: var(--admin-primary); 
            padding: 30px 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .header h1 { font-size: 2em; margin-bottom: 5px; }
        .container { max-width: 1400px; padding: 20px; }

        #stats-summary {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            flex: 1;
            background: var(--card-bg);
            padding: 20px;
            border-radius: 10px;
            box-shadow: var(--shadow-strong);
            text-align: center;
            border-bottom: 4px solid var(--admin-secondary);
        }
        .stat-card h3 {
            font-size: 1.1em;
            color: #757575;
            margin-bottom: 5px;
        }
        .stat-card .count {
            font-size: 2.5em;
            font-weight: 700;
            color: var(--admin-primary);
        }
      

        .stat-pending { border-color: #ff9800; }
        .stat-ready { border-color: #4caf50; }
        .stat-total .count { color: #004d40; }


       
        #request-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 20px;
        }

        
        .request-card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 25px;
            border-top: 5px solid var(--admin-secondary);
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
        }
        .request-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .ref-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .ref-header h3 {
            color: var(--admin-primary);
            font-size: 1.4em;
            font-weight: 700;
        }
        
        .student-info p {
            margin: 5px 0;
            font-size: 0.95em;
        }
        .student-info strong {
            font-weight: 600;
            color: #6a1b9a;
        }
        
        .purpose-text {
            margin-top: 15px;
            padding: 10px;
            background: #f8f8f8;
            border-left: 3px solid #ccc;
            border-radius: 4px;
            font-size: 0.9em;
            color: #555;
            height: 70px;
            overflow: auto;
        }
        
       
        .status-badge { font-weight: 700; padding: 5px 10px; border-radius: 20px; }
        .status-pending { background-color: #ff9800; color: white; }
        .status-ready { background-color: #4caf50; color: white; } 
        .status-approved { background-color: #2196f3; color: white; }
        .status-rejected { background-color: #f44336; color: white; }
        .status-collected { background-color: #795548; color: white; }

     
        .action-footer {
            margin-top: auto; 
            padding-top: 15px;
            border-top: 1px dashed #eee;
        }
        .action-footer .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .action-footer button {
            flex-grow: 1;
            padding: 8px 10px;
            font-size: 0.85em;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.15s;
        }

        .action-cell .btn-approve { background-color: #03a9f4; }
        .action-cell .btn-ready { background-color: #4caf50; }
        .action-cell .btn-collected { background-color: #795548; }
        .action-cell .btn-reject { background-color: #f44336; }
        
        .action-footer button:disabled { opacity: 0.4; cursor: not-allowed; }
        
      
        .notif-status {
            font-size: 1.1em;
            color: #4caf50;
            margin-left: 10px;
        }
        .notif-status.no {
            color: #f44336;
        }
        
      
        @media (max-width: 768px) {
            #stats-summary { flex-direction: column; }
            .stat-card { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="admin_dashboard.php?action=logout" class="logout-btn">Logout</a>
        <h1>Records Management Dashboard</h1>
        <p>Welcome, <?= $_SESSION['admin_user'] ?? 'Admin' ?>. Manage all student requests below.</p>
    </div>

    <div class="container" id="adminDashboard">
        
        <div id="stats-summary">
            <div class="stat-card stat-total">
                <h3>Total Requests</h3>
                <div class="count"><?= $total_requests ?></div>
            </div>
            <div class="stat-card stat-pending">
                <h3>Pending Approval</h3>
                <div class="count"><?= $stats['pending'] ?? 0 ?></div>
            </div>
            <div class="stat-card stat-ready">
                <h3>Ready for Collection</h3>
                <div class="count"><?= $stats['ready'] ?? 0 ?></div>
            </div>
            <div class="stat-card stat-collected">
                <h3>Completed</h3>
                <div class="count"><?= $stats['collected'] ?? 0 ?></div>
            </div>
        </div>

        <h2>Active Requests (<?= count($requests) ?> Detailed View)</h2>
        
        <div id="request-grid">
            <?php if (empty($requests)): ?>
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <h3>🎉 No outstanding requests found!</h3>
                    <p>The queue is currently empty.</p>
                </div>
            <?php endif; ?>
            
            <?php foreach ($requests as $request): 
                $current_status = $request['status'];
                $is_ready_or_collected = in_array($current_status, ['ready', 'collected']);
                $notified_icon = $request['notified'] == 1 ? '<span class="notif-status">&#9989;</span>' : '<span class="notif-status no">&#10060;</span>';
            ?>
            <div class="request-card">
                <div class="card-body">
                    <div class="ref-header">
                        <h3><?= htmlspecialchars($request['request_ref']) ?></h3>
                        <span class="status-badge status-<?= $current_status ?>"><?= strtoupper($current_status) ?></span>
                    </div>

                    <div class="student-info">
                        <p><strong>Name:</strong> <?= htmlspecialchars($request['fullname']) ?></p>
                        <p><strong>Matric No:</strong> <?= htmlspecialchars($request['matric_no']) ?></p>
                        <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($request['email']) ?>"><?= htmlspecialchars($request['email']) ?></a></p>
                        <p><strong>Requested:</strong> <small><?= date('M d, Y', strtotime($request['requested_at'])) ?></small></p>
                        <p><strong>Notification:</strong> Sent <?= $notified_icon ?></p>
                    </div>
                    
                    <p><strong>Purpose:</strong></p>
                    <div class="purpose-text">
                        <?= nl2br(htmlspecialchars($request['purpose'])) ?>
                    </div>
                </div>

                <div class="action-footer">
                    <div class="button-group action-cell">
                        <button class="status-btn btn-approve" data-id="<?= $request['id'] ?>" data-status="approved" <?= $current_status === 'approved' ? 'disabled' : '' ?>>Approve</button>
                        <button class="status-btn btn-ready" data-id="<?= $request['id'] ?>" data-status="ready" <?= $is_ready_or_collected ? 'disabled' : '' ?>>Ready & Notify</button>
                        <button class="status-btn btn-collected" data-id="<?= $request['id'] ?>" data-status="collected" <?= $current_status === 'collected' ? 'disabled' : '' ?>>Collected</button>
                        <button class="status-btn btn-reject" data-id="<?= $request['id'] ?>" data-status="rejected" <?= $is_ready_or_collected ? 'disabled' : '' ?>>Reject</button>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="admin_script.js"></script>
</body>
</html>
<?php


if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: admin.html');
    exit;
}
?>