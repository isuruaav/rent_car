<?php
$pageTitle     = 'Contact Us — Jaya Cab Lanka — Jaya Cab Lanka';
$cursorTargets = '.ci-card,.ql-item,.cta-wa';
include 'include/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="ph-bg"></div>
    <div class="ph-grid"></div>
    <div class="ph-orb"></div>
    <div class="ph-content">
        <div class="ph-bc">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Contact</span>
        </div>
        <div class="ph-tag"><span></span>Get In Touch<span></span></div>
        <h1 class="ph-title">We're Always <em>Here</em><br>for You</h1>
        <p class="ph-sub">Reach out to us anytime — whether you're planning a trip, need an instant booking, or simply have a question. We respond fast, 24/7.</p>
    </div>
</section>

<!-- CONTACT INFO CARDS -->
<section class="section" style="padding-bottom:2rem">
    <div class="si">
        <div class="contact-grid">
            <div class="ci-card r rd1">
                <div class="ci-icon"><i class="fas fa-phone"></i></div>
                <div class="ci-label">Call Us</div>
                <div class="ci-value"><a href="tel:0752819224">0752 819 224</a></div>
                <div class="ci-sub">Local calls — 24/7 available</div>
            </div>
            <div class="ci-card r rd2">
                <div class="ci-icon" style="background:rgba(34,197,94,.1);border-color:rgba(34,197,94,.2)">
                    <i class="fab fa-whatsapp" style="color:var(--green)"></i>
                </div>
                <div class="ci-label">WhatsApp</div>
                <div class="ci-value"><a href="https://wa.me/94741869224" target="_blank">0741 869 224</a></div>
                <div class="ci-sub">Instant reply on WhatsApp Business</div>
            </div>
            <div class="ci-card r rd3">
                <div class="ci-icon"><i class="fas fa-envelope"></i></div>
                <div class="ci-label">Email Us</div>
                <div class="ci-value"><a href="mailto:info@jayacablanka.com">info@jayacablanka.com</a></div>
                <div class="ci-sub">We reply within 2 hours</div>
            </div>
            <div class="ci-card r rd4">
                <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="ci-label">Coverage</div>
                <div class="ci-value">Island-wide</div>
                <div class="ci-sub">All provinces across Sri Lanka</div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT FORM + RIGHT PANEL -->
