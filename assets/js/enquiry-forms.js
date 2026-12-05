/**
 * WebAssets Native AJAX Enquiry Forms, FAQ Accordion & GA4 Event Tracker
 * Replaces Contact Form 7 + WPCF7 Redirect with zero plugin overhead.
 */
(function ($) {
    'use strict';

    function trackGA4Event(eventName, params) {
        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, params || {});
        }
    }

    $(document).ready(function () {
        // 1. Pre-fill selected package title when clicking "Get Proposal" on a package card
        $(document).on('click', '[data-package-title]', function () {
            var pkgTitle = $(this).data('package-title') || '';
            $('#popup input[name="selected_package"]').val(pkgTitle);
        });

        // 2. GA4 Conversion Event Tracking (SEO Strategy Section 18)
        $(document).on('click', 'a[href*="wa.me"], a[href*="api.whatsapp.com"]', function () {
            trackGA4Event('whatsapp_click', {
                event_category: 'engagement',
                event_label: $(this).text().trim() || 'WhatsApp Button',
                page_location: window.location.href
            });
        });

        $(document).on('click', 'a[href^="tel:"]', function () {
            trackGA4Event('phone_call_click', {
                event_category: 'engagement',
                event_label: $(this).attr('href'),
                page_location: window.location.href
            });
        });

        // 3. Accessible Native FAQ Accordion Toggle
        $(document).on('click', '.kht-faq-trigger', function () {
            var $btn = $(this);
            var $item = $btn.closest('.kht-faq-item');
            var $panel = $item.find('.kht-faq-panel');
            var isOpen = $item.hasClass('is-open');

            // Close siblings within the same FAQ list
            $item.siblings('.kht-faq-item.is-open').each(function () {
                $(this).removeClass('is-open');
                $(this).find('.kht-faq-trigger').attr('aria-expanded', 'false');
                $(this).find('.kht-faq-panel').attr('hidden', true);
            });

            if (isOpen) {
                $item.removeClass('is-open');
                $btn.attr('aria-expanded', 'false');
                $panel.attr('hidden', true);
            } else {
                $item.addClass('is-open');
                $btn.attr('aria-expanded', 'true');
                $panel.removeAttr('hidden');
            }
        });

        // 4. Native AJAX Form Submit for all .kht-enquiry-form forms
        $(document).on('submit', '.kht-enquiry-form', function (e) {
            e.preventDefault();

            var $form = $(this);
            var $btn = $form.find('button[type="submit"]');
            var $feedback = $form.find('.kht-form-feedback');
            var originalBtnText = $btn.data('original-text') || $btn.text();

            $btn.data('original-text', originalBtnText);
            $btn.prop('disabled', true).text('Sending...');
            $feedback.removeClass('is-error is-success').hide().text('');

            var formData = $form.serializeArray();
            formData.push({ name: 'action', value: 'webassets_enquiry' });
            formData.push({ name: 'nonce', value: (window.webassetsEnquiry && webassetsEnquiry.nonce) ? webassetsEnquiry.nonce : '' });

            $.ajax({
                url: (window.webassetsEnquiry && webassetsEnquiry.ajaxUrl) ? webassetsEnquiry.ajaxUrl : '/wp-admin/admin-ajax.php',
                type: 'POST',
                dataType: 'json',
                data: $.param(formData),
                success: function (res) {
                    if (res && res.success) {
                        trackGA4Event('quote_form_submit', {
                            event_category: 'lead',
                            form_source: $form.find('input[name="form_source"]').val() || 'Website Form',
                            selected_package: $form.find('input[name="selected_package"], select[name="selected_package"]').val() || 'General'
                        });

                        // Fire Meta Pixel Lead with Advanced Matching & Deduplicated EventID
                        if (window.TarukMetaTracker && typeof window.TarukMetaTracker.trackLead === 'function') {
                            window.TarukMetaTracker.trackLead(res.data || {}, {
                                name: $form.find('[name="traveller_name"]').val() || '',
                                phone: $form.find('[name="traveller_phone"]').val() || '',
                                email: $form.find('[name="traveller_email"]').val() || ''
                            });
                        }

                        $feedback
                            .addClass('is-success')
                            .text((res.data && res.data.message) ? res.data.message : 'Thank you! Redirecting...')
                            .show();

                        if (res.data && res.data.redirect_url) {
                            // Brief 250ms delay ensures browser Meta Pixel beacon completes before navigating
                            setTimeout(function () {
                                window.location.href = res.data.redirect_url;
                            }, 250);
                        } else {
                            $form[0].reset();
                            $btn.prop('disabled', false).text(originalBtnText);
                        }
                    } else {
                        var errMsg = (res && res.data && res.data.message)
                            ? res.data.message
                            : 'Please check your details and try again.';
                        $feedback.addClass('is-error').text(errMsg).show();
                        $btn.prop('disabled', false).text(originalBtnText);
                    }
                },
                error: function (xhr) {
                    var msg = 'Something went wrong. Please call or WhatsApp us directly.';
                    if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        msg = xhr.responseJSON.data.message;
                    }
                    $feedback.addClass('is-error').text(msg).show();
                    $btn.prop('disabled', false).text(originalBtnText);
                }
            });
        });
    });
})(jQuery);
