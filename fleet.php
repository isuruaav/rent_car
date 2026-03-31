<?php
$pageTitle     = 'Our Fleet — Jaya Cab Lanka';
$cursorTargets = '.veh-card,.am-card';
include 'include/header.php';
?>
<!-- PAGE HERO -->
<section class="page-hero">
    <div class="ph-bg"></div>
    <div class="ph-grid"></div>
    <div class="ph-orb"></div>
    <div class="ph-content">
        <div class="ph-breadcrumb"><a href="index.html">Home</a><i class="fas fa-chevron-right"></i><span>Our Fleet</span></div>
        <div class="ph-tag"><span></span>Premium Vehicles<span></span></div>
        <h1 class="ph-title">Choose Your<br><em>Perfect Ride</em></h1>
        <p class="ph-sub">A curated fleet of premium, air-conditioned vehicles for every journey — from solo travellers to large groups. All maintained to the highest standards.</p>
    </div>
</section>

<!-- FILTER TABS -->
<div class="filter-wrap">
    <div class="filter-inner">
        <button class="ftab active" onclick="filterVeh('all',this)">All Vehicles</button>
        <button class="ftab" onclick="filterVeh('economy',this)">Economy</button>
        <button class="ftab" onclick="filterVeh('suv',this)">SUV / Jeep</button>
        <button class="ftab" onclick="filterVeh('group',this)">Group Vehicles</button>
        <button class="ftab" onclick="filterVeh('luxury',this)">Luxury</button>
    </div>
</div>

