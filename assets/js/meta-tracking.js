/**
 * Taruk Travels — Meta Pixel & PixelYourSite Travel Funnel Tracker
 *
 * Captures high-signal travel intent for Meta Ads optimization & Lookalike Audiences:
 * 1. ViewContent     — Single package views, #packages collection view, package card clicks
 * 2. Search          — Category filter tabs & gallery filter selections
 * 3. TravelerEngaged — Active visible dwell time (15s, 30s) & ScrollDepth (50%, 75%)
 * 4. HighIntentTraveler — 60s active dwell time (synced to CAPI)
 * 5. InitiateCheckout   — "Get Quote" modal open & enquiry form start
 * 6. Contact            — WhatsApp & Phone call clicks across all CTAs (Browser + sendBeacon CAPI)
 * 7. Lead               — Form submissions with Advanced Matching & CAPI Event Deduplication
 */
(function ($) {
    'use strict';

    var cfg = window.tarukMetaTracking || {};
    var firedKeys = {};

    function genEventId(prefix) {
        return (prefix || 'evt') + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 8);
    }

    function getCookie(name) {
        var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[2]) : '';
    }

    function normalizePhone(rawPhone) {
        var digits = String(rawPhone || '').replace(/[^0-9]/g, '').replace(/^0+/, '');
        if (digits.length === 10) {
            digits = '91' + digits;
        }
        return digits;
    }

    function findPackagePrice(pkgTitle) {
        if (!pkgTitle || !Array.isArray(cfg.packageCatalog)) {
            return cfg.defaultValue || 12500;
        }
        var needle = String(pkgTitle).toLowerCase().trim();
        for (var i = 0; i < cfg.packageCatalog.length; i++) {
            var item = cfg.packageCatalog[i];
            var title = String(item.title || '').toLowerCase();
            if (title === needle || needle.indexOf(title) !== -1 || title.indexOf(needle) !== -1) {
                return Number(item.price) || (cfg.defaultValue || 12500);
            }
        }
        return cfg.defaultValue || 12500;
    }

    function findPackageId(pkgTitle) {
        if (!pkgTitle || !Array.isArray(cfg.packageCatalog)) {
            return '';
        }
        var needle = String(pkgTitle).toLowerCase().trim();
        for (var i = 0; i < cfg.packageCatalog.length; i++) {
            var item = cfg.packageCatalog[i];
            var title = String(item.title || '').toLowerCase();
            if (title === needle || needle.indexOf(title) !== -1 || title.indexOf(needle) !== -1) {
                return item.id;
            }
        }
        return '';
    }

    /**
     * Re-init active Meta Pixel with user identity for higher Event Match Quality (EMQ).
     */
    function applyAdvancedMatching(userInfo) {
        if (typeof window.fbq !== 'function' || !userInfo) return;

        var adv = {};
        if (userInfo.email && String(userInfo.email).trim()) {
            adv.em = String(userInfo.email).toLowerCase().trim();
        }
        if (userInfo.phone) {
            var ph = normalizePhone(userInfo.phone);
            if (ph) adv.ph = ph;
        }
        if (userInfo.name && String(userInfo.name).trim()) {
            var parts = String(userInfo.name).trim().toLowerCase().split(/\s+/);
            if (parts[0]) adv.fn = parts[0];
            if (parts.length > 1) adv.ln = parts.slice(1).join(' ');
        }
        var fbp = getCookie('_fbp');
        var fbc = getCookie('_fbc');
        if (fbp) adv.fbp = fbp;
        if (fbc) adv.fbc = fbc;

        if (Object.keys(adv).length === 0) return;

        try {
            var activePixelId = cfg.pixelId || '';
            if (!activePixelId && typeof window.fbq.getState === 'function') {
                var state = window.fbq.getState();
                if (state && state.pixels && state.pixels.length > 0) {
                    activePixelId = state.pixels[0].id;
                }
            }
            if (activePixelId) {
                window.fbq('init', activePixelId, adv);
            }
        } catch (e) {
            // Safe fallback
        }
    }

    /**
     * Send server-side CAPI ping via navigator.sendBeacon / keepalive fetch
     * so rapid navigation (WhatsApp/Phone/Card click) never cancels tracking.
     */
    function sendServerCapiBeacon(eventName, eventId, customData) {
        if (!cfg.ajaxUrl || !cfg.capiNonce || !cfg.capiEnabled) return;

        try {
            var fd = new FormData();
            fd.append('action', 'webassets_meta_capi');
            fd.append('nonce', cfg.capiNonce);
            fd.append('event_name', eventName);
            fd.append('event_id', eventId);
            fd.append('event_source_url', window.location.href);
            fd.append('custom_data', JSON.stringify(customData || {}));

            if (navigator.sendBeacon) {
                navigator.sendBeacon(cfg.ajaxUrl, fd);
            } else if (window.fetch) {
                window.fetch(cfg.ajaxUrl, {
                    method: 'POST',
                    body: fd,
                    keepalive: true,
                    credentials: 'same-origin'
                }).catch(function () {});
            }
        } catch (e) {
            // Silently ignore network errors
        }
    }

    /**
     * Unified dispatcher: fires Browser fbq + optional CAPI beacon with shared eventID.
     */
    function trackMeta(method, eventName, params, opts) {
        opts = opts || {};
        var eventId = opts.eventID || genEventId(eventName.toLowerCase());

        if (opts.onceKey) {
            if (firedKeys[opts.onceKey]) return eventId;
            firedKeys[opts.onceKey] = true;
        }

        if (typeof window.fbq === 'function') {
            window.fbq(method, eventName, params || {}, { eventID: eventId });
        }

        if (opts.capi) {
            sendServerCapiBeacon(eventName, eventId, params || {});
        }

        return eventId;
    }

    /**
     * Determine human-readable CTA section for Contact / InitiateCheckout events.
     */
    function detectCtaContext($el) {
        if ($el.closest('.kht-master-card').length) {
            var $card = $el.closest('.kht-master-card');
            return {
                location: 'Package Card',
                pkgTitle: $card.attr('data-package-title') || $card.find('.kht-card-title').text().trim(),
                pkgId: $card.attr('data-package-id') || '',
                pkgPrice: Number($card.attr('data-package-price')) || 0
            };
        }
        if ($el.closest('.kht-pkg-sticky-sidebar').length) {
            return {
                location: 'Single Package Sidebar',
                pkgTitle: cfg.singlePackage ? cfg.singlePackage.title : '',
                pkgId: cfg.singlePackage ? cfg.singlePackage.id : '',
                pkgPrice: cfg.singlePackage ? Number(cfg.singlePackage.price) : 0
            };
        }
        if ($el.closest('.kht-hero-section').length) return { location: 'Hero Section' };
        if ($el.closest('.kht-header, .kht-navbar, header').length) return { location: 'Header Navbar' };
        if ($el.closest('#destinations').length) return { location: 'Destinations Section' };
        if ($el.closest('#gallery').length) return { location: 'Photo Gallery Section' };
        if ($el.closest('#itinerary').length) return { location: 'Day-by-Day Itinerary' };
        if ($el.closest('.kht-grand-vip-callout').length) return { location: 'Pre-Footer Callback Section' };
        if ($el.closest('.kht-quick-concierge-dock').length) return { location: 'Sticky Mobile Dock' };
        if ($el.closest('.kht-float-actions').length) return { location: 'Floating Concierge Button' };
        if ($el.closest('footer').length) return { location: 'Footer' };
        return { location: 'Landing Page CTA' };
    }

    // Public API for enquiry-forms.js
    window.TarukMetaTracker = {
        trackLead: function (serverData, userInfo) {
            applyAdvancedMatching(userInfo);

            var eventId = (serverData && serverData.event_id) ? serverData.event_id : genEventId('lead');
            var pkgName = (serverData && serverData.content_name) ? serverData.content_name : 'Kashmir Tour Enquiry';
            var pkgPrice = (serverData && serverData.value) ? Number(serverData.value) : findPackagePrice(pkgName);
            var pkgIds = (serverData && Array.isArray(serverData.content_ids) && serverData.content_ids.length)
                ? serverData.content_ids
                : (findPackageId(pkgName) ? [findPackageId(pkgName)] : []);

            var leadParams = {
                value: pkgPrice,
                currency: cfg.currency || 'INR',
                content_name: pkgName,
                content_category: 'Kashmir Tour Packages',
                content_type: 'product',
                form_source: (serverData && serverData.form_source) ? serverData.form_source : 'Website Enquiry'
            };
            if (pkgIds.length) {
                leadParams.content_ids = pkgIds;
            }

            // Browser Pixel event with exact same eventID sent by PHP CAPI for deduplication
            if (typeof window.fbq === 'function') {
                window.fbq('track', 'Lead', leadParams, { eventID: eventId });
            }
            return eventId;
        },
        trackCustom: trackMeta
    };

    $(document).ready(function () {
        /* -----------------------------------------------------------------
         * 1. PACKAGE VIEW TRACKING (Single Package Page & Collection Scroll)
         * ----------------------------------------------------------------- */
        if (cfg.pageType === 'single_package' && cfg.singlePackage) {
            trackMeta('track', 'ViewContent', {
                content_name: cfg.singlePackage.title,
                content_category: 'Kashmir Tour Packages',
                content_ids: [cfg.singlePackage.id],
                content_type: 'product',
                value: Number(cfg.singlePackage.price) || 12500,
                currency: cfg.currency || 'INR',
                destination: cfg.singlePackage.location || 'Kashmir'
            }, {
                eventID: cfg.singlePackage.eventId,
                onceKey: 'single_pkg_' + cfg.singlePackage.postId,
                capi: false // Already fired server-side on template load with matching eventId
            });
        }

        // Section visibility tracking on Landing Page (Packages, Destinations, Itinerary)
        if ('IntersectionObserver' in window) {
            var sectionObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    var id = entry.target.id;

                    if (id === 'packages') {
                        trackMeta('track', 'ViewContent', {
                            content_name: 'Janat e Kashmir Tour Packages',
                            content_category: 'Kashmir Tour Packages',
                            content_ids: Array.isArray(cfg.allPackageIds) ? cfg.allPackageIds : [],
                            content_type: 'product_group',
                            value: cfg.defaultValue || 12500,
                            currency: cfg.currency || 'INR'
                        }, { onceKey: 'view_packages_section', capi: true });
                    } else if (id === 'destinations') {
                        trackMeta('trackCustom', 'DestinationViewed', {
                            section: 'Iconic Kashmir Destinations',
                            content_category: 'Kashmir Travel'
                        }, { onceKey: 'view_destinations_section', capi: true });
                    } else if (id === 'itinerary') {
                        trackMeta('trackCustom', 'ItineraryViewed', {
                            section: 'Authentic 6-Day Kashmir Itinerary',
                            content_category: 'Kashmir Travel'
                        }, { onceKey: 'view_itinerary_section' });
                    }
                    sectionObserver.unobserve(entry.target);
                });
            }, { threshold: 0.25 });

            ['packages', 'destinations', 'itinerary'].forEach(function (secId) {
                var el = document.getElementById(secId);
                if (el) sectionObserver.observe(el);
            });
        }

        // Individual Package Card Click (opening full package itinerary)
        $(document).on('click', '.kht-master-card-media a, .kht-card-title a, .kht-card-btn-itinerary', function () {
            var $card = $(this).closest('.kht-master-card');
            var pkgTitle = $card.attr('data-package-title') || $card.find('.kht-card-title').text().trim();
            var pkgId = $card.attr('data-package-id') || findPackageId(pkgTitle);
            var pkgPrice = Number($card.attr('data-package-price')) || findPackagePrice(pkgTitle);

            trackMeta('track', 'ViewContent', {
                content_name: pkgTitle || 'Kashmir Tour Package',
                content_category: 'Kashmir Tour Packages',
                content_ids: pkgId ? [pkgId] : [],
                content_type: 'product',
                value: pkgPrice,
                currency: cfg.currency || 'INR'
            }, { capi: true });
        });

        // Persona & Gallery Filter Tab Clicks -> Meta Search signal
        $(document).on('click', '.kht-persona-tab, .kht-gallery-tab', function () {
            var label = $(this).text().trim();
            var filter = $(this).data('filter') || '';
            var isGallery = $(this).hasClass('kht-gallery-tab');
            trackMeta('track', 'Search', {
                search_string: label || filter,
                content_category: isGallery ? 'Kashmir Photo Gallery' : 'Kashmir Tour Package Filter'
            }, { capi: false });
        });

        /* -----------------------------------------------------------------
         * 2. ACTIVE DWELL TIME ("Who Stayed") & SCROLL DEPTH
         * ----------------------------------------------------------------- */
        var activeSeconds = 0;
        var dwellMilestones = [15, 30, 60];
        var dwellFired = {};

        var dwellInterval = window.setInterval(function () {
            if (document.visibilityState === 'hidden') return;
            activeSeconds += 1;

            dwellMilestones.forEach(function (sec) {
                if (activeSeconds >= sec && !dwellFired[sec]) {
                    dwellFired[sec] = true;
                    var eventName = (sec >= 60) ? 'HighIntentTraveler' : 'TravelerEngaged';
                    trackMeta('trackCustom', eventName, {
                        engaged_seconds: sec,
                        engaged_tier: sec + 's',
                        page_type: cfg.pageType || 'landing_page',
                        content_category: 'Kashmir Travel'
                    }, {
                        onceKey: 'dwell_' + sec,
                        capi: (sec >= 60)
                    });
                }
            });

            if (activeSeconds >= 60) {
                window.clearInterval(dwellInterval);
            }
        }, 1000);

        // Scroll Depth Milestones (50% & 75%)
        var scrollMilestones = [50, 75];
        var scrollFired = {};
        var scrollTicking = false;

        $(window).on('scroll.tarukMeta', function () {
            if (scrollTicking) return;
            scrollTicking = true;
            window.requestAnimationFrame(function () {
                var docHeight = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
                var pct = Math.round((window.scrollY / docHeight) * 100);

                scrollMilestones.forEach(function (milestone) {
                    if (pct >= milestone && !scrollFired[milestone]) {
                        scrollFired[milestone] = true;
                        trackMeta('trackCustom', 'ScrollDepth', {
                            percent_scrolled: milestone,
                            page_type: cfg.pageType || 'landing_page',
                            content_category: 'Kashmir Travel'
                        }, { onceKey: 'scroll_' + milestone });
                    }
                });
                scrollTicking = false;
            });
        });

        /* -----------------------------------------------------------------
         * 3. QUOTE MODAL & FORM START ("InitiateCheckout")
         * ----------------------------------------------------------------- */
        $(document).on('click', '[data-target="#popup"], [data-bs-target="#popup"], .kht-card-btn-quote', function () {
            var $btn = $(this);
            var ctx = detectCtaContext($btn);
            var pkgTitle = $btn.attr('data-package-title') || ctx.pkgTitle || 'Custom Kashmir Quote';
            var pkgPrice = Number($btn.attr('data-package-price')) || ctx.pkgPrice || findPackagePrice(pkgTitle);
            var pkgId = $btn.attr('data-package-id') || ctx.pkgId || findPackageId(pkgTitle);

            trackMeta('track', 'InitiateCheckout', {
                content_name: pkgTitle,
                content_category: 'Kashmir Tour Packages',
                content_ids: pkgId ? [pkgId] : [],
                content_type: 'product',
                value: pkgPrice,
                currency: cfg.currency || 'INR',
                num_items: 1,
                cta_location: ctx.location
            }, { capi: true });
        });

        // Track first interaction inside any enquiry form
        $(document).on('focus change', '.kht-enquiry-form input, .kht-enquiry-form select, .kht-enquiry-form textarea', function () {
            var $form = $(this).closest('.kht-enquiry-form');
            if ($form.data('taruk-ic-fired')) return;
            $form.data('taruk-ic-fired', true);

            var formSource = $form.find('input[name="form_source"]').val() || 'Website Form';
            var pkgField = $form.find('[name="selected_package"]').val() || (cfg.singlePackage ? cfg.singlePackage.title : 'Custom Kashmir Itinerary');
            var pkgPrice = findPackagePrice(pkgField);
            var pkgId = findPackageId(pkgField);

            trackMeta('track', 'InitiateCheckout', {
                content_name: pkgField,
                content_category: 'Kashmir Tour Packages',
                content_ids: pkgId ? [pkgId] : [],
                content_type: 'product',
                value: pkgPrice,
                currency: cfg.currency || 'INR',
                num_items: 1,
                form_source: formSource
            }, { onceKey: 'form_start_' + formSource, capi: true });
        });

        /* -----------------------------------------------------------------
         * 4. WHO CONTACTED — WHATSAPP & PHONE CALL CLICKS ("Contact")
         * ----------------------------------------------------------------- */
        $(document).on('click', 'a[href*="wa.me"], a[href*="api.whatsapp.com"]', function () {
            var $el = $(this);
            var ctx = detectCtaContext($el);
            var pkgTitle = ctx.pkgTitle || (cfg.singlePackage ? cfg.singlePackage.title : 'WhatsApp Inquiry');
            var pkgPrice = ctx.pkgPrice || (cfg.singlePackage ? Number(cfg.singlePackage.price) : findPackagePrice(pkgTitle));

            trackMeta('track', 'Contact', {
                content_name: pkgTitle,
                content_category: 'WhatsApp Enquiry',
                contact_channel: 'whatsapp',
                cta_location: ctx.location,
                value: pkgPrice,
                currency: cfg.currency || 'INR'
            }, { capi: true });
        });

        $(document).on('click', 'a[href^="tel:"]', function () {
            var $el = $(this);
            var ctx = detectCtaContext($el);
            var pkgTitle = ctx.pkgTitle || (cfg.singlePackage ? cfg.singlePackage.title : 'Phone Call Inquiry');
            var pkgPrice = ctx.pkgPrice || (cfg.singlePackage ? Number(cfg.singlePackage.price) : findPackagePrice(pkgTitle));

            trackMeta('track', 'Contact', {
                content_name: pkgTitle,
                content_category: 'Phone Call Enquiry',
                contact_channel: 'phone',
                cta_location: ctx.location,
                value: pkgPrice,
                currency: cfg.currency || 'INR'
            }, { capi: true });
        });

        /* -----------------------------------------------------------------
         * 5. THANK YOU PAGE SECONDARY CONFIRMATION ("CompleteRegistration")
         * ----------------------------------------------------------------- */
        if (cfg.pageType === 'thank_you') {
            var urlParams = new URLSearchParams(window.location.search);
            var leadEid = urlParams.get('taruk_eid');
            if (leadEid) {
                trackMeta('track', 'CompleteRegistration', {
                    content_name: 'Kashmir Tour Quote Confirmed',
                    content_category: 'Kashmir Tour Packages',
                    status: true,
                    currency: cfg.currency || 'INR'
                }, {
                    eventID: 'reg_' + leadEid,
                    onceKey: 'thankyou_reg_' + leadEid
                });
            }
        }
    });
})(jQuery);
