$(document).ready(function () {
    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').val() || '';
    }

    function syncCsrfToken(newToken) {
        if (newToken) {
            $('meta[name="csrf-token"]').attr('content', newToken);
            $('input[name="_token"]').val(newToken);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': newToken
                }
            });
        }
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': getCsrfToken()
        }
    });

    function verifyOtpSubmit() {
        const verifyBtn = $('#verifyOtpBtn');
        const alertBox = $('#authAlert');
        const otpCode = ($('#login_otp').val() || '').trim();
        const email = ($('#email').val() || '').trim();
        const remember = $('#remember').is(':checked');
        const csrfToken = getCsrfToken();

        alertBox.hide().removeClass('alert-error alert-success').text('');
        $('#login_otp').removeClass('is-invalid');
        $('#login_otp-error').hide().text('');

        if (!otpCode || otpCode.length !== 6) {
            $('#login_otp').addClass('is-invalid');
            $('#login_otp-error').text('Please enter the 6-digit verification code.').show();
            return;
        }

        verifyBtn.addClass('btn-loading').text('Verifying...');

        $.ajax({
            url: '/login-otp/verify',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                email: email,
                code: otpCode,
                remember: remember,
                _token: csrfToken
            },
            success: function (response) {
                if (response.csrf_token) {
                    syncCsrfToken(response.csrf_token);
                }
                if (response.success) {
                    if (response.token) {
                        localStorage.setItem('token', response.token);
                    }
                    alertBox.addClass('alert-success').text(response.message || 'Verification successful! Logging in...').show();
                    setTimeout(function () {
                        window.location.href = response.redirect || '/dashboard';
                    }, 500);
                }
            },
            error: function (xhr) {
                verifyBtn.removeClass('btn-loading').text('Verify & Log In');
                let errorMsg = 'Invalid or expired verification code.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                $('#login_otp').addClass('is-invalid');
                $('#login_otp-error').text(errorMsg).show();
                alertBox.addClass('alert-error').text(errorMsg).show();
            }
        });
    }

    $(document).on('click', '#verifyOtpBtn', function (e) {
        e.preventDefault();
        verifyOtpSubmit();
    });

    $(document).on('input', '#login_otp', function () {
        const val = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(val);
        if (val.length === 6) {
            verifyOtpSubmit();
        }
    });

    $(document).on('click', '#backToPasswordBtn', function (e) {
        e.preventDefault();
        $('#authAlert').hide().removeClass('alert-error alert-success').text('');
        $('#loginOtpSection').slideUp(250, function () {
            $('#loginCredentialsSection').slideDown(250, function () {
                $('#password').focus();
            });
        });
        $('.login-header h2').text('Welcome Back');
        $('.login-header p').text('Enter your credentials to access the admin panel.');
    });

    $(document).on('click', '#resendOtpBtn', function (e) {
        e.preventDefault();
        const btn = $(this);
        const email = ($('#email').val() || '').trim();
        const alertBox = $('#authAlert');

        btn.css('pointer-events', 'none').html('<i class="fa-solid fa-spinner fa-spin"></i> Resending...');

        const csrfToken = getCsrfToken();

        $.ajax({
            url: '/login-otp/request',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            data: {
                email: email,
                _token: csrfToken
            },
            success: function (response) {
                if (response.csrf_token) {
                    syncCsrfToken(response.csrf_token);
                }
                alertBox.removeClass('alert-error').addClass('alert-success').text(response.message || 'Verification code resent successfully.').show();
                let cooldown = 30;
                btn.text('Resend in ' + cooldown + 's');
                const timer = setInterval(function () {
                    cooldown--;
                    if (cooldown <= 0) {
                        clearInterval(timer);
                        btn.css('pointer-events', 'auto').html('<i class="fa-solid fa-rotate-right"></i> Resend Code');
                    } else {
                        btn.text('Resend in ' + cooldown + 's');
                    }
                }, 1000);
            },
            error: function (xhr) {
                btn.css('pointer-events', 'auto').html('<i class="fa-solid fa-rotate-right"></i> Resend Code');
                const err = xhr.responseJSON;
                alertBox.removeClass('alert-success').addClass('alert-error').text((err && err.message) ? err.message : 'Failed to resend code.').show();
            }
        });
    });

    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        if ($('#loginOtpSection').is(':visible')) {
            verifyOtpSubmit();
            return;
        }

        const form = $(this);
        const submitBtn = $('#loginBtn');
        const alertBox = $('#authAlert');

        // Reset alerts and validation
        alertBox.hide().removeClass('alert-error alert-success').text('');
        $('.form-input').removeClass('is-invalid');
        $('.invalid-feedback').hide().text('');

        // Add loading state
        submitBtn.addClass('btn-loading');

        // Gather data
        const formData = {
            email: $('#email').val(),
            password: $('#password').val(),
            remember: $('#remember').is(':checked'),
            _token: $('meta[name="csrf-token"]').attr('content')
        };

        $.ajax({
            url: '/login',
            type: 'POST',
            data: formData,
            success: function (response) {
                submitBtn.removeClass('btn-loading');

                if (response.csrf_token) {
                    syncCsrfToken(response.csrf_token);
                }

                if (response.requires_otp) {
                    $('#displayOtpEmail').text(response.email || $('#email').val());
                    $('#loginCredentialsSection').slideUp(250, function () {
                        $('#loginOtpSection').slideDown(250, function () {
                            $('#login_otp').val('').focus();
                        });
                    });
                    $('.login-header h2').text('Verification Required');
                    $('.login-header p').text('Enter the 6-digit access code sent to your email.');
                    alertBox.addClass('alert-success').text(response.message).show();
                    return;
                }

                if (response.success) {
                    if (response.token) {
                        localStorage.setItem('token', response.token);
                    }
                    alertBox.addClass('alert-success').text(response.message).show();
                    // Redirect on success
                    setTimeout(function () {
                        window.location.href = response.redirect;
                    }, 500);
                }
            },
            error: function (xhr) {
                // Remove loading state
                submitBtn.removeClass('btn-loading');

                let errorMsg = 'An error occurred during login.';
                let hasFieldErrors = false;

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                // If validation errors
                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    hasFieldErrors = true;
                    // Iterate through errors and show them on the respective fields
                    $.each(xhr.responseJSON.errors, function (field, messages) {
                        const inputField = $('#' + field);
                        const errorDiv = $('#' + field + '-error');

                        if (inputField.length && errorDiv.length) {
                            inputField.addClass('is-invalid');
                            let msg = messages[0];
                            let labelElement = inputField.closest('.form-group').find('label').first();
                            if (labelElement.length) {
                                let labelText = labelElement.text().replace(/\*/g, '').replace(/\s*\(.*?\)\s*/g, '').trim();
                                if (labelText) {
                                    let friendlyFieldName = field.replace(/_/g, ' ');
                                    let escapedFieldName = friendlyFieldName.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                                    let regex = new RegExp('\\b' + escapedFieldName + '\\b', 'i');
                                    msg = msg.replace(regex, labelText);
                                }
                            }
                            errorDiv.text(msg).show();
                        }
                    });
                    errorMsg = 'Please fix the errors below.';
                }

                // Show global alert if there are no field-specific errors
                if (!hasFieldErrors) {
                    alertBox.addClass('alert-error').text(errorMsg).show();
                }
            }
        });
    });
    let currentStep = 1;
    let userId = null;

    // Handle account type select change
    $('#account_type').on('change', function () {
        if ($(this).val() === 'individual') {
            $('#passport_upload_group').slideDown();
        } else {
            $('#passport_upload_group').slideUp();
            $('#passport_upload_individual').val('');
            $('#passport_name').hide().text('');
            $('#passport_upload_individual').parent().find('.file-label-text').text('Choose passport photo...');
        }
    });

    // Handle unbranded checkbox toggle
    $('#is_unbranded').on('change', function () {
        if ($(this).is(':checked')) {
            $('#brandsListContainer').slideUp();
            $('#addBrandBtn').hide();
            $('#trademarksSection').slideUp();
        } else {
            $('#brandsListContainer').slideDown();
            $('#addBrandBtn').show();
            toggleTrademarksSection();
        }
    });

    // Handle brand rights dropdown change (Item 7 & 8)
    $('#selling_branded_products').on('change', function () {
        toggleTrademarksSection();
    });

    function toggleTrademarksSection() {
        const val = $('#selling_branded_products').val();
        const isUnbranded = $('#is_unbranded').is(':checked');
        const showTrademarks = !isUnbranded && (
            val === 'Yes – I own registered trademarks for all brands I promote.' ||
            val === 'Yes – I have trademark applications pending for some brands.' ||
            val === 'branded_products'
        );

        if (showTrademarks) {
            $('#trademarksSection').slideDown();
        } else {
            $('#trademarksSection').slideUp();
        }
    }

    // Dynamic + Add Another Brand (up to 5)
    let brandCount = 1;
    $('#addBrandBtn').on('click', function () {
        if (brandCount < 5) {
            brandCount++;
            $('#brandCountLabel').text(brandCount);
            const html = `
                <div class="form-group brand-input-group" style="margin-top: 10px;">
                    <input type="text" name="brands_to_sell[]" class="form-input brand-name-input" placeholder="Enter brand name #${brandCount}">
                </div>
            `;
            $('#brandsListContainer').append(html);
        }
        if (brandCount >= 5) {
            $(this).addClass('disabled').attr('disabled', true);
        }
    });

    // Dynamic + Add Another Trademark (up to 5)
    let trademarkCount = 1;
    $('#addTrademarkBtn').on('click', function () {
        if (trademarkCount < 5) {
            trademarkCount++;
            $('#trademarkCountLabel').text(trademarkCount);
            const html = `
                <div class="form-group trademark-input-group" style="margin-top: 10px;">
                    <input type="text" name="trademark_numbers[]" class="form-input trademark-input" placeholder="Enter trademark number #${trademarkCount}">
                </div>
            `;
            $('#trademarksListContainer').append(html);
        }
        if (trademarkCount >= 5) {
            $(this).addClass('disabled').attr('disabled', true);
        }
    });

    // File input selection display
    $('input[type="file"]').on('change', function () {
        const file = this.files[0];
        const labelText = $(this).siblings('label').find('.file-label-text');
        const displayDiv = $(this).siblings('.file-name-display');

        if (file) {
            labelText.text('File selected');
            displayDiv.text(file.name).show();
            $(this).removeClass('is-invalid');
            $(this).parent().siblings('.invalid-feedback').hide().text('');
        } else {
            labelText.text('Choose file...');
            displayDiv.hide().text('');
        }
    });

    // Handle steps progress display
    function updateStepIndicator(step) {
        $('.step-node').removeClass('active completed');

        $('.step-node').each(function () {
            const stepNum = parseInt($(this).data('step'));
            if (stepNum < step) {
                $(this).addClass('completed');
                $(this).find('.step-circle').html('<i class="fa-solid fa-check"></i>');
            } else if (stepNum === step) {
                $(this).addClass('active');
                $(this).find('.step-circle').text(stepNum);
            } else {
                $(this).find('.step-circle').text(stepNum);
            }
        });

        const percentage = ((step - 1) / 2) * 100;
        $('#stepProgressBar').css('width', percentage + '%');
    }

    // Next step button click
    $('.next-step').on('click', function () {
        const targetStep = parseInt($(this).data('next'));

        $('.form-input').removeClass('is-invalid');
        $('.invalid-feedback').hide().text('');
        $('#authAlert').hide().removeClass('alert-error alert-success').text('');

        if (currentStep === 1) {
            // Client side validation Step 1
            let hasErrors = false;
            const username = $('#username').val() ? $('#username').val().trim() : '';
            const name = $('#name').val().trim();
            const email = $('#email').val().trim();
            const phone = $('#phone').val().trim();
            const country = $('#country').val().trim();
            const password = $('#password').val();
            const confirmPassword = $('#password_confirmation').val();

            if (!username) {
                $('#username').addClass('is-invalid');
                $('#username-error').text('Username is required.').show();
                hasErrors = true;
            }
            if (!name) {
                $('#name').addClass('is-invalid');
                $('#name-error').text('Full Name is required.').show();
                hasErrors = true;
            }
            if (!email) {
                $('#email').addClass('is-invalid');
                $('#email-error').text('Email Address is required.').show();
                hasErrors = true;
            }
            if (!phone) {
                $('#phone').addClass('is-invalid');
                $('#phone-error').text('Phone Number is required.').show();
                hasErrors = true;
            }
            if (!country) {
                $('#country').addClass('is-invalid');
                $('#country-error').text('Country is required.').show();
                hasErrors = true;
            }
            if (!password) {
                $('#password').addClass('is-invalid');
                $('#password-error').text('Password is required.').show();
                hasErrors = true;
            } else if (password.length < 8) {
                $('#password').addClass('is-invalid');
                $('#password-error').text('Password must be at least 8 characters.').show();
                hasErrors = true;
            }
            if (password !== confirmPassword) {
                $('#password_confirmation').addClass('is-invalid');
                $('#password_confirmation-error').text('Password confirmation does not match.').show();
                hasErrors = true;
            }

            if (hasErrors) return;

            // Submit Stage 1 via AJAX
            const btn = $(this);
            btn.addClass('btn-loading');

            const formData = new FormData();
            formData.append('stage', 1);
            if (userId) {
                formData.append('user_id', userId); // Item 4: Fix stage 1 duplicate error when returning back!
            }
            formData.append('username', username);
            formData.append('name', name);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('country', country);
            formData.append('password', password);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            const refCode = $('#referral_code').length ? $('#referral_code').val().trim() : '';
            if (refCode) {
                formData.append('referral_code', refCode);
                formData.append('partner_code', refCode);
            }

            $.ajax({
                url: '/register',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    btn.removeClass('btn-loading');
                    if (response.status === 'success') {
                        userId = response.data.user_id;
                        // Move to Step 2
                        $('#step-1').removeClass('active');
                        $('#step-2').addClass('active');
                        currentStep = 2;
                        updateStepIndicator(currentStep);
                    }
                },
                error: function (xhr) {
                    btn.removeClass('btn-loading');
                    let msg = 'An error occurred during stage 1 registration.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }

                    if (xhr.responseJSON && xhr.responseJSON.code) {
                        const code = xhr.responseJSON.code;
                        if (code === 'email_exists') {
                            $('#email').addClass('is-invalid');
                            $('#email-error').text(msg).show();
                        } else if (code === 'phone_exists') {
                            $('#phone').addClass('is-invalid');
                            $('#phone-error').text(msg).show();
                        } else if (code === 'invalid_email') {
                            $('#email').addClass('is-invalid');
                            $('#email-error').text(msg).show();
                        } else if (code === 'username_taken' || code === 'invalid_username' || code === 'reserved_username') {
                            $('#username').addClass('is-invalid');
                            $('#username-error').text(msg).show();
                        } else {
                            $('#authAlert').addClass('alert-error').text(msg).show();
                        }
                    } else {
                        $('#authAlert').addClass('alert-error').text(msg).show();
                    }
                }
            });
        } else if (currentStep === 2) {
            // Client side validation Step 2
            let hasErrors = false;
            const businessName = $('#business_name').val().trim() || 'N/A'; // Item 3: Optional Company Name
            const businessType = $('#business_type').val();
            const taxId = $('#tax_id').val().trim();
            const postalAddress = $('#postal_address').val().trim();
            const vatLocation = $('#vat_location').val();
            const vatNumber = $('#vat_number').val().trim();
            const tradingConfirm = $('#trading_confirmation').is(':checked');

            if (!businessType) {
                $('#business_type').addClass('is-invalid');
                $('#business_type-error').text('Company Type is required.').show();
                hasErrors = true;
            }

            if (hasErrors) return;

            // Submit Stage 2 via AJAX
            const btn = $(this);
            btn.addClass('btn-loading');

            const formData = new FormData();
            formData.append('stage', 2);
            formData.append('user_id', userId);
            formData.append('account_type', 'business');
            formData.append('business_name', businessName);
            formData.append('business_type', businessType);
            formData.append('tax_id', taxId);
            formData.append('postal_address', postalAddress);
            formData.append('vat_location', vatLocation);
            formData.append('vat_number', vatNumber);
            formData.append('product_categories', '1');
            formData.append('trading_confirmation', tradingConfirm ? 1 : 0);
            formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

            const refCodeStage2 = $('#referral_code').length ? $('#referral_code').val().trim() : '';
            if (refCodeStage2) {
                formData.append('referral_code', refCodeStage2);
                formData.append('partner_code', refCodeStage2);
            }

            $.ajax({
                url: '/register',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    btn.removeClass('btn-loading');
                    if (response.status === 'success') {
                        // Move to Step 3
                        $('#step-2').removeClass('active');
                        $('#step-3').addClass('active');
                        currentStep = 3;
                        updateStepIndicator(currentStep);
                    }
                },
                error: function (xhr) {
                    btn.removeClass('btn-loading');
                    let msg = 'An error occurred during stage 2 registration.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $('#authAlert').addClass('alert-error').text(msg).show();
                }
            });
        }
    });

    // Previous step click
    $('.prev-step').on('click', function () {
        const targetStep = parseInt($(this).data('prev'));

        $(`#step-${currentStep}`).removeClass('active');
        $(`#step-${targetStep}`).addClass('active');

        currentStep = targetStep;
        updateStepIndicator(currentStep);
        $('#authAlert').hide().removeClass('alert-error alert-success').text('');
    });

    // Step 3 (final) Submission
    $('#registerForm').on('submit', function (e) {
        e.preventDefault();

        if (currentStep !== 3) return;

        $('.form-input').removeClass('is-invalid');
        $('.invalid-feedback').hide().text('');
        $('#authAlert').hide().removeClass('alert-error alert-success').text('');

        // Client validation
        let hasErrors = false;
        const isUnbranded = $('#is_unbranded').is(':checked');
        const sellingBranded = $('#selling_branded_products').val();

        let brandsToSell = [];
        $('.brand-name-input').each(function () {
            const val = $(this).val().trim();
            if (val) brandsToSell.push(val);
        });

        let trademarkNumbers = [];
        $('.trademark-input').each(function () {
            const val = $(this).val().trim();
            if (val) trademarkNumbers.push(val);
        });

        if (!sellingBranded) {
            $('#selling_branded_products').addClass('is-invalid');
            $('#selling_branded_products-error').text('Please select an option.').show();
            hasErrors = true;
        }

        if (hasErrors) return;

        // Submit Stage 3 via AJAX
        const submitBtn = $('#registerBtn');
        submitBtn.addClass('btn-loading');

        const formData = new FormData();
        formData.append('stage', 3);
        formData.append('user_id', userId);
        formData.append('is_unbranded', isUnbranded ? 1 : 0);
        formData.append('selling_branded_products', sellingBranded);

        brandsToSell.forEach((brand, idx) => {
            formData.append(`brands_to_sell[${idx}]`, brand);
        });

        trademarkNumbers.forEach((tm, idx) => {
            formData.append(`trademark_numbers[${idx}]`, tm);
        });

        formData.append('brand_authorisation_confirmation', $('#brand_authorisation_confirmation').is(':checked') ? 1 : 0);
        formData.append('legal_authority_confirm', $('#legal_authority_confirm').is(':checked') ? 1 : 0);
        formData.append('rights_to_promote_confirm', $('#brand_authorisation_confirmation').is(':checked') ? 1 : 0);
        formData.append('acceptance_subscription_confirm', $('#membership_payment_confirm').is(':checked') ? 1 : 0);
        formData.append('tc_agree', $('#tc_agree').is(':checked') ? 1 : 0);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: '/register',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                submitBtn.removeClass('btn-loading');
                console.log(response);
                if (response.status === 'success') {
                    if (response.checkout_url) {
                        window.location.href = response.checkout_url;
                        return;
                    }
                    // Hide wizard container, steps and show success
                    $('#stepsContainer').addClass('hidden');
                    $('#registerForm').addClass('hidden');
                    $('#authAlert').addClass('hidden');
                    $('#successScreen').removeClass('hidden');
                }
            },
            error: function (xhr) {
                submitBtn.removeClass('btn-loading');
                let msg = 'An error occurred during stage 3 registration.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                $('#authAlert').addClass('alert-error').text(msg).show();
            }
        });
    });

    // Handle Forgot Password Form Submission
    $('#forgotPasswordForm').on('submit', function (e) {
        e.preventDefault();

        const submitBtn = $('#forgotPasswordBtn');
        const alertBox = $('#authAlert');
        const emailInput = $('#email');
        const emailError = $('#email-error');

        // Reset state
        alertBox.hide().removeClass('alert-error alert-success').text('');
        emailInput.removeClass('is-invalid');
        emailError.hide().text('');

        const email = emailInput.val().trim();
        if (!email) {
            emailInput.addClass('is-invalid');
            emailError.text('Email Address is required.').show();
            return;
        }

        submitBtn.addClass('btn-loading');

        $.ajax({
            url: '/forgot-password',
            type: 'POST',
            data: {
                email: email,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                submitBtn.removeClass('btn-loading');
                if (response.success) {
                    alertBox.addClass('alert-success').text(response.message).show();
                    emailInput.val('');
                }
            },
            error: function (xhr) {
                submitBtn.removeClass('btn-loading');
                let errorMsg = 'Failed to send password reset link.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                    emailInput.addClass('is-invalid');
                    emailError.text(xhr.responseJSON.errors.email[0]).show();
                } else {
                    alertBox.addClass('alert-error').text(errorMsg).show();
                }
            }
        });
    });

    // Handle Reset Password Form Submission
    $('#resetPasswordForm').on('submit', function (e) {
        e.preventDefault();

        const submitBtn = $('#resetPasswordBtn');
        const alertBox = $('#authAlert');

        // Reset state
        alertBox.hide().removeClass('alert-error alert-success').text('');
        $('.form-input').removeClass('is-invalid');
        $('.invalid-feedback').hide().text('');

        const token = $('#token').val();
        const email = $('#email').val().trim();
        const password = $('#password').val();
        const passwordConfirmation = $('#password_confirmation').val();

        let hasErrors = false;

        if (!email) {
            $('#email').addClass('is-invalid');
            $('#email-error').text('Email Address is required.').show();
            hasErrors = true;
        }
        if (!password) {
            $('#password').addClass('is-invalid');
            $('#password-error').text('New Password is required.').show();
            hasErrors = true;
        } else if (password.length < 8) {
            $('#password').addClass('is-invalid');
            $('#password-error').text('Password must be at least 8 characters.').show();
            hasErrors = true;
        }
        if (password !== passwordConfirmation) {
            $('#password_confirmation').addClass('is-invalid');
            $('#password_confirmation-error').text('Password confirmation does not match.').show();
            hasErrors = true;
        }

        if (hasErrors) return;

        submitBtn.addClass('btn-loading');

        $.ajax({
            url: '/reset-password',
            type: 'POST',
            data: {
                token: token,
                email: email,
                password: password,
                password_confirmation: passwordConfirmation,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                submitBtn.removeClass('btn-loading');
                if (response.success) {
                    submitBtn.prop('disabled', true);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = response.redirect || '/';
                        });
                    } else {
                        alertBox.addClass('alert-success').text(response.message).show();
                        setTimeout(function () {
                            window.location.href = response.redirect || '/';
                        }, 2000);
                    }
                }
            },
            error: function (xhr) {
                submitBtn.removeClass('btn-loading');
                let errorMsg = 'Failed to reset password.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function (field, messages) {
                        $('#' + field).addClass('is-invalid');
                        $('#' + field + '-error').text(messages[0]).show();
                    });
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMsg,
                            confirmButtonColor: '#2b9ef5'
                        });
                    } else {
                        alertBox.addClass('alert-error').text(errorMsg).show();
                    }
                }
            }
        });
    });

    // Username Dynamic Preview and Check
    let usernameTimer;
    $('#username').on('input', function () {
        const val = $(this).val().trim();
        const previewText = val ? val : 'yourbusiness';
        $('#username-preview').text(previewText);

        const errorDiv = $('#username-error');
        const inputField = $(this);

        clearTimeout(usernameTimer);

        // Reset state
        inputField.removeClass('is-invalid');
        errorDiv.hide().text('');

        if (val.length < 3) return;

        usernameTimer = setTimeout(function () {
            $.ajax({
                url: '/wp-json/brags/v1/seller/check-username',
                type: 'POST',
                data: {
                    username: val,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (!response.available) {
                        inputField.addClass('is-invalid');
                        errorDiv.text(response.message).show();
                    }
                },
                error: function (xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        inputField.addClass('is-invalid');
                        errorDiv.text(xhr.responseJSON.message).show();
                    }
                }
            });
        }, 500);
    });

    
    // ──────────────── Real-time Partner / Referral Code Validation ────────────────
    let refValidationTimer = null;
    function validatePartnerCode(code) {
        const $feedback = $('#referral_code_feedback');
        if (!code) {
            $feedback.hide().empty();
            return;
        }

        $feedback.show().html('<span style="color: var(--color-secondary-text);"><i class="fa-solid fa-spinner fa-spin"></i> Checking partner code...</span>');

        $.ajax({
            url: '/wp-json/brags/v1/partner/validate-code?code=' + encodeURIComponent(code),
            type: 'GET',
            success: function (response) {
                if (response.valid && response.data) {
                    $feedback.html('<span style="color: #10B981;"><i class="fa-solid fa-circle-check"></i> Growth Partner: <strong>' + (response.data.partner_name || response.data.partner_code) + '</strong></span>');
                } else {
                    $feedback.html('<span style="color: #EF4444;"><i class="fa-solid fa-circle-xmark"></i> ' + (response.message || 'Invalid or inactive partner code') + '</span>');
                }
            },
            error: function () {
                $feedback.html('<span style="color: #EF4444;"><i class="fa-solid fa-circle-xmark"></i> Invalid or inactive partner code</span>');
            }
        });
    }

    $('#referral_code').on('input blur', function () {
        clearTimeout(refValidationTimer);
        const code = $(this).val().trim();
        refValidationTimer = setTimeout(function () {
            validatePartnerCode(code);
        }, 350);
    });

    // Auto-validate on page load if ?ref= is present in URL
    if ($('#referral_code').length && $('#referral_code').val().trim()) {
        validatePartnerCode($('#referral_code').val().trim());
    }
});

