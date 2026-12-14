// Handle newsletter form submission without page reload
function handleNewsletterSubmit(form) {
    const email = document.getElementById('newsletter-email').value;
    const messageDiv = document.getElementById('newsletter-message');
    
    if (email && email.includes('@')) {
        messageDiv.style.display = 'block';
        messageDiv.innerHTML = '<i class="fas fa-check-circle"></i> Thanks for subscribing!';
        messageDiv.className = 'small text-success mt-2';
        form.reset();
        
        setTimeout(() => {
            messageDiv.style.display = 'none';
        }, 3000);
    } else {
        messageDiv.style.display = 'block';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Please enter a valid email';
        messageDiv.className = 'small text-danger mt-2';
        
        setTimeout(() => {
            messageDiv.style.display = 'none';
        }, 3000);
    }
    
    return false;
}

// Fallback for icon loading errors
document.addEventListener('DOMContentLoaded', function() {
    // Check if Font Awesome is loaded, if not, provide fallback
    if (typeof fontawesome === 'undefined') {
        // Add Font Awesome if not present
        if (!document.querySelector('link[href*="font-awesome"]')) {
            const faLink = document.createElement('link');
            faLink.rel = 'stylesheet';
            faLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css';
            document.head.appendChild(faLink);
        }
    }
});