<!-- VEHICLES -->
<section class="section" style="background:var(--ink)">
    <div class="si">
        <div class="veh-grid" id="vehGrid">

            <!-- Sedan -->
            <div class="veh-card r rd1" data-cat="economy">
                <div class="veh-thumb">
                    <img
            src="web/image/vehicle/sedan.jpg"
            alt="Sedan"
            class="vc-img"
          />
                    <span class="veh-badge" style="background:var(--gold)">Economy</span>
                </div>
                <div class="veh-body">
                    <div class="veh-name">Sedan</div>
                    <div class="veh-cat">Economy Class</div>
                    <div class="veh-desc">Ideal for city rides, airport transfers, and solo or couple travel. Comfortable, fuel-efficient, and perfect for urban exploration.</div>
                    <div class="veh-specs-grid">
                        <div class="vs-item"><i class="fas fa-users"></i>1–4 Passengers</div>
                        <div class="vs-item"><i class="fas fa-suitcase"></i>2 Bags</div>
                        <div class="vs-item"><i class="fas fa-snowflake"></i>Air Conditioned</div>
                        <div class="vs-item"><i class="fas fa-door-open"></i>4 Doors</div>
                        <div class="vs-item"><i class="fas fa-road"></i>All Routes</div>
                        <div class="vs-item"><i class="fas fa-shield-halved"></i>Insured</div>
                    </div>
                    <div class="veh-amenities">
                        <span class="am-tag"><i class="fas fa-wifi"></i>Wi-Fi</span>
                        <span class="am-tag"><i class="fas fa-music"></i>Music</span>
                        <span class="am-tag"><i class="fas fa-charging-station"></i>USB Charging</span>
                        <span class="am-tag"><i class="fas fa-bottle-water"></i>Water</span>
                    </div>
                    <a href="https://wa.me/94741869224" target="_blank" class="veh-cta"><i class="fab fa-whatsapp"></i>Book This Vehicle</a>
                </div>
            </div>

            <!-- SUV -->
            <div class="veh-card r rd2" data-cat="suv">
                <div class="veh-thumb">
               <img
            src="web/image/vehicle/jeep.png"
            alt="Sedan"
            class="vc-img"
          />
                    <span class="veh-badge" style="background:#fff;color:#000">Most Popular</span>
                </div>
                <div class="veh-body">
                    <div class="veh-name">SUV / Jeep</div>
                    <div class="veh-cat">Premium Class</div>
                    <div class="veh-desc">Spacious, powerful, and extremely comfortable. Perfect for family trips, group travel, and scenic highland routes.</div>
                    <div class="veh-specs-grid">
                        <div class="vs-item"><i class="fas fa-users"></i>1–6 Passengers</div>
                        <div class="vs-item"><i class="fas fa-suitcase"></i>4–5 Bags</div>
                        <div class="vs-item"><i class="fas fa-snowflake"></i>Air Conditioned</div>
                        <div class="vs-item"><i class="fas fa-door-open"></i>4–5 Doors</div>
                        <div class="vs-item"><i class="fas fa-mountain"></i>Hill Country Ready</div>
                        <div class="vs-item"><i class="fas fa-shield-halved"></i>Insured</div>
                    </div>
                    <div class="veh-amenities">
                        <span class="am-tag"><i class="fas fa-wifi"></i>Wi-Fi</span>
                        <span class="am-tag"><i class="fas fa-music"></i>Music</span>
                        <span class="am-tag"><i class="fas fa-charging-station"></i>USB Charging</span>
                        <span class="am-tag"><i class="fas fa-bottle-water"></i>Water</span>
                        <span class="am-tag"><i class="fas fa-sun-plant-wilt"></i>Sunroof</span>
                    </div>
                    <a href="https://wa.me/94741869224" target="_blank" class="veh-cta"><i class="fab fa-whatsapp"></i>Book This Vehicle</a>
                </div>
            </div>

            <!-- KDH Hiace -->
            <div class="veh-card r rd3" data-cat="group">
                <div class="veh-thumb">
                    <img
            src="web/image/vehicle/kdh.jpg"
            alt="Sedan"
            class="vc-img"
          />
                    <span class="veh-badge" style="background:var(--gold)">Group</span>
                </div>
                <div class="veh-body">
                    <div class="veh-name">KDH / Hiace</div>
                    <div class="veh-cat">Group Class</div>
                    <div class="veh-desc">The perfect choice for large groups, corporate outings, and tour packages. Generous legroom and luggage space throughout.</div>
                    <div class="veh-specs-grid">
                        <div class="vs-item"><i class="fas fa-users"></i>1–10 Passengers</div>
                        <div class="vs-item"><i class="fas fa-suitcase"></i>8+ Bags</div>
                        <div class="vs-item"><i class="fas fa-snowflake"></i>Air Conditioned</div>
                        <div class="vs-item"><i class="fas fa-door-open"></i>Sliding Side Door</div>
                        <div class="vs-item"><i class="fas fa-route"></i>Long Distance Ready</div>
                        <div class="vs-item"><i class="fas fa-shield-halved"></i>Insured</div>
                    </div>
                    <div class="veh-amenities">
                        <span class="am-tag"><i class="fas fa-wifi"></i>Wi-Fi</span>
                        <span class="am-tag"><i class="fas fa-music"></i>Music</span>
                        <span class="am-tag"><i class="fas fa-charging-station"></i>USB Charging</span>
                        <span class="am-tag"><i class="fas fa-bottle-water"></i>Water</span>
                        <span class="am-tag"><i class="fas fa-couch"></i>Reclining Seats</span>
                    </div>
                    <a href="https://wa.me/94741869224" target="_blank" class="veh-cta"><i class="fab fa-whatsapp"></i>Book This Vehicle</a>
                </div>
            </div>

            <!-- Luxury -->
            <div class="veh-card r rd1" data-cat="luxury">
                <div class="veh-thumb" style="background:linear-gradient(135deg,rgba(201,168,76,.12),rgba(201,168,76,.04))">
                           <img
            src="web/image/vehicle/luxury.jpg"
            alt="Sedan"
            class="vc-img"
          />
                    <span class="veh-badge" style="background:linear-gradient(135deg,var(--gold),var(--gold-l))">Luxury</span>
                </div>
                <div class="veh-body">
                    <div class="veh-name">Luxury Sedan</div>
                    <div class="veh-cat">Luxury Class</div>
                    <div class="veh-desc">Experience Sri Lanka in supreme comfort. Premium interiors, exceptional service, and an unforgettable travel experience from door to door.</div>
                    <div class="veh-specs-grid">
                        <div class="vs-item"><i class="fas fa-users"></i>1–4 Passengers</div>
                        <div class="vs-item"><i class="fas fa-suitcase"></i>3 Bags</div>
                        <div class="vs-item"><i class="fas fa-snowflake"></i>Climate Control</div>
                        <div class="vs-item"><i class="fas fa-star"></i>Premium Interior</div>
                        <div class="vs-item"><i class="fas fa-glass-martini-alt"></i>Mini-Bar</div>
                        <div class="vs-item"><i class="fas fa-shield-halved"></i>Insured</div>
                    </div>
                    <div class="veh-amenities">
                        <span class="am-tag"><i class="fas fa-wifi"></i>Wi-Fi</span>
                        <span class="am-tag"><i class="fas fa-music"></i>Premium Audio</span>
                        <span class="am-tag"><i class="fas fa-charging-station"></i>USB & Wireless</span>
                        <span class="am-tag"><i class="fas fa-bottle-water"></i>Water & Mints</span>
                        <span class="am-tag"><i class="fas fa-newspaper"></i>Newspaper</span>
                    </div>
                    <a href="https://wa.me/94741869224" target="_blank" class="veh-cta"><i class="fab fa-whatsapp"></i>Book This Vehicle</a>
                </div>
            </div>

            <!-- Mini Bus -->
            <div class="veh-card r rd2" data-cat="group">
                <div class="veh-thumb">
                                    <img
            src="web/image/vehicle/bus.jpg"
            alt="Sedan"
            class="vc-img"
          />
                    <span class="veh-badge" style="background:var(--gold)">Large Group</span>
                </div>
                <div class="veh-body">
                    <div class="veh-name">Mini Bus</div>
                    <div class="veh-cat">Group Class</div>
                    <div class="veh-desc">For the largest groups, conferences, school trips, and corporate events. Spacious, comfortable, and professionally driven.</div>
                    <div class="veh-specs-grid">
                        <div class="vs-item"><i class="fas fa-users"></i>10–20 Passengers</div>
                        <div class="vs-item"><i class="fas fa-suitcase"></i>15+ Bags</div>
                        <div class="vs-item"><i class="fas fa-snowflake"></i>Air Conditioned</div>
                        <div class="vs-item"><i class="fas fa-door-open"></i>Wide Entry Door</div>
                        <div class="vs-item"><i class="fas fa-route"></i>Island-wide</div>
                        <div class="vs-item"><i class="fas fa-shield-halved"></i>Insured</div>
                    </div>
                    <div class="veh-amenities">
                        <span class="am-tag"><i class="fas fa-wifi"></i>Wi-Fi</span>
                        <span class="am-tag"><i class="fas fa-music"></i>Sound System</span>
                        <span class="am-tag"><i class="fas fa-charging-station"></i>USB Charging</span>
                        <span class="am-tag"><i class="fas fa-couch"></i>Padded Seats</span>
                    </div>
                    <a href="https://wa.me/94741869224" target="_blank" class="veh-cta"><i class="fab fa-whatsapp"></i>Book This Vehicle</a>
                </div>
            </div>

            <!-- Tuk-Tuk -->
            <div class="veh-card r rd3" data-cat="economy">
                <div class="veh-thumb">
                                     <img
            src="web/image/vehicle/tuk.jpg"
            alt="Sedan"
            class="vc-img"
          />
                    <span class="veh-badge" style="background:var(--gold)">Experience</span>
                </div>
                <div class="veh-body">
                    <div class="veh-name">Tuk-Tuk Tour</div>
                    <div class="veh-cat">Local Experience</div>
                    <div class="veh-desc">Explore Sri Lanka the authentic way! A classic three-wheeler tour through local streets, markets, and hidden gems — unforgettable.</div>
                    <div class="veh-specs-grid">
                        <div class="vs-item"><i class="fas fa-users"></i>1–3 Passengers</div>
                        <div class="vs-item"><i class="fas fa-suitcase"></i>Small Bags Only</div>
                        <div class="vs-item"><i class="fas fa-wind"></i>Open Air</div>
                        <div class="vs-item"><i class="fas fa-map-location-dot"></i>City Tours Only</div>
                        <div class="vs-item"><i class="fas fa-camera"></i>Photo Stops</div>
                        <div class="vs-item"><i class="fas fa-shield-halved"></i>Insured</div>
                    </div>
                    <div class="veh-amenities">
                        <span class="am-tag"><i class="fas fa-bottle-water"></i>Water</span>
                        <span class="am-tag"><i class="fas fa-map"></i>Local Guide</span>
                        <span class="am-tag"><i class="fas fa-camera"></i>Photo Stops</span>
                    </div>
                    <a href="https://wa.me/94741869224" target="_blank" class="veh-cta"><i class="fab fa-whatsapp"></i>Book This Vehicle</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- COMPARE TABLE -->
