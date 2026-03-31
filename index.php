<!-- home.php -->
<?php
$cursorTargets = '.vc,.feat-card,.rt-card,.svc-card,.tc';
include 'include/header.php';
?>
  <!-- HERO -->
  <section id="hero">
    <div class="hero-canvas"></div>
    <div class="hero-grid-lines"></div>
    <div class="hero-orb o1"></div>
    <div class="hero-orb o2"></div>
    <div class="hero-orb o3"></div>
    <div class="hero-inner">
      <!-- Left -->
      <div>
        <div class="hero-badge"><span class="badge-pulse"></span>Sri Lanka's Premier Cab Service — 24/7</div>
        <h1 class="hero-title">Your Journey,<br>Crafted in<br><em>Luxury.</em></h1>
        <p class="hero-sub">Premium cab & vehicle rental across the Pearl of the Indian Ocean. Airport transfers, cultural tours, beach escapes — curated for the discerning traveller.</p>
        <div class="hero-actions">
          <a href="https://wa.me/94741869224" target="_blank" class="btn-g"><i class="fab fa-whatsapp"></i>WhatsApp Us</a>
          <a href="contact.php" class="btn-o"><i class="fas fa-calendar-check"></i>Book a Ride</a>
        </div>
        <div class="hero-stats">
          <div class="stat">
            <div class="stat-n" data-count="500">0</div>
            <div class="stat-l">Happy Clients</div>
          </div>
          <div class="stat">
            <div class="stat-n">24/7</div>
            <div class="stat-l">Available</div>
          </div>
          <div class="stat">
            <div class="stat-n" data-count="10">0</div>
            <div class="stat-l">Vehicles</div>
          </div>
          <div class="stat">
            <div class="stat-n">5★</div>
            <div class="stat-l">Rated</div>
          </div>
        </div>
      </div>
      <!-- Form -->
      <div class="form-card r">
        <div class="fh">
          <div class="fh-icon"><i class="fas fa-route"></i></div>
          <div>
            <div class="ft">Book Your Ride</div>
            <div class="fs"><i class="fab fa-whatsapp" style="color:var(--green)"></i> Instant confirmation via WhatsApp</div>
          </div>
        </div>
        <div class="fg">
          <div class="fg2">
            <div>
              <label class="fl">Pick-Up</label>
              <input type="text" id="pickup" class="fi" placeholder="From...">
            </div>
            <div>
              <label class="fl">Drop-Off</label>
              <input type="text" id="dropoff" class="fi" placeholder="To...">
            </div>
          </div>
          <div>
            <label class="fl">Date</label>
            <input type="date" id="bDate" class="fi">
          </div>
          <div>
            <label class="fl">Time</label>
            <input type="time" id="bTime" class="fi">
          </div>
          <div class="fc">
            <label class="fl">Vehicle Type</label>
            <select id="vType" class="fi">
              <option value="">Select Vehicle...</option>
              <option>Sedan (1–4 Passengers)</option>
              <option>SUV / Jeep (1–6 Passengers)</option>
              <option>Van (1–10 Passengers)</option>
              <option>Luxury Car</option>
              <option>KDH / Hiace</option>
            </select>
          </div>
          <div>
            <label class="fl">Full Name</label>
            <input type="text" id="bName" class="fi" placeholder="Your name">
          </div>
          <div>
            <label class="fl">WhatsApp No.</label>
            <input type="tel" id="bPhone" class="fi" placeholder="+94 7X XXX XXXX">
          </div>
          <div class="fc">
            <button class="btn-book" onclick="submitBooking()"><i class="fab fa-whatsapp" style="font-size:1rem"></i>Confirm Booking via WhatsApp</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- STATS STRIP -->
  <div id="stats-strip">
    <div class="stats-inner">
      <div class="r ss-div">
        <div class="ss-n">500+</div>
        <div class="ss-l">Happy Travellers</div>
      </div>
      <div class="r rd1 ss-div">
        <div class="ss-n">24/7</div>
        <div class="ss-l">Always Available</div>
      </div>
      <div class="r rd2 ss-div">
        <div class="ss-n">10+</div>
        <div class="ss-l">Premium Vehicles</div>
      </div>
      <div class="r rd3">
        <div class="ss-n">5★</div>
        <div class="ss-l">Google Rated</div>
      </div>
    </div>
  </div>

  <!-- WHY US -->
  <section class="section" id="whyus">
    <div class="si">
      <div class="sh r">
        <div class="stag"><span></span>Why Choose Us<span></span></div>
        <h2 class="stitle">Travel with <em>Confidence</em></h2>
        <p class="ssub">Experience the best of Sri Lanka with professional, reliable, and luxurious cab services tailored to every journey.</p>
      </div>
      <div class="feat-grid">
        <div class="feat-card r rd1">
          <div class="fi-icon"><i class="fas fa-shield-halved"></i></div>
          <h3>Safe & Secure</h3>
          <p>All drivers are verified, licensed, and professionally trained. Your safety is our highest priority on every journey.</p>
        </div>
        <div class="feat-card r rd2">
          <div class="fi-icon"><i class="fas fa-clock"></i></div>
          <h3>Always On Time</h3>
          <p>We guarantee punctual pickups and drop-offs every time. Your schedule is sacred — we never keep you waiting.</p>
        </div>
        <div class="feat-card r rd3">
          <div class="fi-icon"><i class="fas fa-tag"></i></div>
          <h3>Transparent Pricing</h3>
          <p>No hidden charges, no surprises. Fixed competitive rates across all popular Sri Lanka routes and destinations.</p>
        </div>
        <div class="feat-card r rd4">
          <div class="fi-icon"><i class="fas fa-headset"></i></div>
          <h3>24/7 Support</h3>
          <p>Round-the-clock assistance via phone and WhatsApp. We're always here whenever you need us, day or night.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES PREVIEW -->
  <section class="section" id="services-prev">
    <div class="si">
      <div class="sh r">
        <div class="stag"><span></span>What We Offer<span></span></div>
        <h2 class="stitle">Premium <em>Services</em></h2>
        <p class="ssub">From airport transfers to romantic wedding hires — a service crafted for every occasion.</p>
      </div>
      <div class="svc-grid">
        <div class="svc-card r rd1">
          <div class="svc-num">01</div>
          <div class="svc-icon" style="background:rgba(201,168,76,.1)"><i class="fas fa-plane-arrival" style="color:var(--gold)"></i></div>
          <div class="svc-name">Airport Transfers</div>
          <div class="svc-desc">Stress-free pickups and drop-offs at BIA/CMB. Flight tracking and meet-and-greet available.</div>
          <a href="services.php" class="svc-link">Learn more <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="svc-card r rd2">
          <div class="svc-num">02</div>
          <div class="svc-icon" style="background:rgba(34,197,94,.1)"><i class="fas fa-map-marked-alt" style="color:var(--green)"></i></div>
          <div class="svc-name">Tourist Excursions</div>
          <div class="svc-desc">Full-day and multi-day tours to Sri Lanka's most iconic destinations with expert local drivers.</div>
          <a href="tours.php" class="svc-link">Explore Tours <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="svc-card r rd3">
          <div class="svc-num">03</div>
          <div class="svc-icon" style="background:rgba(255,100,100,.1)"><i class="fa-solid fa-champagne-glasses" style="color:#ff7070"></i></div>
          <div class="svc-name">Wedding Car Hire</div>
          <div class="svc-desc">Elegant decorated vehicles for your special day. Punctual, beautiful, and unforgettable.</div>
          <a href="services.php" class="svc-link">Get a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="svc-card r rd1">
          <div class="svc-num">04</div>
          <div class="svc-icon" style="background:rgba(100,150,255,.1)"><i class="fas fa-briefcase" style="color:#6496ff"></i></div>
          <div class="svc-name">Corporate Travel</div>
          <div class="svc-desc">Professional transport for executives and conferences. Invoice billing available.</div>
          <a href="services.php" class="svc-link">Learn more <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="svc-card r rd2">
          <div class="svc-num">05</div>
          <div class="svc-icon" style="background:rgba(201,168,76,.1)"><i class="fas fa-route" style="color:var(--gold)"></i></div>
          <div class="svc-name">Long Distance Rides</div>
          <div class="svc-desc">Comfortable travel island-wide. Colombo to Jaffna, Kandy, Ella and every destination.</div>
          <a href="tours.php" class="svc-link">View Routes <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="svc-card r rd3">
          <div class="svc-num">06</div>
          <div class="svc-icon" style="background:rgba(200,100,255,.1)"><i class="fas fa-city" style="color:#c864ff"></i></div>
          <div class="svc-name">City Tours</div>
          <div class="svc-desc">Discover Colombo's vibrant culture, colonial gems and hidden local favourites.</div>
          <a href="tours.php" class="svc-link">Explore City <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- POPULAR ROUTES -->
  <section class="section" id="routes">
    <div class="si">
      <div class="routes-header r">
        <div>
          <div class="stag"><span></span>Routes We Cover<span></span></div>
          <h2 class="stitle">Popular <em>Destinations</em></h2>
        </div>
        <a href="tours.php" class="btn-o">View All Destinations <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="routes-scroll r" id="routesScroll">
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">✈️</div>
          <div class="rt-name">Airport ↔ Colombo</div>
          <div class="rt-tag">BIA / CMB Transfers</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~35 km</span><span class="rt-m"><i class="fas fa-clock"></i>~45 min</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">🏖️</div>
          <div class="rt-name">Colombo → Galle</div>
          <div class="rt-tag">Southern Highway</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~115 km</span><span class="rt-m"><i class="fas fa-clock"></i>~2 hrs</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">🏔️</div>
          <div class="rt-name">Kandy → Nuwara Eliya</div>
          <div class="rt-tag">Hill Country Tour</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~75 km</span><span class="rt-m"><i class="fas fa-clock"></i>~2.5 hrs</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">🦁</div>
          <div class="rt-name">Colombo → Sigiriya</div>
          <div class="rt-tag">Cultural Triangle</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~170 km</span><span class="rt-m"><i class="fas fa-clock"></i>~3.5 hrs</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">🌊</div>
          <div class="rt-name">Negombo → Mirissa</div>
          <div class="rt-tag">Beach Hopping</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~190 km</span><span class="rt-m"><i class="fas fa-clock"></i>~4 hrs</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">🐘</div>
          <div class="rt-name">Kandy → Pinnawela</div>
          <div class="rt-tag">Elephant Safari</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~35 km</span><span class="rt-m"><i class="fas fa-clock"></i>~1 hr</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
        <a href="https://wa.me/94741869224" target="_blank" class="rt-card">
          <div class="rt-emoji">🌿</div>
          <div class="rt-name">Colombo → Ella</div>
          <div class="rt-tag">Nine Arches & Tea</div>
          <div class="rt-meta"><span class="rt-m"><i class="fas fa-road"></i>~230 km</span><span class="rt-m"><i class="fas fa-clock"></i>~5 hrs</span></div>
          <div class="rt-arrow"><i class="fas fa-arrow-right"></i> Book Now</div>
        </a>
      </div>
    </div>
  </section>

