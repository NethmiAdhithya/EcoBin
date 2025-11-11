<header class="{{ auth()->check() ? auth()->user()->role . '-header' : 'default-header' }}">
    <div class="header-container">
        <!-- Logo Section -->
        <div class="logo-section">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-icon">♻️</span>
                <span class="logo-text">EcoBin</span>
                <span class="logo-badge">Pro</span>
            </a>
        </div>

        <!-- Desktop Navigation -->
        <nav class="desktop-nav">
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <span class="nav-icon"></span>
                    <span class="nav-text">Home</span>
                </a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                    <span class="nav-icon"></span>
                    <span class="nav-text">About</span>
                </a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <span class="nav-icon"></span>
                    <span class="nav-text">Contact</span>
                </a>
            </div>
        </nav>

        <!-- User Section -->
        <div class="user-section">
            @auth
                <!-- User Profile Dropdown -->
                <div class="user-dropdown">
                    <button class="user-trigger">
                        <div class="user-avatar">
                            <span class="avatar-icon">👤</span>
                            <span class="user-status online"></span>
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ auth()->user()->name }}</span>
                            <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
                        </div>
                        <span class="dropdown-arrow">⌄</span>
                    </button>
                    
                    <div class="dropdown-menu">
                        <div class="dropdown-header">
                            <div class="user-avatar">
                                <span class="avatar-icon">👤</span>
                            </div>
                            <div class="user-details">
                                <span class="user-name">{{ auth()->user()->name }}</span>
                                <span class="user-email">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                        
                        <div class="dropdown-divider"></div>
                        
                        @if(auth()->user()->role === 'customer')
                            <a href="{{ route('customer.dashboard') }}" class="dropdown-item">
                                <span class="item-icon">📊</span>
                                <span class="item-text">Dashboard</span>
                            </a>
                            <a href="{{ route('customer.profile') }}" class="dropdown-item">
                                <span class="item-icon">👤</span>
                                <span class="item-text">My Profile</span>
                            </a>
                        @elseif(auth()->user()->role === 'worker')
                            <a href="{{ route('worker.dashboard') }}" class="dropdown-item">
                                <span class="item-icon">🛠️</span>
                                <span class="item-text">Dashboard</span>
                            </a>
                            <a href="{{ route('worker.tasks') }}" class="dropdown-item">
                                <span class="item-icon">📋</span>
                                <span class="item-text">My Tasks</span>
                            </a>
                        @elseif(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                <span class="item-icon">⚙️</span>
                                <span class="item-text">Admin Panel</span>
                            </a>
                        @endif
                        
                        <div class="dropdown-divider"></div>
                        
                        <form method="POST" action="{{ route('logout') }}" class="dropdown-form">
                            @csrf
                            <button type="submit" class="dropdown-item logout-btn">
                                <span class="item-icon">🚪</span>
                                <span class="item-text">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Notifications Bell -->
                <div class="notifications">
                    <button class="notification-btn">
                        <span class="notification-icon">🔔</span>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="notification-dropdown">
                        <div class="notification-header">
                            <h4>Notifications</h4>
                            <span class="notification-count">3 new</span>
                        </div>
                        <div class="notification-list">
                            <div class="notification-item unread">
                                <div class="notification-icon success">✓</div>
                                <div class="notification-content">
                                    <p class="notification-title">Collection Scheduled</p>
                                    <p class="notification-time">2 min ago</p>
                                </div>
                            </div>
                            <div class="notification-item unread">
                                <div class="notification-icon info">ℹ️</div>
                                <div class="notification-content">
                                    <p class="notification-title">New Message</p>
                                    <p class="notification-time">1 hour ago</p>
                                </div>
                            </div>
                            <div class="notification-item">
                                <div class="notification-icon warning">⚠️</div>
                                <div class="notification-content">
                                    <p class="notification-title">Route Update</p>
                                    <p class="notification-time">2 hours ago</p>
                                </div>
                            </div>
                        </div>
                        <div class="notification-footer">
                            <a href="#" class="view-all">View All Notifications</a>
                        </div>
                    </div>
                </div>

            @else
                <!-- Auth Buttons for Guests -->
                <div class="auth-buttons">
                    <a href="{{ route('login') }}" class="auth-btn login-btn">
                        <span class="btn-icon"></span>
                        <span class="btn-text">Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="auth-btn register-btn">
                        <span class="btn-icon"></span>
                        <span class="btn-text">Register</span>
                    </a>
                </div>
            @endauth

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <div class="mobile-nav-links">
            <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span>
                <span class="nav-text">Home</span>
            </a>
            <a href="{{ route('about') }}" class="mobile-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                <span class="nav-icon">ℹ️</span>
                <span class="nav-text">About</span>
            </a>
            <a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                <span class="nav-icon">📞</span>
                <span class="nav-text">Contact</span>
            </a>
            
            @guest
                <a href="{{ route('login') }}" class="mobile-nav-link">
                    <span class="nav-icon">🔐</span>
                    <span class="nav-text">Login</span>
                </a>
                <a href="{{ route('register') }}" class="mobile-nav-link">
                    <span class="nav-icon">🚀</span>
                    <span class="nav-text">Register</span>
                </a>
            @endguest
        </div>
    </nav>
</header>

<style>
/* Header Base Styles */
header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: white;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    transition: all 0.3s ease;
}