<section class="section" id="compare">
    <div class="si">
        <div class="r">
            <div class="stag"><span></span>Side by Side<span></span></div>
            <h2 class="stitle">Vehicle <em>Comparison</em></h2>
        </div>
        <div class="table-wrap r">
            <table>
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th>Sedan</th>
                        <th>SUV / Jeep</th>
                        <th>KDH / Hiace</th>
                        <th>Luxury</th>
                        <th>Mini Bus</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Max Passengers</td>
                        <td>4</td>
                        <td>6</td>
                        <td>10</td>
                        <td>4</td>
                        <td>20</td>
                    </tr>
                    <tr>
                        <td>Luggage Bags</td>
                        <td>2</td>
                        <td>4–5</td>
                        <td>8+</td>
                        <td>3</td>
                        <td>15+</td>
                    </tr>
                    <tr>
                        <td>Air Conditioning</td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                    </tr>
                    <tr>
                        <td>Wi-Fi</td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                    </tr>
                    <tr>
                        <td>USB Charging</td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                    </tr>
                    <tr>
                        <td>Hill Country</td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-minus cross"></i></td>
                    </tr>
                    <tr>
                        <td>Premium Interior</td>
                        <td><i class="fas fa-minus cross"></i></td>
                        <td><i class="fas fa-minus cross"></i></td>
                        <td><i class="fas fa-minus cross"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-minus cross"></i></td>
                    </tr>
                    <tr>
                        <td>Long Distance</td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                        <td><i class="fas fa-check tick"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- AMENITIES -->