<!-- FLEET PREVIEW -->
<section class="section" id="fleet-prev">
  <div class="si">
    <div class="fleet-head r">
      <div>
        <div class="stag"><span></span>Our Vehicles<span></span></div>
        <h2 class="stitle">Choose Your <em>Perfect Ride</em></h2>
      </div>
      <a href="fleet.php" class="btn-o">View Full Fleet <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="fleet-grid">

      <!-- Sedan -->
      <div class="vc r rd1">
        <div class="vc-thumb">
          <img
            src="web/image/vehicle/sedan.jpg"
            alt="Sedan"
            class="vc-img"
          />
          <span class="vc-badge">Economy</span>
        </div>
        <div class="vc-body">
          <div class="vc-name">Sedan</div>
          <div class="vc-desc">Ideal for city rides, airport transfers & business trips</div>
          <div class="vc-specs">
            <span class="vc-spec"><i class="fas fa-users"></i>1–4 Pax</span>
            <span class="vc-spec"><i class="fas fa-suitcase"></i>2 Bags</span>
            <span class="vc-spec"><i class="fas fa-snowflake"></i>A/C</span>
          </div>
          <a href="https://wa.me/94741869224" target="_blank" class="vc-cta">
            <i class="fab fa-whatsapp"></i>Book This Vehicle
          </a>
        </div>
      </div>

      <!-- SUV / Jeep -->
      <div class="vc r rd2">
        <div class="vc-thumb">
          <img
            src="web/image/vehicle/jeep.png"
            alt="SUV / Jeep"
            class="vc-img"
          />
          <span class="vc-badge" style="background:#fff;color:#000">Popular</span>
        </div>
        <div class="vc-body">
          <div class="vc-name">SUV / Jeep</div>
          <div class="vc-desc">Spacious and comfortable — perfect for family adventures</div>
          <div class="vc-specs">
            <span class="vc-spec"><i class="fas fa-users"></i>1–6 Pax</span>
            <span class="vc-spec"><i class="fas fa-suitcase"></i>4 Bags</span>
            <span class="vc-spec"><i class="fas fa-snowflake"></i>A/C</span>
          </div>
          <a href="https://wa.me/94741869224" target="_blank" class="vc-cta">
            <i class="fab fa-whatsapp"></i>Book This Vehicle
          </a>
        </div>
      </div>

      <!-- KDH / Hiace -->
      <div class="vc r rd3">
        <div class="vc-thumb">
          <img
            src="web/image/vehicle/kdh.jpg"
            alt="KDH / Hiace"
            class="vc-img"
          />
          <span class="vc-badge">Group</span>
        </div>
        <div class="vc-body">
          <div class="vc-name">KDH / Hiace</div>
          <div class="vc-desc">Perfect for large groups, tour packages & corporate events</div>
          <div class="vc-specs">
            <span class="vc-spec"><i class="fas fa-users"></i>1–10 Pax</span>
            <span class="vc-spec"><i class="fas fa-suitcase"></i>8 Bags</span>
            <span class="vc-spec"><i class="fas fa-snowflake"></i>A/C</span>
          </div>
          <a href="https://wa.me/94741869224" target="_blank" class="vc-cta">
            <i class="fab fa-whatsapp"></i>Book This Vehicle
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- TESTIMONIALS -->
  <section class="section" id="testi">
    <div class="si">
      <div class="sh r">
        <div class="stag"><span></span>Testimonials<span></span></div>
        <h2 class="stitle">What Our <em>Clients Say</em></h2>
        <p class="ssub">Over 500 happy travellers worldwide have trusted Jaya Cab Lanka. Here's what a few of them shared.</p>
      </div>
      <div class="testi-wrap r" id="testiWrap">
        <div class="testi-slider" id="testiSlider">
          <div class="tc">
            <div class="tc-q">"</div>
            <div class="stars">★★★★★</div>
            <p class="tc-text">Absolutely fantastic service! Our driver was on time, the car was spotless, and he knew every route perfectly. Highly recommend Jaya Cab for tourists exploring Sri Lanka!</p>
            <div class="tc-author">
              <div class="tc-av">J</div>
              <div>
                <div class="tc-name">James W.</div>
                <div class="tc-loc"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:4px"></i>United Kingdom</div>
              </div>
            </div>
          </div>
          <div class="tc">
            <div class="tc-q">"</div>
            <div class="stars">★★★★★</div>
            <p class="tc-text">We booked a full-day tour from Colombo to Kandy. Truly amazing — very professional and friendly driver with deep local knowledge. Will definitely book again!</p>
            <div class="tc-author">
              <div class="tc-av">S</div>
              <div>
                <div class="tc-name">Sakura M.</div>
                <div class="tc-loc"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:4px"></i>Japan</div>
              </div>
            </div>
          </div>
          <div class="tc">
            <div class="tc-q">"</div>
            <div class="stars">★★★★★</div>
            <p class="tc-text">Best cab service in Sri Lanka. Affordable, reliable, and super easy to book via WhatsApp. I now use Jaya Cab exclusively for all my travel needs across the island.</p>
            <div class="tc-author">
              <div class="tc-av">C</div>
              <div>
                <div class="tc-name">Chamara P.</div>
                <div class="tc-loc"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:4px"></i>Sri Lanka</div>
              </div>
            </div>
          </div>
          <div class="tc">
            <div class="tc-q">"</div>
            <div class="stars">★★★★★</div>
            <p class="tc-text">Our airport pickup was seamless and our driver was waiting with a sign. The car was immaculate and the journey was smooth. Perfect start to our Sri Lanka holiday!</p>
            <div class="tc-author">
              <div class="tc-av">M</div>
              <div>
                <div class="tc-name">Marie L.</div>
                <div class="tc-loc"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:4px"></i>France</div>
              </div>
            </div>
          </div>
          <div class="tc">
            <div class="tc-q">"</div>
            <div class="stars">★★★★★</div>
            <p class="tc-text">Used Jaya Cab for our wedding day. The car was beautifully decorated and the driver was incredibly professional. Made our special day even more memorable.</p>
            <div class="tc-author">
              <div class="tc-av">P</div>
              <div>
                <div class="tc-name">Priya & Roshan</div>
                <div class="tc-loc"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:4px"></i>Sri Lanka</div>
              </div>
            </div>
          </div>
          <div class="tc">
            <div class="tc-q">"</div>
            <div class="stars">★★★★★</div>
            <p class="tc-text">Hired a van for our group of 8 from Colombo to Sigiriya and back. Extremely comfortable ride with stops along the way. Great value for money!</p>
            <div class="tc-author">
              <div class="tc-av">A</div>
              <div>
                <div class="tc-name">Ahmed R.</div>
                <div class="tc-loc"><i class="fas fa-location-dot" style="color:var(--gold);margin-right:4px"></i>UAE</div>
              </div>
            </div>
          </div>
        </div>
        <div class="testi-dots" id="testiDots"></div>
        <div class="testi-nav">
          <button class="tn-btn" onclick="slideTesti(-1)"><i class="fas fa-chevron-left"></i></button>
          <button class="tn-btn" onclick="slideTesti(1)"><i class="fas fa-chevron-right"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
