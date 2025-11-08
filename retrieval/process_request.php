<?php
header('Content-Type: application/json');
require_once 'config.php';

$response = ['success' => false, 'message' => '', 'ref' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $matric_no = strtoupper(trim($_POST['matric_no'] ?? ''));
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');

    if (empty($matric_no) || empty($fullname) || empty($email) || empty($phone) || empty($purpose)) {
        $response['message'] = "All fields are required.";
        echo json_encode($response);
        exit;
    }

    try {
       
        $pdo->beginTransaction();

       
        $stmt = $pdo->prepare("SELECT id FROM students WHERE matric_no = :matric_no");
        $stmt->execute(['matric_no' => $matric_no]);
        $student_id = $stmt->fetchColumn();

        if (!$student_id) {
            $stmt = $pdo->prepare("INSERT INTO students (matric_no, fullname, phone, email) VALUES (:matric_no, :fullname, :phone, :email)");
            $stmt->execute(['matric_no' => $matric_no, 'fullname' => $fullname, 'phone' => $phone, 'email' => $email]);
            $student_id = $pdo->lastInsertId();
        } else {
          
            $stmt = $pdo->prepare("UPDATE students SET fullname = :fullname, phone = :phone, email = :email WHERE id = :id");
            $stmt->execute(['fullname' => $fullname, 'phone' => $phone, 'email' => $email, 'id' => $student_id]);
        }
        
       
        $request_ref = 'APX' . substr(time(), -5) . mt_rand(10, 99); 

       
        $stmt = $pdo->prepare("INSERT INTO requests (student_id, request_ref, purpose, status) VALUES (:student_id, :ref, :purpose, 'pending')");
        $stmt->execute(['student_id' => $student_id, 'ref' => $request_ref, 'purpose' => $purpose]);
        
        $pdo->commit(); // End Transaction

        $response['success'] = true;
        $response['message'] = "Your request has been logged successfully.";
        $response['ref'] = $request_ref;

    } catch (PDOException $e) {
        $pdo->rollBack();
        if ($e->getCode() == '23000') { 
             $response['message'] = "A request for this record may be pending. Please use the tracker.";
        } else {
             $response['message'] = "Database error: " . $e->getMessage();
        }
    }

} else {
    $response['message'] = "Invalid submission method.";
}

echo json_encode($response);
?>