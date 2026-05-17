<?php
require_once 'db.php';

try {
    $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    
    // Drop existing tables
    $pdo->exec("DROP TABLE IF EXISTS messages");
    $pdo->exec("DROP TABLE IF EXISTS students");

    // Define column types based on driver
    $primaryKey = ($driver === 'mysql') ? "INT PRIMARY KEY AUTO_INCREMENT" : "INTEGER PRIMARY KEY AUTOINCREMENT";
    
    // Create students table
    $sql = "CREATE TABLE students (
        id $primaryKey,
        application_id TEXT,
        username TEXT DEFAULT NULL,
        password TEXT DEFAULT NULL,
        fullName TEXT NOT NULL,
        age INTEGER NOT NULL,
        phone TEXT NOT NULL,
        parentName TEXT NOT NULL,
        parentPhone TEXT NOT NULL,
        rollNumber TEXT,
        schoolName TEXT,
        certificateFile TEXT,
        type TEXT NOT NULL,
        paymentStatus INTEGER DEFAULT 0,
        uniqueId TEXT DEFAULT NULL,
        admission_status TEXT DEFAULT 'pending',
        dashboard_granted INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    
    // Create messages table
    $sql_messages = "CREATE TABLE messages (
        id $primaryKey,
        student_id INTEGER NOT NULL,
        message TEXT NOT NULL,
        from_admin INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id)
    )";
    $pdo->exec($sql_messages);
    
    echo "Database initialized successfully on $driver.";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
