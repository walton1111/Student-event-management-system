# Entity-Relationship (ER) Diagram
## Student Event Management System

### Database Schema Overview

This document describes the database structure for the Student Event Management System, including all entities, attributes, relationships, and constraints.

---

## Entities and Attributes

### 1. Users Entity
**Purpose**: Stores information about registered users (students)

| Attribute | Data Type | Constraints | Description |
|-----------|-----------|-------------|-------------|
| user_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each user |
| name | VARCHAR(100) | NOT NULL | Full name of the user |
| email | VARCHAR(150) | UNIQUE, NOT NULL | Email address (used for login) |
| password | VARCHAR(255) | NOT NULL | Hashed password using PHP password_hash() |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Account creation timestamp |

**Primary Key**: user_id  
**Unique Constraints**: email  
**Indexes**: email (for login queries)

---

### 2. Events Entity
**Purpose**: Stores information about events created by users

| Attribute | Data Type | Constraints | Description |
|-----------|-----------|-------------|-------------|
| event_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each event |
| title | VARCHAR(200) | NOT NULL | Event title/name |
| description | TEXT | NULL | Detailed description of the event |
| event_date | DATETIME | NOT NULL | Date and time when event occurs |
| created_by | INT | NOT NULL, FOREIGN KEY | References user_id of event creator |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Event creation timestamp |

**Primary Key**: event_id  
**Foreign Keys**: created_by → users(user_id)  
**Indexes**: created_by, event_date

---

### 3. Registrations Entity
**Purpose**: Stores event registrations (many-to-many relationship between users and events)

| Attribute | Data Type | Constraints | Description |
|-----------|-----------|-------------|-------------|
| registration_id | INT | PRIMARY KEY, AUTO_INCREMENT | Unique identifier for each registration |
| user_id | INT | NOT NULL, FOREIGN KEY | References user_id of registered user |
| event_id | INT | NOT NULL, FOREIGN KEY | References event_id of the event |
| registered_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Registration timestamp |

**Primary Key**: registration_id  
**Foreign Keys**: 
- user_id → users(user_id)
- event_id → events(event_id)  
**Unique Constraints**: (user_id, event_id) - prevents duplicate registrations  
**Indexes**: user_id, event_id

---

## Relationships

### 1. Users → Events (One-to-Many)
- **Relationship**: "Creates"
- **Description**: One user can create multiple events
- **Cardinality**: 1:N
- **Implementation**: events.created_by references users.user_id
- **Cascade**: ON DELETE CASCADE (if user is deleted, their events are deleted)

### 2. Users → Registrations (One-to-Many)
- **Relationship**: "Registers for"
- **Description**: One user can register for multiple events
- **Cardinality**: 1:N
- **Implementation**: registrations.user_id references users.user_id
- **Cascade**: ON DELETE CASCADE (if user is deleted, their registrations are deleted)

### 3. Events → Registrations (One-to-Many)
- **Relationship**: "Has registrations"
- **Description**: One event can have multiple user registrations
- **Cardinality**: 1:N
- **Implementation**: registrations.event_id references events.event_id
- **Cascade**: ON DELETE CASCADE (if event is deleted, all registrations are deleted)

### 4. Users ↔ Events (Many-to-Many through Registrations)
- **Relationship**: "Attends"
- **Description**: Many users can attend many events
- **Cardinality**: M:N
- **Implementation**: Through registrations table
- **Business Rules**: 
  - Users cannot register for the same event twice
  - Users cannot register for events they created
  - Users cannot register for past events

---

## Visual ER Diagram

```
┌─────────────────┐         ┌─────────────────┐         ┌─────────────────┐
│     USERS       │         │   REGISTRATIONS │         │     EVENTS      │
├─────────────────┤         ├─────────────────┤         ├─────────────────┤
│ user_id (PK)    │◄────────┤ user_id (FK)    │         │ event_id (PK)   │
│ name            │         │ event_id (FK)   ├────────►│ title           │
│ email (UNIQUE)  │         │ registration_id │         │ description     │
│ password        │         │ registered_at   │         │ event_date      │
│ created_at      │         └─────────────────┘         │ created_by (FK) │◄┐
└─────────────────┘                                     │ created_at      │ │
         │                                              └─────────────────┘ │
         │                                                                  │
         └──────────────────────────────────────────────────────────────────┘
                                    "Creates"
```

---

## Business Rules and Constraints

### Data Integrity Rules:
1. **Email Uniqueness**: Each user must have a unique email address
2. **Password Security**: Passwords are hashed using PHP's password_hash() function
3. **Future Events**: Events can only be created for future dates
4. **Registration Uniqueness**: Users cannot register for the same event multiple times
5. **Creator Registration**: Users cannot register for events they created

### Referential Integrity:
1. **Cascade Deletes**: 
   - Deleting a user removes all their created events and registrations
   - Deleting an event removes all associated registrations
2. **Foreign Key Constraints**: All foreign keys are enforced at database level

### Application-Level Rules:
1. **Authentication**: Users must be logged in to access the system
2. **Authorization**: Users can only edit/delete events they created
3. **Validation**: All form inputs are validated on both client and server side
4. **Session Management**: User sessions are managed securely with PHP sessions

---

## Database Performance Considerations

### Indexes:
- Primary keys (automatic)
- users.email (for login queries)
- events.created_by (for user's events queries)
- events.event_date (for date-based filtering)
- registrations.user_id (for user's registrations)
- registrations.event_id (for event registrations count)

### Query Optimization:
- JOINs are used efficiently to fetch related data
- Prepared statements prevent SQL injection and improve performance
- Appropriate data types chosen for optimal storage

---

## Sample Data Relationships

**Example Users:**
- John Doe (user_id: 1) - john@example.com
- Jane Smith (user_id: 2) - jane@example.com

**Example Events:**
- Tech Conference 2024 (event_id: 1) - Created by John Doe
- Student Workshop (event_id: 2) - Created by Jane Smith

**Example Registrations:**
- Jane Smith registered for Tech Conference 2024
- John Doe registered for Student Workshop

This demonstrates the many-to-many relationship where users can attend events created by other users.