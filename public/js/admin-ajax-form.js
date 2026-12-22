$(document).ready(function() {
    $(document).on('submit', '.ajax-form', function(e) {
        e.preventDefault();

        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();

        // Reset previous errors
        form.find('.is-invalid').css('border-color', '').removeClass('is-invalid');
        form.find('.invalid-feedback').slideUp(function(){ $(this).remove(); });
        
        // Add loading state
        submitBtn.html('<i class="fa-solid fa-spinner fa-spin"></i> Processing...').prop('disabled', true);

        // Prepare form data
        const formData = new FormData(form[0]);

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method') || 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                submitBtn.html(originalBtnText).prop('disabled', false);

                if (response.success || response.status === 'success') {
                    Swal.fire({
                        title: 'Success!',
                        text: response.message || 'Action completed successfully.',
                        icon: 'success',
                        confirmButtonColor: '#2b9ef5'
                    }).then(() => {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            window.location.reload();
                        }
                    });
                }
            },
            error: function(xhr) {
                submitBtn.html(originalBtnText).prop('disabled', false);
                
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    let firstErrorField = null;

                    $.each(xhr.responseJSON.errors, function(field, messages) {
                        // Handle dot notation (e.g., dokan_custom_brand_ownership_proof_file.0)
                        let fieldName = field.replace(/\.(\d+)/g, '[$1]');
                        let inputField = form.find('[name="' + fieldName + '"]');
                        
                        // If not found, try without brackets
                        if (inputField.length === 0) {
                            inputField = form.find('[name="' + field + '"]');
                        }
                        
                        // If still not found, try with array brackets []
                        if (inputField.length === 0) {
                            inputField = form.find('[name="' + field + '[]"]');
                        }

                        if (inputField.length) {
                            if (!firstErrorField) firstErrorField = inputField;

                            // Add red line validation style
                            inputField.addClass('is-invalid').css({
                                'border-color': '#ef4444'
                            });

                            let msg = messages[0];
                            let labelElement = inputField.closest('.form-group').find('label').first();
                            if (labelElement.length) {
                                let labelText = labelElement.text().replace(/\*/g, '').replace(/\s*\(.*?\)\s*/g, '').trim();
                                if (labelText) {
                                    // Laravel validation usually spaces out underscores. E.g., 'plan_id' becomes 'plan id'
                                    let friendlyFieldName = field.replace(/_/g, ' ');
                                    // Escape for regex and do case-insensitive word boundary replace
                                    let escapedFieldName = friendlyFieldName.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                                    let regex = new RegExp('\\b' + escapedFieldName + '\\b', 'i');
                                    msg = msg.replace(regex, labelText);
                                }
                            }

                            // Ensure input's parent is relative if needed, but usually append after input
                            let errorDiv = $('<div class="invalid-feedback" style="color: #ef4444; font-size: 0.85rem; margin-top: 4px; display: none;"><i class="fa-solid fa-circle-exclamation"></i> ' + msg + '</div>');
                            
                            // If it's a file upload zone, insert after the zone
                            if (inputField.closest('.file-upload-zone').length) {
                                inputField.closest('.file-upload-zone').after(errorDiv);
                                inputField.closest('.file-upload-zone').css('border-color', '#ef4444');
                            } else if (inputField.hasClass('select2-hidden-accessible')) {
                                inputField.next('.select2-container').after(errorDiv);
                            } else {
                                inputField.after(errorDiv);
                            }
                            
                            errorDiv.slideDown();
                        }
                    });

                    // Scroll to the first error
                    if (firstErrorField && firstErrorField.length) {
                        // If error is in a hidden tab, activate it first
                        let tabPane = firstErrorField.closest('.tab-content');
                        if (tabPane.length && tabPane.css('display') === 'none') {
                            let tabId = tabPane.attr('id');
                            let tabBtn = $('.tab-btn[data-target="' + tabId + '"]');
                            if (tabBtn.length) {
                                tabBtn.click();
                            }
                        }

                        setTimeout(() => {
                            $('html, body').animate({
                                scrollTop: firstErrorField.offset().top - 100
                            }, 500);
                        }, 100);
                    }

                } else {
                    let errorMsg = 'An error occurred during the request.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    
                    Swal.fire({
                        title: 'Error',
                        text: errorMsg,
                        icon: 'error',
                        confirmButtonColor: '#2b9ef5'
                    });
                }
            }
        });
    });

    // Globally remove validation styles when user inputs or changes a field
    $(document).on('input change', '.form-input, .form-select, input[type="file"]', function() {
        $(this).removeClass('is-invalid').css('border-color', '');
        let formGroup = $(this).closest('.form-group');
        formGroup.find('.invalid-feedback').hide();
        
        // Specific for file upload zones
        if ($(this).attr('type') === 'file') {
            $(this).closest('.file-upload-zone').css('border-color', '');
        }
    });

    // Handle AJAX Action Buttons (like Delete) globally
    $(document).on('click', '.ajax-action-btn', function(e) {
        e.preventDefault();
        let btn = $(this);
        let form = btn.closest('form');
        let actionName = btn.data('action') || 'Action';
        let color = btn.data('color') || '#2b9ef5';

        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to ' + actionName.toLowerCase() + ' this record?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: color,
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, ' + actionName + '!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: form.attr('action'),
                    type: form.find('input[name="_method"]').length ? form.find('input[name="_method"]').val() : form.attr('method'),
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#2b9ef5'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Error', 'Something went wrong', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'An error occurred during the request', 'error');
                    }
                });
            }
        });
    });

    // Handle generic status dropdown changes
    $(document).on('focus click', '.status-change-select', function() {
        if ($(this).data('prev-value') === undefined) {
            $(this).data('prev-value', $(this).val());
        }
    });

    $(document).on('change', '.status-change-select', function(e) {
        let select = $(this);
        let form = select.closest('form');
        let newStatus = select.val();
        let statusText = select.find('option:selected').text();
        let prevValue = select.data('prev-value');

        Swal.fire({
            title: 'Update Status?',
            text: 'Change status to ' + statusText + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2b9ef5',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, update it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit normally or via ajax depending on the form setup
                // The form in brands and coupons submits normally via form.submit()
                form.submit();
            } else {
                // Revert the value
                if (prevValue !== undefined) {
                    select.val(prevValue);
                }
            }
        });
    });
});
