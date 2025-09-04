/**
 * Public JavaScript for Invitation Manager Pro
 */

(function() {
    'use strict';

    // Initialize when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        initializePublic();
    });

    /**
     * Initialize public functionality
     */
    function initializePublic() {
        initializeRSVPForm();
        initializeAnimations();
        initializeAccessibility();
        initializeResponsiveFeatures();
    }

    /**
     * Initialize RSVP form functionality
     */
    function initializeRSVPForm() {
        const form = document.getElementById('rsvp-form');
        if (!form) return;

        const radioOptions = document.querySelectorAll('.impro-radio-option');
        const plusOneSection = document.getElementById('plus-one-section');
        const plusOneNameSection = document.getElementById('plus-one-name-section');
        const plusOneCheckbox = document.querySelector('input[name="plus_one_attending"]');
        const submitBtn = document.getElementById('submit-btn');
        const successMessage = document.getElementById('success-message');
        const errorMessage = document.getElementById('error-message');

        // Handle radio button interactions
        radioOptions.forEach(option => {
            option.addEventListener('click', function() {
                handleRadioSelection(this, radioOptions, plusOneSection);
            });

            // Keyboard support
            option.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    handleRadioSelection(this, radioOptions, plusOneSection);
                }
            });
        });

        // Handle plus one checkbox
        if (plusOneCheckbox) {
            plusOneCheckbox.addEventListener('change', function() {
                togglePlusOneNameSection(this.checked, plusOneNameSection);
            });
        }

        // Handle form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            handleFormSubmission(form, submitBtn, successMessage, errorMessage);
        });

        // Initialize form state
        initializeFormState(radioOptions, plusOneSection, plusOneNameSection, plusOneCheckbox);

        // Form validation
        initializeFormValidation(form);
    }

    /**
     * Handle radio button selection
     */
    function handleRadioSelection(selectedOption, allOptions, plusOneSection) {
        // Update visual state
        allOptions.forEach(opt => opt.classList.remove('selected'));
        selectedOption.classList.add('selected');
        
        // Update radio input
        const radioInput = selectedOption.querySelector('input[type="radio"]');
        radioInput.checked = true;

        // Handle plus one section visibility
        if (plusOneSection) {
            const isAccepted = selectedOption.dataset.value === 'accepted';
            togglePlusOneSection(isAccepted, plusOneSection);
        }

        // Trigger change event for accessibility
        radioInput.dispatchEvent(new Event('change', { bubbles: true }));
    }

    /**
     * Toggle plus one section visibility
     */
    function togglePlusOneSection(show, plusOneSection) {
        if (!plusOneSection) return;

        if (show) {
            plusOneSection.style.display = 'block';
            plusOneSection.classList.add('impro-fade-in');
        } else {
            plusOneSection.style.display = 'none';
            plusOneSection.classList.remove('impro-fade-in');
            
            // Reset plus one fields
            const checkbox = plusOneSection.querySelector('input[type="checkbox"]');
            const nameSection = document.getElementById('plus-one-name-section');
            
            if (checkbox) {
                checkbox.checked = false;
                togglePlusOneNameSection(false, nameSection);
            }
        }
    }

    /**
     * Toggle plus one name section
     */
    function togglePlusOneNameSection(show, nameSection) {
        if (!nameSection) return;

        if (show) {
            nameSection.style.display = 'block';
            nameSection.classList.add('impro-fade-in');
            
            // Focus on name input
            const nameInput = nameSection.querySelector('input[type="text"]');
            if (nameInput) {
                setTimeout(() => nameInput.focus(), 100);
            }
        } else {
            nameSection.style.display = 'none';
            nameSection.classList.remove('impro-fade-in');
            
            // Clear name input
            const nameInput = nameSection.querySelector('input[type="text"]');
            if (nameInput) {
                nameInput.value = '';
            }
        }
    }

    /**
     * Initialize form state based on existing values
     */
    function initializeFormState(radioOptions, plusOneSection, plusOneNameSection, plusOneCheckbox) {
        // Check for pre-selected radio
        const checkedRadio = document.querySelector('input[name="status"]:checked');
        if (checkedRadio) {
            const option = checkedRadio.closest('.impro-radio-option');
            if (option) {
                option.classList.add('selected');
                
                if (checkedRadio.value === 'accepted' && plusOneSection) {
                    togglePlusOneSection(true, plusOneSection);
                    
                    if (plusOneCheckbox && plusOneCheckbox.checked && plusOneNameSection) {
                        togglePlusOneNameSection(true, plusOneNameSection);
                    }
                }
            }
        }
    }

    /**
     * Handle form submission
     */
    function handleFormSubmission(form, submitBtn, successMessage, errorMessage) {
        // Validate form
        if (!validateForm(form)) {
            return;
        }

        // Prepare form data
        const formData = new FormData(form);
        formData.append('action', 'impro_submit_rsvp');
        formData.append('nonce', impro_public.nonce);

        // Update button state
        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="impro-spinner"></span> ' + impro_public.strings.submitting;

        // Hide previous messages
        hideMessage(successMessage);
        hideMessage(errorMessage);

        // Submit form
        fetch(impro_public.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(successMessage, data.data.message || impro_public.strings.submitted);
                hideForm(form);
                
                // Scroll to success message
                successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                showMessage(errorMessage, data.data || impro_public.strings.error);
                errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        })
        .catch(error => {
            console.error('RSVP submission error:', error);
            showMessage(errorMessage, impro_public.strings.error);
            errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .finally(() => {
            // Restore button state
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        });
    }

    /**
     * Initialize form validation
     */
    function initializeFormValidation(form) {
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            field.addEventListener('blur', function() {
                validateField(this);
            });
            
            field.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    }

    /**
     * Validate entire form
     */
    function validateForm(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        // Clear previous errors
        clearAllErrors(form);
        
        // Validate each required field
        requiredFields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        // Custom validation for radio buttons
        const statusRadios = form.querySelectorAll('input[name="status"]');
        if (statusRadios.length > 0) {
            const isStatusSelected = Array.from(statusRadios).some(radio => radio.checked);
            if (!isStatusSelected) {
                showFieldError(statusRadios[0], impro_public.strings.required || 'يرجى اختيار حالة الحضور');
                isValid = false;
            }
        }
        
        return isValid;
    }

    /**
     * Validate individual field
     */
    function validateField(field) {
        const value = field.value.trim();
        const fieldType = field.type;
        const isRequired = field.hasAttribute('required');
        
        // Clear previous error
        clearFieldError(field);
        
        // Required field validation
        if (isRequired && !value) {
            showFieldError(field, impro_public.strings.required || 'هذا الحقل مطلوب');
            return false;
        }
        
        // Email validation
        if (fieldType === 'email' && value && !isValidEmail(value)) {
            showFieldError(field, 'يرجى إدخال بريد إلكتروني صحيح');
            return false;
        }
        
        return true;
    }

    /**
     * Show field error
     */
    function showFieldError(field, message) {
        field.classList.add('error');
        
        // Remove existing error message
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        
        // Add new error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        errorDiv.style.cssText = 'color: #dc2626; font-size: 12px; margin-top: 5px;';
        
        field.parentNode.appendChild(errorDiv);
    }

    /**
     * Clear field error
     */
    function clearFieldError(field) {
        field.classList.remove('error');
        const errorMessage = field.parentNode.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    }

    /**
     * Clear all form errors
     */
    function clearAllErrors(form) {
        const errorFields = form.querySelectorAll('.error');
        const errorMessages = form.querySelectorAll('.error-message');
        
        errorFields.forEach(field => field.classList.remove('error'));
        errorMessages.forEach(message => message.remove());
    }

    /**
     * Show message
     */
    function showMessage(messageElement, text) {
        if (!messageElement) return;
        
        if (text) {
            messageElement.textContent = text;
        }
        
        messageElement.style.display = 'block';
        messageElement.classList.add('impro-fade-in');
    }

    /**
     * Hide message
     */
    function hideMessage(messageElement) {
        if (!messageElement) return;
        
        messageElement.style.display = 'none';
        messageElement.classList.remove('impro-fade-in');
    }

    /**
     * Hide form after successful submission
     */
    function hideForm(form) {
        form.style.transition = 'opacity 0.5s ease';
        form.style.opacity = '0';
        
        setTimeout(() => {
            form.style.display = 'none';
        }, 500);
    }

    /**
     * Initialize animations
     */
    function initializeAnimations() {
        // Intersection Observer for fade-in animations
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('impro-fade-in');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            // Observe elements that should animate in
            const animateElements = document.querySelectorAll('.impro-invitation-card, .impro-rsvp-section');
            animateElements.forEach(el => observer.observe(el));
        }
    }

    /**
     * Initialize accessibility features
     */
    function initializeAccessibility() {
        // Add ARIA labels to radio options
        const radioOptions = document.querySelectorAll('.impro-radio-option');
        radioOptions.forEach((option, index) => {
            option.setAttribute('role', 'radio');
            option.setAttribute('tabindex', index === 0 ? '0' : '-1');
            option.setAttribute('aria-checked', 'false');
        });

        // Handle keyboard navigation for radio group
        radioOptions.forEach((option, index) => {
            option.addEventListener('keydown', function(e) {
                let nextIndex;
                
                switch(e.key) {
                    case 'ArrowDown':
                    case 'ArrowRight':
                        e.preventDefault();
                        nextIndex = (index + 1) % radioOptions.length;
                        break;
                    case 'ArrowUp':
                    case 'ArrowLeft':
                        e.preventDefault();
                        nextIndex = (index - 1 + radioOptions.length) % radioOptions.length;
                        break;
                    default:
                        return;
                }
                
                // Update tabindex and focus
                radioOptions.forEach((opt, i) => {
                    opt.setAttribute('tabindex', i === nextIndex ? '0' : '-1');
                });
                radioOptions[nextIndex].focus();
            });
        });

        // Update ARIA states when selection changes
        document.addEventListener('change', function(e) {
            if (e.target.name === 'status') {
                radioOptions.forEach(option => {
                    const radio = option.querySelector('input[type="radio"]');
                    option.setAttribute('aria-checked', radio.checked ? 'true' : 'false');
                });
            }
        });

        // Add skip link for keyboard users
        addSkipLink();
    }

    /**
     * Add skip link for accessibility
     */
    function addSkipLink() {
        const rsvpSection = document.querySelector('.impro-rsvp-section');
        if (!rsvpSection) return;

        const skipLink = document.createElement('a');
        skipLink.href = '#rsvp-form';
        skipLink.textContent = 'الانتقال إلى نموذج الرد';
        skipLink.className = 'skip-link';
        skipLink.style.cssText = `
            position: absolute;
            top: -40px;
            left: 6px;
            background: #000;
            color: #fff;
            padding: 8px;
            text-decoration: none;
            border-radius: 4px;
            z-index: 1000;
            transition: top 0.3s;
        `;

        skipLink.addEventListener('focus', function() {
            this.style.top = '6px';
        });

        skipLink.addEventListener('blur', function() {
            this.style.top = '-40px';
        });

        document.body.insertBefore(skipLink, document.body.firstChild);
    }

    /**
     * Initialize responsive features
     */
    function initializeResponsiveFeatures() {
        // Handle orientation change
        window.addEventListener('orientationchange', function() {
            setTimeout(() => {
                // Recalculate layout if needed
                window.dispatchEvent(new Event('resize'));
            }, 100);
        });

        // Optimize for touch devices
        if ('ontouchstart' in window) {
            document.body.classList.add('touch-device');
            
            // Add touch-friendly styles
            const style = document.createElement('style');
            style.textContent = `
                .touch-device .impro-radio-option {
                    min-height: 44px;
                    padding: 15px 20px;
                }
                .touch-device .impro-submit-btn {
                    min-height: 44px;
                    padding: 15px 30px;
                }
            `;
            document.head.appendChild(style);
        }
    }

    /**
     * Utility functions
     */
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Polyfills for older browsers
     */
    function addPolyfills() {
        // Closest polyfill
        if (!Element.prototype.closest) {
            Element.prototype.closest = function(s) {
                var el = this;
                do {
                    if (el.matches(s)) return el;
                    el = el.parentElement || el.parentNode;
                } while (el !== null && el.nodeType === 1);
                return null;
            };
        }

        // Matches polyfill
        if (!Element.prototype.matches) {
            Element.prototype.matches = Element.prototype.msMatchesSelector || 
                                      Element.prototype.webkitMatchesSelector;
        }
    }

    // Initialize polyfills
    addPolyfills();

})();

