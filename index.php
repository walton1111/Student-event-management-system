<?php
/**
 * Student Event Management System - Main Dashboard
 * Shows all available events and allows users to register
 */

require_once 'includes/auth.php';
require_once 'includes/events.php';

// Redirect to login if not authenticated
requireLogin();

$currentUser = getCurrentUser();
$allEvents = getAllEvents();

// Handle event registration/cancellation via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['action'];
    $eventId = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
    $userId = $currentUser['user_id'];
    
    if ($action === 'register') {
        $result = registerForEvent($userId, $eventId);
    } elseif ($action === 'cancel') {
        $result = cancelRegistration($userId, $eventId);
    } else {
        $result = ['success' => false, 'message' => 'Invalid action'];
    }
    
    echo json_encode($result);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Event Management</title>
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
            <!-- Page Header -->
            <div class="page-header">
                <h1>Upcoming Events</h1>
                <p>Discover and register for exciting events happening around campus</p>
            </div>

            <!-- Message Container for AJAX responses -->
            <div id="message-container"></div>

            <!-- Events Grid -->
            <?php if (empty($allEvents)): ?>
                <div class="section text-center">
                    <h2>No Events Available</h2>
                    <p>There are currently no events available. Check back later or <a href="create-event.php">create your own event</a>!</p>
                </div>
            <?php else: ?>
                <div class="events-grid">
                    <?php foreach ($allEvents as $event): ?>
                        <?php
                        $isRegistered = isUserRegistered($currentUser['user_id'], $event['event_id']);
                        $isCreator = $event['created_by'] == $currentUser['user_id'];
                        $eventDate = new DateTime($event['event_date']);
                        $now = new DateTime();
                        $isPastEvent = $eventDate < $now;
                        ?>
                        <div class="event-card">
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                            <p><?php echo htmlspecialchars($event['description']); ?></p>
                            
                            <div class="event-meta">
                                <span class="event-date">
                                    <?php echo $eventDate->format('F j, Y \a\t g:i A'); ?>
                                </span>
                                <span class="event-creator">
                                    by <?php echo htmlspecialchars($event['creator_name']); ?>
                                </span>
                            </div>
                            
                            <div class="event-actions">
                                <?php if ($isCreator): ?>
                                    <a href="edit-event.php?id=<?php echo $event['event_id']; ?>" class="btn btn-warning btn-small">Edit</a>
                                    <a href="delete-event.php?id=<?php echo $event['event_id']; ?>" 
                                       class="btn btn-danger btn-small" 
                                       data-confirm="Are you sure you want to delete this event?">Delete</a>
                                <?php elseif ($isPastEvent): ?>
                                    <span class="btn btn-secondary btn-small" style="opacity: 0.6;">Event Ended</span>
                                <?php elseif ($isRegistered): ?>
                                    <button class="btn btn-warning btn-small" 
                                            data-ajax-action="cancel" 
                                            data-event-id="<?php echo $event['event_id']; ?>"
                                            data-url="index.php">Cancel Registration</button>
                                <?php else: ?>
                                    <button class="btn btn-success btn-small" 
                                            data-ajax-action="register" 
                                            data-event-id="<?php echo $event['event_id']; ?>"
                                            data-url="index.php">Register</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="js/main.js"></script>
</body>
</html>