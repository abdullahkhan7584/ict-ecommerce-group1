
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Function to return JSON response

function sendResponse($success, $message, $status = 200) {

    http_response_code($status);

    echo json_encode([
        "success" => $success,
        "message" => $message
    ]);

    exit;
}


// Allow POST requests only

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Allow: POST');

    sendResponse(false, "Invalid request method.", 405);

}


// Receive email from the form

$email = $_POST['email'] ?? '';


// Prevent invalid data types

if (!is_string($email)) {

    sendResponse(false, "Invalid email address.", 400);

}


// Remove spaces and normalize email

$email = strtolower(trim($email));


// Check empty input

if ($email === '') {

    sendResponse(false, "Please enter your email address.", 400);

}


// Validate email address

if (strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)) {

    sendResponse(false, "Please enter a valid email address.", 400);

}


// Private storage location

$storageDirectory = 'C:/xampp/torquex-data';

$storageFile = $storageDirectory . '/subscribers.json';


// Check storage directory

if (!is_dir($storageDirectory)) {

    sendResponse(false, "Subscription service is unavailable.", 500);

}


// Open subscriber file

$file = @fopen($storageFile, 'c+');

if ($file === false) {

    sendResponse(false, "Unable to access subscription storage.", 500);

}


// Lock file to prevent simultaneous modifications

if (!flock($file, LOCK_EX)) {

    fclose($file);

    sendResponse(false, "Server is busy. Please try again.", 503);

}


// Read existing subscriptions

rewind($file);

$content = stream_get_contents($file);

if ($content === false) {

    flock($file, LOCK_UN);
    fclose($file);

    sendResponse(false, "Unable to read subscription storage.", 500);

}


if (trim($content) === '') {

    $subscribers = [];

} else {

    $subscribers = json_decode($content, true);

}


// Check whether stored JSON is valid

if (!is_array($subscribers)) {

    flock($file, LOCK_UN);
    fclose($file);

    sendResponse(false, "Subscription storage error.", 500);

}


// Check duplicate subscriptions

foreach ($subscribers as $subscriber) {

    if (!is_array($subscriber) ||
        !isset($subscriber['email']) ||
        !is_string($subscriber['email'])) {

        flock($file, LOCK_UN);
        fclose($file);

        sendResponse(false, "Subscription storage error.", 500);

    }

    if (strtolower($subscriber['email']) === $email) {

        flock($file, LOCK_UN);
        fclose($file);

        sendResponse(
            false,
            "This email is already subscribed to TorqueX.",
            409
        );

    }

}


// Add new subscriber

$subscribers[] = [

    "email" => $email,

    "subscribed_at" => gmdate('Y-m-d\TH:i:s\Z'),

    "status" => "active"

];


// Convert array to JSON

$jsonData = json_encode(
    $subscribers,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
);

if ($jsonData === false) {

    flock($file, LOCK_UN);
    fclose($file);

    sendResponse(false, "Unable to process subscription.", 500);

}


// Save updated subscriptions

rewind($file);

$written = fwrite($file, $jsonData);

$saved = $written === strlen($jsonData)
         && ftruncate($file, strlen($jsonData))
         && fflush($file);


// Release file lock and close file

flock($file, LOCK_UN);

fclose($file);


// Check whether data was saved

if (!$saved) {

    sendResponse(false, "Unable to save subscription.", 500);

}


// Return success message

sendResponse(
    true,
    "Welcome to TorqueX! Your subscription is successful.",
    201
);
