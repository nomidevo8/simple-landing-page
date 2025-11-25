jQuery(document).ready(function($) {

    // --- State ---
    var cart = []; // Array of objects: { id, name, price, isSub, term }

    // --- Format Currency ---
    function formatMoney(amount) {
        // Returns string like "£220" or "£16.46"
        var val = parseFloat(amount).toFixed(2);
        if (val.endsWith('.00')) {
            val = val.substring(0, val.length - 3);
        }
        return '£' + val;
    }

    // --- Calculation Functions ---
    
    // Links Calculator
    function updateLinkPrice() {
        var qty = parseInt($('#link-qty').val()) || 0;
        var base = parseFloat($('#add-links').data('base-price')) || 2;
        var price = qty * base;
        $('#link-price').text(formatMoney(price));
    }

    // Design Calculator
    function updateDesignPrice(type) {
        var qty = parseInt($('#design-' + type + '-qty').val()) || 0;
        var base = parseFloat($('#add-design-' + type).data('base-price')) || 0;
        var total = qty * base;
        $('#design-' + type + '-price').text(formatMoney(total));
    }

    // --- Event Listeners: Quantity Controls ---
    $('.dev-qty-btn.plus').on('click', function() {
        var input = $(this).siblings('input');
        var step = parseInt(input.attr('step')) || 1;
        var val = parseInt(input.val()) || 0;
        input.val(val + step).trigger('change');
    });

    $('.dev-qty-btn.minus').on('click', function() {
        var input = $(this).siblings('input');
        var step = parseInt(input.attr('step')) || 1;
        var min = parseInt(input.attr('min')) || 0;
        var val = parseInt(input.val()) || 0;
        if (val - step >= min) {
            input.val(val - step).trigger('change');
        }
    });

    // Inputs Change
    $('#link-qty').on('change keyup', updateLinkPrice);
    
    $('#design-std-qty').on('change keyup', function() {
        updateDesignPrice('std');
    });
    
    $('#design-prem-qty').on('change keyup', function() {
        updateDesignPrice('prem');
    });


    // --- Add to Cart Logic ---

    // Generic Add Handler
    $('.dev-btn-add').on('click', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.attr('id') || 'item-' + Date.now();
        var name = btn.data('name');
        var price = parseFloat(btn.data('price')) || 0;
        var isSub = btn.data('sub') === true; // Monthly subscription
        var term = btn.data('term') || '';

        // Logic for Dynamic Items (where price depends on input)
        if (btn.attr('id') === 'add-links') {
            var qty = parseInt($('#link-qty').val()) || 0;
            if (qty === 0) return;
            price = qty * parseFloat(btn.data('base-price'));
            name = 'Interactive Links (' + qty + ')';
            id = 'links-' + Date.now(); 
        }
        else if (btn.attr('id') === 'add-design-std') {
            var qty = parseInt($('#design-std-qty').val()) || 0;
            var base = parseFloat(btn.data('base-price'));
            price = qty * base;
            name = 'Artwork graphic design (Std - ' + qty + 'pg)';
            id = 'design-std-' + Date.now();
        }
        else if (btn.attr('id') === 'add-design-prem') {
            var qty = parseInt($('#design-prem-qty').val()) || 0;
            var base = parseFloat(btn.data('base-price'));
            price = qty * base;
            name = 'Artwork graphic design (Prem - ' + qty + 'pg)';
            id = 'design-prem-' + Date.now();
        }
        // Logic for Print (Optional: read selects)
        else if (btn.attr('id') === 'add-print') {
            id = 'print-' + Date.now();
            // Just basic add for now as per instructions "I can change formulas"
        }

        // Special logic for Subscription: Only allow one "Go Live" plan at a time
        if (isSub) {
            // Remove existing plan if exists
            cart = cart.filter(function(item) { return !item.isSub; });
        }

        // Add to state
        cart.push({
            id: id,
            name: name,
            price: price,
            isSub: isSub,
            term: term
        });

        renderCart();
        
        // Visual feedback
        var originalText = btn.text();
        btn.text('Added!');
        setTimeout(function() { btn.text(originalText); }, 1000);
    });


    // --- Render Cart ---
    function renderCart() {
        var container = $('#cart-items');
        container.empty();

        var totalOneOff = 0;
        var totalMonthly = 0;
        var monthlyTerm = '';

        if (cart.length === 0) {
            container.html('<div class="dev-empty-cart">Select items above to add them here.</div>');
            $('#sub-row-oneoff').hide();
            $('#sub-row-monthly').hide();
            $('#grand-total').text('£0');
            return;
        }

        cart.forEach(function(item, index) {
            if (item.isSub) {
                totalMonthly += item.price;
                monthlyTerm = item.term;
            } else {
                totalOneOff += item.price;
            }

            var displayPrice = formatMoney(item.price);
            if (item.isSub) displayPrice += ' /mo';

            var html = '<div class="dev-cart-item">';
            html += '<span class="dev-cart-item-name">' + item.name + '</span>';
            html += '<span>' + displayPrice + 
                    ' <span class="dev-cart-item-remove" data-index="' + index + '">×</span></span>';
            html += '</div>';
            container.append(html);
        });

        // Totals
        $('#total-oneoff').text(formatMoney(totalOneOff));
        // The Grand Total usually shows the one-off payment due now.
        $('#grand-total').text(formatMoney(totalOneOff));

        if (totalMonthly > 0) {
            $('#sub-row-oneoff').show(); 
            $('#sub-row-monthly').show();
            // In the summary screenshot, the monthly price is shown but the term is "12 month"
            // We'll show Price/mo for clarity, or just the term if mimicking screenshot exactly.
            // Screenshot says: "Go live service (Payment plan pending) ... 12 month"
            // But we need to show the price somewhere? The screenshot puts price in a separate column or assumes user knows.
            // I'll format as: "£16.46/mo (12 month)"
            $('#total-monthly').text(formatMoney(totalMonthly) + '/mo (' + monthlyTerm + ')');
        } else {
            $('#sub-row-oneoff').hide(); 
            $('#sub-row-monthly').hide();
        }
    }

    // --- Remove Item ---
    $(document).on('click', '.dev-cart-item-remove', function() {
        var index = $(this).data('index');
        cart.splice(index, 1);
        renderCart();
    });

    // --- Initial Calculations ---
    if ($('#link-qty').length) updateLinkPrice();
    if ($('#design-std-qty').length) updateDesignPrice('std');
    if ($('#design-prem-qty').length) updateDesignPrice('prem');

});