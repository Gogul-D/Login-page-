<?php
// includes/validation.php

function validate_username(string $username): array
{
    $username = trim($username);

    if (empty($username)) {
        return ['valid' => false, 'message' => 'Username is required.'];
    }
    if (strlen($username) < 3) {
        return ['valid' => false, 'message' => 'Username must be at least 3 characters long.'];
    }
    if (strlen($username) > 20) {
        return ['valid' => false, 'message' => 'Username cannot exceed 20 characters.'];
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return ['valid' => false, 'message' => 'Username can only contain letters, numbers and underscores.'];
    }

    return ['valid' => true, 'message' => ''];
}

function validate_email(string $email): array
{
    $email = trim($email);

    if (empty($email)) {
        return ['valid' => false, 'message' => 'Email is required.'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'message' => 'Please enter a valid email address.'];
    }

    return ['valid' => true, 'message' => ''];
}

function validate_password(string $password): array
{
    if (empty($password)) {
        return ['valid' => false, 'message' => 'Password is required.'];
    }

    $errors = [];

    if (strlen($password) < 8)               $errors[] = 'at least 8 characters';
    if (!preg_match('/[A-Z]/', $password))   $errors[] = 'one uppercase letter';
    if (!preg_match('/[a-z]/', $password))   $errors[] = 'one lowercase letter';
    if (!preg_match('/\d/', $password))      $errors[] = 'one number';
    if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password))
                                             $errors[] = 'one special character';

    if ($errors) {
        return [
            'valid'   => false,
            'message' => 'Password must contain: ' . implode(', ', $errors) . '.'
        ];
    }

    return ['valid' => true, 'message' => ''];
}