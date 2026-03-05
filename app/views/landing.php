<?php $this->call->view('header', $data); ?>

<style>
    /* Container & Layout */
    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 var(--space-4);
        width: 100%;
    }
    
    .section {
        width: 100%;
        overflow-x: hidden;
    }
    
    /* Hero Section Enhancement */
    .hero-section {
        background: linear-gradient(135deg, rgba(28, 43, 39, 0.97) 0%, rgba(17, 26, 25, 0.97) 100%),
                    url('https://images.unsplash.com/photo-1565365387948-1c4497acae6b?w=1600&h=800&fit=crop') center/cover;
        min-height: 580px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 5rem 2rem;
        position: relative;
        overflow: hidden;
    }
    

    
    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 820px;
    }
    
    .h1-hero {
        font-family: 'Playfair Display', serif;
        font-size: clamp(2.5rem, 6vw, 4.25rem);
        font-weight: 700;
        color: #FFFFFF;
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
        line-height: 1.1;
    }
    
    .hero-subtitle {
        font-family: 'Outfit', sans-serif;
        font-size: clamp(1rem, 2vw, 1.2rem);
        color: #C9A96E;
        margin: 1.25rem auto 1.5rem;
        letter-spacing: 0.04em;
        font-weight: 400;
        opacity: 0.95;
    }
    
    /* Enhanced Artifact Cards */
    .artifact-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.07), 0 1px 2px rgba(0,0,0,0.05);
        border: 1px solid #E8EBE9;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
        height: 100%;
    }
    
    .artifact-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(28, 43, 39, 0.12);
    }
    
    .artifact-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .artifact-card:hover .artifact-image {
        transform: scale(1.08);
    }
    
    .artifact-badge {
        display: inline-block;
        padding: 5px 12px;
        background: #EFF4F1;
        color: #284139;
        font-size: 0.68rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        border-radius: 6px;
        margin-bottom: 0.75rem;
        border: 1px solid #D4E0D9;
    }
    
    .section {
        padding: var(--space-12) var(--space-4);
        position: relative;
    }
    
    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 var(--space-4);
    }
    
    .artifact-grid {
        display: grid;
        /* fix three columns and center them to create visible spacing */
        grid-template-columns: repeat(3, minmax(300px, 360px));
        gap: 3.5rem; /* increase horizontal/vertical spacing */
        margin-top: var(--space-2xl);
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        justify-content: center;
    }
    
    .artifact-info {
        padding: 1.75rem;
        background: white;
        min-height: 220px;
    }
    
    .artifact-info h3 {
        font-family: 'Playfair Display', serif;
        color: #1C2B27;
        margin-bottom: 0.6rem;
        font-size: 1.2rem;
        font-weight: 600;
        line-height: 1.35;
    }
    
    .artifact-info p {
        color: #6B7B78;
        line-height: 1.65;
        margin-bottom: 1.25rem;
        font-size: 0.875rem;
    }
    
    .artifact-info .btn-primary {
        width: 100%;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        padding: 0.75rem 1.25rem;
    }

    /* Buttons */
    .btn-primary {
        display: inline-block;
        background: #1C2B27;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 0.875rem 1.75rem;
        font-family: 'Outfit', sans-serif;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        letter-spacing: 0.01em;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-primary:hover {
        background: #284139;
    }

    .btn-secondary {
        display: inline-block;
        background: transparent;
        color: #1C2B27;
        border: 1.5px solid #C4CEC9;
        border-radius: 8px;
        padding: 0.875rem 1.75rem;
        font-family: 'Outfit', sans-serif;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        letter-spacing: 0.01em;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .btn-secondary:hover {
        border-color: #1C2B27;
        background: rgba(28,43,39,0.04);
    }

    .btn-large {
        min-width: 200px;
    }
    
    /* Info Cards */
    .card {
        background: white;
        border-radius: 12px;
        padding: var(--space-8);
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        border: 1px solid #E8EBE9;
        transition: box-shadow 0.2s ease;
    }
    
    .card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.09);
    }
    
    /* Section Headers */
    .section-header {
        text-align: center;
        margin-bottom: var(--space-10);
        position: relative;
        max-width: 900px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .section-header h2 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.75rem, 4vw, 2.5rem);
        color: #1C2B27;
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
        font-weight: 600;
        letter-spacing: -0.02em;
    }
    
    .section-header h2::after {
        content: '';
        position: absolute;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 48px;
        height: 2px;
        background: #BB6830;
        border-radius: 2px;
    }
    
    .section-header p {
        margin: var(--space-6) auto 0;
        color: var(--color-text-secondary);
        font-size: 1.125rem;
        line-height: 1.8;
        max-width: 700px;
    }
    
    /* Feature Icons */
    .feature-icon {
        width: 52px;
        height: 52px;
        margin: 0 auto var(--space-3);
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.12);
        border-radius: 12px;
        color: #C9A96E;
        border: 1px solid rgba(201, 169, 110, 0.25);
    }

    .feature-icon-light {
        width: 52px;
        height: 52px;
        margin: 0 auto var(--space-3);
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF4F1;
        border-radius: 12px;
        color: #284139;
    }
    

    
    /* QR System Cards */
    .qr-system-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    
    .qr-system-card:hover {
        transform: translateY(-4px);
        border-color: rgba(201, 169, 110, 0.4) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    }

    /* Featured section explicit side padding to guarantee whitespace on large screens */
    .featured-section {
        padding-left: 120px;
        padding-right: 120px;
        padding-top: var(--space-16);
        padding-bottom: var(--space-10);
    }

    /* Responsive: reduce side padding on narrower screens */
    @media (max-width: 1100px) {
        .featured-section { padding-left: 48px; padding-right: 48px; }
    }
    @media (max-width: 700px) {
        .featured-section { padding-left: 20px; padding-right: 20px; }
        .artifact-grid { grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem; }
        .artifact-info { min-height: auto; }
    }
    


