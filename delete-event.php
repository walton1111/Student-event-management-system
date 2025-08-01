<?php
/**
 * Student Event Management System - Delete Event
 * Handles event deletion for event creators
 */

require_once 'includes/auth.php';
require_once 'includes/events.php';

// Redirect to login if not authenticated
requireLogin();

$currentUser = getCurrentUser();

// Get event ID from URL
$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($eventId === 0) {
    header('Location: index.php');
    exit();
}

// Get event data to verify ownership
$event = getEventById($eventId);

if (!$event) {
    header('Location: index.php');
    exit();
}

// Check if user is the creator
if ($event['created_by'] != $currentUser['user_id']) {
    header('Location: index.php');
    exit();
}

// Handle deletion
$result = deleteEvent($eventId, $currentUser['user_id']);

// Redirect with message
if ($result['success']) {
    // Redirect to my events page with success message
    header('Location: my-events.php?message=' . urlencode($result['message']) . '&type=success');
} else {
    // Redirect to my events page with error message
    header('Location: my-events.php?message=' . urlencode($result['message']) . '&type=error');
}
exit();
?>