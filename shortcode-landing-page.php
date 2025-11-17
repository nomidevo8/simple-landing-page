<?php
/**
 * Plugin Name:       Simple Landing Page Shortcode
 * Description:       Adds [landing_page] shortcode with custom CSS & JS. Compatible with WordPress 4+
 * Version:           1.0.0
 * Author:            Servtech Global
 * Text Domain:       simple-landing-page
 * License:           GPL v2 or later
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin directory constant
define('SLP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SLP_PLUGIN_DIR', plugin_dir_path(__FILE__));

// 1. Register and enqueue CSS + JS (only when shortcode is used)
function slp_enqueue_assets() {
    global $post;
    if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'landing_page')) {

        // CSS
        if (!wp_style_is('slp-landing-style', 'enqueued')) {
            wp_enqueue_style(
                'slp-landing-style',
                SLP_PLUGIN_URL . 'assets/css/landing-style.css',
                array(),
                '1.0.1'
            );
        }

        // JS - legacy jQuery safe
        if (!wp_script_is('slp-landing-script', 'enqueued')) {
            wp_enqueue_script(
                'slp-landing-script',
                SLP_PLUGIN_URL . 'assets/js/landing-script.js',
                array('jquery'), // works with jQuery 1.12.x
                '1.0.1',
                true
            );
        }
    }
}
add_action('wp_enqueue_scripts', 'slp_enqueue_assets');

// 2. Register the shortcode
function slp_landing_page_shortcode($atts = array(), $content = null)
{

    // Allow attributes (optional)
    $atts = shortcode_atts(array(
        'class' => 'custom-landing-page'
    ), $atts, 'landing_page');

    // Start output buffering so we return the HTML
    ob_start();
    ?>

    <div class="dev-main-container">
        <section class="dev-hero">
            <div class="dev-hero-container">
                <div class="dev-hero-content">
                    <h2>Introducing</h2>
                    <h1><span class="dev-brochure-text">brochure</span><span class="dev-hub-text">hub</span></h1>
                    <p>Producing tangible printed brochures to interactive digital ebrochures.</p>
                </div>
                <div class="dev-hero-image">
                    <div class="dev-device dev-device-1">
                        <img src="https://www.graphic-realm.com/wp-content/uploads/2025/06/Thumbnail-4.jpg"
                            alt="Brochure 1">
                    </div>
                    <div class="dev-device dev-device-2">
                        <img src="https://www.graphic-realm.com/wp-content/uploads/2018/10/Canvas.jpg" alt="Brochure 2">
                    </div>
                    <div class="dev-device dev-device-3">
                        <img src="https://www.graphic-realm.com/wp-content/uploads/2025/06/Thumbnail-1.jpg"
                            alt="Brochure 3">
                    </div>
                </div>
            </div>
        </section>

        <section class="dev-tagline">
            <div class="dev-tagline-container">
                <p>Our brochure hub service offers a central hub for all your publications offering a complete service to
                    help create and produce professional brochures that captivate your audience and drive sales and
                    awareness.</p>
            </div>
        </section>

        <section class="dev-features">
            <div class="dev-feature-card">
                <div class="dev-feature-image">
                    <img src="https://www.graphic-realm.com/wp-content/uploads/2025/06/Thumbnail-4.jpg"
                        alt="Modern showroom">
                </div>
                <div class="dev-feature-content">
                    <h3>About the service</h3>
                    <p>Your modern showroom veranda</p>
                </div>
            </div>
            <div class="dev-feature-card">
                <div class="dev-feature-image">
                    <img src="https://www.graphic-realm.com/wp-content/uploads/2025/06/giftvoucher2.jpg"
                        alt="Example brochure">
                </div>
                <div class="dev-feature-content">
                    <h3>View example ebrochure</h3>
                    <p>WE MAKE IT BETTER</p>
                </div>
            </div>
            <div class="dev-feature-card">
                <div class="dev-feature-image">
                    <img src="https://www.graphic-realm.com/wp-content/uploads/2015/04/Banner-Image-website-1-2.png"
                        alt="Brochure guide">
                </div>
                <div class="dev-feature-content">
                    <h3>Easy brochure brief guide</h3>
                    <p>Create designs and deploy guides to print and digital brochure brief</p>
                </div>
            </div>
        </section>

        <section class="dev-cta-section">
            <div class="dev-cta-card">
                <div class="dev-cta-pattern"></div>
                <div class="dev-cta-content">
                    <h3>go print</h3>
                    <p>View prices</p>
                </div>
            </div>
            <div class="dev-cta-card">
                <div class="dev-cta-pattern"></div>
                <div class="dev-cta-content">
                    <h3>go digital</h3>
                    <p>View prices</p>
                </div>
            </div>
            <div class="dev-cta-card">
                <div class="dev-cta-pattern"></div>
                <div class="dev-cta-content">
                    <h3>go design</h3>
                    <p>View prices</p>
                </div>
            </div>
        </section>


        <!-- form -->
        <main class="dev-main-content">
            <div class="dev-project-builder">
                <h2 class="dev-section-title">Project Builder</h2>
                <p class="dev-section-subtitle">Configure your brochure project by selecting the options below. Our team
                    will
                    review your requirements and provide you with a detailed quote and timeline.</p>

                <form id="dev-project-form">
                    <!-- Project Details Section -->
                    <div class="dev-form-section">
                        <h3>Project Details</h3>

                        <div class="dev-form-group">
                            <label>
                                Project Name
                                <span class="dev-label-description">Give your project a memorable name</span>
                            </label>
                            <input type="text" name="project_name" placeholder="e.g., Summer Product Catalog 2025" required>
                        </div>

                        <div class="dev-form-group">
                            <label>
                                Project Description
                                <span class="dev-label-description">Describe your brochure goals and target audience</span>
                            </label>
                            <textarea name="project_description"
                                placeholder="Tell us about your project requirements, target audience, and any specific design preferences..."
                                required></textarea>
                        </div>
                    </div>

                    <!-- Brochure Specifications -->
                    <div class="dev-form-section">
                        <h3>Brochure Specifications</h3>

                        <div class="dev-form-group">
                            <label>Number of Pages</label>
                            <div class="dev-quantity-selector">
                                <button type="button" class="dev-quantity-btn" onclick="decreaseValue()">−</button>
                                <input type="number" class="dev-quantity-input" name="num_pages" value="4" min="4" max="100"
                                    step="4" id="page-count">
                                <button type="button" class="dev-quantity-btn" onclick="increaseValue()">+</button>
                            </div>
                            <span class="dev-label-description">Pages must be in multiples of 4</span>
                        </div>

                        <div class="dev-options-grid">
                            <div class="dev-option-card">
                                <input type="radio" name="brochure_size" value="a4" id="size-a4" checked>
                                <div class="dev-option-content">
                                    <h4>A4 Size</h4>
                                    <p>210mm × 297mm - Standard professional size</p>
                                    <div class="dev-option-price">Standard</div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>

                            <div class="dev-option-card">
                                <input type="radio" name="brochure_size" value="a5" id="size-a5">
                                <div class="dev-option-content">
                                    <h4>A5 Size</h4>
                                    <p>148mm × 210mm - Compact and portable</p>
                                    <div class="dev-option-price">Standard</div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>

                            <div class="dev-option-card">
                                <input type="radio" name="brochure_size" value="dl" id="size-dl">
                                <div class="dev-option-content">
                                    <h4>DL Size</h4>
                                    <p>99mm × 210mm - Perfect for rack cards</p>
                                    <div class="dev-option-price">Standard</div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>

                            <div class="dev-option-card">
                                <input type="radio" name="brochure_size" value="custom" id="size-custom">
                                <div class="dev-option-content">
                                    <h4>Custom Size</h4>
                                    <p>Your specified dimensions</p>
                                    <div class="dev-option-price">+£50 <span>setup fee</span></div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>
                        </div>

                        <div class="dev-form-group" style="margin-top: 30px;">
                            <label>Paper Type</label>
                            <select name="paper_type" required>
                                <option value="">Select paper type</option>
                                <option value="130gsm-gloss">130gsm Gloss</option>
                                <option value="170gsm-gloss">170gsm Gloss</option>
                                <option value="250gsm-gloss">250gsm Gloss</option>
                                <option value="130gsm-silk">130gsm Silk</option>
                                <option value="170gsm-silk">170gsm Silk</option>
                                <option value="250gsm-silk">250gsm Silk</option>
                                <option value="recycled">Recycled Paper</option>
                            </select>
                        </div>

                        <div class="dev-form-group">
                            <label>Quantity</label>
                            <select name="quantity" required>
                                <option value="">Select quantity</option>
                                <option value="100">100 copies</option>
                                <option value="250">250 copies</option>
                                <option value="500">500 copies</option>
                                <option value="1000">1000 copies</option>
                                <option value="2500">2500 copies</option>
                                <option value="5000">5000 copies</option>
                                <option value="custom">Custom quantity</option>
                            </select>
                        </div>
                    </div>

                    <!-- Artwork & Design Services -->
                    <div class="dev-form-section">
                        <h3>Artwork & Design Services</h3>

                        <div class="dev-options-grid">
                            <div class="dev-option-card">
                                <input type="radio" name="artwork_option" value="supply-own" id="artwork-own" checked>
                                <div class="dev-option-content">
                                    <h4>Supply Own Artwork</h4>
                                    <p>You'll provide print-ready files</p>
                                    <div class="dev-option-price">£0</div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>

                            <div class="dev-option-card">
                                <input type="radio" name="artwork_option" value="basic-design" id="artwork-basic">
                                <div class="dev-option-content">
                                    <h4>Basic Design Service</h4>
                                    <p>Simple layout with your content</p>
                                    <div class="dev-option-price">£150 <span>per page</span></div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>

                            <div class="dev-option-card">
                                <input type="radio" name="artwork_option" value="professional-design" id="artwork-pro">
                                <div class="dev-option-content">
                                    <h4>Professional Design</h4>
                                    <p>Custom design with revisions</p>
                                    <div class="dev-option-price">£300 <span>per page</span></div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>

                            <div class="dev-option-card">
                                <input type="radio" name="artwork_option" value="premium-design" id="artwork-premium">
                                <div class="dev-option-content">
                                    <h4>Premium Package</h4>
                                    <p>Full creative service & photography</p>
                                    <div class="dev-option-price">£500 <span>per page</span></div>
                                </div>
                                <div class="dev-checkmark"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Options -->
                    <div class="dev-form-section">
                        <h3>Additional Options</h3>

                        <div class="dev-checkbox-group">
                            <div class="dev-checkbox-item">
                                <input type="checkbox" name="lamination" id="opt-lamination" value="yes">
                                <label for="opt-lamination">Lamination (+£75)</label>
                            </div>

                            <div class="dev-checkbox-item">
                                <input type="checkbox" name="spot_uv" id="opt-spotuv" value="yes">
                                <label for="opt-spotuv">Spot UV Coating (+£120)</label>
                            </div>

                            <div class="dev-checkbox-item">
                                <input type="checkbox" name="foiling" id="opt-foiling" value="yes">
                                <label for="opt-foiling">Foil Printing (+£200)</label>
                            </div>

                            <div class="dev-checkbox-item">
                                <input type="checkbox" name="die_cutting" id="opt-diecut" value="yes">
                                <label for="opt-diecut">Custom Die Cutting (+£150)</label>
                            </div>

                            <div class="dev-checkbox-item">
                                <input type="checkbox" name="digital_version" id="opt-digital" value="yes">
                                <label for="opt-digital">Interactive Digital eBrochure (+£250)</label>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="dev-form-section">
                        <h3>Contact Information</h3>

                        <div class="dev-form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" placeholder="John Smith" required>
                        </div>

                        <div class="dev-form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="john@example.com" required>
                        </div>

                        <div class="dev-form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="+44 7700 900000" required>
                        </div>

                        <div class="dev-form-group">
                            <label>Company Name</label>
                            <input type="text" name="company" placeholder="Your Company Ltd">
                        </div>
                    </div>

                    <!-- Price Summary -->
                    <div class="dev-price-summary">
                        <div class="dev-price-summary-content">
                            <h3>Project Summary</h3>
                            <div class="dev-price-row">
                                <span>Base Printing Cost:</span>
                                <span>£POA</span>
                            </div>
                            <div class="dev-price-row">
                                <span>Artwork & Design:</span>
                                <span>£POA</span>
                            </div>
                            <div class="dev-price-row">
                                <span>Additional Options:</span>
                                <span>£POA</span>
                            </div>
                            <div class="dev-price-row dev-total">
                                <span>Estimated Total:</span>
                                <span>Request Quote</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="dev-submit-btn">Request Detailed Quote</button>
                </form>
            </div>
        </main>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('landing_page', 'slp_landing_page_shortcode');