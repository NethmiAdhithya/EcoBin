@extends('layouts.app')

@section('title', 'Contact Us - EcoBin Waste Management')

@section('content')
<div class="contact-page">
    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1>Get In Touch</h1>
                <p class="hero-subtitle">We're here to help with all your waste management needs. Reach out to us for support, inquiries, or partnership opportunities.</p>
            </div>
        </div>
    </section>

    <!-- Contact Main Section -->
    <section class="contact-main">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-section">
                    <div class="form-header">
                        <div class="header-accent"></div>
                        <h2>Send Us a Message</h2>
                    </div>
                    <p class="form-subtitle">Fill out the form below and our team will get back to you within 24 hours.</p>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <div class="alert-content">
                                <h4>Message Sent Successfully!</h4>
                                <p>{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-error">
                            <div class="alert-content">
                                <h4>Please fix the following errors:</h4>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form class="contact-form" action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Enter your full name">
                                @error('name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Enter your email address">
                                @error('email')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number">
                            @error('phone')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>
                                <option value="General Inquiry" {{ old('subject') == 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                <option value="Service Support" {{ old('subject') == 'Service Support' ? 'selected' : '' }}>Service Support</option>
                                <option value="Billing Question" {{ old('subject') == 'Billing Question' ? 'selected' : '' }}>Billing Question</option>
                                <option value="Partnership" {{ old('subject') == 'Partnership' ? 'selected' : '' }}>Partnership Opportunity</option>
                                <option value="Technical Issue" {{ old('subject') == 'Technical Issue' ? 'selected' : '' }}>Technical Issue</option>
                                <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('subject')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="6" required placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <span class="btn-text">Send Message</span>
                            <span class="btn-loader" style="display: none;">Sending...</span>
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="contact-info-section">
                    <div class="info-header">
                        <div class="header-accent"></div>
                        <h2>Contact Information</h2>
                    </div>
                    <p class="info-subtitle">Multiple ways to reach our dedicated support team.</p>

                    <div class="contact-methods">
                        <div class="contact-method" style="--method-color: #2e8b57;">
                            <div class="method-indicator"></div>
                            <div class="method-content">
                                <h3>Visit Our Office</h3>
                                <p>123 Green Street<br>Eco City, EC 12345<br>Sri Lanka</p>
                                <a href="#" class="method-link">Get Directions →</a>
                            </div>
                        </div>
                        
                        <div class="contact-method" style="--method-color: #1e88e5;">
                            <div class="method-indicator"></div>
                            <div class="method-content">
                                <h3>Call Us</h3>
                                <p>+94 11 234 5678<br>+94 77 123 4567</p>
                                <p class="method-note">Mon-Fri: 8:00 AM - 6:00 PM</p>
                                <a href="tel:+94112345678" class="method-link">Call Now →</a>
                            </div>
                        </div>
                        
                        <div class="contact-method" style="--method-color: #ff9800;">
                            <div class="method-indicator"></div>
                            <div class="method-content">
                                <h3>Email Us</h3>
                                <p>info@ecobin.lk<br>support@ecobin.lk</p>
                                <p class="method-note">We respond within 24 hours</p>
                                <a href="mailto:info@ecobin.lk" class="method-link">Send Email →</a>
                            </div>
                        </div>
                        
                        <div class="contact-method" style="--method-color: #9c27b0;">
                            <div class="method-indicator"></div>
                            <div class="method-content">
                                <h3>Business Hours</h3>
                                <p>
                                    <strong>Monday - Friday:</strong><br>8:00 AM - 6:00 PM<br>
                                    <strong>Saturday:</strong><br>8:00 AM - 1:00 PM<br>
                                    <strong>Sunday:</strong><br>Closed
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="emergency-contact">
                        <div class="emergency-indicator"></div>
                        <div class="emergency-content">
                            <h3>Emergency Service</h3>
                            <p>For urgent waste collection issues outside business hours</p>
                            <a href="tel:+94771234567" class="emergency-btn">+94 77 123 4567</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <div class="header-accent"></div>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions about our services</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <div class="question-indicator"></div>
                        <h3>How do I request a waste collection?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Simply log into your customer dashboard and use the "Request Collection" form. You'll need to specify the waste type, location, and preferred collection date. Our system will confirm your request immediately.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <div class="question-indicator"></div>
                        <h3>What types of waste do you collect?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We collect plastic, glass, organic waste, metal, and e-waste. All materials are properly sorted and sent to certified recycling facilities. Hazardous materials require special handling - please contact us first.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <div class="question-indicator"></div>
                        <h3>How can I track my collection request?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>You can track your request in real-time through your dashboard under "My Requests". You'll receive status updates via email and SMS as your collection progresses through scheduling, dispatch, and completion.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <div class="question-indicator"></div>
                        <h3>What are your service areas?</h3>
                        <span class="faq-toggle">+</span>
                    </div>
                    <div class="faq-answer">
                        <p>We currently serve major urban areas across Sri Lanka including Colombo, Kandy, Galle, and Jaffna. We're expanding rapidly - contact us to check if we serve your area or to request expansion to your location.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="section-header">
                <div class="header-accent"></div>
                <h2>Find Our Office</h2>
                <p>Visit us at our headquarters in Eco City</p>
            </div>
            <div class="map-container">
                <div class="map-placeholder">
                    <div class="map-content">
                        <div class="map-visual">
                            <div class="map-pin"></div>
                        </div>
                        <h3>Interactive Map</h3>
                        <p>Our office location will be displayed here with directions and nearby landmarks.</p>
                        <div class="map-address">
                            <strong>EcoBin Headquarters</strong><br>
                            123 Green Street, Eco City<br>
                            Sri Lanka 12345
                        </div>
                        <button class="map-btn">View Larger Map</button>
                    </div>
                </div>
                <div class="map-sidebar">
                    <h4>Getting Here</h4>
                    <div class="transport-options">
                        <div class="transport-option">
                            <div class="transport-indicator car-indicator"></div>
                            <div>
                                <strong>By Car</strong>
                                <p>Parking available onsite</p>
                            </div>
                        </div>
                        <div class="transport-option">
                            <div class="transport-indicator bus-indicator"></div>
                            <div>
                                <strong>By Bus</strong>
                                <p>Bus stop 200m away</p>
                            </div>
                        </div>
                        <div class="transport-option">
                            <div class="transport-indicator train-indicator"></div>
                            <div>
                                <strong>By Train</strong>
                                <p>10 min walk from station</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.contact-page {
    min-height: 100vh;
}

/* Hero Section */
.contact-hero {
    position: relative;
    height: 50vh;
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    background: linear-gradient(135deg, #1a3c27 0%, #2e8b57 50%, #34a853 100%);
    overflow: hidden;
}

.contact-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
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
    font-size: 3.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
}

.hero-subtitle {
    font-size: 1.3rem;
    opacity: 0.95;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
    line-height: 1.6;
}

/* Contact Main Section */
.contact-main {
    padding: 80px 20px;
    background: #f8fdf9;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 60px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Headers with Accents */
.form-header, .info-header, .section-header {
    position: relative;
    margin-bottom: 1.5rem;
}

.header-accent {
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #2e8b57, #34a853);
    border-radius: 2px;
    margin-bottom: 1rem;
}

/* Contact Form Section */
.contact-form-section {
    background: white;
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
}

.contact-form-section h2 {
    font-size: 2.2rem;
    margin-bottom: 0.5rem;
    color: #2e8b57;
    font-weight: 700;
}

.form-subtitle {
    color: #666;
    margin-bottom: 2.5rem;
    font-size: 1.1rem;
}

/* Alerts */
.alert {
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 2rem;
    border-left: 4px solid;
}

.alert-success {
    background: #f0f9f4;
    border-color: #2e8b57;
    color: #155724;
}

.alert-error {
    background: #fdf2f2;
    border-color: #dc3545;
    color: #721c24;
}

.alert-content h4 {
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.alert-content ul {
    margin: 0.5rem 0 0 0;
    padding-left: 1.5rem;
}

/* Form Styles */
.contact-form {
    margin-top: 1rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 0.95rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e8f5e8;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8fdf9;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #2e8b57;
    background: white;
    box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 140px;
    font-family: inherit;
}

.error-message {
    color: #dc3545;
    font-size: 0.85rem;
    margin-top: 5px;
    display: block;
}

.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #2e8b57, #34a853);
    color: white;
    border: none;
    padding: 16px;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 1rem;
    position: relative;
    overflow: hidden;
}

.submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
}

.submit-btn:hover::before {
    left: 100%;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(46, 139, 87, 0.3);
}

/* Contact Info Section */
.contact-info-section {
    background: white;
    padding: 40px 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
    height: fit-content;
}

.contact-info-section h2 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    color: #2e8b57;
    font-weight: 700;
}

.info-subtitle {
    color: #666;
    margin-bottom: 2.5rem;
    font-size: 1rem;
}

.contact-methods {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-method {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 20px;
    background: #f8fdf9;
    border-radius: 12px;
    border-left: 4px solid var(--method-color);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.contact-method::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s ease;
}

.contact-method:hover::before {
    left: 100%;
}

.contact-method:hover {
    transform: translateX(5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.method-indicator {
    width: 12px;
    height: 12px;
    background: var(--method-color);
    border-radius: 50%;
    margin-top: 6px;
    flex-shrink: 0;
}

.method-content h3 {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    color: var(--method-color);
    font-weight: 600;
}

.method-content p {
    color: #666;
    line-height: 1.5;
    margin-bottom: 0.5rem;
}

.method-note {
    font-size: 0.85rem;
    color: #888;
    font-style: italic;
}

.method-link {
    color: var(--method-color);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.method-link:hover {
    color: var(--method-color);
    letter-spacing: 0.5px;
}

/* Emergency Contact */
.emergency-contact {
    background: linear-gradient(135deg, #ff3535, #fd6d6d);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin-top: 2rem;
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
    overflow: hidden;
}

.emergency-contact::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    animation: shine 3s infinite;
}

@keyframes shine {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

.emergency-indicator {
    width: 8px;
    height: 40px;
    background: white;
    border-radius: 4px;
    flex-shrink: 0;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.emergency-content h3 {
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
}

.emergency-content p {
    opacity: 0.9;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.emergency-btn {
    background: white;
    color: #ca0000;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.emergency-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
}

/* FAQ Section */
.faq-section {
    padding: 80px 20px;
    background: white;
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

.faq-grid {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    border: 1px solid #e8f5e8;
    border-radius: 12px;
    margin-bottom: 15px;
    overflow: hidden;
    background: #f8fdf9;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: #2e8b57;
}

.faq-question {
    padding: 25px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: background 0.3s ease;
    position: relative;
}

.faq-question:hover {
    background: #e8f5e8;
}

.question-indicator {
    width: 8px;
    height: 8px;
    background: #2e8b57;
    border-radius: 50%;
    flex-shrink: 0;
}

.faq-question h3 {
    font-size: 1.2rem;
    color: #2e8b57;
    font-weight: 600;
    margin: 0;
    flex: 1;
}

.faq-toggle {
    font-size: 1.5rem;
    color: #2e8b57;
    font-weight: 300;
    transition: transform 0.3s ease;
}

.faq-answer {
    padding: 0 25px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item.active .faq-answer {
    padding: 0 25px 25px 60px;
    max-height: 200px;
}

.faq-item.active .faq-toggle {
    transform: rotate(45deg);
}

.faq-answer p {
    color: #666;
    line-height: 1.6;
    margin: 0;
}

/* Map Section */
.map-section {
    padding: 80px 20px;
    background: #f8fdf9;
}

.map-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.map-placeholder {
    background: white;
    border-radius: 15px;
    padding: 60px 40px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
    position: relative;
    overflow: hidden;
}

.map-placeholder::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2e8b57, #34a853);
}

.map-content {
    max-width: 400px;
    margin: 0 auto;
}

.map-visual {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #2e8b57, #34a853);
    border-radius: 50%;
    margin: 0 auto 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.map-pin {
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    position: relative;
}

.map-pin::after {
    content: '';
    position: absolute;
    top: -8px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-left: 6px solid transparent;
    border-right: 6px solid transparent;
    border-bottom: 8px solid white;
}

.map-content h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #2e8b57;
}

.map-content p {
    color: #666;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.map-address {
    background: #f8fdf9;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 2rem;
    color: #555;
    border-left: 4px solid #2e8b57;
}

.map-btn {
    background: #2e8b57;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.map-btn:hover {
    background: #256f46;
    transform: translateY(-2px);
}

.map-sidebar {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(46, 139, 87, 0.1);
    border: 1px solid #e8f5e8;
    height: fit-content;
}

.map-sidebar h4 {
    color: #2e8b57;
    margin-bottom: 1.5rem;
    font-size: 1.3rem;
}

.transport-options {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.transport-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f8fdf9;
    border-radius: 8px;
    transition: transform 0.3s ease;
}

.transport-option:hover {
    transform: translateX(5px);
}

.transport-indicator {
    width: 20px;
    height: 20px;
    border-radius: 4px;
    flex-shrink: 0;
}

.car-indicator { background: #2e8b57; }
.bus-indicator { background: #1e88e5; }
.train-indicator { background: #ff9800; }

.transport-option strong {
    color: #2e8b57;
    display: block;
    margin-bottom: 2px;
}

.transport-option p {
    color: #666;
    font-size: 0.9rem;
    margin: 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .contact-form-section,
    .contact-info-section {
        padding: 30px 25px;
    }

    .hero-content h1 {
        font-size: 2.5rem;
    }

    .section-header h2 {
        font-size: 2.2rem;
    }

    .map-container {
        grid-template-columns: 1fr;
    }

    .contact-hero {
        height: 40vh;
        min-height: 300px;
    }

    .faq-item.active .faq-answer {
        padding: 0 25px 25px 25px;
    }
}

@media (max-width: 480px) {
    .contact-main {
        padding: 50px 15px;
    }

    .hero-content h1 {
        font-size: 2rem;
    }

    .contact-method {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }

    .method-indicator {
        align-self: center;
    }

    .emergency-contact {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }

    .emergency-indicator {
        width: 40px;
        height: 8px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Toggle functionality
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        question.addEventListener('click', () => {
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                }
            });
            
            // Toggle current item
            item.classList.toggle('active');
        });
    });

    // Form submission loading state
    const contactForm = document.querySelector('.contact-form');
    const submitBtn = contactForm?.querySelector('.submit-btn');
    
    if (contactForm && submitBtn) {
        contactForm.addEventListener('submit', function() {
            const btnText = submitBtn.querySelector('.btn-text');
            const btnLoader = submitBtn.querySelector('.btn-loader');
            
            if (btnText && btnLoader) {
                btnText.style.display = 'none';
                btnLoader.style.display = 'inline';
            }
            
            submitBtn.disabled = true;
        });
    }

    // Emergency button click handler
    const emergencyBtn = document.querySelector('.emergency-btn');
    if (emergencyBtn) {
        emergencyBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Here you could trigger a phone call or show a confirmation
            alert('Calling Emergency Service: +94 77 123 4567');
        });
    }

    // Map button click handler
    const mapBtn = document.querySelector('.map-btn');
    if (mapBtn) {
        mapBtn.addEventListener('click', function() {
            alert('Opening larger map view...');
        });
    }
});
</script>
@endsection