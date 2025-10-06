<?php
/**
 * Validator Library
 * A reusable PHP library for input validation and sanitization
 * And also for security
 * 
 * Author: Aregbe Omotola Ayomide
 * Inspired by reusability of the controller design pattern
 * Copyright (c) 2024 Aregbe Omotola Ayomide. All rights reserved.
 * fully customizable and reusable
 * version 1.0.0
 */
declare(strict_types = 1);

class SecureInput {
    private $errors = [];
    private $csrf_token_name = 'csrf_token';
    
    /**
     * Validates an email address
     */
    public function validateEmail(string $email): bool {
        $email = $this->sanitizeString($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Invalid email format';
            return false;
        }
        return true;
    }
    
    /**
     * Validates a phone number (international format)
     * 
     */
    public function validatePhone(string $phone): bool {
        $phone = $this->sanitizeString($phone);
        // Basic international phone number validation (allows + and numbers)
        if (!preg_match('/^\+?[1-9]\d{1,14}$/', $phone)) {
            $this->errors[] = 'Invalid phone number format';
            return false;
        }
        return true;
    }
    
    /**
     * Validates a username (alphanumeric, 3-20 characters)
     */
    public function validateUsername(string $username): bool {
        $username = $this->sanitizeString($username);
        if (!preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)) {
            $this->errors[] = 'Username must be 3-20 alphanumeric characters';
            return false;
        }
        return true;
    }
    
    /**
     * Validates a password (min 8 chars, with requirements)
     */
    public function validatePassword(string $password): bool {
        $password = $this->sanitizeString($password);
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
            $this->errors[] = 'Password must be at least 8 characters, including uppercase, lowercase, number, and special character';
            return false;
        }
        return true;
    }
    
    /**
     * Sanitizes input string (strips tags, trims, escapes quotes)
     */
    public function sanitizeString(string $input): string {
        // Remove HTML tags
        $input = strip_tags($input);
        // Trim whitespace
        $input = trim($input);
        // Escape special characters for HTML output
        $input = htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return $input;
    }
    
    /**
     * Sanitizes input specifically for SQL queries
     * Optional method, uses my fav db connection method
     * can change to PDO if needed
     */
    public function sanitizeForSQL(string $input, mysqli $connection): string {
        return mysqli_real_escape_string($connection, $this->sanitizeString($input));
    }
    
    /**
     * Generates a CSRF token
     * can be implemented in forms for validation or other places 
     * you might need crsf security layer
     */
    public function generateCsrfToken(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $token = bin2hex(random_bytes(32));
        $_SESSION[$this->csrf_token_name] = $token;
        return $token;
    }
    
    /**
     * Verifies a CSRF token
     */
    public function verifyCsrfToken(string $token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION[$this->csrf_token_name]) || $_SESSION[$this->csrf_token_name] !== $token) {
            $this->errors[] = 'Invalid CSRF token';
            return false;
        }
        
        // Clear token after verification
        unset($_SESSION[$this->csrf_token_name]);
        return true;
    }
    
    /**
     * Returns validation errors in array
     * can be customized in View to display errors
     */
    public function getErrors(): array {
        return $this->errors;
    }
    
    /**
     * Returns JSON response for API usage
     */
    public function jsonResponse(bool $success, string $message, array $data = []): string {
        $response = [
            'success' => $success,
            'message' => $message,
            'errors' => $this->getErrors(),
            'data' => $data
        ];
        
        header('Content-Type: application/json');
        return json_encode($response);
    }
}

// Example Usage:
// Check README attached to this file
?>