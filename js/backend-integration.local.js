/**
 * Backend Integration Script - LOCAL DEVELOPMENT
 * Handles form submissions to PHP backend running on localhost
 */

// Configuration - Using localhost for testing
const BACKEND_URL = 'http://localhost:8000/backend/api';

/**
 * Contact Form Handler
 */
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactform');

    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submit');
            const originalText = submitBtn.value;
            submitBtn.value = 'Sending...';
            submitBtn.disabled = true;

            const formData = new FormData(contactForm);

            try {
                const response = await fetch(`${BACKEND_URL}/contact.php`, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showMessage('success', result.message);
                    contactForm.reset();
                } else {
                    showMessage('error', result.error || 'Failed to send message');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('error', 'Network error. Please check if backend server is running on localhost:8000');
            } finally {
                submitBtn.value = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    /**
     * Newsletter Form Handler
     */
    const newsletterForms = document.querySelectorAll('.footer-subscribe form, form[action*="subscribe"]');

    newsletterForms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const emailInput = form.querySelector('input[type="email"]');
            const email = emailInput.value;

            if (!email || !isValidEmail(email)) {
                showMessage('error', 'Please enter a valid email address');
                return;
            }

            const formData = new FormData();
            formData.append('email', email);

            try {
                const response = await fetch(`${BACKEND_URL}/newsletter.php`, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showMessage('success', result.message);
                    form.reset();
                } else {
                    showMessage('error', result.error || 'Failed to subscribe');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('error', 'Network error. Please check if backend server is running.');
            }
        });
    });
});

/**
 * Validate email
 */
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Show message to user
 */
function showMessage(type, message) {
    let messageContainer = document.getElementById('form-message');

    if (!messageContainer) {
        messageContainer = document.createElement('div');
        messageContainer.id = 'form-message';
        messageContainer.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            z-index: 9999;
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        `;
        document.body.appendChild(messageContainer);
    }

    messageContainer.style.background = type === 'success' ? '#28a745' : '#dc3545';
    messageContainer.textContent = message;
    messageContainer.style.display = 'block';

    setTimeout(() => {
        messageContainer.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            messageContainer.style.display = 'none';
        }, 300);
    }, 5000);
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

/**
 * Load dynamic banner video
 */
async function loadBannerVideo() {
    try {
        const response = await fetch(`${BACKEND_URL}/banner-video.php`);
        const result = await response.json();

        if (result.success && result.data) {
            const videoElement = document.getElementById('vid');
            const headingElement = document.querySelector('.swiper-content h1');
            const descElement = document.querySelector('.swiper-content p');

            if (videoElement && result.data.video_url) {
                videoElement.querySelector('source').src = result.data.video_url;
                videoElement.load();
            }

            if (headingElement && result.data.heading) {
                headingElement.textContent = result.data.heading;
            }

            if (descElement && result.data.description) {
                descElement.innerHTML = result.data.description;
            }
        }
    } catch (error) {
        console.error('Error loading banner video:', error);
        console.log('Using default video - backend may not be running');
    }
}

// Load banner video on homepage
if (document.getElementById('vid')) {
    loadBannerVideo();
}

// Log that local backend is being used
console.log('%c🔧 LOCAL DEVELOPMENT MODE', 'background: #222; color: #bada55; font-size: 20px; padding: 10px;');
console.log('Backend URL:', BACKEND_URL);
console.log('Make sure PHP server is running: ./start-local.sh');
