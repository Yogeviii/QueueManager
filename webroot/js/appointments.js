$(document).ready(function() {
    // Prevent double-clicking
    let blockUI = false;

    // Handle slot click for booking
    $('.slot').on('click', function() {
        if (blockUI) return;
        blockUI = true;
        
        const $slot = $(this);
        const slotData = {
            doctor_id: $slot.data('doctor'),
            date: $slot.data('date'),
            time: $slot.data('time'),
            slot_id: $slot.data('slot-id')
        };
        
        $.ajax({
            type: 'POST',
            url: '/appointments/book',
            data: slotData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Re-query free slots and redraw
                    const doctor = slotData.doctor_id;
                    const date = slotData.date;
                    refreshSlots(doctor, date);
                    
                    // Show success message
                    showMessage('Appointment booked successfully!', 'success');
                } else {
                    showMessage(response.message || 'Failed to book appointment', 'error');
                }
            },
            error: function(xhr, status, error) {
                showMessage('Error booking appointment: ' + error, 'error');
            },
            complete: function() {
                blockUI = false;
            }
        });
    });

    // Handle appointment card click for editing
    $('.appointment-card').on('click', function() {
        if (blockUI) return;
        
        const appointmentId = $(this).data('id');
        
        // Open modal to edit appointment
        $.ajax({
            type: 'GET',
            url: `/appointments/edit/${appointmentId}`,
            dataType: 'html',
            success: function(data) {
                // Create or show modal with edit form
                showEditModal(data, appointmentId);
            },
            error: function(xhr, status, error) {
                showMessage('Error loading appointment details: ' + error, 'error');
            }
        });
    });

    // Function to refresh available slots
    function refreshSlots(doctor, date) {
        $.getJSON(`/appointments/doctorSlots.json?doctor=${doctor}&date=${date}`, function(slots) {
            // Find the container for slots
            const $slotsContainer = $('.slots-container, .time-slots');
            
            if ($slotsContainer.length) {
                // Clear existing slots
                $slotsContainer.empty();
                
                // Redraw slots
                slots.forEach(function(slot) {
                    const slotHtml = `
                        <div class="slot available" 
                             data-doctor="${slot.doctor_id}" 
                             data-date="${slot.date}" 
                             data-time="${slot.time}"
                             data-slot-id="${slot.id}">
                            <span class="time">${slot.time}</span>
                            <span class="status">Available</span>
                        </div>
                    `;
                    $slotsContainer.append(slotHtml);
                });
                
                // Re-bind click events for new slots
                bindSlotEvents();
            }
        }).fail(function() {
            showMessage('Error refreshing available slots', 'error');
        });
    }

    // Function to show edit modal
    function showEditModal(content, appointmentId) {
        // Remove existing modal if any
        $('#edit-appointment-modal').remove();
        
        // Create modal
        const modalHtml = `
            <div id="edit-appointment-modal" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <div class="modal-body">
                        ${content}
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(modalHtml);
        $('#edit-appointment-modal').show();
        
        // Handle modal close
        $('.close, .modal').on('click', function(e) {
            if (e.target === this) {
                $('#edit-appointment-modal').hide();
            }
        });
        
        // Handle form submission in modal
        $('#edit-appointment-modal form').on('submit', function(e) {
            e.preventDefault();
            
            if (blockUI) return;
            blockUI = true;
            
            $.ajax({
                type: 'POST',
                url: $(this).attr('action') || `/appointments/edit/${appointmentId}`,
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#edit-appointment-modal').hide();
                        showMessage('Appointment updated successfully!', 'success');
                        
                        // Refresh the page or update the appointment card
                        location.reload();
                    } else {
                        showMessage(response.message || 'Failed to update appointment', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showMessage('Error updating appointment: ' + error, 'error');
                },
                complete: function() {
                    blockUI = false;
                }
            });
        });
    }

    // Function to bind slot events (for dynamically added slots)
    function bindSlotEvents() {
        $('.slot').off('click').on('click', function() {
            if (blockUI) return;
            blockUI = true;
            
            const $slot = $(this);
            const slotData = {
                doctor_id: $slot.data('doctor'),
                date: $slot.data('date'),
                time: $slot.data('time'),
                slot_id: $slot.data('slot-id')
            };
            
            $.ajax({
                type: 'POST',
                url: '/appointments/book',
                data: slotData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const doctor = slotData.doctor_id;
                        const date = slotData.date;
                        refreshSlots(doctor, date);
                        showMessage('Appointment booked successfully!', 'success');
                    } else {
                        showMessage(response.message || 'Failed to book appointment', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    showMessage('Error booking appointment: ' + error, 'error');
                },
                complete: function() {
                    blockUI = false;
                }
            });
        });
    }

    // Function to show messages
    function showMessage(message, type) {
        // Remove existing messages
        $('.message').remove();
        
        // Create message element
        const messageHtml = `
            <div class="message ${type}">
                ${message}
                <span class="close-message">&times;</span>
            </div>
        `;
        
        $('body').prepend(messageHtml);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            $('.message').fadeOut();
        }, 5000);
        
        // Handle manual close
        $('.close-message').on('click', function() {
            $(this).parent().fadeOut();
        });
    }
});
