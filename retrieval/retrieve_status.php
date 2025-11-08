<?php
// retrieve_status.php
header('Content-Type: application/json');
require_once 'config.php'; 

$response = ['success' => false, 'message' => '', 'status' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_ref'])) {
    $request_ref = strtoupper(trim($_POST['request_ref'])); 

    try {
        $sql = "SELECT r.status, s.fullname, s.matric_no
                FROM requests r
                JOIN students s ON r.student_id = s.id
                WHERE r.request_ref = :ref";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['ref' => $request_ref]);
        $record = $stmt->fetch();

        if ($record) {
            $response['success'] = true;
            $response['status'] = strtoupper($record['status']);
            $response['message'] = "Found record for **{$record['fullname']}** (Matric: {$record['matric_no']}).";
        } else {
            $response['message'] = "Request Reference **{$request_ref}** was not found. Please verify the number.";
        }

    } catch (PDOException $e) {
        error_log("DB Error in retrieve_status: " . $e->getMessage());
        $response['message'] = "A system error occurred. Please try again later.";
    }
} else {
    $response['message'] = "Invalid request or missing reference number.";
}

echo json_encode($response);
?>