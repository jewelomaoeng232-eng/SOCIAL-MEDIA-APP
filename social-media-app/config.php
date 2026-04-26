<?php
session_start();

// Sample Users Database (Array instead of MySQL)
$users = [
    "admin" => [
        "password" => "admin123",  // In production, use password_hash()
        "name" => "Administrator"
    ],
    "john" => [
        "password" => "john456",
        "name" => "John Doe"
    ],
    "jane" => [
        "password" => "jane789",
        "name" => "Jane Smith"
    ]
];

// Function to verify login
function verifyLogin($username, $password, $users) {
    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        return [
            'success' => true,
            'name' => $users[$username]['name']
        ];
    }
    return ['success' => false];
}
?>