<?php
/**
 * Event management functions
 * Handles CRUD operations for events and registrations
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Get all events with creator information
 * @return array Array of events
 */
function getAllEvents() {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, u.name as creator_name 
            FROM events e 
            JOIN users u ON e.created_by = u.user_id 
            ORDER BY e.event_date ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get events error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get event by ID
 * @param int $eventId Event ID
 * @return array|null Event data or null if not found
 */
function getEventById($eventId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, u.name as creator_name 
            FROM events e 
            JOIN users u ON e.created_by = u.user_id 
            WHERE e.event_id = ?
        ");
        $stmt->execute([$eventId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get event error: " . $e->getMessage());
        return null;
    }
}

/**
 * Create a new event
 * @param string $title Event title
 * @param string $description Event description
 * @param string $eventDate Event date and time
 * @param int $createdBy User ID of creator
 * @return array Result array with success status and message
 */
function createEvent($title, $description, $eventDate, $createdBy) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, created_by) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $eventDate, $createdBy]);
        
        return ['success' => true, 'message' => 'Event created successfully', 'event_id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        error_log("Create event error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create event'];
    }
}

/**
 * Update an existing event
 * @param int $eventId Event ID
 * @param string $title Event title
 * @param string $description Event description
 * @param string $eventDate Event date and time
 * @param int $userId User ID (must be creator)
 * @return array Result array with success status and message
 */
function updateEvent($eventId, $title, $description, $eventDate, $userId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        // Check if user is the creator
        $stmt = $pdo->prepare("SELECT created_by FROM events WHERE event_id = ?");
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();
        
        if (!$event || $event['created_by'] != $userId) {
            return ['success' => false, 'message' => 'You can only edit events you created'];
        }
        
        $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, event_date = ? WHERE event_id = ?");
        $stmt->execute([$title, $description, $eventDate, $eventId]);
        
        return ['success' => true, 'message' => 'Event updated successfully'];
    } catch (PDOException $e) {
        error_log("Update event error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update event'];
    }
}

/**
 * Delete an event
 * @param int $eventId Event ID
 * @param int $userId User ID (must be creator)
 * @return array Result array with success status and message
 */
function deleteEvent($eventId, $userId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        // Check if user is the creator
        $stmt = $pdo->prepare("SELECT created_by FROM events WHERE event_id = ?");
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();
        
        if (!$event || $event['created_by'] != $userId) {
            return ['success' => false, 'message' => 'You can only delete events you created'];
        }
        
        $stmt = $pdo->prepare("DELETE FROM events WHERE event_id = ?");
        $stmt->execute([$eventId]);
        
        return ['success' => true, 'message' => 'Event deleted successfully'];
    } catch (PDOException $e) {
        error_log("Delete event error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete event'];
    }
}

/**
 * Register user for an event
 * @param int $userId User ID
 * @param int $eventId Event ID
 * @return array Result array with success status and message
 */
function registerForEvent($userId, $eventId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        // Check if already registered
        $stmt = $pdo->prepare("SELECT registration_id FROM registrations WHERE user_id = ? AND event_id = ?");
        $stmt->execute([$userId, $eventId]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Already registered for this event'];
        }
        
        $stmt = $pdo->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
        $stmt->execute([$userId, $eventId]);
        
        return ['success' => true, 'message' => 'Successfully registered for event'];
    } catch (PDOException $e) {
        error_log("Register event error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to register for event'];
    }
}

/**
 * Cancel event registration
 * @param int $userId User ID
 * @param int $eventId Event ID
 * @return array Result array with success status and message
 */
function cancelRegistration($userId, $eventId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Database connection failed'];
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM registrations WHERE user_id = ? AND event_id = ?");
        $stmt->execute([$userId, $eventId]);
        
        if ($stmt->rowCount() > 0) {
            return ['success' => true, 'message' => 'Registration cancelled successfully'];
        } else {
            return ['success' => false, 'message' => 'Registration not found'];
        }
    } catch (PDOException $e) {
        error_log("Cancel registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to cancel registration'];
    }
}

/**
 * Get user's event registrations
 * @param int $userId User ID
 * @return array Array of registered events
 */
function getUserRegistrations($userId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, r.registered_at, u.name as creator_name
            FROM registrations r
            JOIN events e ON r.event_id = e.event_id
            JOIN users u ON e.created_by = u.user_id
            WHERE r.user_id = ?
            ORDER BY e.event_date ASC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get user registrations error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get events created by user
 * @param int $userId User ID
 * @return array Array of created events
 */
function getUserCreatedEvents($userId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*, COUNT(r.registration_id) as registration_count
            FROM events e
            LEFT JOIN registrations r ON e.event_id = r.event_id
            WHERE e.created_by = ?
            GROUP BY e.event_id
            ORDER BY e.event_date ASC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get user created events error: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if user is registered for an event
 * @param int $userId User ID
 * @param int $eventId Event ID
 * @return bool True if registered, false otherwise
 */
function isUserRegistered($userId, $eventId) {
    $pdo = getDatabaseConnection();
    if (!$pdo) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT registration_id FROM registrations WHERE user_id = ? AND event_id = ?");
        $stmt->execute([$userId, $eventId]);
        return $stmt->fetch() !== false;
    } catch (PDOException $e) {
        error_log("Check registration error: " . $e->getMessage());
        return false;
    }
}
?>