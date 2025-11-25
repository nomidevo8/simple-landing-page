jQuery(document).ready(function($) {
    'use strict';

    // ============================================
    // GO DIGITAL - E-brochure & QR Code Calculator
    // ============================================
    function initDigitalCalculator() {
        const $digitalSection = $('.go-digital-calculator');
        if ($digitalSection.length === 0) return;

        const $qtyInput = $digitalSection.find('.digital-qty-input');
        const $qtyMinus = $digitalSection.find('.digital-qty-minus');
        const $qtyPlus = $digitalSection.find('.digital-qty-plus');
        const $addBtn = $digitalSection.find('.digital-add-btn');
        const $totalCost = $digitalSection.find('.digital-total-cost');
        const $setupFee = $digitalSection.find('.digital-setup-fee');

        const PRICE_PER_LINK = 2; // £2 per link
        const SETUP_FEE = 40; // £40 setup fee

        function updateDigitalTotal() {
            const qty = parseInt($qtyInput.val()) || 0;
            const linksCost = qty * PRICE_PER_LINK;
            const total = linksCost + SETUP_FEE;
            
            $totalCost.text('£' + total.toFixed(2));
            $setupFee.text('£' + SETUP_FEE);
        }

        $qtyMinus.on('click', function(e) {
            e.preventDefault();
            let val = parseInt($qtyInput.val()) || 0;
            if (val > 1) {
                $qtyInput.val(val - 1);
                updateDigitalTotal();
            }
        });

        $qtyPlus.on('click', function(e) {
            e.preventDefault();
            let val = parseInt($qtyInput.val()) || 0;
            $qtyInput.val(val + 1);
            updateDigitalTotal();
        });

        $qtyInput.on('change input', function() {
            let val = parseInt($(this).val()) || 1;
            if (val < 1) val = 1;
            $(this).val(val);
            updateDigitalTotal();
        });

        $addBtn.on('click', function(e) {
            e.preventDefault();
            const qty = parseInt($qtyInput.val()) || 0;
            alert('Added ' + qty + ' e-brochure links to cart!');
        });

        updateDigitalTotal();
    }

    // ============================================
    // GO LIVE - Subscription Plans Calculator
    // ============================================
    function initLiveCalculator() {
        const $liveSection = $('.go-live-calculator');
        if ($liveSection.length === 0) return;

        const $planCards = $liveSection.find('.live-plan-card');
        const $addBtns = $liveSection.find('.live-plan-add-btn');
        const $summaryTotal = $liveSection.find('.live-summary-total');
        const $summaryDetails = $liveSection.find('.live-summary-details');

        let selectedPlan = null;

        $planCards.on('click', function() {
            $planCards.removeClass('selected');
            $(this).addClass('selected');
            
            selectedPlan = {
                name: $(this).find('.live-plan-name').text(),
                price: $(this).find('.live-plan-price').text(),
                duration: $(this).data('duration')
            };

            updateLiveSummary();
        });

        $addBtns.on('click', function(e) {
            e.preventDefault();
            const $card = $(this).closest('.live-plan-card');
            $card.click();
            
            if (selectedPlan) {
                alert('Selected plan: ' + selectedPlan.name + ' at ' + selectedPlan.price);
            }
        });

        function updateLiveSummary() {
            if (selectedPlan) {
                $summaryTotal.text(selectedPlan.price);
                $summaryDetails.html(
                    '<div class="summary-row">' +
                    '<span>' + selectedPlan.name + '</span>' +
                    '<span>' + selectedPlan.price + '</span>' +
                    '</div>'
                );
            }
        }
    }

    // ============================================
    // GO DESIGN - Design Service Calculator
    // ============================================
    function initDesignCalculator() {
        const $designSection = $('.go-design-calculator');
        if ($designSection.length === 0) return;

        const $standardQty = $designSection.find('.design-standard-qty');
        const $standardMinus = $designSection.find('.design-standard-minus');
        const $standardPlus = $designSection.find('.design-standard-plus');
        const $standardPrice = $designSection.find('.design-standard-price');
        const $standardAdd = $designSection.find('.design-standard-add');

        const $premiumQty = $designSection.find('.design-premium-qty');
        const $premiumMinus = $designSection.find('.design-premium-minus');
        const $premiumPlus = $designSection.find('.design-premium-plus');
        const $premiumPrice = $designSection.find('.design-premium-price');
        const $premiumAdd = $designSection.find('.design-premium-add');

        const STANDARD_PRICE = 220;
        const PREMIUM_PRICE = 360;

        function updateDesignPrice($qty, $price, unitPrice) {
            const qty = parseInt($qty.val()) || 4;
            const total = qty * unitPrice;
            $price.text('£' + total);
        }

        // Standard design controls
        $standardMinus.on('click', function(e) {
            e.preventDefault();
            let val = parseInt($standardQty.val()) || 4;
            if (val > 4) {
                $standardQty.val(val - 4);
                updateDesignPrice($standardQty, $standardPrice, STANDARD_PRICE);
            }
        });

        $standardPlus.on('click', function(e) {
            e.preventDefault();
            let val = parseInt($standardQty.val()) || 4;
            $standardQty.val(val + 4);
            updateDesignPrice($standardQty, $standardPrice, STANDARD_PRICE);
        });

        $standardQty.on('change input', function() {
            let val = parseInt($(this).val()) || 4;
            if (val < 4) val = 4;
            // Round to nearest multiple of 4
            val = Math.round(val / 4) * 4;
            $(this).val(val);
            updateDesignPrice($standardQty, $standardPrice, STANDARD_PRICE);
        });

        $standardAdd.on('click', function(e) {
            e.preventDefault();
            const qty = parseInt($standardQty.val()) || 4;
            alert('Added Standard Design (' + qty + ' pages) to cart!');
        });

        // Premium design controls
        $premiumMinus.on('click', function(e) {
            e.preventDefault();
            let val = parseInt($premiumQty.val()) || 4;
            if (val > 4) {
                $premiumQty.val(val - 4);
                updateDesignPrice($premiumQty, $premiumPrice, PREMIUM_PRICE);
            }
        });

        $premiumPlus.on('click', function(e) {
            e.preventDefault();
            let val = parseInt($premiumQty.val()) || 4;
            $premiumQty.val(val + 4);
            updateDesignPrice($premiumQty, $premiumPrice, PREMIUM_PRICE);
        });

        $premiumQty.on('change input', function() {
            let val = parseInt($(this).val()) || 4;
            if (val < 4) val = 4;
            // Round to nearest multiple of 4
            val = Math.round(val / 4) * 4;
            $(this).val(val);
            updateDesignPrice($premiumQty, $premiumPrice, PREMIUM_PRICE);
        });

        $premiumAdd.on('click', function(e) {
            e.preventDefault();
            const qty = parseInt($premiumQty.val()) || 4;
            alert('Added Premium Design (' + qty + ' pages) to cart!');
        });

        // Initialize prices
        updateDesignPrice($standardQty, $standardPrice, STANDARD_PRICE);
        updateDesignPrice($premiumQty, $premiumPrice, PREMIUM_PRICE);
    }

    // ============================================
    // GO PRINT - Print Brochure Calculator
    // ============================================
    function initPrintCalculator() {
        const $printSection = $('.go-print-calculator');
        if ($printSection.length === 0) return;

        const $sizeSelect = $printSection.find('.print-size-select');
        const $orientationSelect = $printSection.find('.print-orientation-select');
        const $coverStock = $printSection.find('.print-cover-stock');
        const $coverLaminate = $printSection.find('.print-cover-laminate');
        const $innerStock = $printSection.find('.print-inner-stock');
        const $pagesSelect = $printSection.find('.print-pages-select');
        const $qtySelect = $printSection.find('.print-qty-select');
        const $embellishment = $printSection.find('.print-embellishment');
        const $totalPrice = $printSection.find('.print-total-price');
        const $addBtn = $printSection.find('.print-add-btn');

        function calculatePrintTotal() {
            // Base price calculation (simplified)
            let basePrice = 220;
            const pages = parseInt($pagesSelect.val()) || 4;
            const qty = parseInt($qtySelect.val()) || 100;
            
            // Price increases with pages and quantity
            basePrice += (pages / 4) * 20;
            basePrice += (qty / 100) * 10;

            // Add embellishment cost if selected
            if ($embellishment.val() !== 'none') {
                basePrice += 50;
            }

            $totalPrice.text('£' + basePrice.toFixed(0));
        }

        // Bind change events
        $sizeSelect.on('change', calculatePrintTotal);
        $orientationSelect.on('change', calculatePrintTotal);
        $coverStock.on('change', calculatePrintTotal);
        $coverLaminate.on('change', calculatePrintTotal);
        $innerStock.on('change', calculatePrintTotal);
        $pagesSelect.on('change', calculatePrintTotal);
        $qtySelect.on('change', calculatePrintTotal);
        $embellishment.on('change', calculatePrintTotal);

        $addBtn.on('click', function(e) {
            e.preventDefault();
            const config = {
                size: $sizeSelect.val(),
                orientation: $orientationSelect.val(),
                pages: $pagesSelect.val(),
                quantity: $qtySelect.val()
            };
            alert('Added print brochure to cart!\nPages: ' + config.pages + '\nQuantity: ' + config.quantity);
        });

        calculatePrintTotal();
    }

    // ============================================
    // Initialize All Calculators
    // ============================================
    initDigitalCalculator();
    initLiveCalculator();
    initDesignCalculator();
    initPrintCalculator();

    // ============================================
    // Smooth Scroll for Navigation Links
    // ============================================
    $('a[href^="#"]').on('click', function(e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 600);
        }
    });

    // ============================================
    // Form Validation (if you have contact forms)
    // ============================================
    $('.brochure-contact-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const formData = new FormData(this);
        
        // Basic validation
        let isValid = true;
        $form.find('[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        });

        if (!isValid) {
            alert('Please fill in all required fields.');
            return false;
        }

        // You can add AJAX submission here
        alert('Form submitted successfully!');
        $form[0].reset();
    });
});