<section class="section" id="cta">
  <div class="cta-bg-wrap">
    <div class="cta-overlay"></div>
    <div class="si">
      <div class="cta-inner r">
        <div class="stag" style="justify-content:center"><span></span>Get Started Today<span></span></div>
        <h2 class="cta-title">Ready to Explore <em>Sri Lanka?</em></h2>
        <p class="cta-sub">Book your ride and enjoy a seamless, luxurious travel experience across the Pearl of the Indian Ocean.</p>
        <div class="cta-btns">
          <a href="https://wa.me/94741869224" target="_blank" class="btn-wa"><i class="fab fa-whatsapp"></i>WhatsApp: 0741 869 224</a>
          <a href="tel:0752819224" class="btn-call"><i class="fas fa-phone"></i>Call: 0752 819 224</a>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- CONTACT STRIP -->
  <div id="cs">
    <div class="cs-inner">
      <div class="ci r">
        <div class="ci-icon"><i class="fas fa-phone-volume"></i></div>
        <div>
          <div class="ci-label">Local Calls</div><a href="tel:0752819224" class="ci-val">0752 819 224</a>
          <div class="ci-note">Available 24 hours, 7 days</div>
        </div>
      </div>
      <div class="ci r rd2">
        <div class="ci-icon" style="background:rgba(34,197,94,.1);color:var(--green)"><i class="fab fa-whatsapp"></i></div>
        <div>
          <div class="ci-label">WhatsApp Business</div><a href="https://wa.me/94741869224" target="_blank" class="ci-val">0741 869 224</a>
          <div class="ci-note">Instant booking & confirmation</div>
        </div>
      </div>
      <div class="ci r rd3">
        <div class="ci-icon"><i class="fas fa-map-location-dot"></i></div>
        <div>
          <div class="ci-label">Operating Area</div><span class="ci-val" style="cursor:default">All of Sri Lanka</span>
          <div class="ci-note">Island-wide coverage</div>
        </div>
      </div>
    </div>
  </div>

<?php include 'include/footer.php'; ?>