</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <p style="font-size:0.75rem; text-transform:uppercase; letter-spacing:2.5px; color:#C9A96E; font-weight:600; margin-bottom:1.25rem;">Calapan City, Oriental Mindoro</p>
        <h1 class="h1-hero">OrMin Heritage Museum</h1>
        <p class="hero-subtitle">
            AR &amp; Smart QR-Driven Museum Information System
        </p>
        <p style="color: rgba(255, 255, 255, 0.75); font-size:1rem; max-width: 540px; margin: 0 auto 2rem; line-height:1.7;">
            Discover the rich cultural heritage of Calapan City through interactive AR technology and smart artifact information.
        </p>
        <div style="display: flex; gap: 0.875rem; flex-wrap: wrap; justify-content: center;">
            <a href="<?php echo BASE_URL; ?>artifacts" style="background:#C9A96E; color:#1C2B27; font-weight:700; font-size:0.875rem; padding:0.875rem 2rem; border-radius:8px; text-decoration:none; letter-spacing:0.03em; transition:background 0.15s ease;" onmouseover="this.style.background='#B8944F'" onmouseout="this.style.background='#C9A96E'">Explore Artifacts</a>
            <a href="<?php echo BASE_URL; ?>scan" style="background:rgba(255,255,255,0.1); color:#ffffff; font-weight:600; font-size:0.875rem; padding:0.875rem 2rem; border-radius:8px; text-decoration:none; border:1px solid rgba(255,255,255,0.25); letter-spacing:0.03em; transition:background 0.15s ease;" onmouseover="this.style.background='rgba(255,255,255,0.18)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">Scan QR Code</a>
        </div>
    </div>
</section>

