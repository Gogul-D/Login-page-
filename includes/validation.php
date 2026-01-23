<?php
// includes/validation.php

function validate_username($username) {
    if (empty(trim($username))) {
        return "Username is required.";
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return "Username can only contain letters, numbers, and underscores.";
    }
    return "";
}

function validate_email($email) {
    if (empty(trim($email))) {
        return "Email is required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format.";
    }
    return "";
}

function validate_password($password) {
    if (empty(trim($password))) {
        return "Password is required.";
    }
    if (strlen($password) < 8) {
        return "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[^a-zA-Z0-9]/', $password)) 
    {
        return "Password must contain at least one uppercase letter, one digit, and one special character.";
    }
    return "";
}