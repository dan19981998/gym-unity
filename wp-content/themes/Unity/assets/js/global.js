document.addEventListener('DOMContentLoaded', function () {

    // Location slideshow
    var slideshow = document.querySelector('.location-slideshow');
    if (slideshow) {
        var slides = slideshow.querySelectorAll('.location-slideshow__slide');
        var bars = slideshow.querySelectorAll('.location-slideshow__bar');
        var currentSlide = 0;
        var slideInterval = 5000;

        function advanceSlide() {
            slides[currentSlide].classList.remove('active');
            bars[currentSlide].classList.remove('active');
            bars[currentSlide].classList.add('done');
            currentSlide = (currentSlide + 1) % slides.length;
            if (currentSlide === 0) {
                bars.forEach(function (bar) {
                    bar.classList.remove('done');
                    bar.querySelector('span').style.width = '';
                });
            }
            slides[currentSlide].classList.add('active');
            // Force reflow so the transition restarts
            void bars[currentSlide].querySelector('span').offsetWidth;
            bars[currentSlide].classList.add('active');
        }

        // Kick off the first bar fill
        requestAnimationFrame(function () {
            bars[0].classList.add('active');
        });

        setInterval(advanceSlide, slideInterval);
    }

    // Staggered fade-in for elements with data-fade-in
    var fadeTargets = document.querySelectorAll('[data-fade-in]');
    if (fadeTargets.length && 'IntersectionObserver' in window) {
        var fadeObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var delay = entry.target.getAttribute('data-fade-in') || '0';
                    entry.target.style.animationDelay = delay + 'ms';
                    entry.target.classList.add('fade-in-active');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05 });

        fadeTargets.forEach(function (el) {
            fadeObserver.observe(el);
        });
    }

    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.primary-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            toggle.classList.toggle('is-active');
            nav.classList.toggle('active');
        });
    }

    // Mobile sub-menu toggle
    document.querySelectorAll('.menu-item-has-children > a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (window.innerWidth <= 1000) {
                e.preventDefault();
                link.parentElement.classList.toggle('sub-open');
            }
        });
    });

    const timelineSection = document.querySelector('.timeline-section');

    if (timelineSection) {
        const timelineCards = Array.from(timelineSection.querySelectorAll('.timeline-card'));
        const timelineTypeTargets = Array.from(timelineSection.querySelectorAll('.js-type-on-view'));
        let isTimelineTicking = false;

        const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

        const typeTimelineText = (element) => {
            if (!element || element.dataset.typed === 'true') {
                return;
            }

            const fullText = element.dataset.typeText || element.textContent.trim();
            let currentIndex = 0;
            let hasRewound = false;
            const rewindMarker = 'Addit';
            const rewindTarget = fullText.includes(rewindMarker)
                ? fullText.indexOf(rewindMarker) + rewindMarker.length
                : fullText.length - Math.min(4, Math.max(2, Math.floor(fullText.length / 4)));
            const rewindStart = rewindTarget;
            const rewindTo = Math.max(0, rewindTarget - 3);

            element.dataset.typeText = fullText;
            element.dataset.typed = 'true';
            element.textContent = '';
            element.classList.add('is-typing');

            const tickForward = () => {
                currentIndex += 1;
                element.textContent = fullText.slice(0, currentIndex);

                if (!hasRewound && currentIndex >= rewindStart) {
                    hasRewound = true;
                    window.setTimeout(tickBackward, 420);
                    return;
                }

                if (currentIndex < fullText.length) {
                    window.setTimeout(tickForward, 135);
                    return;
                }

                element.classList.remove('is-typing');
                element.classList.add('is-typed');
            };

            const tickBackward = () => {
                if (currentIndex > rewindTo) {
                    currentIndex -= 1;
                    element.textContent = fullText.slice(0, currentIndex);
                    window.setTimeout(tickBackward, 120);
                    return;
                }

                window.setTimeout(tickForward, 240);
            };

            tickForward();
        };

        timelineTypeTargets.forEach((target) => {
            const mutationObserver = new MutationObserver(() => {
                if (!target.classList.contains('is-visible')) {
                    return;
                }

                target.classList.add('is-line-active');
                typeTimelineText(target);
                mutationObserver.disconnect();
            });

            mutationObserver.observe(target, {
                attributes: true,
                attributeFilter: ['class']
            });
        });

        if (timelineTypeTargets.length && 'IntersectionObserver' in window) {
            const typeObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, {
                threshold: 0.35,
                rootMargin: '0px 0px -12% 0px'
            });

            timelineTypeTargets.forEach((target) => {
                typeObserver.observe(target);
            });
        } else {
            timelineTypeTargets.forEach((target) => {
                target.classList.add('is-visible');
                target.classList.add('is-line-active');
                typeTimelineText(target);
            });
        }

        const updateTimelineProgress = () => {
            isTimelineTicking = false;

            const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
            timelineCards.forEach((card) => {
                const cardRect = card.getBoundingClientRect();
                const branchStart = viewportHeight * 0.88;
                const branchEnd = viewportHeight * 0.48;
                const branchProgress = clamp((branchStart - cardRect.top) / (branchStart - branchEnd), 0, 1);
                const noteProgressRaw = clamp((branchProgress - 0.2) / 0.8, 0, 1);
                const noteProgress = noteProgressRaw * noteProgressRaw;
                const noteCurve = clamp(1 - Math.abs((noteProgress * 2) - 1), 0, 1);

                card.style.setProperty('--branch-progress', branchProgress.toFixed(4));
                card.style.setProperty('--branch-reveal', `${(branchProgress * 100).toFixed(2)}%`);
                card.style.setProperty('--note-progress', noteProgress.toFixed(4));
                card.style.setProperty('--note-curve', noteCurve.toFixed(4));
            });
        };

        const requestTimelineProgressUpdate = () => {
            if (isTimelineTicking) {
                return;
            }

            isTimelineTicking = true;
            window.requestAnimationFrame(updateTimelineProgress);
        };

        updateTimelineProgress();

        window.addEventListener('scroll', requestTimelineProgressUpdate, { passive: true });
        window.addEventListener('resize', requestTimelineProgressUpdate);
    }

    const mapEl = document.getElementById('map');
    if (mapEl && typeof L !== 'undefined' && !mapEl._leaflet_id) {

        const mapContainer = document.querySelector('.map-container');
        const singleGymName = mapContainer ? mapContainer.getAttribute('data-single-gym') : null;

        const gyms = [
            {
                name: "Lichfield",
                lat: 52.69062759051073,
                lng: -1.8085811368452098,
                image: "/wp-content/themes/Unity/assets/images/lichfield-location.jpg",
                cardImage: "/wp-content/themes/Unity/assets/images/lichfieldcard.jpg",
                address: "3 Works Eastern Ave, Lichfield WS13 6RR",
                directionsAddress: "Gym Unity Lichfield, 3 Works Eastern Ave, Lichfield WS13 6RR",
                directionsLabel: "Get Directions",
                clubUrl: "/lichfield",
                email: "lichfield@gymunity.co.uk",
                phone: "01543 268833"
            },
            {
                name: "Burton",
                lat: 52.79918089882153,
                lng: -1.648603401090629,
                image: "/wp-content/themes/Unity/assets/images/burton-location.jpg",
                cardImage: "/wp-content/themes/Unity/assets/images/burtoncard.jpg",
                address: "4 Oxford St, Burton-on-Trent DE14 3PG",
                directionsAddress: "Gym Unity Burton, 4 Oxford St, Burton-on-Trent DE14 3PG",
                directionsLabel: "Get Directions",
                clubUrl: "/burton",
                email: "burton@gymunity.co.uk",
                phone: "01283 740344"
            },
            {
                name: "Tamworth",
                lat: 52.6160559368458,
                lng: -1.6945122501470933,
                image: "/wp-content/themes/Unity/assets/images/tamworth-location.jpg",
                cardImage: "/wp-content/themes/Unity/assets/images/tamworthcardimage.jpg",
                address: "Unit J, Riverside Industrial Estate, Fazeley, Tamworth B78 3RW",
                directionsAddress: "Gym Unity Tamworth, Unit J, Riverside Industrial Estate, Fazeley, Tamworth B78 3RW",
                directionsLabel: "Get Directions",
                clubUrl: "/tamworth",
                email: "tamworth@gymunity.co.uk",
                phone: "01827 281700"
            },
            {
                name: "Fradley",
                lat: 52.712568354432754,
                lng: -1.7764837051146931,
                image: "/wp-content/themes/Unity/assets/images/fradley-location.jpg",
                cardImage: "/wp-content/themes/Unity/assets/images/fradleycard.jpg",
                address: "The Sterling Centre, Tye Rd, Fradley, Lichfield WS13 8ST",
                directionsAddress: "Gym Unity Fradley, The Sterling Centre, Tye Rd, Fradley, Lichfield WS13 8ST",
                directionsLabel: "Get Directions",
                clubUrl: "/fradley",
                email: "fradley@gymunity.co.uk",
                phone: "01543 444444"
            }
        ];

        const map = L.map(mapEl).setView([52.7, -1.75], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let markersLayer = L.layerGroup().addTo(map);
        let routeLayer = null;

        const gymIcon = L.icon({
            iconUrl: '/wp-content/themes/Unity/assets/images/map-marker.png',
            iconSize: [50, 60],
            iconAnchor: [25, 60],
            popupAnchor: [0, -60]
        });

        const userIcon = L.divIcon({
            className: 'user-dot',
            html: '<div></div>',
            iconSize: [12, 12]
        });

        // Single gym mode — show one marker and populate details
        if (singleGymName) {
            var singleGym = gyms.find(function (g) {
                return g.name.toLowerCase() === singleGymName.toLowerCase();
            });

            if (singleGym) {
                map.setView([singleGym.lat, singleGym.lng], 14);
                markersLayer.addLayer(
                    L.marker([singleGym.lat, singleGym.lng], { icon: gymIcon }).bindPopup(singleGym.name)
                );

                var sgTitle = document.querySelector('.gym-title');
                var sgAddress = document.querySelector('.gym-address');
                var sgDirections = document.getElementById('directions-btn');

                if (sgTitle) sgTitle.innerText = singleGym.name;
                if (sgAddress) sgAddress.innerText = singleGym.address || '';
                if (sgDirections) {
                    var destQuery = encodeURIComponent(singleGym.directionsAddress || singleGym.address);
                    sgDirections.href = 'https://www.google.com/maps/dir/?api=1&destination=' + destQuery + '&travelmode=driving';
                }

                var sgEmail = document.querySelector('.gym-contact__email');
                var sgPhone = document.querySelector('.gym-contact__phone');
                if (sgEmail && singleGym.email) {
                    sgEmail.innerHTML = '<a href="mailto:' + singleGym.email + '">Send an email &rarr;</a>';
                }
                if (sgPhone && singleGym.phone) {
                    sgPhone.innerHTML = '<a href="tel:' + singleGym.phone + '">Give us a call &rarr;</a>';
                }

                // Handle search form for directions to this gym
                var sgForm = document.querySelector('.map-search-form');
                var sgInput = document.getElementById('location-input');
                var sgResult = document.getElementById('result');
                var sgMeta = document.querySelector('.gym-meta');
                var sgRouteLayer = null;

                if (sgForm && sgInput) {
                    sgForm.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var query = sgInput.value.trim();
                        if (!query) return;

                        if (sgResult) sgResult.innerText = 'Calculating route...';
                        if (sgMeta) sgMeta.hidden = false;
                        var sgBtnRow = document.querySelector('.gym-result--static .btn-row');
                        if (sgBtnRow) sgBtnRow.hidden = false;

                        fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query))
                            .then(function (res) { return res.json(); })
                            .then(function (data) {
                                if (!data.length) {
                                    if (sgResult) sgResult.innerText = 'Location not found';
                                    return;
                                }

                                var userLat = parseFloat(data[0].lat);
                                var userLng = parseFloat(data[0].lon);

                                markersLayer.clearLayers();
                                markersLayer.addLayer(
                                    L.marker([userLat, userLng], { icon: userIcon }).bindPopup('You are here')
                                );
                                markersLayer.addLayer(
                                    L.marker([singleGym.lat, singleGym.lng], { icon: gymIcon }).bindPopup(singleGym.name)
                                );

                                var isApple = /iPhone|iPad|Mac/i.test(navigator.userAgent);
                                var destQ = encodeURIComponent(singleGym.directionsAddress || singleGym.address);
                                if (sgDirections) {
                                    sgDirections.href = isApple
                                        ? 'https://maps.apple.com/?saddr=' + userLat + ',' + userLng + '&daddr=' + destQ + '&dirflg=d'
                                        : 'https://www.google.com/maps/dir/?api=1&origin=' + userLat + ',' + userLng + '&destination=' + destQ + '&travelmode=driving';
                                }

                                fetch('https://router.project-osrm.org/route/v1/driving/' + userLng + ',' + userLat + ';' + singleGym.lng + ',' + singleGym.lat + '?overview=full&geometries=geojson')
                                    .then(function (r) { return r.json(); })
                                    .then(function (routeData) {
                                        if (!routeData.routes || !routeData.routes.length) throw new Error('No route');

                                        var mins = Math.max(1, Math.round(routeData.routes[0].duration / 60));
                                        if (sgResult) sgResult.innerText = (mins < 60 ? mins + ' min' : Math.floor(mins / 60) + 'h ' + (mins % 60) + 'm') + ' drive';

                                        if (sgRouteLayer) map.removeLayer(sgRouteLayer);
                                        sgRouteLayer = L.geoJSON(routeData.routes[0].geometry, {
                                            style: { color: '#004BA6', weight: 5 }
                                        }).addTo(map);
                                        map.fitBounds(sgRouteLayer.getBounds(), { padding: [50, 50] });
                                    })
                                    .catch(function () {
                                        if (sgResult) sgResult.innerText = 'Error calculating route';
                                    });
                            })
                            .catch(function () {
                                if (sgResult) sgResult.innerText = 'Error finding location';
                            });
                    });
                }
            }
        } else {

            const form = document.querySelector('.map-search-form');
            const btn = document.getElementById('find-gym');
            const input = document.getElementById('location-input');
            const result = document.getElementById('result');
            const directionsBtn = document.getElementById('directions-btn');
            const gymImage = document.getElementById('gym-image');
            const gymTitle = document.querySelector('.gym-title');
            const gymAddress = document.querySelector('.gym-address');
            const gymResult = document.querySelector('.gym-result');
            const exploreBtn = document.getElementById('explore-btn');

            if (!form || !btn || !input || !result || !directionsBtn || !gymImage || !gymTitle || !gymAddress || !gymResult || !exploreBtn) return;

            function setExploreLink(gym) {
                const hasClubUrl = Boolean(gym.clubUrl && gym.clubUrl !== '#');

                exploreBtn.href = hasClubUrl ? gym.clubUrl : '#';
                exploreBtn.setAttribute('aria-disabled', hasClubUrl ? 'false' : 'true');
                exploreBtn.classList.toggle('is-disabled', !hasClubUrl);
            }

            function setGymCard(gym, metaText, directionsUrl) {
                gymTitle.innerText = gym.name;
                gymAddress.innerText = gym.address || '';
                gymImage.src = gym.image;
                gymImage.alt = `${gym.name} club exterior`;
                result.innerText = metaText;
                directionsBtn.href = directionsUrl;
                directionsBtn.innerText = gym.directionsLabel || 'Get Directions';
                gymResult.hidden = false;
                setExploreLink(gym);
                renderOtherClubs(gym);
            }

            function renderOtherClubs(closestGym) {
                const otherClubsSection = document.querySelector('.allclubs--map-result');
                if (!otherClubsSection) return;

                const row = otherClubsSection.querySelector('.allclubs__row');
                row.innerHTML = '';

                const isMobile = window.innerWidth <= 1000;
                const others = gyms.filter(g => g.name !== closestGym.name);
                others.forEach((gym) => {
                    const card = document.createElement('a');
                    card.href = gym.clubUrl;
                    const cardHeight = isMobile ? '120px' : window.innerWidth <= 2000 ? '240px' : '270px';
                    card.style.cssText = `display:block;position:relative;width:33.333%;height:${cardHeight};overflow:hidden;text-decoration:none;opacity:1;transform:none;`;
                    const fontSize = isMobile ? '12px' : '16px';
                    const padding = isMobile ? '10px' : '16px';
                    const arrowSize = isMobile ? '16' : '24';
                    card.innerHTML = `
                    <img src="${gym.cardImage}" alt="${gym.name}" style="width:100%;height:100%;object-fit:cover;display:block;">
                    <div style="position:absolute;bottom:0;left:0;right:0;padding:${padding};background:linear-gradient(to top,rgba(0,0,0,.6) 0,transparent 100%);display:flex;align-items:flex-end;justify-content:space-between;">
                        <span style="font-family:'heading',sans-serif;font-size:${fontSize};color:#fff;text-transform:uppercase;">${gym.name}</span>
                        <svg width="${arrowSize}" height="${arrowSize}" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                `;
                    row.appendChild(card);
                });

                otherClubsSection.hidden = false;
                otherClubsSection.style.opacity = '1';
                otherClubsSection.style.transform = 'none';
                row.style.opacity = '1';
                row.style.transform = 'none';
            }

            function buildDirectionsUrl(originLat, originLng, gym) {
                const isApple = /iPhone|iPad|Mac/i.test(navigator.userAgent);
                const destinationQuery = encodeURIComponent(gym.directionsAddress || gym.address || `${gym.lat},${gym.lng}`);

                if (typeof originLat !== 'number' || typeof originLng !== 'number') {
                    return isApple
                        ? `https://maps.apple.com/?daddr=${destinationQuery}&dirflg=d`
                        : `https://www.google.com/maps/dir/?api=1&destination=${destinationQuery}&travelmode=driving`;
                }

                return isApple
                    ? `https://maps.apple.com/?saddr=${originLat},${originLng}&daddr=${destinationQuery}&dirflg=d`
                    : `https://www.google.com/maps/dir/?api=1&origin=${originLat},${originLng}&destination=${destinationQuery}&travelmode=driving`;
            }

            function renderDefaultMarkers() {
                markersLayer.clearLayers();

                gyms.forEach(gym => {
                    markersLayer.addLayer(
                        L.marker([gym.lat, gym.lng], { icon: gymIcon }).bindPopup(gym.name)
                    );
                });
            }

            renderDefaultMarkers();

            function formatTime(minutes) {
                if (minutes < 60) return `${minutes} min`;
                const hours = Math.floor(minutes / 60);
                const mins = minutes % 60;
                return `${hours}h ${mins}m`;
            }

            form.addEventListener('submit', (event) => {
                event.preventDefault();

                const query = input.value.trim();
                if (!query) return;

                result.innerText = 'Finding nearest gym...';

                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {

                        if (!data.length) {
                            result.innerText = 'Location not found';
                            return;
                        }

                        const userLat = parseFloat(data[0].lat);
                        const userLng = parseFloat(data[0].lon);
                        let closest = null;
                        let shortest = Infinity;

                        gyms.forEach(gym => {
                            const dist = map.distance(
                                [userLat, userLng],
                                [gym.lat, gym.lng]
                            );

                            if (dist < shortest) {
                                shortest = dist;
                                closest = gym;
                            }
                        });

                        gymTitle.innerText = closest.name;
                        gymAddress.innerText = closest.address || '';
                        gymImage.src = closest.image;
                        gymImage.alt = `${closest.name} club exterior`;
                        result.innerText = 'Calculating travel times...';
                        setExploreLink(closest);

                        const driveUrl = `https://router.project-osrm.org/route/v1/driving/${userLng},${userLat};${closest.lng},${closest.lat}?overview=false`;
                        fetch(driveUrl)
                            .then(r => r.json())
                            .then((driveData) => {
                                if (!driveData.routes || !driveData.routes.length) {
                                    throw new Error('No route data returned');
                                }

                                const driveDurationMinutes = driveData.routes[0].duration / 60;
                                const driveDistanceMiles = driveData.routes[0].distance / 1609;
                                let driveBufferMinutes = 1;

                                if (driveDistanceMiles <= 3) {
                                    driveBufferMinutes = 3;
                                } else if (driveDistanceMiles <= 8) {
                                    driveBufferMinutes = 2;
                                }

                                const driveMinutes = Math.max(1, Math.round(driveDurationMinutes + driveBufferMinutes));
                                const walkMinutes = Math.max(1, Math.round((driveDistanceMiles / 3.1) * 60));

                                const driveText = formatTime(driveMinutes);
                                const walkText = formatTime(walkMinutes);
                                let metaText = `${driveText} drive`;

                                if (walkMinutes <= 40) {
                                    metaText = `${driveText} drive | ${walkText} walk`;
                                }

                                setGymCard(
                                    closest,
                                    metaText,
                                    buildDirectionsUrl(userLat, userLng, closest)
                                );
                            }).catch(() => {
                                result.innerText = 'Error calculating route';
                            });

                        markersLayer.clearLayers();

                        if (routeLayer) {
                            map.removeLayer(routeLayer);
                        }

                        const userCoordsArr = [userLat, userLng];
                        const gymCoordsArr = [closest.lat, closest.lng];

                        markersLayer.addLayer(
                            L.marker(userCoordsArr, { icon: userIcon }).bindPopup("You are here")
                        );

                        markersLayer.addLayer(
                            L.marker(gymCoordsArr, { icon: gymIcon }).bindPopup(closest.name)
                        );

                        fetch(`https://router.project-osrm.org/route/v1/driving/${userLng},${userLat};${closest.lng},${closest.lat}?overview=full&geometries=geojson`)
                            .then(res => res.json())
                            .then(data => {

                                const route = data.routes[0].geometry;

                                routeLayer = L.geoJSON(route, {
                                    style: {
                                        color: '#004BA6',
                                        weight: 5
                                    }
                                }).addTo(map);

                                map.fitBounds(routeLayer.getBounds(), {
                                    padding: [50, 50]
                                });

                            });

                    })
                    .catch(() => {
                        result.innerText = 'Error finding location';
                    });

            });
        }
    } // end map block

    const statCounters = document.querySelectorAll('.stat-value');

    if (statCounters.length) {

        const animateStatCounter = (el) => {
            const target = +el.getAttribute('data-target');
            const duration = 1900;
            const startTime = performance.now();

            const update = (currentTime) => {
                const progress = Math.min((currentTime - startTime) / duration, 1);
                const value = Math.floor(progress * target);
                el.textContent = value;

                if (progress < 1) {
                    requestAnimationFrame(update);
                } else {
                    el.textContent = target;
                }
            };

            requestAnimationFrame(update);
        };

        const statObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStatCounter(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        statCounters.forEach(counter => {
            statObserver.observe(counter);
        });
    }

    // History text — word-by-word scroll reveal
    var historyText = document.querySelector('.history-text__content');
    if (historyText) {
        var rawText = historyText.textContent.trim();
        historyText.innerHTML = rawText.split(/\s+/).map(function (word) {
            return '<span class="word">' + word + '</span>';
        }).join(' ');

        var words = historyText.querySelectorAll('.word');
        var historyDone = false;

        function revealWords() {
            if (historyDone) return;

            var rect = historyText.getBoundingClientRect();
            var windowH = window.innerHeight;
            var start = windowH;
            var end = windowH * 0.4;
            var progress = (start - rect.top) / (start - end);
            progress = Math.max(0, Math.min(1, progress));

            var revealCount = Math.round(progress * words.length);
            words.forEach(function (word, i) {
                if (i < revealCount) {
                    word.classList.add('visible');
                } else {
                    word.classList.remove('visible');
                }
            });

            if (progress >= 1) {
                historyDone = true;
            }
        }

        window.addEventListener('scroll', revealWords, { passive: true });
        window.addEventListener('resize', revealWords, { passive: true });
    }

    var historySubtitle = document.querySelector('.history-text__subtitle');
    if (historySubtitle) {
        var subtitleDone = false;

        function checkSubtitle() {
            if (subtitleDone) return;

            var rect = historySubtitle.getBoundingClientRect();
            if (rect.top < window.innerHeight * 0.75) {
                historySubtitle.classList.add('visible');
                subtitleDone = true;
            }
        }

        window.addEventListener('scroll', checkSubtitle, { passive: true });
    }

    var freeTrialForm = document.getElementById('freeTrialForm');
    var freeTrialThankYou = document.getElementById('freeTrialThankYou');

    if (freeTrialForm && freeTrialThankYou) {

        var phoneInput = freeTrialForm.querySelector('[name="phone"]');

        // Allow only numbers and a leading +
        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                this.value = this.value.replace(/(?!^\+)[^\d]/g, '');
            });
        }

        freeTrialForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var name = freeTrialForm.querySelector('[name="name"]').value.trim();
            var email = freeTrialForm.querySelector('[name="email"]').value.trim();
            var phone = freeTrialForm.querySelector('[name="phone"]').value.trim();
            var marketing = freeTrialForm.querySelector('[name="marketing"]').checked;

            // Validation
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var phoneRegex = /^(\+44|0)7\d{9}$/;

            if (name.length < 3) {
                alert('Please enter your full name (minimum 3 characters).');
                return;
            }

            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }

            if (!phoneRegex.test(phone)) {
                alert('Please enter a valid UK mobile number starting with 07 or +44.');
                return;
            }

            var formData = new FormData();
            formData.append('action', 'free_trial_submit');
            formData.append('nonce', typeof unityAjax !== 'undefined' ? unityAjax.nonce : '');
            formData.append('name', name);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('marketing', marketing ? 'true' : 'false');

            var ajaxUrl = typeof unityAjax !== 'undefined'
                ? unityAjax.url
                : '/wp-admin/admin-ajax.php';

            fetch(ajaxUrl, {
                method: 'POST',
                body: formData
            })
                .then(function () {
                    var content = document.querySelector('.free-trial__content');
                    var textBlock = document.querySelector('.free-trial__text');
                    var subtitle = document.querySelector('.free-trial__subtitle');

                    if (textBlock) textBlock.classList.add('is-hidden');
                    if (subtitle) subtitle.classList.add('is-hidden');

                    freeTrialForm.classList.add('is-hidden');

                    if (content) {
                        content.classList.add('is-submitted');
                    }

                    setTimeout(function () {
                        freeTrialThankYou.classList.add('is-visible');
                    }, 400);
                })
                .catch(function () {
                    var content = document.querySelector('.free-trial__content');
                    var textBlock = document.querySelector('.free-trial__text');
                    var subtitle = document.querySelector('.free-trial__subtitle');

                    if (textBlock) textBlock.classList.add('is-hidden');
                    if (subtitle) subtitle.classList.add('is-hidden');

                    freeTrialForm.classList.add('is-hidden');

                    if (content) {
                        content.classList.add('is-submitted');
                    }

                    setTimeout(function () {
                        freeTrialThankYou.classList.add('is-visible');
                    }, 400);
                });
        });
    }


    // Pass popup
    var passPopup = document.getElementById('passPopup');
    if (passPopup) {
        var passLinks = document.querySelectorAll('.js-pass-popup');
        var passClose = passPopup.querySelector('.pass-popup__close');
        var passOverlay = passPopup.querySelector('.pass-popup__overlay');

        passLinks.forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                var scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                document.body.style.overflow = 'hidden';
                document.body.style.paddingRight = scrollbarWidth + 'px';
                passPopup.classList.add('is-active');
            });
        });

        function closePassPopup() {
            passPopup.classList.remove('is-active');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }

        if (passClose) passClose.addEventListener('click', closePassPopup);
        if (passOverlay) passOverlay.addEventListener('click', closePassPopup);
    }

    // ── Tour Popup ──
    var tourPopup = document.getElementById('tourPopup');
    if (tourPopup) {
        var tourOverlay = tourPopup.querySelector('.tour-popup__overlay');
        var tourCloseBtn = tourPopup.querySelector('.tour-popup__close');
        var tourSteps = tourPopup.querySelectorAll('.tour-popup__step');
        var tourProgressBar = tourPopup.querySelector('.tour-popup__progress-bar');
        var tourTotalSteps = 2;
        var tourCurrentStep = 1;

        function openTourPopup() {
            tourPopup.classList.add('is-active');
            tourCurrentStep = 1;
            showTourStep(1);
        }

        function closeTourPopup() {
            tourPopup.classList.remove('is-active');
            // Reset success state
            var content = tourPopup.querySelector('.tour-popup__content');
            var success = tourPopup.querySelector('.tour-popup__success');
            content.classList.remove('is-hidden');
            content.style.display = '';
            success.classList.remove('is-visible');
        }

        function showTourStep(n) {
            tourCurrentStep = n;
            tourSteps.forEach(function (s) { s.classList.toggle('active', parseInt(s.dataset.step) === n); });
            tourProgressBar.style.width = (n / tourTotalSteps * 100) + '%';
        }

        // Open triggers
        document.querySelectorAll('.request-tour-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) { e.preventDefault(); openTourPopup(); });
        });

        // Close triggers
        tourOverlay.addEventListener('click', closeTourPopup);
        tourCloseBtn.addEventListener('click', closeTourPopup);
        tourPopup.querySelectorAll('[data-tour-close]').forEach(function (b) { b.addEventListener('click', closeTourPopup); });

        // Step navigation with validation
        function markField(el, isValid) {
            if (isValid) {
                el.classList.remove('tour-error');
            } else {
                el.classList.add('tour-error');
            }
        }

        function validateStep(step) {
            var valid = true;
            if (step === 1) {
                var nameEl = document.getElementById('tour-name');
                var emailEl = document.getElementById('tour-email');
                var phoneEl = document.getElementById('tour-phone');
                if (!nameEl.value.trim()) { markField(nameEl, false); valid = false; } else { markField(nameEl, true); }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailEl.value.trim())) { markField(emailEl, false); valid = false; } else { markField(emailEl, true); }
                if (!phoneEl.value.trim()) { markField(phoneEl, false); valid = false; } else { markField(phoneEl, true); }
            } else if (step === 2) {
                var locationDropdown = document.getElementById('tourLocationDropdown');
                var locationVal = document.getElementById('tour-location').value;
                var dateEl = document.getElementById('tour-date');
                var timeDropdown = document.getElementById('tourTimeDropdown');
                var timeVal = document.getElementById('tour-time').value;
                var consentEl = document.getElementById('tour-consent');
                if (!locationVal) { markField(locationDropdown, false); valid = false; } else { markField(locationDropdown, true); }
                if (!dateEl.value) { markField(dateEl, false); valid = false; } else { markField(dateEl, true); }
                if (!timeVal) { markField(timeDropdown, false); valid = false; } else { markField(timeDropdown, true); }
                if (!consentEl || !consentEl.checked) { if (consentEl) markField(consentEl, false); valid = false; } else { if (consentEl) markField(consentEl, true); }
            }
            return valid;
        }

        // Phone: numbers only
        var phoneInput = document.getElementById('tour-phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }

        tourPopup.querySelectorAll('[data-tour-next]').forEach(function (b) {
            b.addEventListener('click', function () {
                if (validateStep(tourCurrentStep)) {
                    showTourStep(tourCurrentStep + 1);
                }
            });
        });
        tourPopup.querySelectorAll('[data-tour-back]').forEach(function (b) { b.addEventListener('click', function () { showTourStep(tourCurrentStep - 1); }); });

        // Submit
        tourPopup.querySelectorAll('[data-tour-submit]').forEach(function (b) {
            b.addEventListener('click', function () {
                if (!validateStep(2)) return;

                var submitBtn = b;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';

                var payload = {
                    firstName: document.getElementById('tour-name').value.trim(),
                    email: document.getElementById('tour-email').value.trim(),
                    phone: document.getElementById('tour-phone').value.trim(),
                    location: document.getElementById('tour-location').value,
                    tourDate: document.getElementById('tour-date').value,
                    tourTime: document.getElementById('tour-time').value,
                    consent: !!document.getElementById('tour-consent') && document.getElementById('tour-consent').checked
                };

                fetch('/wp-content/themes/Unity/create-tour-contact.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                })
                    .then(function (res) {
                        return res.json().catch(function () { return {}; }).then(function (data) {
                            return { ok: res.ok && data && data.success === true, status: res.status, data: data || {} };
                        });
                    })
                    .then(function (r) {
                        if (r.ok) {
                            var content = tourPopup.querySelector('.tour-popup__content');
                            var success = tourPopup.querySelector('.tour-popup__success');
                            content.classList.add('is-hidden');
                            setTimeout(function () {
                                content.style.display = 'none';
                                success.classList.add('is-visible');
                            }, 300);
                            return;
                        }

                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Request Tour';

                        if (r.status === 409) {
                            // Slot was taken by someone else - refresh the available times
                            markField(document.getElementById('tourTimeDropdown'), false);
                            document.getElementById('tour-date').dispatchEvent(new Event('change'));
                            alert('Sorry, that time has just been booked. Please choose another time.');
                        } else if (r.data.error === 'Invalid email format' || r.data.error === 'Email domain does not exist') {
                            showTourStep(1);
                            markField(document.getElementById('tour-email'), false);
                            alert('Please check your email address, it doesn\'t look quite right.');
                        } else {
                            alert('Sorry, your tour request could not be sent. Please try again.');
                        }
                    })
                    .catch(function () {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Request Tour';
                        alert('Something went wrong. Please try again.');
                    });
            });
        });
    }

    // Custom dropdowns
    document.querySelectorAll('.tour-dropdown').forEach(function (dropdown) {
        var selected = dropdown.querySelector('.tour-dropdown__selected');
        var optionsList = dropdown.querySelector('.tour-dropdown__options');
        var options = dropdown.querySelectorAll('.tour-dropdown__options li');
        var hiddenInput = dropdown.querySelector('input[type="hidden"]');

        function positionDropdown() {
            var rect = selected.getBoundingClientRect();
            optionsList.style.top = rect.bottom + 'px';
            optionsList.style.left = rect.left + 'px';
            optionsList.style.width = rect.width + 'px';
        }

        selected.addEventListener('click', function (e) {
            e.stopPropagation();
            document.querySelectorAll('.tour-dropdown.is-open').forEach(function (d) {
                if (d !== dropdown) d.classList.remove('is-open');
            });
            if (!dropdown.classList.contains('is-open')) {
                positionDropdown();
            }
            dropdown.classList.toggle('is-open');
        });

        options.forEach(function (opt) {
            opt.addEventListener('click', function (e) {
                e.stopPropagation();
                selected.textContent = this.textContent;
                selected.classList.remove('is-placeholder');
                hiddenInput.value = this.dataset.value;
                options.forEach(function (o) { o.classList.remove('is-selected'); });
                this.classList.add('is-selected');
                dropdown.classList.remove('is-open');
                // Trigger change listeners (e.g. booked-slot fetcher)
                var ev = new Event('change', { bubbles: true });
                hiddenInput.dispatchEvent(ev);
            });
        });

        // Prevent scroll inside dropdown from scrolling the page (incl. Lenis)
        optionsList.addEventListener('wheel', function (e) {
            e.stopPropagation();
            var maxScroll = optionsList.scrollHeight - optionsList.clientHeight;
            if ((e.deltaY < 0 && optionsList.scrollTop <= 0) || (e.deltaY > 0 && optionsList.scrollTop >= maxScroll)) {
                e.preventDefault();
            }
        }, { passive: false });

        optionsList.addEventListener('touchmove', function (e) {
            e.stopPropagation();
        }, { passive: false });
    });

    document.addEventListener('click', function () {
        document.querySelectorAll('.tour-dropdown.is-open').forEach(function (d) {
            d.classList.remove('is-open');
        });
    });

    // Default date to today & filter past times + already-booked slots
    var tourDateInput = document.getElementById('tour-date');
    var tourTimeDropdown = document.getElementById('tourTimeDropdown');
    var tourLocationInput = document.getElementById('tour-location');
    if (tourDateInput && tourTimeDropdown) {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        var todayStr = yyyy + '-' + mm + '-' + dd;
        tourDateInput.value = todayStr;
        tourDateInput.setAttribute('min', todayStr);

        var bookedTimes = [];

        function filterTimes() {
            var selDateStr = tourDateInput.value;
            var isToday = selDateStr === todayStr;
            var selDate = selDateStr ? new Date(selDateStr + 'T00:00:00') : null;
            var day = selDate ? selDate.getDay() : null; // 0 = Sun, 6 = Sat

            // Define manned hours in minutes
            var weekdayStart = 6 * 60; // 06:00
            var weekdayEnd = 21 * 60 + 45; // 21:45
            var weekendStart = 8 * 60; // 08:00
            var weekendEnd = 15 * 60 + 45; // 15:45

            var allowedStart = weekdayStart;
            var allowedEnd = weekdayEnd;
            if (day === 0 || day === 6) { // weekend
                allowedStart = weekendStart;
                allowedEnd = weekendEnd;
            }

            var now = new Date();
            var nowMins = now.getHours() * 60 + now.getMinutes();

            var timeOptions = tourTimeDropdown.querySelectorAll('.tour-dropdown__options li');
            var hiddenInput = tourTimeDropdown.querySelector('input[type="hidden"]');
            var selectedEl = tourTimeDropdown.querySelector('.tour-dropdown__selected');

            timeOptions.forEach(function (li) {
                var parts = li.dataset.value.split(':');
                var mins = parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);

                // Hide if outside allowed manned hours
                var hide = (mins < allowedStart) || (mins > allowedEnd);

                // Additionally hide past times if selecting today
                if (isToday && mins <= nowMins) hide = true;

                // Hide already-booked slots
                if (bookedTimes.indexOf(li.dataset.value) !== -1) hide = true;

                if (hide) {
                    li.classList.add('is-hidden');
                    if (li.classList.contains('is-selected')) {
                        li.classList.remove('is-selected');
                        hiddenInput.value = '';
                        selectedEl.textContent = selectedEl.dataset.placeholder;
                        selectedEl.classList.add('is-placeholder');
                    }
                } else {
                    li.classList.remove('is-hidden');
                }
            });
        }

        function fetchBookedSlots() {
            var date = tourDateInput.value;
            var location = tourLocationInput ? tourLocationInput.value : '';
            if (!date || !location) {
                bookedTimes = [];
                filterTimes();
                return;
            }
            fetch('/wp-content/themes/Unity/create-tour-contact.php?action=bookedSlots&date=' + encodeURIComponent(date) + '&location=' + encodeURIComponent(location))
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    bookedTimes = Array.isArray(data.booked) ? data.booked : [];
                    filterTimes();
                })
                .catch(function () {
                    bookedTimes = [];
                    filterTimes();
                });
        }

        filterTimes();
        fetchBookedSlots();
        tourDateInput.addEventListener('change', function () {
            filterTimes();
            fetchBookedSlots();
        });
        if (tourLocationInput) {
            tourLocationInput.addEventListener('change', fetchBookedSlots);
        }
    }

});


