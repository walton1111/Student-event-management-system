/**
 * Student Event Management System - Main JavaScript File
 * Contains utility functions, form validation, and interactive features
 */

// Utility functions
const Utils = {
    /**
     * Display a message to the user
     * @param {string} message - Message text
     * @param {string} type - Message type (success, error, info)
     * @param {string} containerId - ID of container to display message in
     */
    showMessage: function(message, type = 'info', containerId = 'message-container') {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = message;
        
        // Clear existing messages
        container.innerHTML = '';
        container.appendChild(messageDiv);
        
        // Auto-hide after 5 seconds
        setTimeout(() => {
            messageDiv.style.opacity = '0';
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.parentNode.removeChild(messageDiv);
                }
            }, 300);
        }, 5000);
    },
    
    /**
     * Format date for display
     * @param {string} dateString - Date string to format
     * @returns {string} Formatted date string
     */
    formatDate: function(dateString) {
        const date = new Date(dateString);
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return date.toLocaleDateString('en-US', options);
    },
    
    /**
     * Convert datetime-local input format to MySQL datetime format
     * @param {string} datetimeLocal - Datetime local string
     * @returns {string} MySQL datetime format
     */
    formatDateTimeForMySQL: function(datetimeLocal) {
        return datetimeLocal.replace('T', ' ') + ':00';
    },
    
    /**
     * Convert MySQL datetime to datetime-local input format
     * @param {string} mysqlDateTime - MySQL datetime string
     * @returns {string} Datetime local format
     */
    formatDateTimeForInput: function(mysqlDateTime) {
        return mysqlDateTime.replace(' ', 'T').substring(0, 16);
    },
    
    /**
     * Show loading state on element
     * @param {HTMLElement} element - Element to show loading on
     */
    showLoading: function(element) {
        element.classList.add('loading');
        element.disabled = true;
    },
    
    /**
     * Hide loading state on element
     * @param {HTMLElement} element - Element to hide loading on
     */
    hideLoading: function(element) {
        element.classList.remove('loading');
        element.disabled = false;
    }
};

// Form validation functions
const FormValidator = {
    /**
     * Validate email format
     * @param {string} email - Email to validate
     * @returns {boolean} True if valid, false otherwise
     */
    validateEmail: function(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },
    
    /**
     * Validate password strength
     * @param {string} password - Password to validate
     * @returns {object} Validation result with valid status and message
     */
    validatePassword: function(password) {
        if (password.length < 6) {
            return { valid: false, message: 'Password must be at least 6 characters long' };
        }
        return { valid: true, message: 'Password is valid' };
    },
    
    /**
     * Validate required field
     * @param {string} value - Value to validate
     * @param {string} fieldName - Name of field for error message
     * @returns {object} Validation result
     */
    validateRequired: function(value, fieldName) {
        if (!value || value.trim() === '') {
            return { valid: false, message: `${fieldName} is required` };
        }
        return { valid: true, message: '' };
    },
    
    /**
     * Validate date is in the future
     * @param {string} dateString - Date string to validate
     * @returns {object} Validation result
     */
    validateFutureDate: function(dateString) {
        const inputDate = new Date(dateString);
        const now = new Date();
        
        if (inputDate <= now) {
            return { valid: false, message: 'Event date must be in the future' };
        }
        return { valid: true, message: '' };
    },
    
    /**
     * Show field error
     * @param {HTMLElement} field - Form field element
     * @param {string} message - Error message
     */
    showFieldError: function(field, message) {
        // Remove existing error
        this.clearFieldError(field);
        
        // Add error class
        field.classList.add('error');
        
        // Create error message element
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = message;
        errorDiv.style.color = '#dc3545';
        errorDiv.style.fontSize = '14px';
        errorDiv.style.marginTop = '5px';
        
        // Insert after field
        field.parentNode.insertBefore(errorDiv, field.nextSibling);
    },
    
    /**
     * Clear field error
     * @param {HTMLElement} field - Form field element
     */
    clearFieldError: function(field) {
        field.classList.remove('error');
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    },
    
    /**
     * Clear all form errors
     * @param {HTMLElement} form - Form element
     */
    clearAllErrors: function(form) {
        const fields = form.querySelectorAll('input, textarea, select');
        fields.forEach(field => this.clearFieldError(field));
    }
};

