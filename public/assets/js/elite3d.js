/**
 * ÉLITE BUSINESS — MOTEUR 3D & ANIMATIONS VITRINE SONORA-BLUE
 * - Ondes lumineuses 3D fluides en temps réel (Canvas) dans le Hero & la section Précision
 * - Carrousel Hero 3D plein écran (01/05, flèches ← →, parallaxe 3D souris + Modale WebGL 360°)
 * - Showroom Studio Clair avec sélecteur de pastilles circulaires (façon vidéo)
 * - Visionneuse 3D 360° interactive sur chaque fiche produit
 * - Effet 3D Perspective Tilt sur toutes les cartes produits (.card-3d)
 */

(function () {
    'use strict';

    /* =========================================================================
       1. ONDES LUMINEUSES 3D FLUIDES (STYLE VIDÉO SONORA EN BLEU ÉLITE)
       ========================================================================= */
    function initWaveCanvas(canvasId, options = {}) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        const strands = options.strands || 18;
        const ampScale = options.amplitude || 1.0;
        let width = 0;
        let height = 0;
        let mouseY = 0.5;
        let targetMouseY = 0.5;

        function resize() {
            const parent = canvas.parentElement;
            width = parent ? parent.clientWidth : window.innerWidth;
            height = parent ? parent.clientHeight : 600;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        resize();
        window.addEventListener('resize', resize);

        canvas.parentElement?.addEventListener('mousemove', (e) => {
            const rect = canvas.getBoundingClientRect();
            targetMouseY = (e.clientY - rect.top) / Math.max(1, rect.height);
        });

        let phase = 0;
        function draw() {
            requestAnimationFrame(draw);
            phase += 0.014;
            mouseY += (targetMouseY - mouseY) * 0.05;

            ctx.clearRect(0, 0, width, height);

            const centerY = height * (0.52 + (mouseY - 0.5) * 0.12);

            for (let s = 0; s < strands; s++) {
                const ratio = s / (strands - 1);
                const offset = (ratio - 0.5) * 145 * ampScale;
                const alpha = 0.08 + Math.sin(ratio * Math.PI) * 0.38;

                const grad = ctx.createLinearGradient(0, 0, width, 0);
                grad.addColorStop(0, `rgba(56, 189, 248, 0)`);
                grad.addColorStop(0.25, `rgba(56, 189, 248, ${alpha.toFixed(3)})`);
                grad.addColorStop(0.55, `rgba(186, 230, 253, ${(alpha * 1.35).toFixed(3)})`);
                grad.addColorStop(0.82, `rgba(59, 130, 246, ${alpha.toFixed(3)})`);
                grad.addColorStop(1, `rgba(56, 189, 248, 0)`);

                ctx.beginPath();
                ctx.strokeStyle = grad;
                ctx.lineWidth = s % 4 === 0 ? 1.5 : 0.9;

                const step = Math.max(10, Math.floor(width / 90));
                for (let x = 0; x <= width + step; x += step) {
                    const nx = x / Math.max(1, width);
                    const envelope = Math.sin(nx * Math.PI);
                    const wave1 = Math.sin(nx * 5.2 - phase + ratio * 1.8) * (62 * ampScale) * envelope;
                    const wave2 = Math.cos(nx * 8.4 + phase * 0.85 - ratio * 2.4) * (24 * ampScale) * envelope;
                    const y = centerY + offset * envelope + wave1 + wave2;
                    if (x === 0) ctx.moveTo(x, y);
                    else ctx.lineTo(x, y);
                }
                ctx.stroke();
            }
        }
        draw();
    }

    /* =========================================================================
       2. EFFET 3D TILT PERSPECTIVE SUR TOUTES LES CARTES (.card-3d)
       ========================================================================= */
    function init3DCards() {
        const cards = document.querySelectorAll('.card-3d');
        cards.forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const px = (x / rect.width) - 0.5;
                const py = (y / rect.height) - 0.5;

                card.style.transform = `perspective(1000px) rotateX(${(-py * 14).toFixed(2)}deg) rotateY(${(px * 14).toFixed(2)}deg) translateY(-4px)`;
                card.style.setProperty('--mx', `${(x / rect.width) * 100}%`);
                card.style.setProperty('--my', `${(y / rect.height) * 100}%`);
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)';
            });
        });
    }

    /* =========================================================================
       3. SCÈNE WEBGL THREE.JS 360° (MODALE HERO & FICHE PRODUIT)
       ========================================================================= */
    function createProductStage3D(container, items) {
        if (!container || typeof THREE === 'undefined' || !items || !items.length) return null;

        const width = container.clientWidth || 520;
        const height = container.clientHeight || 440;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 100);
        camera.position.set(0, 1.05, 5.1);
        camera.lookAt(0, 0.15, 0);

        let renderer;
        try {
            renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
        } catch (err) {
            return null;
        }
        renderer.setSize(width, height);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.18;

        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        scene.add(new THREE.AmbientLight(0xdbeafe, 0.95));

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.7);
        keyLight.position.set(4, 6, 5);
        scene.add(keyLight);

        const blueRimLight = new THREE.PointLight(0x38bdf8, 5.0, 18);
        blueRimLight.position.set(-3.5, 2.2, 2.8);
        scene.add(blueRimLight);

        const royalFillLight = new THREE.PointLight(0x2563eb, 4.2, 18);
        royalFillLight.position.set(3.5, -1.2, -2.5);
        scene.add(royalFillLight);

        const stageGroup = new THREE.Group();
        scene.add(stageGroup);

        // Showroom pedestal
        const pedestal = new THREE.Mesh(
            new THREE.CylinderGeometry(1.45, 1.68, 0.22, 64),
            new THREE.MeshStandardMaterial({ color: 0x071235, metalness: 0.88, roughness: 0.18 })
        );
        pedestal.position.y = -1.35;
        stageGroup.add(pedestal);

        const neonRing = new THREE.Mesh(
            new THREE.TorusGeometry(1.52, 0.032, 16, 80),
            new THREE.MeshBasicMaterial({ color: 0x38bdf8 })
        );
        neonRing.rotation.x = Math.PI / 2;
        neonRing.position.y = -1.22;
        stageGroup.add(neonRing);

        const outerRing = new THREE.Mesh(
            new THREE.TorusGeometry(1.94, 0.012, 12, 96),
            new THREE.MeshBasicMaterial({ color: 0x7dd3fc, transparent: true, opacity: 0.4 })
        );
        outerRing.rotation.x = Math.PI / 2;
        outerRing.position.y = -1.34;
        stageGroup.add(outerRing);

        // Ambient particles
        const pCount = 70;
        const pPos = new Float32Array(pCount * 3);
        for (let i = 0; i < pCount; i++) {
            const a = Math.random() * Math.PI * 2;
            const r = 1.6 + Math.random() * 2.2;
            pPos[i * 3] = Math.cos(a) * r;
            pPos[i * 3 + 1] = (Math.random() - 0.45) * 3.4;
            pPos[i * 3 + 2] = Math.sin(a) * r;
        }
        const pGeo = new THREE.BufferGeometry();
        pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
        const particles = new THREE.Points(
            pGeo,
            new THREE.PointsMaterial({ color: 0xbae6fd, size: 0.045, transparent: true, opacity: 0.7 })
        );
        scene.add(particles);

        // True Floating 3D Volumetric Cutout (Multi-layer transparent PNG depth stack — ZERO square box or background!)
        const displayGroup = new THREE.Group();
        displayGroup.position.y = 0.25;
        stageGroup.add(displayGroup);

        const textureLoader = new THREE.TextureLoader();
        const layerCount = 9;
        const totalDepth = 0.16;
        const layerMaterials = [];

        for (let i = 0; i < layerCount; i++) {
            const zOffset = -totalDepth / 2 + (i / (layerCount - 1)) * totalDepth;
            const isOuter = (i === 0 || i === layerCount - 1);
            const mat = new THREE.MeshStandardMaterial({
                color: isOuter ? 0xffffff : 0xbae6fd,
                transparent: true,
                alphaTest: 0.15,
                side: THREE.DoubleSide,
                metalness: isOuter ? 0.12 : 0.65,
                roughness: isOuter ? 0.24 : 0.35
            });
            layerMaterials.push(mat);

            const plane = new THREE.Mesh(new THREE.PlaneGeometry(2.55, 2.55), mat);
            plane.position.z = zOffset;
            displayGroup.add(plane);
        }

        const orbitRing = new THREE.Mesh(
            new THREE.TorusGeometry(1.62, 0.014, 16, 80),
            new THREE.MeshStandardMaterial({ color: 0x7dd3fc, metalness: 0.9, roughness: 0.1, transparent: true, opacity: 0.45 })
        );
        orbitRing.rotation.x = 1.15;
        orbitRing.rotation.y = 0.4;
        displayGroup.add(orbitRing);

        let targetVelY = 0;
        function setItem(indexOrUrl) {
            const url = typeof indexOrUrl === 'string'
                ? indexOrUrl
                : (items[indexOrUrl]?.image || items[0]?.image);
            if (!url) return;
            textureLoader.load(url, (tex) => {
                tex.colorSpace = THREE.SRGBColorSpace;
                layerMaterials.forEach((m) => {
                    m.map = tex;
                    m.needsUpdate = true;
                });
            });
            targetVelY = 0.14;
        }
        setItem(0);

        let isDragging = false;
        let prevX = 0;
        let prevY = 0;
        let autoRotate = true;
        let currentZoom = 5.1;

        const dom = renderer.domElement;
        dom.style.cursor = 'grab';

        const onDown = (cx, cy) => { isDragging = true; prevX = cx; prevY = cy; dom.style.cursor = 'grabbing'; };
        const onMove = (cx, cy) => {
            if (!isDragging) return;
            displayGroup.rotation.y += (cx - prevX) * 0.011;
            displayGroup.rotation.x = Math.max(-0.55, Math.min(0.55, displayGroup.rotation.x + (cy - prevY) * 0.008));
            prevX = cx; prevY = cy;
        };
        const onUp = () => { isDragging = false; dom.style.cursor = 'grab'; };

        dom.addEventListener('mousedown', (e) => onDown(e.clientX, e.clientY));
        window.addEventListener('mousemove', (e) => onMove(e.clientX, e.clientY));
        window.addEventListener('mouseup', onUp);
        dom.addEventListener('touchstart', (e) => { if (e.touches.length === 1) onDown(e.touches[0].clientX, e.touches[0].clientY); }, { passive: true });
        window.addEventListener('touchmove', (e) => { if (isDragging && e.touches.length === 1) onMove(e.touches[0].clientX, e.touches[0].clientY); }, { passive: true });
        window.addEventListener('touchend', onUp);

        const onResize = () => {
            const w = container.clientWidth;
            const h = container.clientHeight;
            if (!w || !h) return;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        };
        window.addEventListener('resize', onResize);

        const clock = new THREE.Clock();
        let rafId = null;

        function animate() {
            rafId = requestAnimationFrame(animate);
            const t = clock.getElapsedTime();
            displayGroup.position.y = 0.25 + Math.sin(t * 1.9) * 0.1;
            if (!isDragging) {
                if (autoRotate) displayGroup.rotation.y += 0.0055 + targetVelY;
                else if (Math.abs(targetVelY) > 0.0005) displayGroup.rotation.y += targetVelY;
                targetVelY *= 0.92;
                displayGroup.rotation.x *= 0.96;
            }
            orbitRing.rotation.z = t * 0.35;
            outerRing.rotation.z = -t * 0.18;
            particles.rotation.y = t * 0.06;
            camera.position.z += (currentZoom - camera.position.z) * 0.08;
            renderer.render(scene, camera);
        }
        animate();

        return {
            setItem,
            toggleAutoRotate() { autoRotate = !autoRotate; return autoRotate; },
            zoomIn() { currentZoom = Math.max(3.6, currentZoom - 0.55); },
            zoomOut() { currentZoom = Math.min(6.8, currentZoom + 0.55); },
            resetView() { displayGroup.rotation.set(0, 0, 0); currentZoom = 5.1; autoRotate = true; },
            resize: onResize,
            destroy() { if (rafId) cancelAnimationFrame(rafId); renderer.dispose(); }
        };
    }

    /* =========================================================================
       4. HERO CARROUSEL 3D PLEIN ÉCRAN (STYLE SONORA 01/05 + ← → + MODALE 3D)
       ========================================================================= */
    function initSonoraHero() {
        const heroSection = document.getElementById('sonora-hero');
        if (!heroSection) return;

        let items = [];
        try { items = JSON.parse(heroSection.dataset.items || '[]'); } catch (e) { return; }
        if (!items.length) return;

        const imgEl = document.getElementById('hero-main-img');
        const imgWrap = document.getElementById('hero-3d-parallax');
        const counterEl = document.getElementById('hero-counter');
        const catEl = document.getElementById('hero-item-cat');
        const nameEl = document.getElementById('hero-item-name');
        const priceEl = document.getElementById('hero-item-price');
        const linkEl = document.getElementById('hero-item-link');
        const prevBtn = document.getElementById('hero-prev-btn');
        const nextBtn = document.getElementById('hero-next-btn');

        let currentIdx = 0;

        function pad2(n) { return String(n).padStart(2, '0'); }

        function renderSlide(idx) {
            currentIdx = (idx + items.length) % items.length;
            const item = items[currentIdx];

            if (imgEl) {
                imgEl.style.opacity = '0';
                imgEl.style.transform = 'scale(0.92) rotateY(16deg)';
                setTimeout(() => {
                    imgEl.src = item.image;
                    imgEl.alt = item.name;
                    imgEl.style.opacity = '1';
                    imgEl.style.transform = 'scale(1) rotateY(0deg)';
                }, 170);
            }
            if (counterEl) counterEl.textContent = `${pad2(currentIdx + 1)} / ${pad2(items.length)}`;
            if (catEl) catEl.textContent = item.category;
            if (nameEl) nameEl.textContent = item.name;
            if (priceEl) priceEl.textContent = item.price;
            if (linkEl) linkEl.href = item.url;
        }

        prevBtn?.addEventListener('click', () => renderSlide(currentIdx - 1));
        nextBtn?.addEventListener('click', () => renderSlide(currentIdx + 1));

        // 3D mouse parallax on the giant hero floating product
        if (imgWrap) {
            heroSection.addEventListener('mousemove', (e) => {
                const rect = heroSection.getBoundingClientRect();
                const px = ((e.clientX - rect.left) / rect.width) - 0.5;
                const py = ((e.clientY - rect.top) / rect.height) - 0.5;
                imgWrap.style.transform = `perspective(1200px) rotateY(${(px * 22).toFixed(2)}deg) rotateX(${(-py * 16).toFixed(2)}deg)`;
            });
            heroSection.addEventListener('mouseleave', () => {
                imgWrap.style.transform = 'perspective(1200px) rotateY(0deg) rotateX(0deg)';
            });
        }

        // Fullscreen Interactive 3D Modal ("Explorer en 3D ↗")
        const openModalBtn = document.getElementById('btn-open-hero-3d-modal');
        const modal = document.getElementById('hero-3d-modal');
        const closeModalBtn = document.getElementById('btn-close-hero-3d-modal');
        const modalStage = document.getElementById('hero-3d-modal-stage');
        const modalTitle = document.getElementById('hero-3d-modal-title');
        const modalPrice = document.getElementById('hero-3d-modal-price');
        const modalLink = document.getElementById('hero-3d-modal-link');
        let modalApi = null;

        function open3DModal() {
            if (!modal || !modalStage) return;
            const item = items[currentIdx];
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';

            if (modalTitle) modalTitle.textContent = item.name;
            if (modalPrice) modalPrice.textContent = item.price;
            if (modalLink) modalLink.href = item.url;

            if (!modalApi) {
                modalApi = createProductStage3D(modalStage, items);
            } else {
                modalApi.resize();
            }
            modalApi?.setItem(item.image);
        }

        function close3DModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        openModalBtn?.addEventListener('click', open3DModal);
        closeModalBtn?.addEventListener('click', close3DModal);
        modal?.addEventListener('click', (e) => { if (e.target === modal) close3DModal(); });
        window.addEventListener('keydown', (e) => { if (e.key === 'Escape') close3DModal(); });
    }

    /* =========================================================================
       5. SHOWROOM STUDIO CLAIR AVEC PASTILLES (STYLE FRAMES 00:06-00:07)
       ========================================================================= */
    function initLightStudioShowroom() {
        const section = document.getElementById('light-studio-showroom');
        if (!section) return;

        let items = [];
        try { items = JSON.parse(section.dataset.items || '[]'); } catch (e) { return; }
        if (!items.length) return;

        const imgEl = document.getElementById('studio-main-img');
        const bgWordEl = document.getElementById('studio-bg-word');
        const titleEl = document.getElementById('studio-item-title');
        const priceEl = document.getElementById('studio-item-price');
        const linkEl = document.getElementById('studio-item-link');
        const cartBtn = document.getElementById('studio-item-cart');
        const swatches = document.querySelectorAll('.studio-swatch-btn');
        const prevBtn = document.getElementById('studio-prev-btn');
        const nextBtn = document.getElementById('studio-next-btn');

        let idx = 0;

        function activate(newIdx) {
            idx = (newIdx + items.length) % items.length;
            const item = items[idx];

            if (imgEl) {
                imgEl.style.opacity = '0';
                imgEl.style.transform = 'translateY(14px) scale(0.94)';
                setTimeout(() => {
                    imgEl.src = item.image;
                    imgEl.alt = item.name;
                    imgEl.style.opacity = '1';
                    imgEl.style.transform = 'translateY(0) scale(1)';
                }, 160);
            }

            if (bgWordEl) bgWordEl.textContent = item.shortWord || 'ÉLITE';
            if (titleEl) titleEl.textContent = item.name;
            if (priceEl) priceEl.textContent = item.price;
            if (linkEl) linkEl.href = item.url;
            if (cartBtn && item.id) cartBtn.dataset.productId = item.id;

            swatches.forEach((btn, i) => {
                const ring = btn.querySelector('.swatch-ring');
                const label = btn.querySelector('.swatch-label');
                if (i === idx) {
                    ring?.classList.add('ring-2', 'ring-[#38a8ff]', 'ring-offset-2', 'ring-offset-[#041038]', 'scale-110');
                    ring?.classList.remove('opacity-75');
                    label?.classList.add('text-white', 'font-bold');
                    label?.classList.remove('text-blue-200/70');
                } else {
                    ring?.classList.remove('ring-2', 'ring-[#38a8ff]', 'ring-offset-2', 'ring-offset-[#041038]', 'scale-110');
                    ring?.classList.add('opacity-75');
                    label?.classList.remove('text-white', 'font-bold');
                    label?.classList.add('text-blue-200/70');
                }
            });
        }

        swatches.forEach((btn, i) => btn.addEventListener('click', () => activate(i)));
        prevBtn?.addEventListener('click', () => activate(idx - 1));
        nextBtn?.addEventListener('click', () => activate(idx + 1));
    }

    /* =========================================================================
       6. VISIONNEUSE 3D SUR FICHE PRODUIT (/produit/{slug})
       ========================================================================= */
    function initProductDetail3D() {
        const toggleBtn = document.getElementById('btn-toggle-3d-view');
        const stage3d = document.getElementById('product-3d-stage');
        const imgBox = document.getElementById('product-2d-stage');
        const controls3d = document.getElementById('product-3d-controls');
        if (!toggleBtn || !stage3d || !imgBox) return;

        let stageApi = null;
        let is3D = false;

        toggleBtn.addEventListener('click', () => {
            is3D = !is3D;
            if (is3D) {
                imgBox.classList.add('hidden');
                stage3d.classList.remove('hidden');
                if (controls3d) controls3d.classList.remove('hidden');
                toggleBtn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><span>Vue Photo HD</span>`;
                if (!stageApi) {
                    const imgUrl = stage3d.dataset.image || '';
                    stageApi = createProductStage3D(stage3d, [{ image: imgUrl }]);
                } else {
                    stageApi.resize();
                }
            } else {
                stage3d.classList.add('hidden');
                if (controls3d) controls3d.classList.add('hidden');
                imgBox.classList.remove('hidden');
                toggleBtn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg><span>Vue 3D 360°</span>`;
            }
        });

        document.getElementById('btn-3d-zoom-in')?.addEventListener('click', () => stageApi?.zoomIn());
        document.getElementById('btn-3d-zoom-out')?.addEventListener('click', () => stageApi?.zoomOut());
        document.getElementById('btn-3d-reset')?.addEventListener('click', () => stageApi?.resetView());
        document.getElementById('btn-3d-spin')?.addEventListener('click', (e) => {
            if (!stageApi) return;
            const spinning = stageApi.toggleAutoRotate();
            e.currentTarget.classList.toggle('bg-sky-500', spinning);
            e.currentTarget.classList.toggle('text-white', spinning);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initWaveCanvas('hero-waves-canvas', { strands: 20, amplitude: 1.05 });
        initWaveCanvas('precision-waves-canvas', { strands: 16, amplitude: 0.85 });
        init3DCards();
        initSonoraHero();
        initLightStudioShowroom();
        initProductDetail3D();
    });
})();
