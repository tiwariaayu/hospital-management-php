<?php
require_once 'config.php';

header('Content-Type: application/json');

$search = isset($_GET['search']) ? $_GET['search'] : '';
$doctors = [];

try {
    if (!empty($search)) {
        $search = "%$search%";
        $stmt = $conn->prepare("SELECT id, name, mobile FROM users WHERE role='doctor' AND name LIKE ?");
        $stmt->bind_param("s", $search);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query("SELECT id, name, mobile FROM users WHERE role='doctor'");
    }

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    }

    echo json_encode($doctors);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error fetching doctors']);
}