// Event handlers for common functionality
const EventHandlers = {
    /**
     * Handle registration form submission
     */
    handleRegistration: function() {
        const form = document.getElementById('register-form');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            // Clear previous errors
            FormValidator.clearAllErrors(form);
            
            let hasErrors = false;
            
            // Validate name
            const nameValidation = FormValidator.validateRequired(name, 'Name');
            if (!nameValidation.valid) {
                FormValidator.showFieldError(document.getElementById('name'), nameValidation.message);
                hasErrors = true;
            }
            
            // Validate email
            const emailRequiredValidation = FormValidator.validateRequired(email, 'Email');
            if (!emailRequiredValidation.valid) {
                FormValidator.showFieldError(document.getElementById('email'), emailRequiredValidation.message);
                hasErrors = true;
            } else if (!FormValidator.validateEmail(email)) {
                FormValidator.showFieldError(document.getElementById('email'), 'Please enter a valid email address');
                hasErrors = true;
            }
            
            // Validate password
            const passwordValidation = FormValidator.validatePassword(password);
            if (!passwordValidation.valid) {
                FormValidator.showFieldError(document.getElementById('password'), passwordValidation.message);
                hasErrors = true;
            }
            
            // Validate password confirmation
            if (password !== confirmPassword) {
                FormValidator.showFieldError(document.getElementById('confirm-password'), 'Passwords do not match');
                hasErrors = true;
            }
            
            if (!hasErrors) {
                Utils.showLoading(form.querySelector('button[type="submit"]'));
                form.submit();
            }
        });
    },
    
    /**
     * Handle login form submission
     */
    handleLogin: function() {
        const form = document.getElementById('login-form');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            // Clear previous errors
            FormValidator.clearAllErrors(form);
            
            let hasErrors = false;
            
            // Validate email
            const emailRequiredValidation = FormValidator.validateRequired(email, 'Email');
            if (!emailRequiredValidation.valid) {
                FormValidator.showFieldError(document.getElementById('email'), emailRequiredValidation.message);
                hasErrors = true;
            } else if (!FormValidator.validateEmail(email)) {
                FormValidator.showFieldError(document.getElementById('email'), 'Please enter a valid email address');
                hasErrors = true;
            }
            
            // Validate password
            const passwordValidation = FormValidator.validateRequired(password, 'Password');
            if (!passwordValidation.valid) {
                FormValidator.showFieldError(document.getElementById('password'), passwordValidation.message);
                hasErrors = true;
            }
            
            if (!hasErrors) {
                Utils.showLoading(form.querySelector('button[type="submit"]'));
                form.submit();
            }
        });
    },
    
    /**
     * Handle event form submission (create/edit)
     */
    handleEventForm: function() {
        const form = document.getElementById('event-form');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const title = document.getElementById('title').value.trim();
            const description = document.getElementById('description').value.trim();
            const eventDate = document.getElementById('event_date').value;
            
            // Clear previous errors
            FormValidator.clearAllErrors(form);
            
            let hasErrors = false;
            
            // Validate title
            const titleValidation = FormValidator.validateRequired(title, 'Title');
            if (!titleValidation.valid) {
                FormValidator.showFieldError(document.getElementById('title'), titleValidation.message);
                hasErrors = true;
            }
            
            // Validate description
            const descriptionValidation = FormValidator.validateRequired(description, 'Description');
            if (!descriptionValidation.valid) {
                FormValidator.showFieldError(document.getElementById('description'), descriptionValidation.message);
                hasErrors = true;
            }
            
            // Validate event date
            const dateRequiredValidation = FormValidator.validateRequired(eventDate, 'Event Date');
            if (!dateRequiredValidation.valid) {
                FormValidator.showFieldError(document.getElementById('event_date'), dateRequiredValidation.message);
                hasErrors = true;
            } else {
                const futureDateValidation = FormValidator.validateFutureDate(eventDate);
                if (!futureDateValidation.valid) {
                    FormValidator.showFieldError(document.getElementById('event_date'), futureDateValidation.message);
                    hasErrors = true;
                }
            }
            
            if (!hasErrors) {
                Utils.showLoading(form.querySelector('button[type="submit"]'));
                form.submit();
            }
        });
    },
    
    /**
     * Handle confirmation dialogs for delete actions
     */
    handleDeleteConfirmations: function() {
        const deleteButtons = document.querySelectorAll('.btn-danger[data-confirm]');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this?';
                if (!confirm(message)) {
                    e.preventDefault();
                }
            });
        });
    },
    
    /**
     * Handle AJAX form submissions for registration/cancellation
     */
    handleAjaxActions: function() {
        const ajaxButtons = document.querySelectorAll('[data-ajax-action]');
        ajaxButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const action = this.getAttribute('data-ajax-action');
                const eventId = this.getAttribute('data-event-id');
                const url = this.getAttribute('href') || this.getAttribute('data-url');
                
                if (!url) return;
                
                Utils.showLoading(this);
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=${action}&event_id=${eventId}`
                })
                .then(response => response.json())
                .then(data => {
                    Utils.hideLoading(this);
                    
                    if (data.success) {
                        Utils.showMessage(data.message, 'success');
                        // Reload page after short delay to show updated state
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        Utils.showMessage(data.message, 'error');
                    }
                })
                .catch(error => {
                    Utils.hideLoading(this);
                    Utils.showMessage('An error occurred. Please try again.', 'error');
                    console.error('Error:', error);
                });
            });
        });
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize event handlers
    EventHandlers.handleRegistration();
    EventHandlers.handleLogin();
    EventHandlers.handleEventForm();
    EventHandlers.handleDeleteConfirmations();
    EventHandlers.handleAjaxActions();
    
    // Set minimum date for event date inputs to today
    const eventDateInputs = document.querySelectorAll('input[type="datetime-local"]');
    eventDateInputs.forEach(input => {
        const now = new Date();
        const minDate = now.toISOString().slice(0, 16);
        input.min = minDate;
    });
    
    // Auto-hide messages after page load
    const messages = document.querySelectorAll('.message');
    messages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                if (message.parentNode) {
                    message.parentNode.removeChild(message);
                }
            }, 300);
        }, 5000);
    });
});

// Export utilities for use in other scripts
window.Utils = Utils;
window.FormValidator = FormValidator;