<section class="section" id="amenities">
    <div class="si">
        <div class="sh r" style="text-align:left">
            <div class="stag"><span></span>Standard in All Vehicles<span></span></div>
            <h2 class="stitle">Every Ride <em>Includes</em></h2>
        </div>
        <div class="am-grid">
            <div class="am-card r rd1">
                <div class="am-icon"><i class="fas fa-snowflake"></i></div>
                <div class="am-name">Air Conditioning</div>
                <div class="am-desc">All vehicles feature powerful A/C for maximum comfort.</div>
            </div>
            <div class="am-card r rd2">
                <div class="am-icon"><i class="fas fa-wifi"></i></div>
                <div class="am-name">Free Wi-Fi</div>
                <div class="am-desc">Stay connected throughout your journey across Sri Lanka.</div>
            </div>
            <div class="am-card r rd3">
                <div class="am-icon"><i class="fas fa-charging-station"></i></div>
                <div class="am-name">USB Charging</div>
                <div class="am-desc">Charge all your devices while on the move.</div>
            </div>
            <div class="am-card r rd1">
                <div class="am-icon"><i class="fas fa-bottle-water"></i></div>
                <div class="am-name">Complimentary Water</div>
                <div class="am-desc">Fresh bottled water provided for every journey.</div>
            </div>
            <div class="am-card r rd2">
                <div class="am-icon"><i class="fas fa-music"></i></div>
                <div class="am-name">Music System</div>
                <div class="am-desc">Connect via Bluetooth or choose from curated playlists.</div>
            </div>
            <div class="am-card r rd3">
                <div class="am-icon"><i class="fas fa-map-location-dot"></i></div>
                <div class="am-name">GPS Navigation</div>
                <div class="am-desc">Real-time navigation for the most efficient routes.</div>
            </div>
            <div class="am-card r rd1">
                <div class="am-icon"><i class="fas fa-shield-halved"></i></div>
                <div class="am-name">Fully Insured</div>
                <div class="am-desc">Comprehensive insurance on every vehicle and journey.</div>
            </div>
            <div class="am-card r rd2">
                <div class="am-icon"><i class="fas fa-id-card"></i></div>
                <div class="am-name">Licensed Drivers</div>
                <div class="am-desc">All drivers are professionally trained and verified.</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<div class="cta-banner">
    <div class="cta-inner r">
        <h2 class="cta-title">Ready to Book Your <em>Vehicle?</em></h2>
        <p class="cta-sub">Contact us via WhatsApp or call us directly for instant quotes and availability.</p>
        <div class="cta-btns">
            <a href="https://wa.me/94741869224" target="_blank" class="btn-wa"><i class="fab fa-whatsapp"></i>WhatsApp: 0741 869 224</a>
            <a href="tel:0752819224" class="btn-call"><i class="fas fa-phone"></i>Call: 0752 819 224</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>