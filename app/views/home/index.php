<?php require_once '../app/views/layout/header.php'; ?>

<style>
    /* Font family */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap');

    * {
        box-sizing: border-box;
    }

    /* Wrapper untuk konten halaman dengan background modern */
    .content-page-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #0a0a0f;
        z-index: 998; /* Di bawah header */
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        padding-top: 80px; /* Jarak dari header */
        overflow-y: auto; /* Scroll jika konten panjang */
        color: #e2e8f0;
    }

    .content-page-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 40%),
            radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.08) 0%, transparent 40%),
            radial-gradient(circle at 50% 80%, rgba(236, 72, 153, 0.08) 0%, transparent 40%);
        animation: backgroundFloat 20s ease-in-out infinite;
        z-index: -1;
    }

    @keyframes backgroundFloat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    /* === Hero Section Styling === */
    .hero-section {
        padding: 5rem 2rem;
        text-align: center;
        background: linear-gradient(180deg, rgba(139, 92, 246, 0.15), transparent);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 3rem;
        opacity: 0;
        animation: fadeInUp 1s ease-out forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-section h1 {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        margin-bottom: 1rem;
        color: #fff;
        line-height: 1.2;
    }

    .hero-section p {
        font-size: clamp(1rem, 2.5vw, 1.2rem);
        max-width: 600px;
        margin: 0 auto 2rem auto;
        color: #94a3b8;
        line-height: 1.6;
    }

    .welcome-alert {
        padding: 1rem 1.5rem;
        margin-top: 2rem;
        text-align: left;
        background: rgba(46, 204, 113, 0.1);
        border: 1px solid rgba(46, 204, 113, 0.3);
        border-radius: 12px;
        color: #2ecc71;
        backdrop-filter: blur(10px);
        opacity: 0;
        animation: slideInLeft 0.8s ease-out 0.3s forwards;
    }

    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .section-title {
        text-align: center;
        font-size: clamp(1.8rem, 4vw, 2.2rem);
        font-weight: 700;
        margin-top: 3rem;
        margin-bottom: 2rem;
        color: #fff;
        opacity: 0;
        animation: fadeInUp 1s ease-out 0.5s forwards;
    }

    /* === Enhanced Card Grid === */
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
        padding: 0 1rem;
        margin-bottom: 3rem;
    }

    /* === EFEK INTERAKTIF DITAMBAHKAN DI SINI === */
    .card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        overflow: hidden;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0;
        transform: translateY(50px);
        animation: cardFadeIn 0.8s ease-out forwards;
        position: relative;
        display: flex;
        flex-direction: column;
        height: auto;
        min-height: 450px;
    }

    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.2s; }
    .card:nth-child(3) { animation-delay: 0.3s; }
    .card:nth-child(4) { animation-delay: 0.4s; }
    .card:nth-child(5) { animation-delay: 0.5s; }
    .card:nth-child(6) { animation-delay: 0.6s; }

    @keyframes cardFadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, 
            rgba(139, 92, 246, 0.1) 0%, 
            rgba(236, 72, 153, 0.1) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 1;
    }

    .card:hover::before {
        opacity: 1;
    }

    .card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 
            0 25px 50px rgba(0, 0, 0, 0.25),
            0 0 0 1px rgba(255, 255, 255, 0.1);
        border-color: rgba(139, 92, 246, 0.3);
    }

    .card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        position: relative;
        z-index: 2;
        transition: transform 0.4s ease;
    }

    .card:hover .card-img {
        transform: scale(1.1);
    }

    .card-body {
        padding: 1.5rem;
        flex-grow: 1;
        position: relative;
        z-index: 2;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #fff;
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }

    .card-text {
        color: #94a3b8;
        margin-bottom: 1rem;
        line-height: 1.5;
    }

    .badge {
        display: inline-block;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-available {
        background: rgba(16, 185, 129, 0.2);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .badge-booked {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 500;
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
        cursor: pointer;
        font-family: inherit;
        font-size: 0.9rem;
        z-index: 2;
    }

    .btn-primary {
        background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.6);
    }

    .btn-secondary {
        background: rgba(107, 114, 128, 0.3);
        color: #9ca3af;
        border: 1px solid rgba(107, 114, 128, 0.5);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    /* === Responsive Design === */
    @media (max-width: 768px) {
        .content-page-wrapper {
            padding-top: 60px;
        }

        .hero-section {
            padding: 3rem 1rem;
        }

        .card-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 0 0.5rem;
        }

        .card {
            min-height: 400px;
        }

        .section-title {
            margin-top: 2rem;
            margin-bottom: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .hero-section {
            padding: 2rem 1rem;
        }

        .card-body {
            padding: 1rem;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            font-size: 0.875rem;
        }
    }

    /* === Scroll Animations === */
    @media (prefers-reduced-motion: no-preference) {
        .card {
            animation: none;
            opacity: 0;
            transform: translateY(30px);
        }

        .card.animate-in {
            animation: cardFadeIn 0.6s ease-out forwards;
        }
    }
    /* === AKHIR DARI EFEK INTERAKTIF === */

    /* CSS untuk Footer Interaktif */
    .interactive-footer {
        position: relative;
        width: 100%;
        height: 300px;
        margin-top: 5rem;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .interactive-footer h2 {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 700;
        color: #fff;
        z-index: 10;
        pointer-events: none;
    }

    .shape {
        position: absolute;
        background-color: #fff;
        transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1);
        opacity: 0.6;
    }

    @media (max-width: 768px) {
        .interactive-footer {
            height: 200px;
            margin-top: 3rem;
        }
    }

    /* === Scroll Progress Bar === */
    .scroll-progress {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 2px;
        background: linear-gradient(90deg, #8b5cf6, #ec4899);
        z-index: 9999;
        transition: width 0.1s ease;
    }

    /* === Loading Animation === */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #0a0a0f;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        opacity: 1;
        transition: opacity 0.5s ease;
    }

    .loading-overlay.fade-out {
        opacity: 0;
        pointer-events: none;
    }

    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 3px solid rgba(139, 92, 246, 0.3);
        border-top: 3px solid #8b5cf6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

</style>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

<div class="content-page-wrapper">

    <div class="hero-section">
        <div class="container">
            <h1>Sewa Kamera Profesional, Abadikan Momen Terbaik Anda</h1>
            <p>Temukan beragam pilihan kamera dan lensa berkualitas untuk segala kebutuhan fotografi dan videografi Anda.</p>
            <a href="<?= BASE_URL ?>/camera/list" class="btn btn-primary">Lihat Detail Kamera</a>
        </div>
    </div>

    <div class="container">
        <?php if (isset($_SESSION['user'])): ?>
            <div class="welcome-alert">
                Halo, <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>! Selamat datang kembali.
            </div>
        <?php endif; ?>

        <h2 class="section-title"><?= htmlspecialchars($title) ?></h2>

        <div class="card-grid">
            <?php foreach ($cameras as $camera): ?>
                <div class="card">
                    <img src="<?= BASE_URL; ?>assets/images/cameras/<?= htmlspecialchars($camera['image']); ?>" alt="<?= htmlspecialchars($camera['name']); ?>" class="card-img">
                    <div class="card-body">
                        <h3 class="card-title"><?= htmlspecialchars($camera['name']) ?></h3>
                        <p class="card-text">specs: <strong><?= htmlspecialchars($camera['specs']) ?></strong></p>
                        
                        <div>
                            <span class="badge <?= strtolower($camera['status']) == 'available' ? 'badge-available' : 'badge-booked'; ?>">
                                <?= htmlspecialchars($camera['status']) ?>
                            </span>
                        </div>
                    </div>
                    <div style="padding: 0 1.5rem 1.5rem; margin-top: auto;">
                        <?php if (strtolower($camera['status']) == 'available'): ?>
                            <a href="<?= BASE_URL; ?>/booking/form/<?= $camera['id']; ?>" class="btn btn-primary" style="width: 100%;">Sewa Sekarang</a>
                        <?php else: ?>
                            <button class="btn btn-secondary" style="width: 100%;" disabled>Telah Dipesan</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="interactive-footer">
        <h2>Let's work together!</h2>
    </div>

</div>


<?php require_once '../app/views/layout/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Loading Animation
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    setTimeout(() => {
        loadingOverlay.classList.add('fade-out');
        setTimeout(() => {
            loadingOverlay.style.display = 'none';
        }, 500);
    }, 1000);

    // Scroll Progress Bar
    const scrollProgress = document.getElementById('scrollProgress');
    
    function updateScrollProgress() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = (scrollTop / scrollHeight) * 100;
        scrollProgress.style.width = progress + '%';
    }
    
    window.addEventListener('scroll', updateScrollProgress);

    // Intersection Observer for Card Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe cards for scroll animations
    document.querySelectorAll('.card').forEach(card => {
        observer.observe(card);
    });

    // Interactive Footer
    const footer = document.querySelector('.interactive-footer');
    if (!footer) return;

    const shapeCount = window.innerWidth > 768 ? 150 : 75;
    const colors = ['#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#3b82f6', '#ffffff'];

    for (let i = 0; i < shapeCount; i++) {
        const shape = document.createElement('div');
        shape.classList.add('shape');

        const size = Math.random() * 15 + 3;
        shape.style.width = `${size}px`;
        shape.style.height = `${size}px`;
        shape.style.top = `${Math.random() * 100}%`;
        shape.style.left = `${Math.random() * 100}%`;
        shape.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        
        if (Math.random() > 0.5) {
            shape.style.borderRadius = '50%';
        }
        
        shape.dataset.originalTop = shape.style.top;
        shape.dataset.originalLeft = shape.style.left;

        footer.appendChild(shape);
    }

    const shapes = document.querySelectorAll('.shape');
    const pushRadius = window.innerWidth > 768 ? 100 : 60;

    footer.addEventListener('mousemove', function(e) {
        const rect = footer.getBoundingClientRect();
        const mouseX = e.clientX - rect.left;
        const mouseY = e.clientY - rect.top;

        shapes.forEach(shape => {
            const shapeX = parseFloat(shape.style.left) / 100 * rect.width;
            const shapeY = parseFloat(shape.style.top) / 100 * rect.height;

            const dx = shapeX - mouseX;
            const dy = shapeY - mouseY;
            const distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < pushRadius) {
                const pushForce = (pushRadius - distance) / pushRadius;
                const pushX = (dx / distance) * pushForce * 40;
                const pushY = (dy / distance) * pushForce * 40;
                shape.style.transform = `translate(${pushX}px, ${pushY}px)`;
            } else {
                shape.style.transform = 'translate(0, 0)';
            }
        });
    });

    // Touch support for mobile
    footer.addEventListener('touchmove', function(e) {
        e.preventDefault();
        const touch = e.touches[0];
        const rect = footer.getBoundingClientRect();
        const mouseX = touch.clientX - rect.left;
        const mouseY = touch.clientY - rect.top;

        shapes.forEach(shape => {
            const shapeX = parseFloat(shape.style.left) / 100 * rect.width;
            const shapeY = parseFloat(shape.style.top) / 100 * rect.height;

            const dx = shapeX - mouseX;
            const dy = shapeY - mouseY;
            const distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < pushRadius) {
                const pushForce = (pushRadius - distance) / pushRadius;
                const pushX = (dx / distance) * pushForce * 30;
                const pushY = (dy / distance) * pushForce * 30;
                shape.style.transform = `translate(${pushX}px, ${pushY}px)`;
            } else {
                shape.style.transform = 'translate(0, 0)';
            }
        });
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Parallax effect for background gradient
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const wrapper = document.querySelector('.content-page-wrapper');
        const rate = scrolled * -0.5;
        
        if (wrapper) {
            wrapper.style.transform = `translateY(${rate}px)`;
        }
    });
});
</script>