<!-- Featured Artifacts -->
<section class="section featured-section" style="background: #FFFFFF;">
    <div class="container" style="width: 100%;">
        <div class="section-header" style="margin-bottom: var(--space-10);">
            <h2>Featured Artifacts</h2>
            <p>Explore our curated collection of historical treasures from pre-colonial times to the modern era.</p>
        </div>
        
        <div class="artifact-grid">
            <div class="artifact-card">
                <div class="artifact-info">
                    <span class="artifact-badge">Pre-colonial Era</span>
                    <h3 class="h3">Ancient Pottery Collection</h3>
                    <p class="body">A remarkable collection showcasing advanced ceramic techniques of early Calapan settlers.</p>
                    <a href="<?php echo BASE_URL; ?>artifact/1" class="btn-primary">View Details</a>
                </div>
            </div>
            
            <div class="artifact-card">
                <div class="artifact-info">
                    <span class="artifact-badge">Spanish Colonial</span>
                    <h3 class="h3">Traditional Textile</h3>
                    <p class="body">Intricate weaving patterns representing the fusion of indigenous and Spanish influences.</p>
                    <a href="<?php echo BASE_URL; ?>artifact/2" class="btn-primary">View Details</a>
                </div>
            </div>
            
            <div class="artifact-card">
                <div class="artifact-info">
                    <span class="artifact-badge">American Period</span>
                    <h3 class="h3">Historical Document</h3>
                    <p class="body">Original manuscripts detailing Calapan's transformation during the American era.</p>
                    <a href="<?php echo BASE_URL; ?>artifact/3" class="btn-primary">View Details</a>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 2.5rem;">
            <a href="<?php echo BASE_URL; ?>artifacts" class="btn-secondary btn-large">View All Artifacts &rarr;</a>
        </div>
    </div>
</section>