.header-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    height: 70px;
}

/* Logo Section */
.logo-section {
    flex-shrink: 0;
}

.logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    font-weight: 700;
    font-size: 1.5rem;
    color: #2e8b57;
    transition: transform 0.3s ease;
}

.logo:hover {
    transform: scale(1.05);
}

.logo-icon {
    font-size: 1.8rem;
    margin-right: 8px;
}

.logo-text {
    background: linear-gradient(135deg, #2e8b57, #34a853);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.logo-badge {
    background: #ff6b35;
    color: white;
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 12px;
    margin-left: 8px;
    font-weight: 600;
}

/* Desktop Navigation */
.desktop-nav {
    display: flex;
    align-items: center;
}

.nav-links {
    display: flex;
    gap: 2px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    text-decoration: none;
    color: #666;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-weight: 500;
    position: relative;
}

.nav-link:hover {
    background: #f8fdf9;
    color: #2e8b57;
    transform: translateY(-1px);
}

.nav-link.active {
    background: linear-gradient(135deg, #2e8b57, #34a853);
    color: white;
    box-shadow: 0 4px 15px rgba(46, 139, 87, 0.3);
}

.nav-link.active .nav-icon {
    transform: scale(1.1);
}

.nav-icon {
    font-size: 1.1rem;
    transition: transform 0.3s ease;
}

/* User Section */
.user-section {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* User Dropdown */
.user-dropdown {
    position: relative;
}

.user-trigger {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 16px;
    background: #f8fdf9;
    border: 1px solid #e8f5e8;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.user-trigger:hover {
    background: #e8f5e8;
    transform: translateY(-1px);
}

.user-avatar {
    position: relative;
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #2e8b57, #34a853);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.avatar-icon {
    font-size: 1.2rem;
}

.user-status {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 10px;
    height: 10px;
    background: #34a853;
    border: 2px solid white;
    border-radius: 50%;
}

.user-status.online {
    background: #34a853;
}

.user-info {
    text-align: left;
}

.user-name {
    display: block;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.user-role {
    display: block;
    font-size: 0.8rem;
    color: #666;
    text-transform: capitalize;
}

.dropdown-arrow {
    font-size: 1.2rem;
    color: #666;
    transition: transform 0.3s ease;
}

.user-dropdown:hover .dropdown-arrow {
    transform: rotate(180deg);
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    width: 280px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    padding: 8px;
    margin-top: 10px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
}

.user-dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.dropdown-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: #f8fdf9;
    border-radius: 12px;
}

.user-details .user-name {
    font-size: 1rem;
    color: #333;
}

.user-email {
    font-size: 0.85rem;
    color: #666;
}

.dropdown-divider {
    height: 1px;
    background: #e8f5e8;
    margin: 8px 0;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    text-decoration: none;
    color: #666;
    border-radius: 8px;
    transition: all 0.3s ease;
    width: 100%;
    border: none;
    background: none;
    cursor: pointer;
    font-size: 0.9rem;
}

.dropdown-item:hover {
    background: #f8fdf9;
    color: #2e8b57;
    transform: translateX(5px);
}

.item-icon {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
}

.logout-btn {
    color: #dc3545;
}

.logout-btn:hover {
    background: #ffe6e6;
    color: #dc3545;
}

.dropdown-form {
    width: 100%;
}

/* Notifications */
.notifications {
    position: relative;
}

.notification-btn {
    position: relative;
    background: #f8fdf9;
    border: 1px solid #e8f5e8;
    border-radius: 12px;
    padding: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.notification-btn:hover {
    background: #e8f5e8;
    transform: translateY(-1px);
}

.notification-icon {
    font-size: 1.2rem;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ff6b35;
    color: white;
    font-size: 0.7rem;
    padding: 2px 6px;
    border-radius: 10px;
    font-weight: 600;
    min-width: 18px;
    text-align: center;
}

.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 320px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    padding: 0;
    margin-top: 10px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
}

.notifications:hover .notification-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e8f5e8;
}

.notification-header h4 {
    margin: 0;
    color: #333;
    font-size: 1.1rem;
}

.notification-count {
    background: #2e8b57;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.notification-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.3s ease;
}

.notification-item:hover {
    background: #f8fdf9;
}

.notification-item.unread {
    background: #f0f9ff;
}

.notification-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.9rem;
    font-weight: 600;
}

.notification-icon.success {
    background: #d4f4e0;
    color: #2e8b57;
}

.notification-icon.info {
    background: #e3f2fd;
    color: #1976d2;
}

.notification-icon.warning {
    background: #fff3e0;
    color: #f57c00;
}

.notification-content {
    flex: 1;
}

.notification-title {
    margin: 0 0 4px 0;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.notification-time {
    margin: 0;
    font-size: 0.8rem;
    color: #666;
}

.notification-footer {
    padding: 16px;
    text-align: center;
    border-top: 1px solid #e8f5e8;
}

.view-all {
    color: #2e8b57;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.view-all:hover {
    text-decoration: underline;
}

/* Auth Buttons */
.auth-buttons {
    display: flex;
    gap: 10px;
}

.auth-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.login-btn {
    background: #f8fdf9;
    color: #2e8b57;
    border: 1px solid #e8f5e8;
}

.login-btn:hover {
    background: #e8f5e8;
    transform: translateY(-1px);
}

.register-btn {
    background: linear-gradient(135deg, #2e8b57, #34a853);
    color: white;
    box-shadow: 0 4px 15px rgba(46, 139, 87, 0.3);
}

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(46, 139, 87, 0.4);
}

/* Mobile Menu Toggle */
.mobile-menu-toggle {
    display: none;
    flex-direction: column;
    gap: 4px;
    background: none;
    border: none;
    padding: 8px;
    cursor: pointer;
}

.bar {
    width: 20px;
    height: 2px;
    background: #333;
    transition: all 0.3s ease;
}

/* Mobile Navigation */
.mobile-nav {
    display: none;
    background: white;
    border-top: 1px solid #e8f5e8;
    padding: 20px;
}

.mobile-nav-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.mobile-nav-link {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    text-decoration: none;
    color: #666;
    border-radius: 12px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.mobile-nav-link:hover,
.mobile-nav-link.active {
    background: #f8fdf9;
    color: #2e8b57;
}

/* Role-specific header colors */
.default-header {
    background: white;
}

.customer-header {
    background: white;
    border-bottom: 3px solid #2e8b57;
}

.worker-header {
    background: white;
    border-bottom: 3px solid #ff6b35;
}

.admin-header {
    background: white;
    border-bottom: 3px solid #6f42c1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .desktop-nav {
        display: none;
    }

    .mobile-menu-toggle {
        display: flex;
    }

    .auth-buttons {
        display: none;
    }

    .user-dropdown .user-info {
        display: none;
    }

    .header-container {
        padding: 0 15px;
    }

    .logo-text {
        display: none;
    }

    .mobile-nav.active {
        display: block;
    }
}

@media (max-width: 480px) {
    .notification-dropdown {
        width: 280px;
        right: -50px;
    }

    .dropdown-menu {
        width: 250px;
    }

    .header-container {
        height: 60px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', function() {
            mobileNav.style.display = mobileNav.style.display === 'block' ? 'none' : 'block';
            this.classList.toggle('active');
        });
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.user-dropdown')) {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.style.opacity = '0';
                menu.style.visibility = 'hidden';
            });
        }
        
        if (!event.target.closest('.notifications')) {
            document.querySelectorAll('.notification-dropdown').forEach(dropdown => {
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
            });
        }
    });

    // Header scroll effect
    let lastScroll = 0;
    const header = document.querySelector('header');
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll <= 0) {
            header.style.transform = 'translateY(0)';
            return;
        }
        
        if (currentScroll > lastScroll && currentScroll > 70) {
            header.style.transform = 'translateY(-100%)';
        } else {
            header.style.transform = 'translateY(0)';
        }
        
        lastScroll = currentScroll;
    });

    // Add active class to current page links
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link, .mobile-nav-link').forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
});
</script>