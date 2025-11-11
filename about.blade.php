@extends('layouts.app')

@section('title', 'About Us - EcoBin Waste Management')

@section('content')
<div class="about-page">
    <!-- Hero Header Section -->
    <section class="about-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>About EcoBin</h1>
                <p class="hero-subtitle">Leading the Revolution in Smart Waste Management Solutions</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">5+</div>
                        <div class="stat-label">Years of Excellence</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Cities Served</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">99%</div>
                        <div class="stat-label">Service Reliability</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-vision-section">
        <div class="container">
            <div class="mission-vision-grid">
                <div class="mission-card">
                    <div class="card-header">
                        <div class="card-accent mission-accent"></div>
                        <h3>Our Mission</h3>
                    </div>
                    <p>To revolutionize waste management through innovative technology, creating cleaner, sustainable communities while promoting environmental responsibility and efficient resource utilization.</p>
                </div>
                <div class="vision-card">
                    <div class="card-header">
                        <div class="card-accent vision-accent"></div>
                        <h3>Our Vision</h3>
                    </div>
                    <p>To become the global leader in smart waste solutions, transforming how cities manage waste through AI-driven optimization and community-focused sustainable practices.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <h2>Our Story</h2>
                    <p>Founded in 2019, EcoBin emerged from a simple observation: traditional waste management systems were inefficient, opaque, and environmentally damaging. Our founders, a team of environmental engineers and tech innovators, set out to change this.</p>
                    <p>Today, we've grown into a comprehensive waste management platform serving thousands of customers across multiple cities, all while maintaining our commitment to sustainability and technological excellence.</p>
                    <div class="story-highlights">
                        <div class="highlight">
                            <div class="highlight-number">2019</div>
                            <div class="highlight-text">Company Founded</div>
                        </div>
                        <div class="highlight">
                            <div class="highlight-number">2020</div>
                            <div class="highlight-text">First City Launch</div>
                        </div>
                        <div class="highlight">
                            <div class="highlight-number">2022</div>
                            <div class="highlight-text">AI Integration</div>
                        </div>
                        <div class="highlight">
                            <div class="highlight-number">2024</div>
                            <div class="highlight-text">National Expansion</div>
                        </div>
                    </div>
                </div>
                <div class="story-visual">
                    <div class="visual-card sustainability-card">
                        <h4>Sustainable Impact</h4>
                        <p>Reduced carbon emissions by 45% through optimized routing</p>
                    </div>
                    <div class="visual-card economy-card">
                        <h4>Circular Economy</h4>
                        <p>75% of collected waste is recycled or repurposed</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Core Values</h2>
                <p>The principles that guide every decision we make</p>
            </div>
            <div class="values-grid">
                <div class="value-item" style="--value-color: #2e8b57;">
                    <div class="value-header">
                        <div class="value-dot"></div>
                        <h3>Sustainability First</h3>
                    </div>
                    <p>We prioritize environmental impact in every aspect of our operations, from route optimization to recycling initiatives.</p>
                </div>
                <div class="value-item" style="--value-color: #1e88e5;">
                    <div class="value-header">
                        <div class="value-dot"></div>
                        <h3>Innovation Driven</h3>
                    </div>
                    <p>Leveraging cutting-edge technology to solve complex waste management challenges efficiently.</p>
                </div>
                <div class="value-item" style="--value-color: #ff9800;">
                    <div class="value-header">
                        <div class="value-dot"></div>
                        <h3>Community Focused</h3>
                    </div>
                    <p>Building partnerships with local communities to create cleaner, healthier living environments for all.</p>
                </div>
                <div class="value-item" style="--value-color: #9c27b0;">
                    <div class="value-header">
                        <div class="value-dot"></div>
                        <h3>Transparent Operations</h3>
                    </div>
                    <p>Providing real-time tracking and clear reporting on our environmental impact and service quality.</p>
                </div>
                <div class="value-item" style="--value-color: #f44336;">
                    <div class="value-header">
                        <div class="value-dot"></div>
                        <h3>Reliability</h3>
                    </div>
                    <p>Consistent, dependable service that our customers can trust day in and day out.</p>
                </div>
                <div class="value-item" style="--value-color: #607d8b;">
                    <div class="value-header">
                        <div class="value-dot"></div>
                        <h3>Continuous Improvement</h3>
                    </div>
                    <p>Constantly evolving our processes and technology to deliver better results for our customers and the planet.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Approach Section -->
    <section class="approach-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Innovative Approach</h2>
                <p>How we're changing waste management for the better</p>
            </div>
            <div class="approach-steps">
                <div class="approach-step">
                    <div class="step-indicator">
                        <div class="step-number">01</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step-content">
                        <h3>Smart Technology Integration</h3>
                        <p>Advanced AI algorithms optimize collection routes, reducing fuel consumption and emissions by up to 30% while improving service efficiency.</p>
                    </div>
                </div>
                <div class="approach-step">
                    <div class="step-indicator">
                        <div class="step-number">02</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step-content">
                        <h3>Professional Workforce</h3>
                        <p>Our highly trained team of waste management professionals ensures safe, efficient collection and proper handling of all materials.</p>
                    </div>
                </div>
                <div class="approach-step">
                    <div class="step-indicator">
                        <div class="step-number">03</div>
                        <div class="step-line"></div>
                    </div>
                    <div class="step-content">
                        <h3>Customer-Centric Service</h3>
                        <p>Easy scheduling, real-time tracking, and responsive support make waste management simple and transparent for our customers.</p>
                    </div>
                </div>
                <div class="approach-step">
                    <div class="step-indicator">
                        <div class="step-number">04</div>
                    </div>
                    <div class="step-content">
                        <h3>Sustainable Processing</h3>
                        <p>We ensure maximum recycling and proper disposal, working with certified partners to minimize environmental impact.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Stats Section -->
    <section class="impact-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Impact</h2>
                <p>Measuring success through positive environmental and social change</p>
            </div>
            <div class="impact-grid">
                <div class="impact-stat">
                    <div class="impact-number">10,000+</div>
                    <div class="impact-label">Happy Customers</div>
                    <div class="impact-desc">Served with reliable waste management solutions</div>
                </div>
                <div class="impact-stat">
                    <div class="impact-number">50,000+</div>
                    <div class="impact-label">Collections Completed</div>
                    <div class="impact-desc">With 99.2% on-time performance</div>
                </div>
                <div class="impact-stat">
                    <div class="impact-number">150+</div>
                    <div class="impact-label">Trained Professionals</div>
                    <div class="impact-desc">Dedicated to excellence in service delivery</div>
                </div>
                <div class="impact-stat">
                    <div class="impact-number">2,500+</div>
                    <div class="impact-label">Tons Recycled</div>
                    <div class="impact-desc">Diverted from landfills annually</div>
                </div>
                <div class="impact-stat">
                    <div class="impact-number">45%</div>
                    <div class="impact-label">Emission Reduction</div>
                    <div class="impact-desc">Through optimized routing systems</div>
                </div>
                <div class="impact-stat">
                    <div class="impact-number">95%</div>
                    <div class="impact-label">Customer Satisfaction</div>
                    <div class="impact-desc">Based on quarterly feedback surveys</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="about-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Join Our Mission</h2>
                <p>Be part of the solution for a cleaner, greener future. Together, we can make a lasting impact on our environment.</p>
                <div class="cta-buttons">
                    @if(auth()->check())
                        <a href="{{ route('customer.request') }}" class="btn btn-primary">Request Collection</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                    @endif
                    <a href="{{ route('contact') }}" class="btn btn-secondary">Contact Us</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.about-page {
    min-height: 100vh;
}

