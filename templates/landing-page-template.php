<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
?>

<div class="dev-main-container">
    <section class="dev-hero">
        <div class="dev-hero-container">
            <div class="dev-hero-content">
                <h1><span class="dev-brochure-text">brochure</span><span class="dev-hub-text">hub</span></h1>
                <p>Producing tangible printed brochures to interactive digital ebrochures.</p>
                <div class="dev-main-link-section">
                    <a class="dev-main-link" href="">View full service</a>
                    <img src="<?php echo plugins_url('/assets/images/handselect.png', __DIR__); ?>" alt="Hand select">
                </div>

            </div>
        </div>
    </section>

    <section class="dev-tagline">
        <div class="dev-tagline-container">
            <p>Our brochure hub service offers a central hub for all your publications offering a complete service to help create and produce professional brochures that captivate your audience and drive sales and awareness.</p>
        </div>
    </section>

    <section class="dev-features">
        <div class="dev-feature-card">
            <div class="dev-feature-image">
                <img src="<?php echo plugins_url('/assets/images/service-1.png', __DIR__); ?>" alt="Modern showroom">
            </div>
            <div class="dev-feature-content">
                <div class="feature-flex">
                    <h3>brochure hub</h3>
                        <p>service</p>
                </div>
                <img src="<?php echo plugins_url('/assets/images/single_hand.png', __DIR__); ?>" alt="">
            </div>
        </div>
        <div class="dev-feature-card">
            <div class="dev-feature-image">
                <img src="<?php echo plugins_url('/assets/images/service-2.png', __DIR__); ?>">
            </div>
            <div class="dev-feature-content">
                <div class="feature-flex">
                    <h3>view example</h3>
                    <p>one</p>
                </div>
                <img src="<?php echo plugins_url('/assets/images/single_hand.png', __DIR__); ?>" alt="">
            </div>
        </div>
        <div class="dev-feature-card">
            <div class="dev-feature-image">
                <img src="<?php echo plugins_url('/assets/images/service-3.png', __DIR__); ?>" alt="Brochure guide">
            </div>
            <div class="dev-feature-content">
                <div class="feature-flex">
                    <h3>View example</h3>
                    <p>two</p>
                </div>
                <img src="<?php echo plugins_url('/assets/images/single_hand.png', __DIR__); ?>" alt="">
            </div>
        </div>
    </section>

    <section class="dev-get-demo">
        <img src="<?php echo plugins_url('/assets/images/get-demo.png', __DIR__); ?>" alt="">        
    </section>
  

    <section class="dev-main-form">
        <!-- SECTION: GO DESIGN -->
        <section class="dev-section">
            <h2 class="dev-section-title">go design</h2>
            <p class="dev-section-label">Professional design</p>
            <p class="dev-section-desc">
                Our team of experts produce high-level artwork design that captures your brand's essence. Whether it's for sales brochures, product catalogues, newsletters or menus, we craft visuals that make an impact.
            </p>

            <div class="dev-cta-banner">
                <img src="<?php echo plugins_url('/assets/images/single_hand.png', __DIR__); ?>" alt="">
                <span>get your free easy guide on how to write a brochure brief</span>
            </div><a href="#" class="dev-link-blue">Design Calculator</a>
            <div class="dev-design-grid">
                <!-- Standard -->
                <div class="dev-design-col">
                    <div class="dev-section-label" style="font-size: 16px;">Standard design service per page</div>
                    <div class="dev-card-actions" style="margin-top: 15px;">
                        <div class="dev-counter-control">
                            <button class="dev-qty-btn minus">-</button>
                            <input type="number" id="design-std-qty" class="dev-qty-input" value="4" step="4" min="4">
                            <button class="dev-qty-btn plus">+</button>
                        </div>
                        
                        <div id="design-std-price" class="dev-price-display">£220</div>
                        <button class="dev-btn-add" id="add-design-std" 
                                data-base-price="55" 
                                data-name="Standard Design Service" 
                                data-price="220">Add</button>
                    </div>
                    <p class="dev-tiny-note">Printed brochures must be multiples of 4</p>
                </div>

                <!-- Premium -->
                <div class="dev-design-col">
                    <div class="dev-section-label" style="font-size: 16px;">Premium design service per page</div>
                    <div class="dev-card-actions" style="margin-top: 15px;">
                        <div class="dev-counter-control">
                            <button class="dev-qty-btn minus">-</button>
                            <input type="number" id="design-prem-qty" class="dev-qty-input" value="4" step="4" min="4">
                            <button class="dev-qty-btn plus">+</button>
                        </div>

                        <div id="design-prem-price" class="dev-price-display">£360</div>

                        <button class="dev-btn-add" id="add-design-prem" 
                                data-base-price="90" 
                                data-name="Premium Design Service" 
                                data-price="360">Add
                        </button>
                    </div>
                    <p class="dev-tiny-note">Printed brochures must be multiples of 4</p>
                </div>
            </div>
        </section>

        <hr class="dev-divider">

        <!-- SECTION: GO PRINT -->
        <section class="dev-section">
            <h2 class="dev-section-title">go print</h2>
            <p class="dev-section-desc">
                We create high-quality, tangible brochures through professional print providing a physical brochure that serves as a useful and informative resource about your company.
            </p>

            <div class="dev-print-form">
                <div class="dev-form-group">
                    <label>Brochure Size</label><select class="dev-select"><option>Select</option><option>A4</option><option>A5</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Orientation</label><select class="dev-select"><option>Select</option><option>Portrait</option><option>Landscape</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Cover paper stock</label> <select class="dev-select"><option>Select</option><option>Silk</option><option>Gloss</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Cover laminate</label><select class="dev-select"><option>Select</option><option>None</option><option>Matt</option><option>Gloss</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Inner paper stock</label><select class="dev-select"><option>Select</option><option>Silk</option><option>Uncoated</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Number of pages in multiples of four</label> <select class="dev-select"><option>Select</option><option>4</option><option>8</option><option>12</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Quantity</label>
                    <select class="dev-select"><option>Select</option><option>100</option><option>250</option><option>500</option></select>
                </div>
                <div class="dev-form-group">
                    <label>Embellishment</label>
                    <select class="dev-select"><option>Select</option><option>None</option><option>Spot UV</option></select>
                </div>
            </div>

            <div class="dev-print-action">
                <div class="dev-price-display">£220</div>
                <button class="dev-btn-add" id="add-print" 
                        data-name="Printed Brochure" 
                        data-price="220">Add
                </button>
            </div>
        </section>

        <hr class="dev-divider">

        <!-- SECTION: GO DIGITAL -->
        <section class="dev-section">
            <h2 class="dev-section-title">go digital</h2>
            <p class="dev-section-desc">
                Ready to transform your static brochure into a dynamic interactive e-brochure? Let us handle the professional design and receive your e-brochure setup free or use your existing artwork and we'll create your e-brochure with interactive links for a small fee.<br>
                <strong>Unlock worldwide accessibility today!</strong>
            </p>

            <div class="dev-digital-layout">
                <!-- Col 1 -->
                <div class="dev-digital-col">
                    <div class="dev-card-header dark-blue">
                        Create your e-brochure & QR codefrom brochure hub artwork<strong>FREE</strong>
                    </div>
                    <div class="dev-card-actions">
                        <div class="dev-price-display">£0</div>
                        <button class="dev-btn-add" id="add-digital-free" 
                                data-name="Digital e-brochure (Hub Artwork)" 
                                data-price="0"> Add
                        </button>
                    </div>
                    <p class="dev-small-text">
                        Creating point of action links are inclusive when brochure hub have created your e-brochure artwork.
                    </p>
                </div>

                <div class="dev-vertical-divider"></div>

                <!-- Col 2 -->
                <div class="dev-digital-col">
                    <div class="dev-card-header lime-green">
                        Create your e-brochure & QR code<br>from your artwork @ £40
                    </div>
                    <div class="dev-card-actions">
                        <div class="dev-price-display">£40</div>
                        <button class="dev-btn-add" id="add-digital-paid" 
                                data-name="Digital e-brochure (Own Artwork)" 
                                data-price="40">Add
                        </button>
                    </div>

                    <div class="dev-links-calculator">
                        <p class="dev-section-label" style="font-size:14px; margin-bottom:10px;">Creating e-brochure interactive links @ £2 each</p>
                        <div class="dev-card-actions">
                            <div class="dev-counter-control" style="margin-right: 15px;">
                                <button class="dev-qty-btn minus">-</button>
                                <input type="number" id="link-qty" class="dev-qty-input" value="4" min="0">
                                <button class="dev-qty-btn plus">+</button>
                            </div>
                            <div id="link-price" class="dev-price-display sm">£8</div>
                            <button class="dev-btn-add" id="add-links" 
                                    data-base-price="2">Add
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <hr class="dev-divider">

        <!-- SECTION: GO LIVE -->
        <section class="dev-section">
            <h2 class="dev-section-title">go live</h2>
            <p class="dev-section-label">Worldwide visibility 24/7 - From the price of one coffee per week @ £3.80</p>
            <p class="dev-section-desc">Monthly roll over payment plans</p>

            <div class="dev-plans-grid">
                <!-- Plan 1 -->
                <div class="dev-plan-col">
                    <div class="dev-plan-label">Best value @ £3.80 per week</div>
                    <div class="dev-plan-header dark-blue">Minimum 12 month plan</div>
                    <div class="dev-plan-action">
                        <div class="dev-price-box">£16.46 per month</div>
                        <button class="dev-btn-add" id="add-plan-12"
                                data-name="Go Live Service" 
                                data-price="16.46" 
                                data-sub="true" 
                                data-term="12 month">Add
                        </button>
                    </div>
                </div>

                <!-- Plan 2 -->
                <div class="dev-plan-col">
                    <div class="dev-plan-label">Mid term @ £9 per week</div>
                    <div class="dev-plan-header lime-green">6 month plan</div>
                    <div class="dev-plan-action">
                        <div class="dev-price-box">£36.00 per month</div>
                        <button class="dev-btn-add" id="add-plan-6"
                                data-name="Go Live Service" 
                                data-price="36.00" 
                                data-sub="true" 
                                data-term="6 month"> Add
                        </button>
                    </div>
                </div>

                <!-- Plan 3 -->
                <div class="dev-plan-col">
                    <div class="dev-plan-label">Short term @ £18 per week</div>
                    <div class="dev-plan-header orange">2 month plan</div>
                    <div class="dev-plan-action">
                        <div class="dev-price-box">£72.00 per month</div>
                        <button class="dev-btn-add" id="add-plan-2"
                                data-name="Go Live Service" 
                                data-price="72.00" 
                                data-sub="true" 
                                data-term="2 month">Add
                        </button>
                    </div>
                </div>
            </div>

            <p class="dev-note">
                You will receive a quick and simple direct debit mandate from our secure credit partner go cardless. Simply fill in the details and leave the rest to us.
            </p>
        </section>

        <!-- SUMMARY SECTION -->
        <div class="dev-summary-panel">
            <h3 class="dev-summary-title">Purchase summary</h3>

            <div id="cart-items" class="dev-summary-list">
                <div class="dev-empty-cart">Select items above to add them here.</div>
            </div>

            <div class="dev-totals-area">
                <!-- Hidden by default, shown if subscription added -->
                <div id="sub-row-oneoff" class="dev-total-row" style="display:none;">
                    <span>Total (One-off)</span>
                    <span id="total-oneoff">£0.00</span>
                </div>
                
                <div class="dev-total-row main-total">
                    <span>Total (Not including payment plan)</span>
                    <span id="grand-total">£0</span>
                </div>

                <div id="sub-row-monthly" class="dev-total-row" style="display:none; color: #162c52; margin-top:5px;">
                    <span>Go live service (Payment plan pending)</span>
                    <span id="total-monthly">£0.00</span>
                </div>
            </div>
            
            <div class="dev-summary-footer">
                <p class="dev-vat-note">
                    NOTE: VAT is not chargeable with brochures provided the publication does not consist of vouchers or forms. Should this be the case one of our team will contact you for a VAT payment.
                </p>
                <button class="dev-finish-btn">Finish & Pay</button>
            </div>
        </div>

    </section>
</div>