<!-- About Section with QR System -->
<section class="section" style="background: #1C2B27; padding: 5rem 2rem; color: white; min-height: auto; display: flex; align-items: center;">
    <div class="container" style="position: relative; z-index: 1;">
        <div style="max-width: 860px; margin: 0 auto; text-align: center;">
            <p style="font-size:0.72rem; text-transform:uppercase; letter-spacing:2px; color:#C9A96E; font-weight:600; margin-bottom:1rem;">Technology</p>
            <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(1.75rem, 4vw, 2.5rem); color: #ffffff; margin-bottom: 1rem; font-weight:600; letter-spacing:-0.01em;">Dual QR Code System</h2>
            <p style="font-size: 0.95rem; margin-bottom: 3rem; line-height: 1.75; color: rgba(255, 255, 255, 0.6); max-width:560px; margin-left:auto; margin-right:auto; margin-bottom:3rem;">
                Our innovative dual QR code system provides comprehensive information and seamless AR navigation.
            </p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; max-width: 760px; margin: 0 auto;">
                <div class="qr-system-card" style="background: rgba(255, 255, 255, 0.06); border-radius: 12px; padding: 2rem; border: 1px solid rgba(255,255,255,0.1); text-align:left;">
                    <div class="feature-icon" style="margin-bottom:1.25rem; margin-left:0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: #ffffff; margin-bottom: 0.75rem; font-weight:600;">Artifact Information QR</h3>
                    <p style="color: rgba(255, 255, 255, 0.6); line-height: 1.65; font-size: 0.875rem;">
                        Access detailed information, historical context, and comprehensive documentation about each artifact.
                    </p>
                </div>
                
                <div class="qr-system-card" style="background: rgba(255, 255, 255, 0.06); border-radius: 12px; padding: 2rem; border: 1px solid rgba(255,255,255,0.1); text-align:left;">
                    <div class="feature-icon" style="margin-bottom:1.25rem; margin-left:0;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                    </div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.1rem; color: #ffffff; margin-bottom: 0.75rem; font-weight:600;">AR Navigation QR</h3>
                    <p style="color: rgba(255, 255, 255, 0.6); line-height: 1.65; font-size: 0.875rem;">
                        Augmented reality navigation guides you directly to the artifact's location within the museum.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section" style="padding: 5rem 2rem; background: #FAFAF8;">
    <div class="container">
        <div class="section-header">
            <h2>Features</h2>
            <p>Cutting-edge technology enhancing your museum experience.</p>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; max-width: 1000px; margin: 3rem auto 0;">
            <div style="background:white; border:1px solid #E8EBE9; border-radius:12px; padding:1.75rem;">
                <div class="feature-icon-light" style="margin:0 0 1.25rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #1C2B27; margin-bottom: 0.6rem; font-weight: 600;">Comprehensive Catalog</h3>
                <p style="color: #6B7B78; line-height: 1.65; font-size: 0.875rem;">
                    Complete digital inventory with detailed metadata and historical documentation.
                </p>
            </div>
            
            <div style="background:white; border:1px solid #E8EBE9; border-radius:12px; padding:1.75rem;">
                <div class="feature-icon-light" style="margin:0 0 1.25rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                </div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #1C2B27; margin-bottom: 0.6rem; font-weight: 600;">AR Navigation</h3>
                <p style="color: #6B7B78; line-height: 1.65; font-size: 0.875rem;">
                    Augmented reality wayfinding helps visitors locate artifacts throughout the museum.
                </p>
            </div>
            
            <div style="background:white; border:1px solid #E8EBE9; border-radius:12px; padding:1.75rem;">
                <div class="feature-icon-light" style="margin:0 0 1.25rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/><rect x="4.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="17.5" y="4.5" width="2" height="2" fill="currentColor" stroke="none"/><rect x="4.5" y="17.5" width="2" height="2" fill="currentColor" stroke="none"/></svg>
                </div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #1C2B27; margin-bottom: 0.6rem; font-weight: 600;">Smart QR Codes</h3>
                <p style="color: #6B7B78; line-height: 1.65; font-size: 0.875rem;">
                    Dual QR system for comprehensive information and AR-powered navigation.
                </p>
            </div>
            
            <div style="background:white; border:1px solid #E8EBE9; border-radius:12px; padding:1.75rem;">
                <div class="feature-icon-light" style="margin:0 0 1.25rem;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 1.05rem; color: #1C2B27; margin-bottom: 0.6rem; font-weight: 600;">Daily Remarks</h3>
                <p style="color: #6B7B78; line-height: 1.65; font-size: 0.875rem;">
                    Track maintenance and curatorial notes to ensure proper preservation.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: #1C2B27; padding: 5rem 2rem; text-align: center;">
    <div class="container">
        <div style="max-width: 580px; margin: 0 auto;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: clamp(1.75rem, 4vw, 2.5rem); font-weight: 600; color: white; margin-bottom: 1rem; letter-spacing:-0.01em;">
                Experience Heritage Like Never Before
            </h2>
            <p style="font-size: 0.95rem; color: rgba(255,255,255,0.5); margin-bottom: 2.5rem; line-height: 1.75;">
                Discover Calapan&rsquo;s rich cultural heritage through innovative technology.
            </p>
            
            <div style="display: flex; gap: 0.875rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo BASE_URL; ?>artifacts" style="background: #C9A96E; color: #1C2B27; font-weight: 700; font-size:0.875rem; padding: 0.875rem 2rem; border-radius: 8px; text-decoration: none; letter-spacing:0.02em;" onmouseover="this.style.background='#B8944F'" onmouseout="this.style.background='#C9A96E'">
                    Explore Collection
                </a>
                <a href="<?php echo BASE_URL; ?>scan" style="background: rgba(255,255,255,0.08); color: white; font-weight: 600; font-size:0.875rem; padding: 0.875rem 2rem; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; text-decoration: none;" onmouseover="this.style.background='rgba(255,255,255,0.15)'" onmouseout="this.style.background='rgba(255,255,255,0.08)'">
                    Scan QR Code
                </a>
            </div>
        </div>
    </div>
</section>

<?php $this->call->view('footer'); ?>