/* Hero Section */
.about-hero {
    position: relative;
    height: 70vh;
    min-height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    background: linear-gradient(135deg, #1a3c27 0%, #2e8b57 50%, #34a853 100%);
    overflow: hidden;
}

.about-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('https://images.unsplash.com/photo-1562077980-9f6aac2d7ce4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
    background-size: cover;
    background-position: center;
    opacity: 0.3;
    z-index: 1;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    max-width: 800px;
    padding: 0 20px;
}

.hero-content h1 {
    font-size: 4rem;
    margin-bottom: 1rem;
    font-weight: 700;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
}

.hero-subtitle {
    font-size: 1.4rem;
    margin-bottom: 3rem;
    opacity: 0.95;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #ffd700;
}

.stat-label {
    font-size: 0.9rem;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Mission & Vision Section */
.mission-vision-section {
    padding: 80px 20px;
    background: #f8fdf9;
}

.mission-vision-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 40px;
    max-width: 1000px;
    margin: 0 auto;
}

.mission-card, .vision-card {
    background: white;
    padding: 50px 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
    transition: transform 0.3s ease;
    position: relative;
    overflow: hidden;
}

.mission-card:hover, .vision-card:hover {
    transform: translateY(-5px);
}

.card-header {
    margin-bottom: 2rem;
    position: relative;
}

.card-accent {
    width: 60px;
    height: 4px;
    border-radius: 2px;
    margin-bottom: 1.5rem;
}

.mission-accent {
    background: linear-gradient(90deg, #2e8b57, #34a853);
}

.vision-accent {
    background: linear-gradient(90deg, #1e88e5, #64b5f6);
}

.mission-card h3, .vision-card h3 {
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    color: #2e8b57;
    font-weight: 600;
}

.mission-card p, .vision-card p {
    color: #666;
    line-height: 1.7;
    font-size: 1.1rem;
}

/* Story Section */
.story-section {
    padding: 80px 20px;
    background: white;
}

.story-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    max-width: 1200px;
    margin: 0 auto;
    align-items: start;
}

.story-text h2 {
    font-size: 2.5rem;
    margin-bottom: 2rem;
    color: #2e8b57;
    font-weight: 700;
}

.story-text p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #555;
    margin-bottom: 2rem;
}

.story-highlights {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 3rem;
}

.highlight {
    text-align: center;
    padding: 25px 20px;
    background: #f8fdf9;
    border-radius: 12px;
    border-left: 4px solid #2e8b57;
    transition: transform 0.3s ease;
}

.highlight:hover {
    transform: translateY(-3px);
}

.highlight-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: #2e8b57;
    margin-bottom: 0.5rem;
}

