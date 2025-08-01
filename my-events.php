<?php
/**
 * Student Event Management System - My Events Page
 * Shows user's created events and registered events
 */

require_once 'includes/auth.php';
require_once 'includes/events.php';

// Redirect to login if not authenticated
requireLogin();

$currentUser = getCurrentUser();
$createdEvents = getUserCreatedEvents($currentUser['user_id']);
$registeredEvents = getUserRegistrations($currentUser['user_id']);

// Handle messages from URL parameters (e.g., after deletion)
$message = '';
$messageType = '';
if (isset($_GET['message']) && isset($_GET['type'])) {
    $message = $_GET['message'];
    $messageType = $_GET['type'];
}

// Handle event registration cancellation via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['action'];
    $eventId = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
    $userId = $currentUser['user_id'];
    
    if ($action === 'cancel') {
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
    <title>My Events - Student Event Management</title>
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
                <h1>My Events</h1>
                <p>Manage your created events and view your registrations</p>
            </div>

            <!-- Messages -->
            <?php if (!empty($message)): ?>
                <div class="message <?php echo htmlspecialchars($messageType); ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Message Container for AJAX responses -->
            <div id="message-container"></div>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3><?php echo count($createdEvents); ?></h3>
                    <p>Events Created</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo count($registeredEvents); ?></h3>
                    <p>Events Registered</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo array_sum(array_column($createdEvents, 'registration_count')); ?></h3>
                    <p>Total Registrations</p>
                </div>
            </div>

            <!-- Created Events Section -->
            <div class="section">
                <h2>Events I Created</h2>
                <?php if (empty($createdEvents)): ?>
                    <p>You haven't created any events yet. <a href="create-event.php">Create your first event!</a></p>
                <?php else: ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Event Title</th>
                                    <th>Date & Time</th>
                                    <th>Registrations</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($createdEvents as $event): ?>
                                    <?php
                                    $eventDate = new DateTime($event['event_date']);
                                    $now = new DateTime();
                                    $isPastEvent = $eventDate < $now;
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($event['title']); ?></strong>
                                            <br>
                                            <small><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</small>
                                        </td>
                                        <td>
                                            <?php echo $eventDate->format('M j, Y \a\t g:i A'); ?>
                                            <?php if ($isPastEvent): ?>
                                                <br><small style="color: #666;">Ended</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge"><?php echo $event['registration_count']; ?> registered</span>
                                        </td>
                                        <td>
                                            <?php if (!$isPastEvent): ?>
                                                <a href="edit-event.php?id=<?php echo $event['event_id']; ?>" 
                                                   class="btn btn-warning btn-small">Edit</a>
                                            <?php endif; ?>
                                            <a href="delete-event.php?id=<?php echo $event['event_id']; ?>" 
                                               class="btn btn-danger btn-small" 
                                               data-confirm="Are you sure you want to delete '<?php echo htmlspecialchars($event['title']); ?>'? This action cannot be undone.">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Registered Events Section -->
            <div class="section">
                <h2>Events I'm Registered For</h2>
                <?php if (empty($registeredEvents)): ?>
                    <p>You haven't registered for any events yet. <a href="index.php">Browse available events!</a></p>
                <?php else: ?>
                    <div class="events-grid">
                        <?php foreach ($registeredEvents as $event): ?>
                            <?php
                            $eventDate = new DateTime($event['event_date']);
                            $registeredDate = new DateTime($event['registered_at']);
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
                                
                                <div class="event-meta">
                                    <small>Registered on <?php echo $registeredDate->format('M j, Y'); ?></small>
                                </div>
                                
                                <div class="event-actions">
                                    <?php if ($isPastEvent): ?>
                                        <span class="btn btn-secondary btn-small" style="opacity: 0.6;">Event Ended</span>
                                    <?php else: ?>
                                        <button class="btn btn-warning btn-small" 
                                                data-ajax-action="cancel" 
                                                data-event-id="<?php echo $event['event_id']; ?>"
                                                data-url="my-events.php">Cancel Registration</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="js/main.js"></script>
</body>
</html>