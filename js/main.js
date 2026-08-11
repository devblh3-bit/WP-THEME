/**
 * MotorDZ theme — all interactive behavior.
 *
 * Handles scroll-reveal animations, smooth anchor scrolling, the mobile menu,
 * the search overlay, toast notifications, AJAX add-to-cart for engines, the
 * engine inquiry form, keyboard shortcuts, navbar scroll state and the single
 * engine product spec tabs / gallery keyboard navigation.
 *
 * Vanilla JS — no jQuery dependency.
 */
( function () {
        'use strict';

        var ajax = window.motordz_ajax || {};

        function $( sel, ctx ) {
                return ( ctx || document ).querySelector( sel );
        }
        function $all( sel, ctx ) {
                return Array.prototype.slice.call( ( ctx || document ).querySelectorAll( sel ) );
        }

        /* ----------------------------------------------------------
         * 1. Scroll-reveal animations (IntersectionObserver + stagger)
         * -------------------------------------------------------- */
        function initScrollAnimations() {
                var els = $all( '.scroll-animate' );
                if ( ! els.length ) {
                        return;
                }

                if ( ! ( 'IntersectionObserver' in window ) ) {
                        els.forEach( function ( el ) {
                                el.classList.add( 'visible' );
                        } );
                        return;
                }

                var observer = new IntersectionObserver(
                        function ( entries, obs ) {
                                entries.forEach( function ( entry ) {
                                        if ( entry.isIntersecting ) {
                                                var el = entry.target;
                                                var delay = parseInt( el.getAttribute( 'data-delay' ), 10 ) || 0;
                                                setTimeout( function () {
                                                        el.classList.add( 'visible' );
                                                }, delay );
                                                obs.unobserve( el );
                                        }
                                } );
                        },
                        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
                );

                els.forEach( function ( el ) {
                        observer.observe( el );
                } );
        }

        /* ----------------------------------------------------------
         * 2. Smooth scroll for anchor links (80px navbar offset)
         * -------------------------------------------------------- */
        function initSmoothScroll() {
                document.addEventListener( 'click', function ( e ) {
                        var link = e.target.closest( 'a[href*="#"]' );
                        if ( ! link ) {
                                return;
                        }

                        var href = link.getAttribute( 'href' );
                        // Only handle same-page anchors.
                        var hashIndex = href.indexOf( '#' );
                        if ( hashIndex === -1 ) {
                                return;
                        }
                        var hash = href.substring( hashIndex );
                        if ( hash === '#' || hash.length < 2 ) {
                                return;
                        }

                        // Ensure the link targets the current page.
                        if ( link.hostname !== window.location.hostname || link.pathname !== window.location.pathname ) {
                                return;
                        }

                        var target;
                        try {
                                target = document.querySelector( hash );
                        } catch ( err ) {
                                return;
                        }
                        if ( ! target ) {
                                return;
                        }

                        e.preventDefault();
                        closeMobileMenu();
                        closeSearch();

                        var offset = 80;
                        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
                        window.scrollTo( { top: top, behavior: 'smooth' } );

                        if ( history.pushState ) {
                                history.pushState( null, '', hash );
                        }
                } );
        }

        /* ----------------------------------------------------------
         * 2b. ScrollSpy for navbar hash links
         * -------------------------------------------------------- */
        function initScrollSpy() {
                var navLinks = $all( '.primary-nav .nav-link, .mobile-menu .nav-link' );
                var hashLinks = [];
                var sections = [];
                var homeLinks = [];

                // 1. Strip default active classes applied by WP and collect sections
                navLinks.forEach( function( link ) {
                        var href = link.getAttribute( 'href' );
                        if ( href && href.indexOf( '#' ) !== -1 ) {
                                var hash = href.substring( href.indexOf( '#' ) );
                                if ( hash.length > 1 && hash !== '#' ) {
                                        var target = null;
                                        try { target = document.querySelector( hash ); } catch ( e ) {}
                                        
                                        if ( target ) {
                                                hashLinks.push( link );
                                                sections.push( target );
                                                // Remove the server-side WP active class from hash links
                                                link.classList.remove( 'current-menu-item', 'current_page_item' );
                                        }
                                }
                        } else if ( link.classList.contains( 'current-menu-item' ) || link.classList.contains( 'current_page_item' ) ) {
                                // This is likely the Home link (or current page link) - could be multiple (desktop + mobile)
                                homeLinks.push( link );
                        }
                } );

                if ( ! hashLinks.length ) return;

                // 2. Update active state on scroll
                var offset = 120;
                var ticking = false;

                function updateActiveLink() {
                        var scrollPos = window.pageYOffset + offset;
                        var currentSection = null;

                        // Find the last section that we scrolled past
                        sections.forEach( function( sec ) {
                                if ( sec.offsetTop <= scrollPos ) {
                                        currentSection = sec;
                                }
                        } );

                        // Update links
                        hashLinks.forEach( function( link ) {
                                var href = link.getAttribute( 'href' );
                                var hash = href.substring( href.indexOf( '#' ) );
                                if ( currentSection && '#' + currentSection.id === hash ) {
                                        link.classList.add( 'current-menu-item' );
                                } else {
                                        link.classList.remove( 'current-menu-item' );
                                }
                        } );
                        
                        // Toggle home links
                        if ( homeLinks.length ) {
                                homeLinks.forEach( function( hl ) {
                                        if ( currentSection ) {
                                                hl.classList.remove( 'current-menu-item', 'current_page_item' );
                                        } else {
                                                hl.classList.add( 'current-menu-item' );
                                        }
                                } );
                        }

                        ticking = false;
                }

                window.addEventListener( 'scroll', function() {
                        if ( ! ticking ) {
                                window.requestAnimationFrame( updateActiveLink );
                                ticking = true;
                        }
                }, { passive: true } );

                // Run once on load
                updateActiveLink();
        }

        /* ----------------------------------------------------------
         * 3. Mobile menu
         * -------------------------------------------------------- */
        var mobileMenu, menuOverlay, menuToggle;

        function openMobileMenu() {
                if ( ! mobileMenu ) {
                        return;
                }
                mobileMenu.classList.add( 'open' );
                menuOverlay.classList.add( 'open' );
                mobileMenu.setAttribute( 'aria-hidden', 'false' );
                if ( menuToggle ) {
                        menuToggle.setAttribute( 'aria-expanded', 'true' );
                }
                document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
                if ( ! mobileMenu ) {
                        return;
                }
                mobileMenu.classList.remove( 'open' );
                menuOverlay.classList.remove( 'open' );
                mobileMenu.setAttribute( 'aria-hidden', 'true' );
                if ( menuToggle ) {
                        menuToggle.setAttribute( 'aria-expanded', 'false' );
                }
                if ( ! isSearchOpen() ) {
                        document.body.style.overflow = '';
                }
        }

        function toggleMobileMenu() {
                if ( mobileMenu && mobileMenu.classList.contains( 'open' ) ) {
                        closeMobileMenu();
                } else {
                        openMobileMenu();
                }
        }

        function initMobileMenu() {
                mobileMenu = $( '#mobile-menu' );
                menuOverlay = $( '#menu-overlay' );
                menuToggle = $( '#mobile-menu-toggle' );

                if ( menuToggle ) {
                        menuToggle.addEventListener( 'click', toggleMobileMenu );
                }
                var closeBtn = $( '#mobile-menu-close' );
                if ( closeBtn ) {
                        closeBtn.addEventListener( 'click', closeMobileMenu );
                }
                if ( menuOverlay ) {
                        menuOverlay.addEventListener( 'click', closeMobileMenu );
                }
        }

        /* ----------------------------------------------------------
         * 4. Search overlay
         * -------------------------------------------------------- */
        var searchOverlay;

        function isSearchOpen() {
                return searchOverlay && searchOverlay.classList.contains( 'open' );
        }

        function openSearch() {
                if ( ! searchOverlay ) {
                        return;
                }
                searchOverlay.classList.add( 'open' );
                searchOverlay.setAttribute( 'aria-hidden', 'false' );
                document.body.style.overflow = 'hidden';
                var input = searchOverlay.querySelector( 'input[type="search"]' );
                if ( input ) {
                        setTimeout( function () {
                                input.focus();
                        }, 120 );
                }
        }

        function closeSearch() {
                if ( ! searchOverlay ) {
                        return;
                }
                searchOverlay.classList.remove( 'open' );
                searchOverlay.setAttribute( 'aria-hidden', 'true' );
                if ( ! mobileMenu || ! mobileMenu.classList.contains( 'open' ) ) {
                        document.body.style.overflow = '';
                }
        }

        function toggleSearch() {
                if ( isSearchOpen() ) {
                        closeSearch();
                } else {
                        openSearch();
                }
        }

        function initSearch() {
                searchOverlay = $( '#search-overlay' );
                var trigger = $( '#search-toggle' );
                var closeBtn = $( '#search-close' );

                if ( trigger ) {
                        trigger.addEventListener( 'click', toggleSearch );
                }
                if ( closeBtn ) {
                        closeBtn.addEventListener( 'click', closeSearch );
                }
                if ( searchOverlay ) {
                        searchOverlay.addEventListener( 'click', function ( e ) {
                                if ( e.target === searchOverlay ) {
                                        closeSearch();
                                }
                        } );
                }
        }

        /* ----------------------------------------------------------
         * 5. Toast notifications
         * -------------------------------------------------------- */
        var toastTimer = null;

        function showToast( message, type, showAction ) {
                var toast = $( '#md-toast' );
                if ( ! toast ) {
                        return;
                }
                var msgEl    = toast.querySelector( '.md-toast-message' );
                var closeBtn = $( '#md-toast-close' );
                var progress = $( '#md-toast-progress' );
                var actionEl = $( '#md-toast-action' );
                var iconSuccess = toast.querySelector( '.md-toast-icon-success' );
                var iconError   = toast.querySelector( '.md-toast-icon-error' );
                var iconInfo    = toast.querySelector( '.md-toast-icon-info' );

                if ( msgEl ) {
                        msgEl.textContent = message;
                }

                // Reset classes
                toast.classList.remove( 'error', 'info', 'show' );

                // Set type
                if ( type === 'error' ) {
                        toast.classList.add( 'error' );
                } else if ( type === 'info' ) {
                        toast.classList.add( 'info' );
                }

                // Toggle icons
                if ( iconSuccess ) { iconSuccess.style.display = ( type === 'error' || type === 'info' ) ? 'none' : ''; }
                if ( iconError )   { iconError.style.display   = ( type === 'error' ) ? '' : 'none'; }
                if ( iconInfo )    { iconInfo.style.display     = ( type === 'info' ) ? '' : 'none'; }

                // Show/hide action link
                if ( actionEl ) {
                        actionEl.style.display = showAction ? '' : 'none';
                }

                // Reset progress animation
                if ( progress ) {
                        progress.style.animation = 'none';
                        // Force reflow
                        void progress.offsetHeight;
                        progress.style.animation = '';
                }

                // Show toast
                void toast.offsetHeight;
                toast.classList.add( 'show' );

                // Auto-dismiss after 4s
                if ( toastTimer ) {
                        clearTimeout( toastTimer );
                }
                toastTimer = setTimeout( function () {
                        toast.classList.remove( 'show' );
                }, 4000 );

                // Close button
                if ( closeBtn ) {
                        closeBtn.onclick = function () {
                                if ( toastTimer ) {
                                        clearTimeout( toastTimer );
                                }
                                toast.classList.remove( 'show' );
                        };
                }
        }
        window.motordzShowToast = showToast;

        /**
         * Intercept default WooCommerce inline notices on page load
         * and convert them to toast notifications.
         */
        function initWcNoticeInterceptor() {
                var selectors = [
                        '.woocommerce-message',
                        '.woocommerce-error',
                        '.woocommerce-info'
                ];

                selectors.forEach( function ( sel ) {
                        var notices = document.querySelectorAll( sel );
                        notices.forEach( function ( notice ) {
                                // Extract text — strip "View cart" button text
                                var clone = notice.cloneNode( true );
                                var btns = clone.querySelectorAll( 'a.button, a.wc-forward' );
                                btns.forEach( function ( b ) { b.remove(); } );
                                var text = ( clone.textContent || '' ).trim();

                                if ( ! text ) {
                                        return;
                                }

                                var type = 'success';
                                var showAction = false;

                                if ( sel === '.woocommerce-error' ) {
                                        type = 'error';
                                } else if ( sel === '.woocommerce-info' ) {
                                        type = 'info';
                                }

                                // If it's an "added to cart" message, show the cart action link
                                if ( sel === '.woocommerce-message' && notice.querySelector( 'a.wc-forward' ) ) {
                                        showAction = true;
                                }

                                // Small delay so toast animation is visible after page paint
                                setTimeout( function () {
                                        showToast( text, type, showAction );
                                }, 300 );

                                // Hide the inline notice
                                notice.style.display = 'none';
                        } );
                } );
        }

        /* ----------------------------------------------------------
         * 6. AJAX add-to-cart for engines
         * -------------------------------------------------------- */
        function updateCartCounts( count ) {
                $all( '.motordz-cart-count' ).forEach( function ( el ) {
                        el.textContent = count;
                        el.setAttribute( 'data-count', count );
                } );
        }

        function initAjaxCart() {
                // Handle button click for product cards (.motordz-add-to-cart)
                document.addEventListener( 'click', function ( e ) {
                        var btn = e.target.closest( '.motordz-add-to-cart' );
                        if ( ! btn ) {
                                return;
                        }

                        var productId = btn.getAttribute( 'data-product-id' );
                        if ( ! productId || ! ajax.ajax_url ) {
                                return;
                        }

                        e.preventDefault();

                        if ( btn.classList.contains( 'loading' ) ) {
                                return;
                        }
                        btn.classList.add( 'loading' );
                        var label = btn.querySelector( 'span' );
                        var originalLabel = label ? label.textContent : '';
                        if ( label ) {
                                label.textContent = ( ajax.i18n && ajax.i18n.sending ) || '...';
                        }

                        var quantity = btn.getAttribute( 'data-quantity' ) || 1;

                        var body = new URLSearchParams();
                        body.append( 'action', 'motordz_add_to_cart' );
                        body.append( 'nonce', ajax.nonce || '' );
                        body.append( 'product_id', productId );
                        body.append( 'quantity', quantity );

                        fetch( ajax.ajax_url, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: body.toString(),
                        } )
                                .then( function ( res ) {
                                        return res.json();
                                } )
                                .then( function ( json ) {
                                        if ( json && json.success ) {
                                                updateCartCounts( json.data.cart_count );
                                                showToast( json.data.message || ( ajax.i18n && ajax.i18n.added ), 'success', true );

                                                if ( window.jQuery && window.jQuery.fn ) {
                                                        window.jQuery( document.body ).trigger( 'wc_fragment_refresh' );
                                                        window.jQuery( document.body ).trigger( 'added_to_cart', [ {}, {}, window.jQuery( btn ) ] );
                                                }
                                        } else {
                                                showToast( ( json && json.data && json.data.message ) || ( ajax.i18n && ajax.i18n.error ), 'error' );
                                        }
                                } )
                                .catch( function () {
                                        showToast( ( ajax.i18n && ajax.i18n.error ) || 'Error', 'error' );
                                } )
                                .finally( function () {
                                        btn.classList.remove( 'loading' );
                                        if ( label ) {
                                                label.textContent = originalLabel;
                                        }
                                } );
                } );

                // Handle form submission for single product page forms (form.cart)
                document.addEventListener( 'submit', function ( e ) {
                        var form = e.target.closest( 'form.cart' );
                        if ( ! form ) {
                                return;
                        }

                        var submitBtn = form.querySelector( 'button[type="submit"], input[type="submit"], .single_add_to_cart_button' );
                        var productIdInput = form.querySelector( '[name="add-to-cart"]' ) || form.querySelector( '[name="product_id"]' );
                        var quantityInput = form.querySelector( 'input[name="quantity"]' );

                        var productId = productIdInput ? ( productIdInput.value || productIdInput.getAttribute( 'value' ) ) : null;
                        if ( ! productId && submitBtn && submitBtn.name === 'add-to-cart' ) {
                                productId = submitBtn.value;
                        }

                        if ( ! productId || ! ajax.ajax_url ) {
                                return; // Fallback to native form submission
                        }

                        e.preventDefault();

                        if ( submitBtn && submitBtn.classList.contains( 'loading' ) ) {
                                return;
                        }

                        var originalText = '';
                        if ( submitBtn ) {
                                submitBtn.classList.add( 'loading' );
                                originalText = submitBtn.innerHTML;
                                submitBtn.innerHTML = '<span>' + ( ( ajax.i18n && ajax.i18n.sending ) || '...' ) + '</span>';
                        }

                        var quantity = quantityInput ? ( quantityInput.value || 1 ) : 1;

                        var body = new URLSearchParams();
                        body.append( 'action', 'motordz_add_to_cart' );
                        body.append( 'nonce', ajax.nonce || '' );
                        body.append( 'product_id', productId );
                        body.append( 'quantity', quantity );

                        // Pass along variation or custom attributes if any
                        var formData = new FormData( form );
                        formData.forEach( function ( val, key ) {
                                if ( key.indexOf( 'attribute_' ) === 0 || key === 'variation_id' ) {
                                        body.append( key, val );
                                }
                        } );

                        fetch( ajax.ajax_url, {
                                method: 'POST',
                                credentials: 'same-origin',
                                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                                body: body.toString(),
                        } )
                                .then( function ( res ) {
                                        return res.json();
                                } )
                                .then( function ( json ) {
                                        if ( json && json.success ) {
                                                updateCartCounts( json.data.cart_count );
                                                showToast( json.data.message || ( ajax.i18n && ajax.i18n.added ), 'success', true );

                                                if ( window.jQuery && window.jQuery.fn ) {
                                                        window.jQuery( document.body ).trigger( 'wc_fragment_refresh' );
                                                        window.jQuery( document.body ).trigger( 'added_to_cart', [ {}, {}, window.jQuery( submitBtn || form ) ] );
                                                }
                                        } else {
                                                showToast( ( json && json.data && json.data.message ) || ( ajax.i18n && ajax.i18n.error ), 'error' );
                                        }
                                } )
                                .catch( function () {
                                        showToast( ( ajax.i18n && ajax.i18n.error ) || 'Error', 'error' );
                                } )
                                .finally( function () {
                                        if ( submitBtn ) {
                                                submitBtn.classList.remove( 'loading' );
                                                submitBtn.innerHTML = originalText;
                                        }
                                } );
                } );
        }

        /* ----------------------------------------------------------
         * 7. Engine inquiry form (AJAX-less progressive enhancement)
         * -------------------------------------------------------- */
        function initInquiryForms() {
                $all( '.motordz-inquiry-form' ).forEach( function ( form ) {
                        form.addEventListener( 'submit', function () {
                                var submitBtn = form.querySelector( 'button[type="submit"]' );
                                if ( submitBtn ) {
                                        submitBtn.classList.add( 'loading' );
                                        submitBtn.disabled = true;
                                        var lbl = submitBtn.querySelector( '.btn-label' ) || submitBtn.querySelector( 'span' );
                                        if ( lbl ) {
                                                lbl.textContent = ( ajax.i18n && ajax.i18n.sending ) || '...';
                                        }
                                        var icon = submitBtn.querySelector( '.iconify' );
                                        if ( icon ) {
                                                icon.classList.add( 'spin' );
                                        }
                                }
                                // Let the native POST proceed to admin-post.php.
                        } );
                } );
        }

        /* ----------------------------------------------------------
         * 8. Keyboard shortcuts (ESC closes overlays)
         * -------------------------------------------------------- */
        function initKeyboard() {
                document.addEventListener( 'keydown', function ( e ) {
                        if ( e.key === 'Escape' || e.keyCode === 27 ) {
                                closeSearch();
                                closeMobileMenu();
                        }
                } );
        }

        /* ----------------------------------------------------------
         * 9. Navbar scroll state
         * -------------------------------------------------------- */
        function initNavScroll() {
                var header = $( '#site-header' );
                if ( ! header ) {
                        return;
                }
                var ticking = false;
                function update() {
                        if ( window.pageYOffset > 100 ) {
                                header.classList.add( 'scrolled' );
                        } else {
                                header.classList.remove( 'scrolled' );
                        }
                        ticking = false;
                }
                window.addEventListener(
                        'scroll',
                        function () {
                                if ( ! ticking ) {
                                        window.requestAnimationFrame( update );
                                        ticking = true;
                                }
                        },
                        { passive: true }
                );
                update();
        }

        /* ----------------------------------------------------------
         * 9b. Light / Dark theme toggle
         * -------------------------------------------------------- */
        function initThemeToggle() {
                var btns = $all( '.theme-toggle' );
                if ( ! btns.length ) {
                        return;
                }

                function syncIcons() {
                        var current = document.documentElement.getAttribute( 'data-theme' ) || 'dark';
                        var labelLight = ( ajax.i18n && ajax.i18n.toggle_light ) || 'Switch to light mode';
                        var labelDark  = ( ajax.i18n && ajax.i18n.toggle_dark ) || 'Switch to dark mode';
                        
                        btns.forEach( function( btn ) {
                                var darkIcon = btn.querySelector( '.theme-toggle-dark' );
                                var lightIcon = btn.querySelector( '.theme-toggle-light' );
                                if ( darkIcon && lightIcon ) {
                                        darkIcon.style.display = current === 'dark' ? '' : 'none';
                                        lightIcon.style.display = current === 'light' ? '' : 'none';
                                }
                                btn.setAttribute( 'aria-label', current === 'dark' ? labelLight : labelDark );
                        } );
                }

                syncIcons();

                btns.forEach( function( btn ) {
                        btn.addEventListener( 'click', function () {
                                var current = document.documentElement.getAttribute( 'data-theme' ) || 'dark';
                                var next = current === 'dark' ? 'light' : 'dark';
                                document.documentElement.setAttribute( 'data-theme', next );
                                try {
                                        localStorage.setItem( 'motordz-theme', next );
                                } catch ( e ) {}
                                syncIcons();
                        } );
                } );
        }
        /* ----------------------------------------------------------
         * 10. Hero engine video — ensure autoplay across browsers
         * -------------------------------------------------------- */
        function initHeroVideo() {
                var v = $( '#hero-engine-video' );
                if ( ! v ) {
                        return;
                }
                v.muted = true;
                var playPromise = v.play();
                if ( playPromise !== undefined ) {
                        playPromise.catch( function () {
                                // Autoplay blocked — retry on first user interaction.
                                function retry() {
                                        v.muted = true;
                                        v.play().catch( function () {} );
                                        document.removeEventListener( 'click', retry );
                                        document.removeEventListener( 'touchstart', retry );
                                }
                                document.addEventListener( 'click', retry, { once: true } );
                                document.addEventListener( 'touchstart', retry, { once: true } );
                        } );
                }
        }

        /* ----------------------------------------------------------
         * 10. Single product: spec tabs + gallery keyboard nav
         * -------------------------------------------------------- */
        function initSpecTabs() {
                var tabsWrap = $( '.engine-tabs' );
                if ( ! tabsWrap ) {
                        return;
                }
                var tabs = $all( '.engine-tab', tabsWrap );
                var panels = $all( '.engine-tab-panel' );

                tabs.forEach( function ( tab ) {
                        tab.addEventListener( 'click', function () {
                                var target = tab.getAttribute( 'data-tab' );
                                tabs.forEach( function ( t ) {
                                        t.classList.toggle( 'active', t === tab );
                                        t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' );
                                } );
                                panels.forEach( function ( p ) {
                                        p.classList.toggle( 'active', p.getAttribute( 'data-panel' ) === target );
                                } );
                        } );
                } );
        }

        /* ----------------------------------------------------------
         * 11. Custom Vanilla Engine Product Gallery Component
         * -------------------------------------------------------- */
        function initCustomEngineGallery() {
                var gallery = $( '#motordz-custom-gallery' );
                if ( ! gallery ) {
                        return;
                }

                var dataAttr = gallery.getAttribute( 'data-images' );
                if ( ! dataAttr ) {
                        return;
                }

                var images;
                try {
                        images = JSON.parse( dataAttr );
                } catch ( err ) {
                        return;
                }

                if ( ! Array.isArray( images ) || ! images.length ) {
                        return;
                }

                var mainImg = $( '#motordz-main-gallery-img' );
                var prevBtn = $( '#motordz-gallery-prev' );
                var nextBtn = $( '#motordz-gallery-next' );
                var zoomBtn = $( '#motordz-gallery-zoom' );
                var thumbs  = gallery.querySelectorAll( '.gallery-thumb-item' );
                var currentIndex = 0;
                var isRtl = document.documentElement.getAttribute( 'dir' ) === 'rtl';

                function showSlide( index ) {
                        if ( index < 0 ) {
                                index = images.length - 1;
                        }
                        if ( index >= images.length ) {
                                index = 0;
                        }
                        currentIndex = index;

                        if ( mainImg ) {
                                mainImg.style.opacity = '0.3';
                                setTimeout( function () {
                                        mainImg.src = images[currentIndex].card;
                                        mainImg.alt = images[currentIndex].alt;
                                        mainImg.setAttribute( 'data-full', images[currentIndex].full );
                                        mainImg.style.opacity = '1';
                                }, 80 );
                        }

                        thumbs.forEach( function ( thumb, i ) {
                                thumb.classList.toggle( 'active', i === currentIndex );
                        } );
                }

                thumbs.forEach( function ( thumb ) {
                        thumb.addEventListener( 'click', function () {
                                var idx = parseInt( this.getAttribute( 'data-index' ), 10 );
                                if ( ! isNaN( idx ) ) {
                                        showSlide( idx );
                                }
                        } );
                } );

                if ( prevBtn ) {
                        prevBtn.addEventListener( 'click', function ( e ) {
                                e.preventDefault();
                                e.stopPropagation();
                                showSlide( isRtl ? currentIndex + 1 : currentIndex - 1 );
                        } );
                }

                if ( nextBtn ) {
                        nextBtn.addEventListener( 'click', function ( e ) {
                                e.preventDefault();
                                e.stopPropagation();
                                showSlide( isRtl ? currentIndex - 1 : currentIndex + 1 );
                        } );
                }

                document.addEventListener( 'keydown', function ( e ) {
                        var singleWrap = $( '.engine-single' );
                        if ( ! singleWrap ) {
                                return;
                        }
                        if ( e.key === 'ArrowLeft' ) {
                                showSlide( isRtl ? currentIndex + 1 : currentIndex - 1 );
                        } else if ( e.key === 'ArrowRight' ) {
                                showSlide( isRtl ? currentIndex - 1 : currentIndex + 1 );
                        }
                } );

                if ( zoomBtn ) {
                        zoomBtn.addEventListener( 'click', function ( e ) {
                                e.preventDefault();
                                openLightbox( images[currentIndex].full );
                        } );
                }
        }

        function openLightbox( src ) {
                if ( ! src ) {
                        return;
                }
                var modal = document.createElement( 'div' );
                modal.className = 'motordz-lightbox-modal';
                modal.innerHTML = '<div class="lightbox-content"><img src="' + src + '" alt="Full view" /><button type="button" class="lightbox-close">✕</button></div>';
                document.body.appendChild( modal );
                document.body.style.overflow = 'hidden';

                setTimeout( function () {
                        modal.classList.add( 'active' );
                }, 10 );

                function closeModal() {
                        modal.classList.remove( 'active' );
                        setTimeout( function () {
                                modal.remove();
                                document.body.style.overflow = '';
                        }, 250 );
                }

                modal.addEventListener( 'click', closeModal );
        }

        /* ----------------------------------------------------------
         * 12. Mobile Filter Sidebar Drawer
         * -------------------------------------------------------- */
        function initShopFiltersDrawer() {
                var toggleBtn = $( '#motordz-toggle-filters' );
                var sidebar = $( '.md-sidebar' );
                var overlay = $( '#md-filter-overlay' );
                var closeBtn = $( '#motordz-close-filters' );
                // Second opener, rendered inside the "no results" state.
                var emptyBtn = $( '#motordz-toggle-filters-empty' );

                if ( ! sidebar || ( ! toggleBtn && ! emptyBtn ) ) {
                        return;
                }

                function openFilters() {
                        sidebar.classList.add( 'active' );
                        if ( overlay ) {
                                overlay.classList.add( 'active' );
                        }
                        document.body.style.overflow = 'hidden';
                }

                function closeFilters() {
                        sidebar.classList.remove( 'active' );
                        if ( overlay ) {
                                overlay.classList.remove( 'active' );
                        }
                        document.body.style.overflow = '';
                }

                if ( toggleBtn ) {
                        toggleBtn.addEventListener( 'click', openFilters );
                }

                if ( emptyBtn ) {
                        emptyBtn.addEventListener( 'click', openFilters );
                }

                if ( closeBtn ) {
                        closeBtn.addEventListener( 'click', closeFilters );
                }

                if ( overlay ) {
                        overlay.addEventListener( 'click', closeFilters );
                }

                // Escape closes the drawer, matching the other overlays in this theme.
                document.addEventListener( 'keydown', function ( e ) {
                        if ( 'Escape' === e.key && sidebar.classList.contains( 'active' ) ) {
                                closeFilters();
                        }
                } );
        }

        /* ----------------------------------------------------------
         * 12. Checkout Order Note Checkbox Toggle
         * -------------------------------------------------------- */
        function initCheckoutNoteToggle() {
                var field = document.getElementById( 'order_comments_field' );
                if ( ! field ) {
                        return;
                }

                if ( document.getElementById( 'motordz-note-toggle' ) ) {
                        return;
                }

                var label = field.querySelector( 'label' );
                var textarea = field.querySelector( 'textarea' );
                if ( ! label || ! textarea ) {
                        return;
                }

                textarea.style.display = 'none';

                var toggleWrap = document.createElement( 'label' );
                toggleWrap.className = 'motordz-note-toggle-label';
                toggleWrap.innerHTML = '<input type="checkbox" id="motordz-note-toggle"> <span>' + ( label.textContent.replace('(Optional)', '').trim() || 'Add a note to your order (Optional)' ) + '</span>';

                label.parentNode.replaceChild( toggleWrap, label );

                var checkbox = document.getElementById( 'motordz-note-toggle' );
                checkbox.addEventListener( 'change', function () {
                        textarea.style.display = this.checked ? 'block' : 'none';
                        if ( this.checked ) {
                                textarea.focus();
                        }
                } );
        }

        /* ----------------------------------------------------------
         * 13. Classic Checkout 2-Column Sidebar Layout Helper
         * -------------------------------------------------------- */
        function initCheckoutClassicLayout() {
                var form = document.querySelector( 'form.checkout.woocommerce-checkout' );
                if ( ! form ) {
                        return;
                }

                var heading = document.getElementById( 'order_review_heading' );
                var review = document.getElementById( 'order_review' );
                if ( heading && review && ! review.contains( heading ) ) {
                        review.insertBefore( heading, review.firstChild );
                }
        }

        /* ----------------------------------------------------------
         * Init on DOM ready
         * -------------------------------------------------------- */
        function init() {
                initScrollAnimations();
                initSmoothScroll();
                initScrollSpy();
                initMobileMenu();
                initSearch();
                initAjaxCart();
                initInquiryForms();
                initKeyboard();
                initNavScroll();
                initThemeToggle();
                initHeroVideo();
                initSpecTabs();
                initCustomEngineGallery();
                initShopFiltersDrawer();
                initWcNoticeInterceptor();
                initCheckoutNoteToggle();
                initCheckoutClassicLayout();
                initLanguageDropdown();
        }

        /* ----------------------------------------------------------
         * 15. Language Dropdown Toggle
         * -------------------------------------------------------- */
        function initLanguageDropdown() {
                var switcher = $( '.lang-switcher' );
                var toggle   = $( '.lang-toggle' );
                if ( ! switcher || ! toggle ) {
                        return;
                }
                toggle.addEventListener( 'click', function( e ) {
                        e.stopPropagation();
                        switcher.classList.toggle( 'open' );
                } );
                document.addEventListener( 'click', function( e ) {
                        if ( ! switcher.contains( e.target ) ) {
                                switcher.classList.remove( 'open' );
                        }
                } );
        }

        if ( document.readyState === 'loading' ) {
                document.addEventListener( 'DOMContentLoaded', init );
        } else {
                init();
        }
} )();