.highlight-text {
    font-size: 0.9rem;
    color: #666;
    font-weight: 500;
}

.story-visual {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.visual-card {
    color: white;
    padding: 35px 25px;
    border-radius: 15px;
    text-align: center;
    transition: transform 0.3s ease;
}

.visual-card:hover {
    transform: translateY(-5px);
}

.sustainability-card {
    background: linear-gradient(135deg, #2e8b57, #34a853);
}

.economy-card {
    background: linear-gradient(135deg, #ff9800, #ffb74d);
}

.visual-card h4 {
    font-size: 1.3rem;
    margin-bottom: 1rem;
    font-weight: 600;
}

.visual-card p {
    font-size: 0.95rem;
    opacity: 0.9;
    line-height: 1.5;
}

/* Values Section */
.values-section {
    padding: 80px 20px;
    background: #f8fdf9;
}

.section-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 4rem;
}

.section-header h2 {
    font-size: 2.8rem;
    margin-bottom: 1rem;
    color: #2e8b57;
    font-weight: 700;
}

.section-header p {
    font-size: 1.2rem;
    color: #666;
    line-height: 1.6;
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.value-item {
    background: white;
    padding: 35px 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.value-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: var(--value-color);
}

.value-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(46, 139, 87, 0.15);
}

.value-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 1.5rem;
}

.value-dot {
    width: 12px;
    height: 12px;
    background: var(--value-color);
    border-radius: 50%;
    flex-shrink: 0;
}

.value-item h3 {
    font-size: 1.4rem;
    color: var(--value-color);
    font-weight: 600;
    margin: 0;
}

.value-item p {
    color: #666;
    line-height: 1.6;
    font-size: 1rem;
    margin: 0;
}

/* Approach Section */
.approach-section {
    padding: 80px 20px;
    background: white;
}

.approach-steps {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
}

.approach-step {
    display: flex;
    align-items: flex-start;
    gap: 30px;
    margin-bottom: 40px;
    padding: 30px;
    background: #f8fdf9;
    border-radius: 15px;
    border-left: 5px solid #2e8b57;
    transition: transform 0.3s ease;
}

.approach-step:hover {
    transform: translateX(10px);
}

.step-indicator {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.step-number {
    font-size: 1.2rem;
    font-weight: 700;
    color: #2e8b57;
    background: white;
    padding: 12px 18px;
    border-radius: 10px;
    min-width: 60px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(46, 139, 87, 0.2);
}

.step-line {
    width: 2px;
    height: 40px;
    background: linear-gradient(to bottom, #2e8b57, transparent);
}

.approach-step:last-child .step-line {
    display: none;
}

.step-content h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #2e8b57;
    font-weight: 600;
}

.step-content p {
    color: #666;
    line-height: 1.7;
    font-size: 1.05rem;
    margin: 0;
}

/* Impact Section */
.impact-section {
    padding: 80px 20px;
    background: linear-gradient(135deg, #1a3c27 0%, #2e8b57 100%);
    color: white;
}

.impact-section .section-header h2 {
    color: white;
}

.impact-section .section-header p {
    color: rgba(255, 255, 255, 0.9);
}

.impact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.impact-stat {
    text-align: center;
    padding: 35px 25px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: transform 0.3s ease;
}

.impact-stat:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.15);
}

.impact-number {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #ffd700;
}

.impact-label {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.impact-desc {
    font-size: 0.9rem;
    opacity: 0.8;
}

/* CTA Section */
.about-cta {
    padding: 80px 20px;
    background: #f8fdf9;
    text-align: center;
}

.cta-content {
    max-width: 600px;
    margin: 0 auto;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    color: #2e8b57;
    font-weight: 700;
}

.cta-content p {
    font-size: 1.2rem;
    color: #666;
    margin-bottom: 2.5rem;
    line-height: 1.6;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 15px 35px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-primary {
    background: #2e8b57;
    color: white;
}

.btn-primary:hover {
    background: #256f46;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(46, 139, 87, 0.3);
}

.btn-secondary {
    background: transparent;
    color: #2e8b57;
    border-color: #2e8b57;
}

.btn-secondary:hover {
    background: #2e8b57;
    color: white;
    transform: translateY(-2px);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2.5rem;
    }

    .hero-subtitle {
        font-size: 1.1rem;
    }

    .hero-stats {
        gap: 20px;
    }

    .stat-number {
        font-size: 2rem;
    }

    .mission-vision-grid {
        grid-template-columns: 1fr;
    }

    .story-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .story-highlights {
        grid-template-columns: 1fr;
    }

    .values-grid {
        grid-template-columns: 1fr;
    }

    .approach-step {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }

    .step-indicator {
        flex-direction: row;
        gap: 20px;
    }

    .step-line {
        width: 40px;
        height: 2px;
        background: linear-gradient(to right, #2e8b57, transparent);
    }

    .impact-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }

    .btn {
        width: 250px;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .about-hero {
        height: 60vh;
        min-height: 400px;
    }

    .hero-content h1 {
        font-size: 2rem;
    }

    .impact-grid {
        grid-template-columns: 1fr;
    }

    .section-header h2 {
        font-size: 2rem;
    }

    .mission-card, .vision-card {
        padding: 30px 20px;
    }

    .value-item {
        padding: 25px 20px;
    }
}
</style>
@endsection