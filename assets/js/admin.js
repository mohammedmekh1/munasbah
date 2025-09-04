/**
 * Admin JavaScript for Invitation Manager Pro
 */

(function($) {
    'use strict';

    // Initialize when document is ready
    $(document).ready(function() {
        initializeAdmin();
    });

    /**
     * Initialize admin functionality
     */
    function initializeAdmin() {
        initializeDataTables();
        initializeFormValidation();
        initializeAjaxActions();
        initializeMediaUploader();
        initializeBulkActions();
        initializeConfirmDialogs();
        initializeTooltips();
        initializeCharts();
    }

    /**
     * Initialize DataTables
     */
    function initializeDataTables() {
        if ($.fn.DataTable) {
            $('.impro-data-table').DataTable({
                responsive: true,
                pageLength: 25,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
                },
                columnDefs: [
                    {
                        targets: 'no-sort',
                        orderable: false
                    }
                ]
            });
        }
    }

    /**
     * Initialize form validation
     */
    function initializeFormValidation() {
        // Real-time validation
        $('.impro-form input[required], .impro-form select[required], .impro-form textarea[required]').on('blur', function() {
            validateField($(this));
        });

        // Form submission validation
        $('.impro-form').on('submit', function(e) {
            if (!validateForm($(this))) {
                e.preventDefault();
                return false;
            }
        });
    }

    /**
     * Validate individual field
     */
    function validateField($field) {
        const value = $field.val().trim();
        const fieldType = $field.attr('type');
        const isRequired = $field.prop('required');
        let isValid = true;
        let errorMessage = '';

        // Remove existing error
        $field.removeClass('error');
        $field.next('.error-message').remove();

        // Required field validation
        if (isRequired && !value) {
            isValid = false;
            errorMessage = impro_admin.strings.required || 'هذا الحقل مطلوب';
        }

        // Email validation
        if (fieldType === 'email' && value && !isValidEmail(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال بريد إلكتروني صحيح';
        }

        // Date validation
        if (fieldType === 'date' && value && !isValidDate(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال تاريخ صحيح';
        }

        // Show error if invalid
        if (!isValid) {
            $field.addClass('error');
            $field.after('<div class="error-message" style="color: #d63638; font-size: 12px; margin-top: 5px;">' + errorMessage + '</div>');
        }

        return isValid;
    }

    /**
     * Validate entire form
     */
    function validateForm($form) {
        let isValid = true;
        
        $form.find('input[required], select[required], textarea[required]').each(function() {
            if (!validateField($(this))) {
                isValid = false;
            }
        });

        return isValid;
    }

    /**
     * Initialize AJAX actions
     */
    function initializeAjaxActions() {
        // Send invitation
        $(document).on('click', '.send-invitation', function(e) {
            e.preventDefault();
            
            const $button = $(this);
            const invitationId = $button.data('invitation-id');
            
            sendInvitation(invitationId, $button);
        });

        // Bulk send invitations
        $(document).on('click', '.bulk-send-invitations', function(e) {
            e.preventDefault();
            
            const selectedIds = getSelectedIds();
            if (selectedIds.length === 0) {
                alert('يرجى اختيار دعوة واحدة على الأقل');
                return;
            }
            
            bulkSendInvitations(selectedIds);
        });

        // Export data
        $(document).on('click', '.export-data', function(e) {
            e.preventDefault();
            
            const $button = $(this);
            const exportType = $button.data('export-type');
            const eventId = $button.data('event-id') || 0;
            
            exportData(exportType, eventId, $button);
        });

        // Delete item
        $(document).on('click', '.delete-item', function(e) {
            e.preventDefault();
            
            if (!confirm(impro_admin.strings.confirm_delete || 'هل أنت متأكد من الحذف؟')) {
                return;
            }
            
            const $button = $(this);
            const itemId = $button.data('item-id');
            const itemType = $button.data('item-type');
            
            deleteItem(itemType, itemId, $button);
        });
    }

    /**
     * Send single invitation
     */
    function sendInvitation(invitationId, $button) {
        const originalText = $button.text();
        
        $button.prop('disabled', true).text(impro_admin.strings.sending || 'جاري الإرسال...');
        
        $.ajax({
            url: impro_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'impro_send_invitation',
                invitation_id: invitationId,
                nonce: impro_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.data);
                    $button.text(impro_admin.strings.sent || 'تم الإرسال').removeClass('impro-btn-primary').addClass('impro-btn-secondary');
                } else {
                    showNotification('error', response.data || impro_admin.strings.error);
                    $button.prop('disabled', false).text(originalText);
                }
            },
            error: function() {
                showNotification('error', impro_admin.strings.error || 'حدث خطأ');
                $button.prop('disabled', false).text(originalText);
            }
        });
    }

    /**
     * Bulk send invitations
     */
    function bulkSendInvitations(invitationIds) {
        const $button = $('.bulk-send-invitations');
        const originalText = $button.text();
        
        $button.prop('disabled', true).text(impro_admin.strings.sending || 'جاري الإرسال...');
        
        $.ajax({
            url: impro_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'impro_bulk_send_invitations',
                invitation_ids: invitationIds,
                nonce: impro_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.data.message);
                    // Update button states for sent invitations
                    invitationIds.forEach(function(id) {
                        const $btn = $('.send-invitation[data-invitation-id="' + id + '"]');
                        $btn.text(impro_admin.strings.sent || 'تم الإرسال').removeClass('impro-btn-primary').addClass('impro-btn-secondary');
                    });
                } else {
                    showNotification('error', response.data || impro_admin.strings.error);
                }
                $button.prop('disabled', false).text(originalText);
            },
            error: function() {
                showNotification('error', impro_admin.strings.error || 'حدث خطأ');
                $button.prop('disabled', false).text(originalText);
            }
        });
    }

    /**
     * Export data
     */
    function exportData(type, eventId, $button) {
        const originalText = $button.text();
        
        $button.prop('disabled', true).text('جاري التصدير...');
        
        $.ajax({
            url: impro_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'impro_export_data',
                type: type,
                event_id: eventId,
                nonce: impro_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Create download link
                    const link = document.createElement('a');
                    link.href = response.data.url;
                    link.download = '';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showNotification('success', 'تم تصدير البيانات بنجاح');
                } else {
                    showNotification('error', response.data || 'فشل في تصدير البيانات');
                }
                $button.prop('disabled', false).text(originalText);
            },
            error: function() {
                showNotification('error', 'حدث خطأ أثناء التصدير');
                $button.prop('disabled', false).text(originalText);
            }
        });
    }

    /**
     * Delete item
     */
    function deleteItem(type, itemId, $button) {
        $.ajax({
            url: window.location.href,
            type: 'POST',
            data: {
                impro_action: 'delete_' + type,
                [type + '_id']: itemId,
                _wpnonce: impro_admin.nonce
            },
            success: function() {
                // Remove row from table
                $button.closest('tr').fadeOut(function() {
                    $(this).remove();
                });
                showNotification('success', 'تم الحذف بنجاح');
            },
            error: function() {
                showNotification('error', 'فشل في الحذف');
            }
        });
    }

    /**
     * Initialize media uploader
     */
    function initializeMediaUploader() {
        $('.upload-image-button').on('click', function(e) {
            e.preventDefault();
            
            const $button = $(this);
            const $input = $button.siblings('input[type="url"]');
            const $preview = $button.siblings('.image-preview');
            
            const mediaUploader = wp.media({
                title: 'اختر صورة',
                button: {
                    text: 'استخدام هذه الصورة'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                const attachment = mediaUploader.state().get('selection').first().toJSON();
                $input.val(attachment.url);
                
                if ($preview.length) {
                    $preview.html('<img src="' + attachment.url + '" style="max-width: 200px; height: auto;">');
                }
            });
            
            mediaUploader.open();
        });
    }

    /**
     * Initialize bulk actions
     */
    function initializeBulkActions() {
        // Select all checkbox
        $('#select-all').on('change', function() {
            $('.bulk-select').prop('checked', $(this).prop('checked'));
            updateBulkActionButtons();
        });

        // Individual checkboxes
        $(document).on('change', '.bulk-select', function() {
            updateBulkActionButtons();
            
            // Update select all checkbox
            const totalCheckboxes = $('.bulk-select').length;
            const checkedCheckboxes = $('.bulk-select:checked').length;
            
            $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
        });
    }

    /**
     * Update bulk action buttons state
     */
    function updateBulkActionButtons() {
        const selectedCount = $('.bulk-select:checked').length;
        $('.bulk-action-button').prop('disabled', selectedCount === 0);
        
        if (selectedCount > 0) {
            $('.selected-count').text(selectedCount);
            $('.bulk-actions').show();
        } else {
            $('.bulk-actions').hide();
        }
    }

    /**
     * Get selected item IDs
     */
    function getSelectedIds() {
        const ids = [];
        $('.bulk-select:checked').each(function() {
            ids.push($(this).val());
        });
        return ids;
    }

    /**
     * Initialize confirm dialogs
     */
    function initializeConfirmDialogs() {
        $('.confirm-action').on('click', function(e) {
            const message = $(this).data('confirm-message') || impro_admin.strings.confirm_delete;
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    }

    /**
     * Initialize tooltips
     */
    function initializeTooltips() {
        if ($.fn.tooltip) {
            $('[data-tooltip]').tooltip({
                content: function() {
                    return $(this).data('tooltip');
                }
            });
        }
    }

    /**
     * Initialize charts
     */
    function initializeCharts() {
        if (typeof Chart !== 'undefined') {
            initializeStatisticsCharts();
        }
    }

    /**
     * Initialize statistics charts
     */
    function initializeStatisticsCharts() {
        // RSVP Status Chart
        const rsvpCanvas = document.getElementById('rsvp-status-chart');
        if (rsvpCanvas) {
            new Chart(rsvpCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['موافق', 'معتذر', 'في الانتظار'],
                    datasets: [{
                        data: [
                            parseInt(rsvpCanvas.dataset.accepted || 0),
                            parseInt(rsvpCanvas.dataset.declined || 0),
                            parseInt(rsvpCanvas.dataset.pending || 0)
                        ],
                        backgroundColor: ['#10b981', '#ef4444', '#f59e0b']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Invitation Status Chart
        const invitationCanvas = document.getElementById('invitation-status-chart');
        if (invitationCanvas) {
            new Chart(invitationCanvas, {
                type: 'bar',
                data: {
                    labels: ['مرسلة', 'مفتوحة', 'في الانتظار'],
                    datasets: [{
                        label: 'عدد الدعوات',
                        data: [
                            parseInt(invitationCanvas.dataset.sent || 0),
                            parseInt(invitationCanvas.dataset.opened || 0),
                            parseInt(invitationCanvas.dataset.pending || 0)
                        ],
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b']
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    }

    /**
     * Show notification
     */
    function showNotification(type, message) {
        const notification = $('<div class="impro-notification impro-notification-' + type + '">' + message + '</div>');
        
        $('body').append(notification);
        
        notification.fadeIn().delay(3000).fadeOut(function() {
            $(this).remove();
        });
    }

    /**
     * Utility functions
     */
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function isValidDate(dateString) {
        const date = new Date(dateString);
        return date instanceof Date && !isNaN(date);
    }

    /**
     * Auto-save functionality for forms
     */
    function initializeAutoSave() {
        let autoSaveTimeout;
        
        $('.auto-save-form input, .auto-save-form textarea, .auto-save-form select').on('input change', function() {
            clearTimeout(autoSaveTimeout);
            
            autoSaveTimeout = setTimeout(function() {
                saveFormData();
            }, 2000);
        });
    }

    function saveFormData() {
        const formData = $('.auto-save-form').serialize();
        
        $.ajax({
            url: impro_admin.ajax_url,
            type: 'POST',
            data: formData + '&action=impro_auto_save&nonce=' + impro_admin.nonce,
            success: function(response) {
                if (response.success) {
                    showNotification('info', 'تم حفظ التغييرات تلقائياً');
                }
            }
        });
    }

    // Add notification styles
    $('<style>')
        .prop('type', 'text/css')
        .html(`
            .impro-notification {
                position: fixed;
                top: 32px;
                right: 20px;
                padding: 12px 20px;
                border-radius: 6px;
                color: white;
                font-weight: 500;
                z-index: 999999;
                display: none;
                max-width: 300px;
            }
            .impro-notification-success { background: #10b981; }
            .impro-notification-error { background: #ef4444; }
            .impro-notification-warning { background: #f59e0b; }
            .impro-notification-info { background: #3b82f6; }
        `)
        .appendTo('head');

})(jQuery);

