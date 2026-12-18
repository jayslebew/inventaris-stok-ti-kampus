/**
 * SIM-STOK TI Kampus — Interaksi UI & Efek 3D Tilt Halus (Tanpa Library Eksternal)
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle menu mobile di Top Navbar
    const toggle = document.getElementById('navToggle');
    const navbar = document.getElementById('topNavbar');
    if (toggle && navbar) {
        toggle.addEventListener('click', function () {
            navbar.classList.toggle('menu-open');
        });
    }

    // 2. Konfirmasi hapus data
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // 3. Efek 3D Tilt Interaktif + Kilau Cahaya Biru Muda
    function bind3DTilt(el, maxRotateX, maxRotateY, liftY) {
        el.addEventListener('mousemove', function (e) {
            const rect = el.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width;
            const y = (e.clientY - rect.top) / rect.height;
            const rotY = (x - 0.5) * maxRotateY;
            const rotX = (0.5 - y) * maxRotateX;

            el.style.setProperty('--gx', (x * 100).toFixed(1) + '%');
            el.style.setProperty('--gy', (y * 100).toFixed(1) + '%');
            el.style.transform = `rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) translateY(${liftY}px)`;
        });

        el.addEventListener('mouseleave', function () {
            el.style.transform = 'rotateX(0deg) rotateY(0deg) translateY(0px)';
        });
    }

    // Halaman Login & Register
    document.querySelectorAll('.auth-box').forEach(function (box) {
        bind3DTilt(box, 6, 7, -2);
    });

    // Kartu Metrik Dashboard
    document.querySelectorAll('.metric-card').forEach(function (tile) {
        bind3DTilt(tile, 7, 8, -5);
    });

    // Kartu Detail (Supplier, Barang, Transaksi)
    document.querySelectorAll('.detail-grid').forEach(function (grid) {
        const card = grid.closest('.card');
        if (card) {
            card.classList.add('card-3d');
            bind3DTilt(card, 4.5, 5.5, -2);
        }
    });

    // 4. Animasi Laba-Laba Prosedural 8 Kaki Mengikuti Kursor (Selalu Aktif di Dalam Web)
    initCursorSpider();
});

function initCursorSpider() {
    if (document.getElementById('cursorSpiderCanvas')) return;

    const canvas = document.createElement('canvas');
    canvas.id = 'cursorSpiderCanvas';
    canvas.setAttribute('aria-hidden', 'true');
    Object.assign(canvas.style, {
        position: 'fixed',
        top: '0',
        left: '0',
        width: '100vw',
        height: '100vh',
        pointerEvents: 'none',
        zIndex: '99999',
        transition: 'opacity 0.25s ease',
        opacity: '1',
    });
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    let dpr = Math.min(window.devicePixelRatio || 1, 2);

    function resize() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(window.innerWidth * dpr);
        canvas.height = Math.floor(window.innerHeight * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    resize();
    window.addEventListener('resize', resize);

    const mouse = {
        x: window.innerWidth * 0.65,
        y: window.innerHeight * 0.45,
        visible: true,
    };

    const spider = {
        x: mouse.x - 42,
        y: mouse.y + 32,
        angle: -Math.PI / 4,
        speed: 0,
        walkPhase: 0,
        idleTime: 0,
    };

    // Jejak benang sutra halus saat berlari cepat
    const trail = [];

    // 8 kaki bergaya alami (4 pasang: depan, tengah-depan, tengah-belakang, belakang)
    // phase: 0 dan Math.PI membuat pola jalan silang (tetrapod gait) yang natural
    const legPairs = [
        { side: -1, hipX:  4.5, hipY: -4.0, kneeX:  16, kneeY: -19, footX:  27, footY: -26, stride: 9.0, phase: 0 },
        { side:  1, hipX:  4.5, hipY:  4.0, kneeX:  16, kneeY:  19, footX:  27, footY:  26, stride: 9.0, phase: Math.PI },
        { side: -1, hipX:  1.5, hipY: -5.0, kneeX:   6, kneeY: -24, footX:  11, footY: -35, stride: 9.5, phase: Math.PI },
        { side:  1, hipX:  1.5, hipY:  5.0, kneeX:   6, kneeY:  24, footX:  11, footY:  35, stride: 9.5, phase: 0 },
        { side: -1, hipX: -1.5, hipY: -5.0, kneeX:  -6, kneeY: -24, footX: -12, footY: -34, stride: 9.0, phase: 0 },
        { side:  1, hipX: -1.5, hipY:  5.0, kneeX:  -6, kneeY:  24, footX: -12, footY:  34, stride: 9.0, phase: Math.PI },
        { side: -1, hipX: -4.5, hipY: -4.0, kneeX: -17, kneeY: -18, footX: -28, footY: -25, stride: 8.5, phase: Math.PI },
        { side:  1, hipX: -4.5, hipY:  4.0, kneeX: -17, kneeY:  18, footX: -28, footY:  25, stride: 8.5, phase: 0 },
    ];

    function onPointer(e) {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
        if (!mouse.visible) {
            mouse.visible = true;
            canvas.style.opacity = '1';
        }
    }

    window.addEventListener('pointermove', onPointer, { passive: true });
    window.addEventListener('mousemove', onPointer, { passive: true });

    document.documentElement.addEventListener('mouseleave', function () {
        mouse.visible = false;
        canvas.style.opacity = '0';
    });

    function normalizeAngle(a) {
        while (a > Math.PI) a -= Math.PI * 2;
        while (a < -Math.PI) a += Math.PI * 2;
        return a;
    }

    function drawLeg(leg, strideAmp, walkPhase, idleTime, isShadow) {
        const phase = walkPhase + leg.phase;
        // Ayunan langkah normal ke depan-belakang (hanya aktif saat bergerak)
        const swing = Math.sin(phase) * leg.stride * strideAmp;
        const lift  = Math.max(0, Math.cos(phase)) * 4.5 * strideAmp;
        // Napas/gerak halus sangat kecil saat diam agar terasa hidup tanpa aneh
        const idleSway = Math.sin(idleTime * 2.2 + leg.phase) * 0.9;

        const hx = leg.hipX;
        const hy = leg.hipY;

        // Sendi lutut ikut bergerak mulus proporsional terhadap langkah
        const kx = leg.kneeX + swing * 0.52;
        const ky = leg.kneeY + (leg.side * (lift * 0.45 + idleSway * 0.5));

        // Sendi pergelangan (segmen tengah) & ujung kaki runcing
        const fx = leg.footX + swing;
        const fy = leg.footY + (leg.side * (-lift * 0.35 + idleSway));

        const midX = kx + (fx - kx) * 0.55;
        const midY = ky + (fy - ky) * 0.55 + (leg.side * -2.2);

        if (isShadow) {
            ctx.beginPath();
            ctx.moveTo(hx, hy);
            ctx.lineTo(kx, ky + 3);
            ctx.lineTo(fx, fy + 2);
            ctx.strokeStyle = 'rgba(2, 132, 199, 0.14)';
            ctx.lineWidth = 2.4;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.stroke();
            return;
        }

        // Ruas 1: Femur (lebih tebal, biru laut elegan)
        ctx.beginPath();
        ctx.moveTo(hx, hy);
        ctx.lineTo(kx, ky);
        ctx.strokeStyle = '#0369a1';
        ctx.lineWidth = 2.8;
        ctx.lineCap = 'round';
        ctx.stroke();

        // Kilau tipis di atas femur
        ctx.beginPath();
        ctx.moveTo(hx, hy);
        ctx.lineTo(kx, ky);
        ctx.strokeStyle = 'rgba(186, 230, 253, 0.7)';
        ctx.lineWidth = 1;
        ctx.stroke();

        // Ruas 2: Tibia (menengah)
        ctx.beginPath();
        ctx.moveTo(kx, ky);
        ctx.lineTo(midX, midY);
        ctx.strokeStyle = '#0284c7';
        ctx.lineWidth = 2.1;
        ctx.lineCap = 'round';
        ctx.stroke();

        // Ruas 3: Tarsus / ujung kaki meruncing
        ctx.beginPath();
        ctx.moveTo(midX, midY);
        ctx.lineTo(fx, fy);
        ctx.strokeStyle = '#0c4a6e';
        ctx.lineWidth = 1.4;
        ctx.lineCap = 'round';
        ctx.stroke();

        // Sendi lutut bercahaya biru muda
        ctx.beginPath();
        ctx.arc(kx, ky, 2.2, 0, Math.PI * 2);
        ctx.fillStyle = '#7dd3fc';
        ctx.fill();
        ctx.strokeStyle = '#0369a1';
        ctx.lineWidth = 0.8;
        ctx.stroke();
    }

    function animate() {
        requestAnimationFrame(animate);
        ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);

        if (!mouse.visible) return;

        spider.idleTime += 0.03;

        const dx = mouse.x - spider.x;
        const dy = mouse.y - spider.y;
        const dist = Math.hypot(dx, dy);

        // Berhenti rapi ~32px di belakang ujung kursor
        let targetSpeed = 0;
        if (dist > 32) {
            const desiredAngle = Math.atan2(dy, dx);
            const diff = normalizeAngle(desiredAngle - spider.angle);
            spider.angle += diff * 0.18;

            const move = Math.min((dist - 30) * 0.12, 16);
            spider.x += Math.cos(desiredAngle) * move;
            spider.y += Math.sin(desiredAngle) * move;
            targetSpeed = move;
        }

        // Haluskan transisi kecepatan agar animasi jalan & berhenti benar-benar natural
        spider.speed += (targetSpeed - spider.speed) * 0.22;
        const strideAmp = Math.min(1, spider.speed / 3.2);
        spider.walkPhase += spider.speed * 0.38;

        // Jejak sutra tipis saat bergerak cepat
        if (spider.speed > 1.8) {
            const tailX = spider.x - Math.cos(spider.angle) * 16;
            const tailY = spider.y - Math.sin(spider.angle) * 16;
            trail.push({ x: tailX, y: tailY, alpha: 0.45 });
            if (trail.length > 16) trail.shift();
        }
        for (let i = trail.length - 1; i >= 0; i--) {
            trail[i].alpha -= 0.035;
            if (trail[i].alpha <= 0) trail.splice(i, 1);
        }
        if (trail.length > 1) {
            ctx.beginPath();
            ctx.moveTo(trail[0].x, trail[0].y);
            for (let i = 1; i < trail.length; i++) {
                ctx.lineTo(trail[i].x, trail[i].y);
            }
            ctx.strokeStyle = 'rgba(56, 189, 248, 0.35)';
            ctx.lineWidth = 1.2;
            ctx.stroke();
        }

        // Sedikit goyangan tubuh natural saat melangkah
        const bodyBob = Math.sin(spider.walkPhase * 2) * 0.9 * strideAmp;
        const breathe = Math.sin(spider.idleTime * 2) * 0.35;

        // 1. Bayangan 3D melayang di bawah laba-laba
        ctx.save();
        ctx.translate(spider.x + 3, spider.y + 8);
        ctx.rotate(spider.angle);
        legPairs.forEach(function (leg) {
            drawLeg(leg, strideAmp, spider.walkPhase, spider.idleTime, true);
        });
        ctx.fillStyle = 'rgba(3, 105, 161, 0.16)';
        ctx.beginPath();
        ctx.ellipse(-4, 0, 15, 9.5, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        // 2. Gambar Laba-Laba Utama (Koordinat lokal tubuh — bebas efek nempel!)
        ctx.save();
        ctx.translate(spider.x, spider.y + bodyBob);
        ctx.rotate(spider.angle);

        // Gambar 8 kaki
        legPairs.forEach(function (leg) {
            drawLeg(leg, strideAmp, spider.walkPhase, spider.idleTime, false);
        });

        // Sepasang capit depan (pedipalps)
        const palpWiggle = Math.sin(spider.walkPhase + spider.idleTime * 3) * 1.4;
        [-1, 1].forEach(function (side) {
            ctx.beginPath();
            ctx.moveTo(8, side * 2.6);
            ctx.quadraticCurveTo(13, side * (4.5 + palpWiggle * 0.4), 15.5, side * 2.2);
            ctx.strokeStyle = '#0369a1';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(15.5, side * 2.2, 1.3, 0, Math.PI * 2);
            ctx.fillStyle = '#7dd3fc';
            ctx.fill();
        });

        // Abdomen (perut belakang 3D metalik biru muda)
        const abdGrad = ctx.createRadialGradient(-12, -2.5, 1.2, -10.5, 0, 12.5);
        abdGrad.addColorStop(0, '#e0f2fe');
        abdGrad.addColorStop(0.35, '#38bdf8');
        abdGrad.addColorStop(0.78, '#0284c7');
        abdGrad.addColorStop(1, '#0c4a6e');
        ctx.fillStyle = abdGrad;
        ctx.beginPath();
        ctx.ellipse(-10.5, 0, 10.2 + breathe, 7.6 + breathe * 0.6, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = '#075985';
        ctx.lineWidth = 1.1;
        ctx.stroke();

        // Corak chevron cyber-glow di punggung abdomen
        ctx.strokeStyle = 'rgba(224, 242, 254, 0.9)';
        ctx.lineWidth = 1.4;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.beginPath();
        ctx.moveTo(-6.5, -3);
        ctx.lineTo(-9.5, 0);
        ctx.lineTo(-6.5, 3);
        ctx.moveTo(-11, -2.4);
        ctx.lineTo(-14, 0);
        ctx.lineTo(-11, 2.4);
        ctx.stroke();

        // Pinggang penghubung (pedicel)
        ctx.fillStyle = '#075985';
        ctx.beginPath();
        ctx.arc(-1, 0, 2.5, 0, Math.PI * 2);
        ctx.fill();

        // Cephalothorax (kepala/dada 3D)
        const headGrad = ctx.createRadialGradient(4.5, -2, 1, 3.5, 0, 8.5);
        headGrad.addColorStop(0, '#f0f9ff');
        headGrad.addColorStop(0.45, '#38bdf8');
        headGrad.addColorStop(0.85, '#0369a1');
        headGrad.addColorStop(1, '#0c4a6e');
        ctx.fillStyle = headGrad;
        ctx.beginPath();
        ctx.ellipse(3.5, 0, 7.2, 5.8, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = '#075985';
        ctx.lineWidth = 1.1;
        ctx.stroke();

        // 4 Mata cyber berkilau (2 besar utama + 2 kecil di samping)
        ctx.shadowColor = '#7dd3fc';
        ctx.shadowBlur = 5;
        ctx.fillStyle = '#ffffff';
        ctx.beginPath();
        ctx.arc(8.6, -2.1, 1.55, 0, Math.PI * 2);
        ctx.arc(8.6,  2.1, 1.55, 0, Math.PI * 2);
        ctx.arc(7.1, -4.0, 0.95, 0, Math.PI * 2);
        ctx.arc(7.1,  4.0, 0.95, 0, Math.PI * 2);
        ctx.fill();
        ctx.shadowBlur = 0;

        // Pupil gelap tajam
        ctx.fillStyle = '#0c2d48';
        ctx.beginPath();
        ctx.arc(9.1, -2.1, 0.7, 0, Math.PI * 2);
        ctx.arc(9.1,  2.1, 0.7, 0, Math.PI * 2);
        ctx.fill();

        ctx.restore();
    }

    requestAnimationFrame(animate);
}
