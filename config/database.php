<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cafe_omahpertelon'); // Tetap gunakan nama database yang sama agar data sinkron
define('DB_CHARSET', 'utf8mb4');

// Connect to database
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset(DB_CHARSET);
    
} catch (Exception $e) {
    // Jika database belum ada, Anda harus mengimpor database.sql terlebih dahulu
    // Silakan abaikan pesan ini jika sedang dalam tahap pengembangan lokal
    // die("Database Error: " . $e->getMessage());
}

// Helper function for prepared statements
function db_query($query, $params = [], $types = '') {
    global $conn;
    
    if (!$conn) return false;

    if (empty($params)) {
        return $conn->query($query);
    }
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    if (!empty($types) && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt;
}

// Helper function to get single row
function db_get_row($query, $params = [], $types = '') {
    $result = db_query($query, $params, $types);
    if (!$result) return null;

    if ($result instanceof mysqli_stmt) {
        $res = $result->get_result();
        if ($res instanceof mysqli_result && $res->num_rows > 0) {
            return $res->fetch_assoc();
        }
        return null;
    }

    if ($result instanceof mysqli_result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }

    return null;
}

// Helper function to get all rows
function db_get_all($query, $params = [], $types = '') {
    $result = db_query($query, $params, $types);
    $rows = [];

    if (!$result) return $rows;

    if ($result instanceof mysqli_stmt) {
        $res = $result->get_result();
        if ($res instanceof mysqli_result) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
            }
        }
    } else if ($result instanceof mysqli_result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }

    return $rows;
}
?>
