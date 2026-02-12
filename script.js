// Toggle contact information based on item type
function toggleContactInfo() {
    const itemType = document.getElementById('item_type');
    const contactInfo = document.getElementById('contact-info');
    
    if (itemType) {
        const type = itemType.value;
        const contactEmail = document.getElementById('contact_email');
        const contactPhone = document.getElementById('contact_phone');
        
        if (type === 'found') {
            contactEmail.placeholder = "Enter your email so the owner can contact you";
            contactPhone.placeholder = "Your phone number (optional)";
        } else if (type === 'lost') {
            contactEmail.placeholder = "Enter your email so finders can contact you";
            contactPhone.placeholder = "Your phone number (optional)";
        }
    }
}

// Form validation for add item form
function validateItemForm() {
    const form = document.querySelector('.item-form');
    if (!form) return true;
    
    const itemType = document.getElementById('item_type').value;
    const itemName = document.getElementById('item_name').value.trim();
    const description = document.getElementById('description').value.trim();
    const location = document.getElementById('location').value.trim();
    const dateFoundLost = document.getElementById('date_found_lost').value;
    const contactEmail = document.getElementById('contact_email').value.trim();
    
    // Basic validation
    if (!itemType) {
        alert('Please select item type (Found or Lost)');
        return false;
    }
    
    if (!itemName) {
        alert('Please enter item name');
        return false;
    }
    
    if (!description) {
        alert('Please enter item description');
        return false;
    }
    
    if (!location) {
        alert('Please enter location');
        return false;
    }
    
    if (!dateFoundLost) {
        alert('Please select date');
        return false;
    }
    
    if (!contactEmail) {
        alert('Please enter contact email');
        return false;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(contactEmail)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    return true;
}

// Date restriction - cannot select future dates
function setMaxDate() {
    const dateInput = document.getElementById('date_found_lost');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.max = today;
    }
}

// Image preview functionality
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    if (!preview) return;
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 200px; border-radius: 5px;">`;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Initialize functions when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Set max date for date input
    setMaxDate();
    
    // Initialize toggle for item type
    toggleContactInfo();
    
    // Add event listener for item type change
    const itemTypeSelect = document.getElementById('item_type');
    if (itemTypeSelect) {
        itemTypeSelect.addEventListener('change', toggleContactInfo);
    }
    
    // Add form validation
    const itemForm = document.querySelector('.item-form');
    if (itemForm) {
        itemForm.addEventListener('submit', function(e) {
            if (!validateItemForm()) {
                e.preventDefault();
            }
        });
    }
    
    // Add image preview
    const imageInput = document.getElementById('item_image');
    if (imageInput) {
        // Create preview container if it doesn't exist
        if (!document.getElementById('image-preview')) {
            const previewContainer = document.createElement('div');
            previewContainer.id = 'image-preview';
            previewContainer.style.marginTop = '10px';
            imageInput.parentNode.appendChild(previewContainer);
        }
        
        imageInput.addEventListener('change', function() {
            previewImage(this);
        });
    }
    
    // Add confirmation for delete actions
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.style.display = 'none', 500);
        }, 5000);
    });
});

// Search functionality enhancement
function enhanceSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.form.submit();
            }
        });
    }
}

// Call enhance search on load
document.addEventListener('DOMContentLoaded', enhanceSearch);