$(document).ready(function () {
    $('form:has(input[name="search"]), form:has(select[name="status"]), form:has(select[name="seller_status"]), form:has(select[name="subscription_status"])').each(function () {
        const $form = $(this);
        
        // Never intercept POST, PUT, PATCH, or DELETE forms (these are creation/edit forms, not search filters)
        const method = ($form.attr('method') || 'GET').toUpperCase();
        if (method !== 'GET' || $form.hasClass('no-ajax-search')) {
            return;
        }

        const $input = $form.find('input[name="search"]');
        let debounceTimer;

        $form.on('submit', function (e) {
            e.preventDefault();
            performAjaxSearch($form);
        });

        if ($input.length) {
            $input.on('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    performAjaxSearch($form);
                }, 400);
            });
        }

        $form.on('change', 'select', function () {
            performAjaxSearch($form);
        });

        // Handle clear link if it exists inside the form
        $form.on('click', 'a', function (e) {
            if ($(this).text().trim() === 'Clear') {
                e.preventDefault();
                $form.find('input[type="text"]').val('');
                $form.find('select').val('');
                performAjaxSearch($form);
                $(this).hide();
            }
        });
    });

    function performAjaxSearch($form) {
        const actionUrl = $form.attr('action') || window.location.pathname;
        const formData = $form.serialize();
        const baseAction = actionUrl.split('?')[0];
        const requestUrl = baseAction + (formData ? '?' + formData : '');

        const $tableContainer = $('.admin-table').parent();
        const $table = $('.admin-table');

        if ($table.length) {
            $table.css({ opacity: 0.5, 'pointer-events': 'none' });
        }

        $.ajax({
            url: requestUrl,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (response) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(response, 'text/html');

                // Replace table HTML
                const newTable = doc.querySelector('.admin-table');
                if (newTable && $table.length) {
                    $table.html(newTable.innerHTML);
                    $table.css({ opacity: 1, 'pointer-events': 'auto' });
                }

                // Replace pagination HTML
                const newPagination = doc.querySelector('.pagination-wrapper');
                const $currentPagination = $('.pagination-wrapper');

                if (newPagination && $currentPagination.length) {
                    $currentPagination.replaceWith(newPagination.outerHTML);
                }

                // Show/hide Clear button based on form state
                let hasValue = false;
                $form.find('input[type="text"], select').each(function () {
                    if ($(this).val()) hasValue = true;
                });

                let $clearBtn = $form.find('a').filter(function () { return $(this).text().trim() === 'Clear'; });
                if (hasValue) {
                    $clearBtn.show();
                } else {
                    $clearBtn.hide();
                }

                // Trigger event so page-specific scripts (like DataTables) can re-initialize
                $(document).trigger('ajax-search-complete');
            },
            error: function (err) {
                console.error("AJAX Search Failed", err);
                if ($table.length) {
                    $table.css({ opacity: 1, 'pointer-events': 'auto' });
                }
            }
        });
    }

    // Support pagination clicks to also use AJAX without updating URL
    $(document).on('click', '.pagination-wrapper a.page-link, .pagination-wrapper a[rel="next"], .pagination-wrapper a[rel="prev"]', function (e) {
        e.preventDefault();
        const url = $(this).attr('href');

        const $table = $('.admin-table');
        if ($table.length) {
            $table.css({ opacity: 0.5, 'pointer-events': 'none' });
        }

        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (response) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(response, 'text/html');

                const newTable = doc.querySelector('.admin-table');
                if (newTable && $table.length) {
                    $table.html(newTable.innerHTML);
                    $table.css({ opacity: 1, 'pointer-events': 'auto' });
                }

                const newPagination = doc.querySelector('.pagination-wrapper');
                const $currentPagination = $('.pagination-wrapper');

                if (newPagination && $currentPagination.length) {
                    $currentPagination.replaceWith(newPagination.outerHTML);
                }

                $(document).trigger('ajax-search-complete');
            },
            error: function () {
                if ($table.length) {
                    $table.css({ opacity: 1, 'pointer-events': 'auto' });
                }
            }
        });
    });
});
