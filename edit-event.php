<?php
/**
 * Student Event Management System - Edit Event Page
 * Allows users to edit their own events
 */

require_once 'includes/auth.php';
require_once 'includes/events.php';

// Redirect to login if not authenticated
requireLogin();

$currentUser = getCurrentUser();
$message = '';
$messageType = '';

// Get event ID from URL
$eventId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($eventId === 0) {
    header('Location: index.php');
    exit();
}

// Get event data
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

// Handle event update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = $_POST['event_date'] ?? '';
    
    // Server-side validation
    if (empty($title) || empty($description) || empty($eventDate)) {
        $message = 'Please fill in all fields';
        $messageType = 'error';
    } else {
        // Validate date is in the future
        $eventDateTime = new DateTime($eventDate);
        $now = new DateTime();
        
        if ($eventDateTime <= $now) {
            $message = 'Event date must be in the future';
            $messageType = 'error';
        } else {
            // Convert datetime-local format to MySQL datetime format
            $mysqlDateTime = date('Y-m-d H:i:s', strtotime($eventDate));
            
            // Attempt to update event
            $result = updateEvent($eventId, $title, $description, $mysqlDateTime, $currentUser['user_id']);
            
            if ($result['success']) {
                $message = $result['message'];
                $messageType = 'success';
                // Refresh event data
                $event = getEventById($eventId);
            } else {
                $message = $result['message'];
                $messageType = 'error';
            }
        }
    }
}

// Convert MySQL datetime to datetime-local format for the form
$eventDateForInput = date('Y-m-d\TH:i', strtotime($event['event_date']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Student Event Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>Student Event Management</h1>
                </div>
                <nav class="nav-links">
                    <a href="index.php">Dashboard</a>
                    <a href="my-events.php">My Events</a>
                    <a href="create-event.php">Create Event</a>
                    <div class="user-info">
                        <span>Welcome, <?php echo htmlspecialchars($currentUser['name']); ?></span>
                        <a href="logout.php" class="btn btn-secondary btn-small">Logout</a>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="form-container">
                <h2>Edit Event</h2>
                
                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <form id="event-form" method="POST" action="edit-event.php?id=<?php echo $eventId; ?>">
                    <div class="form-group">
                        <label for="title">Event Title</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="<?php echo htmlspecialchars($_POST['title'] ?? $event['title']); ?>"
                            required
                            maxlength="200"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Event Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            required
                            rows="5"
                        ><?php echo htmlspecialchars($_POST['description'] ?? $event['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_date">Event Date & Time</label>
                        <input 
                            type="datetime-local" 
                            id="event_date" 
                            name="event_date" 
                            value="<?php echo htmlspecialchars($_POST['event_date'] ?? $eventDateForInput); ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-full">Update Event</button>
                        <a href="my-events.php" class="btn btn-secondary btn-full mt-20">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="js/main.js"></script>
</body>
</html>