<section class="section" style="padding-top:2rem">
    <div class="si">
        <div class="contact-main">

            <!-- FORM -->
            <div class="form-wrap r">
                <div class="form-head">
                    <div class="form-tag"><span></span>Send a Message</div>
                    <h2 class="form-title">Make an <em>Enquiry</em></h2>
                    <p class="form-desc">Fill in the form below and our team will get back to you promptly with a personalised quote or booking confirmation.</p>
                </div>

                <form id="contactForm" onsubmit="handleSubmit(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fname">First Name</label>
                            <input type="text" id="fname" name="fname" placeholder="John" required>
                        </div>
                        <div class="form-group">
                            <label for="lname">Last Name</label>
                            <input type="text" id="lname" name="lname" placeholder="Smith" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="john@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone / WhatsApp</label>
                            <input type="tel" id="phone" name="phone" placeholder="+94 77 000 0000">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="service">Service Required</label>
                        <select id="service" name="service" required>
                            <option value="" disabled selected>Select a service...</option>
                            <option value="airport">Airport Transfer</option>
                            <option value="tour">Tourist Excursion</option>
                            <option value="wedding">Wedding Car Hire</option>
                            <option value="corporate">Corporate Travel</option>
                            <option value="longdistance">Long Distance Ride</option>
                            <option value="citytour">City Tour</option>
                            <option value="other">Other / General Enquiry</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="pickup">Pickup Location</label>
                            <input type="text" id="pickup" name="pickup" placeholder="e.g. Colombo Airport, BIA">
                        </div>
                        <div class="form-group">
                            <label for="date">Travel Date</label>
                            <input type="date" id="date" name="date">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" placeholder="Tell us more about your journey — destinations, passenger count, special requirements..."></textarea>
                    </div>
                    <button type="submit" class="btn-g form-btn"><i class="fas fa-paper-plane"></i>Send Enquiry</button>
                    <p class="form-note"><i class="fas fa-lock"></i>Your details are safe with us. No spam, ever.</p>
                </form>

                <div class="form-success" id="formSuccess">
                    <i class="fas fa-check-circle"></i>
                    <h3>Message Sent!</h3>
                    <p>Thank you for reaching out. Our team will contact you within 2 hours via email or WhatsApp.</p>
                    <a href="index.php" class="btn-g" style="margin-top:1.5rem;display:inline-flex"><i class="fas fa-home"></i>Back to Home</a>
                </div>
            </div>

            <!-- RIGHT PANEL -->
            <div class="contact-right">

                <!-- WHATSAPP CTA -->
                <div class="cta-wa r rd1">
                    <div class="cta-wa-icon"><i class="fab fa-whatsapp"></i></div>
                    <h3>Prefer WhatsApp?</h3>
                    <p>Chat with us directly on WhatsApp for the fastest response. Instant booking confirmations, real-time updates, and 24/7 support.</p>
                    <a href="https://wa.me/94741869224?text=Hello!%20I%20would%20like%20to%20book%20a%20cab%20with%20Jaya%20Cab%20Lanka." target="_blank" class="btn-wa"><i class="fab fa-whatsapp"></i>Chat on WhatsApp</a>
                </div>

                <!-- QUICK CONTACT -->
                <div class="quick-links r rd2">
                    <div class="ql-title">Quick Contact Options</div>
                    <a href="tel:0752819224" class="ql-item">
                        <div class="ql-icon gold"><i class="fas fa-phone"></i></div>
                        <div class="ql-text">
                            <strong>0752 819 224</strong>
                            <span>Tap to call — available 24/7</span>
                        </div>
                        <i class="fas fa-chevron-right ql-arrow"></i>
                    </a>
                    <a href="https://wa.me/94741869224" target="_blank" class="ql-item">
                        <div class="ql-icon green"><i class="fab fa-whatsapp"></i></div>
                        <div class="ql-text">
                            <strong>0741 869 224</strong>
                            <span>WhatsApp — fastest response</span>
                        </div>
                        <i class="fas fa-chevron-right ql-arrow"></i>
                    </a>
                    <a href="mailto:info@jayacablanka.com" class="ql-item">
                        <div class="ql-icon blue"><i class="fas fa-envelope"></i></div>
                        <div class="ql-text">
                            <strong>info@jayacablanka.com</strong>
                            <span>Email — reply within 2 hours</span>
                        </div>
                        <i class="fas fa-chevron-right ql-arrow"></i>
                    </a>
                    <a href="https://www.facebook.com/" target="_blank" class="ql-item">
                        <div class="ql-icon" style="background:rgba(59,130,246,.1);color:#60A5FA"><i class="fab fa-facebook-f"></i></div>
                        <div class="ql-text">
                            <strong>Jaya Cab Lanka</strong>
                            <span>Facebook — message us anytime</span>
                        </div>
                        <i class="fas fa-chevron-right ql-arrow"></i>
                    </a>
                </div>

                <!-- OPERATING HOURS -->
                <div class="hours-card r rd3">
                    <div class="hours-title">Operating Hours &nbsp;<span class="badge-open">Open Now</span></div>
                    <div class="hours-row">
                        <span class="day">Monday – Friday</span>
                        <span class="time">24 Hours</span>
                    </div>
                    <div class="hours-row">
                        <span class="day">Saturday</span>
                        <span class="time">24 Hours</span>
                    </div>
                    <div class="hours-row">
                        <span class="day">Sunday</span>
                        <span class="time">24 Hours</span>
                    </div>
                    <div class="hours-row">
                        <span class="day">Public Holidays</span>
                        <span class="time">24 Hours</span>
                    </div>
                    <div class="hours-row" style="border:none;padding-top:.8rem">
                        <span style="font-size:.78rem;color:var(--muted)"><i class="fas fa-info-circle" style="color:var(--gold);margin-right:6px"></i>We are always available — day or night.</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- MAP SECTION -->
<div class="map-section">
    <div class="map-inner">
        <div class="sh r" style="margin-bottom:2rem">
            <div class="stag"><span></span>Our Location<span></span></div>
            <h2 class="stitle">Find <em>Us</em> in Sri Lanka</h2>
            <p class="ssub">Based in Sri Lanka with island-wide coverage — we pick you up anywhere on the island.</p>
        </div>
        <div class="map-wrap r">
            <iframe
                class="map-iframe"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2025265.7824959443!2d79.8612!3d7.8731!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2593cf65a1e9d%3A0xe13da4b400e2d38c!2sSri%20Lanka!5e0!3m2!1sen!2slk!4v1710000000000"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>