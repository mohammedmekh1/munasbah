jQuery(document).ready(function($) {
    // Common variables
    var ajax_url = impro_admin.ajax_url;
    var nonce = impro_admin.nonce;

    // Function to show a notification
    function showNotification(message, type = 'success') {
        var notification = $('<div class="im-notification ' + type + '">' + message + '</div>');
        $('body').append(notification);
        setTimeout(function() {
            notification.fadeOut(500, function() {
                $(this).remove();
            });
        }, 3000);
    }

    // Modal handling
    function openModal(modalId) {
        $('#' + modalId).fadeIn();
    }

    function closeModal(modalId) {
        $('#' + modalId).fadeOut();
    }

    $('.im-modal-close, .im-modal').on('click', function(e) {
        if (e.target === this) {
            $(this).closest('.im-modal').fadeOut();
        }
    });

    // Guest Management
    $('#im-add-guest-btn, #im-add-first-guest').on('click', function() {
        $('#im-guest-form')[0].reset();
        $('#im-guest-id').val('');
        $('#im-guest-modal #im-modal-title').text('إضافة ضيف جديد');
        openModal('im-guest-modal');
    });

    $('.edit-guest').on('click', function() {
        var guestId = $(this).data('guest-id');
        $.post(ajax_url, {
            action: 'impro_get_guest_data',
            nonce: nonce,
            id: guestId
        }, function(response) {
            if (response.success) {
                var guest = response.data.guest;
                $('#im-guest-id').val(guest.id);
                $('#im-guest-name').val(guest.name);
                $('#im-guest-email').val(guest.email);
                $('#im-guest-phone').val(guest.phone);
                $('#im-guest-category').val(guest.category);
                $('#im-plus-one-allowed').prop('checked', guest.plus_one_allowed == 1);
                $('#im-guest-gender').val(guest.gender);
                $('#im-guest-age-range').val(guest.age_range);
                $('#im-guest-relationship').val(guest.relationship);
                $('#im-guest-modal #im-modal-title').text('تعديل ضيف');
                openModal('im-guest-modal');
            }
        });
    });

    $('#im-guest-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var action = $('#im-guest-id').val() ? 'impro_update_guest' : 'impro_create_guest';
        formData += '&action=' + action + '&nonce=' + nonce;

        $.post(ajax_url, formData, function(response) {
            if (response.success) {
                showNotification(response.data.message);
                closeModal('im-guest-modal');
                // You might want to refresh the guest list here
                location.reload();
            } else {
                showNotification(response.data, 'error');
            }
        });
    });

    $('.delete-guest').on('click', function() {
        if (confirm(impro_admin.strings.confirm_delete)) {
            var guestId = $(this).data('guest-id');
            $.post(ajax_url, {
                action: 'impro_delete_guest',
                nonce: nonce,
                id: guestId
            }, function(response) {
                if (response.success) {
                    showNotification(response.data);
                    // You might want to remove the guest item from the DOM here
                    location.reload();
                } else {
                    showNotification(response.data, 'error');
                }
            });
        }
    });

    // Guest Import
    $('#im-import-guests').on('click', function() {
        openModal('im-import-modal');
    });

    $('#im-import-form').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('action', 'impro_import_guests');
        formData.append('nonce', nonce);

        $.ajax({
            url: ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showNotification(response.data.message);
                    closeModal('im-import-modal');
                    location.reload();
                } else {
                    showNotification(response.data.message, 'error');
                }
            }
        });
    });

    // Event Management
    $('#im-add-event-btn').on('click', function() {
        $('#im-event-form')[0].reset();
        $('#im-event-id').val('');
        $('#im-event-modal #im-modal-title').text('إضافة مناسبة جديدة');
        openModal('im-event-modal');
    });

    $('.edit-event').on('click', function() {
        var eventId = $(this).data('event-id');
        $.post(ajax_url, {
            action: 'impro_get_event_data',
            nonce: nonce,
            id: eventId
        }, function(response) {
            if (response.success) {
                var event = response.data.event;
                $('#im-event-id').val(event.id);
                $('#im-event-name').val(event.name);
                $('#im-event-date').val(event.date_time);
                $('#im-event-venue').val(event.venue);
                $('#im-event-address').val(event.address);
                $('#im-event-description').val(event.description);
                $('#im-event-image').val(event.invitation_image_url);
                $('#im-event-text').val(event.invitation_text);
                $('#im-event-modal #im-modal-title').text('تعديل مناسبة');
                openModal('im-event-modal');
            }
        });
    });

    $('#im-event-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        var action = $('#im-event-id').val() ? 'impro_update_event' : 'impro_create_event';
        formData += '&action=' + action + '&nonce=' + nonce;

        $.post(ajax_url, formData, function(response) {
            if (response.success) {
                showNotification(response.data.message);
                closeModal('im-event-modal');
                location.reload();
            } else {
                showNotification(response.data, 'error');
            }
        });
    });

    $('.delete-event').on('click', function() {
        if (confirm(impro_admin.strings.confirm_delete)) {
            var eventId = $(this).data('event-id');
            $.post(ajax_url, {
                action: 'impro_delete_event',
                nonce: nonce,
                id: eventId
            }, function(response) {
                if (response.success) {
                    showNotification(response.data);
                    location.reload();
                } else {
                    showNotification(response.data, 'error');
                }
            });
        }
    });

    // Media Uploader
    $('.im-upload-image').on('click', function(e) {
        e.preventDefault();
        var button = $(this);
        var image_url_input = button.prev('.im-image-url');

        var mediaUploader = wp.media({
            title: 'اختر صورة',
            button: {
                text: 'اختر هذه الصورة'
            },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            image_url_input.val(attachment.url);
        });

        mediaUploader.open();
    });

    // Settings Page
    $('#im-settings-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        formData += '&action=impro_save_settings&nonce=' + nonce;

        $.post(ajax_url, formData, function(response) {
            if (response.success) {
                showNotification(response.data);
            } else {
                showNotification(response.data, 'error');
            }
        });
    });

    // RSVP Management
    $('.edit-rsvp').on('click', function() {
        var rsvpId = $(this).data('rsvp-id');
        // You would typically fetch the RSVP data via AJAX here
        // For now, just opening the modal
        openModal('im-rsvp-modal');
        // You would then populate the form with the fetched data
    });

    $('#im-rsvp-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        formData += '&action=impro_update_rsvp&nonce=' + nonce;

        $.post(ajax_url, formData, function(response) {
            if (response.success) {
                showNotification(response.data);
                closeModal('im-rsvp-modal');
                location.reload();
            } else {
                showNotification(response.data, 'error');
            }
        });
    });

    // Invitation Management
    $('#im-create-invitation-btn').on('click', function() {
        openModal('im-invitation-modal');
    });

    $('#im-invitation-form').on('submit', function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        formData += '&action=impro_create_invitation&nonce=' + nonce;

        $.post(ajax_url, formData, function(response) {
            if (response.success) {
                showNotification(response.data.message);
                closeModal('im-invitation-modal');
                location.reload();
            } else {
                showNotification(response.data, 'error');
            }
        });
    });

    // Copy invitation link
    $('.im-copy-link').on('click', function() {
        var link = $(this).siblings('.im-invitation-link').text();
        var tempInput = $('<input>');
        $('body').append(tempInput);
        tempInput.val(link).select();
        document.execCommand('copy');
        tempInput.remove();
        showNotification('تم نسخ الرابط');
    });

    // AJAX Filtering for lists
    function applyFilters(page) {
        var filters = {};
        $('#im-filter-form').find('select, input[type="text"]').each(function() {
            var name = $(this).attr('name');
            var value = $(this).val();
            if (value) {
                filters[name] = value;
            }
        });

        var currentUrl = new URL(window.location.href);
        for (var key in filters) {
            currentUrl.searchParams.set(key, filters[key]);
        }
        if (page) {
            currentUrl.searchParams.set('paged', page);
        } else {
            currentUrl.searchParams.delete('paged');
        }
        window.location.href = currentUrl.toString();
    }

    $('#im-filter-form').on('submit', function(e) {
        e.preventDefault();
        applyFilters();
    });

    $('#im-reset-filters').on('click', function() {
        window.location.href = window.location.pathname; // Reload page without filters
    });

    $('.im-pagination-link').on('click', function(e) {
        e.preventDefault();
        var page = $(this).data('page');
        applyFilters(page);
    });

    // Chart.js implementation for statistics page
    var ctxInvitationStatus = document.getElementById('im-invitation-status-chart');
    if (ctxInvitationStatus) {
        new Chart(ctxInvitationStatus, {
            type: 'doughnut',
            data: {
                labels: impro_chart_data.invitations.labels,
                datasets: [{
                    data: impro_chart_data.invitations.data,
                    backgroundColor: ['#00a0d2', '#826aed', '#777', '#ffb900'] // Sent, Opened, Pending, Not Opened
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'حالة الدعوات'
                    }
                }
            }
        });
    }

    var ctxRsvpStatus = document.getElementById('im-rsvp-status-chart');
    if (ctxRsvpStatus) {
        new Chart(ctxRsvpStatus, {
            type: 'pie',
            data: {
                labels: impro_chart_data.rsvps.labels,
                datasets: [{
                    data: impro_chart_data.rsvps.data,
                    backgroundColor: ['#46b450', '#dc3232', '#ffb900'] // Accepted, Declined, Pending
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'حالة ردود الحضور'
                    }
                }
            }
        });
    }

    var ctxGuestCategory = document.getElementById('im-guest-category-chart');
    if (ctxGuestCategory) {
        new Chart(ctxGuestCategory, {
            type: 'bar',
            data: {
                labels: impro_chart_data.guests.categories.labels,
                datasets: [{
                    label: 'عدد الضيوف',
                    data: impro_chart_data.guests.categories.data,
                    backgroundColor: '#0073aa'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    title: {
                        display: true,
                        text: 'توزيع الضيوف حسب الفئة'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    var ctxGuestGender = document.getElementById('im-guest-gender-chart');
    if (ctxGuestGender) {
        new Chart(ctxGuestGender, {
            type: 'doughnut',
            data: {
                labels: impro_chart_data.guests.gender_distribution.labels,
                datasets: [{
                    data: impro_chart_data.guests.gender_distribution.data,
                    backgroundColor: ['#66bb6a', '#ef5350', '#bdbdbd'] // Male, Female, Other/Unknown
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'توزيع الضيوف حسب الجنس'
                    }
                }
            }
        });
    }

    var ctxGuestAgeRange = document.getElementById('im-guest-age-range-chart');
    if (ctxGuestAgeRange) {
        new Chart(ctxGuestAgeRange, {
            type: 'bar',
            data: {
                labels: impro_chart_data.guests.age_range_distribution.labels,
                datasets: [{
                    label: 'عدد الضيوف',
                    data: impro_chart_data.guests.age_range_distribution.data,
                    backgroundColor: '#ffa726'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                    title: {
                        display: true,
                        text: 'توزيع الضيوف حسب الفئة العمرية'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    var ctxGuestRelationship = document.getElementById('im-guest-relationship-chart');
    if (ctxGuestRelationship) {
        new Chart(ctxGuestRelationship, {
            type: 'pie',
            data: {
                labels: impro_chart_data.guests.relationship_distribution.labels,
                datasets: [{
                    data: impro_chart_data.guests.relationship_distribution.data,
                    backgroundColor: ['#26a69a', '#ab47bc', '#7e57c2', '#5c6bc0'] // Family, Friends, Colleagues, Other
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'توزيع الضيوف حسب العلاقة'
                    }
                }
            }
        });
    }

    // QR Code Generation
    $('.im-generate-qr').on('click', function(e) {
        e.preventDefault();
        var button = $(this);
        var invitationId = button.data('invitation-id');
        var qrCodeContainer = button.closest('tr').find('.im-qr-code-display');

        button.text('جاري التوليد...').prop('disabled', true);

        $.post(ajax_url, {
            action: 'impro_generate_qr_code',
            nonce: nonce,
            invitation_id: invitationId
        }, function(response) {
            if (response.success) {
                qrCodeContainer.html('<img src="' + response.data.qr_image + '" alt="QR Code" style="width: 100px; height: 100px;">');
                showNotification('تم توليد رمز QR بنجاح');
            } else {
                showNotification(response.data, 'error');
            }
            button.text('توليد QR').prop('disabled', false);
        });
    });

    // Send SMS
    $('.im-send-sms').on('click', function(e) {
        e.preventDefault();
        if (!confirm('هل أنت متأكد أنك تريد إرسال رسالة SMS؟')) {
            return;
        }

        var button = $(this);
        var invitationId = button.data('invitation-id');

        button.text('جاري الإرسال...').prop('disabled', true);

        $.post(ajax_url, {
            action: 'impro_send_sms_invitation',
            nonce: nonce,
            invitation_id: invitationId
        }, function(response) {
            if (response.success) {
                showNotification(response.data);
            } else {
                showNotification(response.data, 'error');
            }
            button.text('إرسال SMS').prop('disabled', false);
        });
    });

});

