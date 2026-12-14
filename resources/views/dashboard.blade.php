@extends('layouts.master')
@section('title', 'Dashboard | Your Personalized Account Overview')
@section('description', 'Welcome to your dashboard! Here you can manage your account, view your activities, and access exclusive features tailored just for you.')
@section('keywords', 'dashboard, user account, overview, personalized, features')
@section('author', 'john doe')
@push('styles')
<style>
    :root {
        /* Primary & Secondary Blues */
        --primary: #2c5aa0;          /* --primary-blue */
        --primary-light: #3a7bd5;    /* --secondary-blue */
        --primary-lighter: #e8f1ff;  /* --light-blue */
        --primary-dark: #1a3a6e;     /* --dark-blue */
        
        /* Accent Blue */
        --secondary: #00b4d8;        /* --accent-blue */
        --secondary-light: #4dc9e0;
        --secondary-lighter: #99e0ec;
        --secondary-dark: #0090ad;
        
        /* Neutral Colors */
        --white: #ffffff;
        --off-white: #f8f9fa;
        --black: #000000;
        
        /* Text Colors */
        --text-primary: #2d3748;     /* --text-dark */
        --text-secondary: #718096;   /* --text-light */
        --text-light: #a0aec0;
        --text-on-primary: #ffffff;
        
        /* Gradients */
        --primary-gradient: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        --secondary-gradient: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);
        --accent-gradient: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-light) 100%);
        
        /* Logo Gradient */
        --logo-gradient: linear-gradient(90deg, var(--primary) 0%, var(--primary) 55%, var(--secondary) 55%, var(--secondary) 100%);
        
        /* Glow Effects */
        --primary-glow: 0 0 25px rgba(44, 90, 160, 0.5);
        --secondary-glow: 0 0 25px rgba(0, 180, 216, 0.5);
        --accent-glow: 0 0 25px rgba(26, 58, 110, 0.5);
        
        /* Shadows */
        --shadow-light: 0 2px 10px rgba(0, 0, 0, 0.06);
        --shadow-medium: 0 6px 20px rgba(0, 0, 0, 0.1);
        --shadow-heavy: 0 15px 40px rgba(0, 0, 0, 0.2);
        
        /* Additional Variables from New Scheme */
        --light-gray: var(--off-white);
        --medium-gray: #e2e8f0;
        --dark-gray: #4A5568;
        --accent-navy: var(--primary-dark);
        --accent-navy-light: var(--primary-light);
        --accent-navy-dark: #14274e;
        
        /* Transition & Radius */
        --transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        --radius: 12px;
        --radius-lg: 16px;
    }

    /* Dashboard Styles */
    .dashboard-container {
        min-height: 100vh;
        background: var(--off-white);
        padding: 2rem 1rem;
    }

    /* Dashboard Header */
    .dashboard-header {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-medium);
        animation: slideDown 0.6s ease-out;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--secondary-gradient);
        animation: gradientShift 3s infinite alternate;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }

    .user-welcome {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .user-avatar {
        width: 80px;
        height: 80px;
        background: var(--primary-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 2rem;
        font-weight: 700;
        box-shadow: var(--primary-glow);
        animation: avatarPulse 2s infinite alternate;
    }

    @keyframes avatarPulse {
        0% { transform: scale(1); }
        100% { transform: scale(1.05); }
    }

    .user-info h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .user-info .welcome-text {
        color: var(--text-secondary);
        font-size: 1rem;
    }

    /* Role Badge */
    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        animation: badgeFade 0.8s ease-out;
    }

    @keyframes badgeFade {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .role-badge.admin {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: white;
    }

    .role-badge.employee {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        color: white;
    }

    .role-badge.user {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
    }

    /* Dashboard Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Stats Cards */
    .stat-card {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        box-shadow: var(--shadow-medium);
        transition: var(--transition);
        animation: cardFade 0.6s ease-out;
        animation-fill-mode: both;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--secondary-gradient);
        transform: translateX(-100%);
        transition: transform 0.6s ease;
    }

    .stat-card:hover::before {
        transform: translateX(0);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-heavy);
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    @keyframes cardFade {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        color: var(--white);
    }

    .stat-icon.admin { background: var(--secondary-gradient); }
    .stat-icon.employee { background: linear-gradient(135deg, #10b981, #34d399); }
    .stat-icon.user { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    /* Quick Actions */
    .quick-actions {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 2rem;
        box-shadow: var(--shadow-medium);
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background: var(--secondary);
        border-radius: 2px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
    }

    .action-card {
        background: var(--off-white);
        border-radius: var(--radius);
        padding: 1.5rem;
        text-decoration: none;
        color: var(--text-primary);
        transition: var(--transition);
        border: 1px solid var(--medium-gray);
        position: relative;
        overflow: hidden;
    }

    .action-card:hover {
        background: var(--primary-lighter);
        border-color: var(--primary-light);
        transform: translateY(-3px);
        box-shadow: var(--shadow-medium);
    }

    .action-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(44, 90, 160, 0.1), transparent);
        transition: left 0.6s ease;
    }

    .action-card:hover::before {
        left: 100%;
    }

    .action-icon {
        width: 48px;
        height: 48px;
        background: var(--primary-gradient);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.5rem;
        margin-bottom: 1rem;
        transition: var(--transition);
    }

    .action-card:hover .action-icon {
        background: var(--secondary-gradient);
        transform: scale(1.1) rotate(5deg);
    }

    .action-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .action-description {
        color: var(--text-secondary);
        font-size: 0.875rem;
        line-height: 1.4;
    }

    /* Role Specific Sections */
    .admin-section,
    .employee-section,
    .user-section {
        background: var(--white);
        border-radius: var(--radius-lg);
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-medium);
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .admin-section {
        border-left: 4px solid #ef4444;
    }

    .employee-section {
        border-left: 4px solid #f59e0b;
    }

    .user-section {
        border-left: 4px solid var(--primary);
    }

    /* Admin Specific Features */
    .admin-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1rem;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        background: var(--off-white);
        border-radius: var(--radius);
        transition: var(--transition);
    }

    .feature-item:hover {
        background: var(--primary-lighter);
        transform: translateX(5px);
    }

    .feature-icon {
        width: 32px;
        height: 32px;
        background: var(--primary-gradient);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 0.875rem;
    }

    /* Recent Activity */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-top: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--off-white);
        border-radius: var(--radius);
        transition: var(--transition);
    }

    .activity-item:hover {
        background: var(--primary-lighter);
        transform: translateX(5px);
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        background: var(--secondary-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1rem;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .activity-time {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
        
        .actions-grid {
            grid-template-columns: 1fr;
        }
        
        .user-welcome {
            flex-direction: column;
            text-align: center;
        }
        
        .dashboard-header,
        .quick-actions,
        .admin-section,
        .employee-section,
        .user-section {
            padding: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .dashboard-container {
            padding: 1rem;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
        
        .user-info h1 {
            font-size: 1.5rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <div class="max-w-7xl mx-auto">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="user-welcome">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="user-info">
                    <h1>Welcome back, {{ Auth::user()->name }}! 👋</h1>
                    <p class="welcome-text">Here's what's happening with your account today.</p>
                    <div class="role-badge {{ Auth::user()->role }}">
                        <i class="bi bi-shield-check"></i>
                         @auth
                            @if(Auth::user()->role === 'admin')
                               <a href="{{ route('admin.dashboard') }}" class="text-dark btn btn-dark text-decoration-none">
                                 Admin Access Granted
                               </a>
                            @elseif(Auth::user()->role === 'employee')
                                <a href="{{ route('employee.dashboard') }}" class="text-dark btn btn-dark text-decoration-none">
                                  Employee Portal Ready
                                </a>
                            @else
                               <a href="{{ route('dashboard') }}" class="text-dark btn btn-dark text-decoration-none">
                                 Welcome to Your Dashboard
                               </a>
                            @endif
                             
                         @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Dashboard -->
        <div class="dashboard-grid">
            <!-- User Stats Card -->
            <div class="stat-card">
                <div class="stat-icon user">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div class="stat-value">3</div>
                <div class="stat-label">Active Coupons</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon user">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-value">$125</div>
                <div class="stat-label">Total Savings</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon user">
                    <i class="bi bi-star"></i>
                </div>
                <div class="stat-value">24</div>
                <div class="stat-label">Deals Viewed</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon user">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-value">7</div>
                <div class="stat-label">Days Active</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2 class="section-title">Quick Actions</h2>
            <div class="actions-grid">
                <!-- Common Actions for all users -->
                <a href="{{ route('profile.edit') }}" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>
                    <div class="action-title">Edit Profile</div>
                    <div class="action-description">Update your personal information and preferences</div>
                </a>

                <a href="{{ route('profile.index') }}" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="action-title">Security Settings</div>
                    <div class="action-description">Manage passwords and security preferences</div>
                </a>

                <a href="{{ route('deals.index') }}" class="action-card">
                    <div class="action-icon">
                        <i class="bi bi-bookmark-heart"></i>
                    </div>
                    <div class="action-title">Saved Deals</div>
                    <div class="action-description">View your saved coupons and discounts</div>
                </a>

                <!-- Role-based Quick Links -->
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="action-card">
                        <div class="action-icon">
                            <i class="bi bi-speedometer2"></i>
                        </div>
                        <div class="action-title">Admin Dashboard</div>
                        <div class="action-description">Access advanced admin controls and analytics</div>
                    </a>
                @endif

                @if(Auth::user()->role === 'employee')
                    <a href="{{ route('employee.dashboard') }}" class="action-card">
                        <div class="action-icon">
                            <i class="bi bi-briefcase"></i>
                        </div>
                        <div class="action-title">Employee Portal</div>
                        <div class="action-description">Access employee tools and resources</div>
                    </a>
                @endif
            </div>
        </div>

        <!-- Role Specific Sections -->
        @if(Auth::user()->role === 'admin')
            <div class="admin-section">
                <h2 class="section-title">Admin Features</h2>
                <div class="admin-features">
                    <a href="{{ route('admin.user.index') }}" class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <span>User Management</span>
                    </a>
                    <a href="{{ route('admin.coupon.index') }}" class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <span>Coupon Management</span>
                    </a>
                    <a href="{{ route('admin.store.index') }}" class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-shop"></i>
                        </div>
                        <span>Store Management</span>
                    </a>
                    <a href="{{ route('admin.reports') }}" class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <span>Analytics & Reports</span>
                    </a>
                </div>
            </div>
        @endif

        @if(Auth::user()->role === 'employee')
            <div class="employee-section">
                <h2 class="section-title">Employee Tools</h2>
                <div class="actions-grid">
                    <a href="{{ route('employee.coupon.create') }}" class="action-card">
                        <div class="action-icon">
                            <i class="bi bi-plus-circle"></i>
                        </div>
                        <div class="action-title">Add New Coupon</div>
                        <div class="action-description">Create and publish new discount offers</div>
                    </a>
                    <a href="{{ route('employee.coupon.index') }}" class="action-card">
                        <div class="action-icon">
                            <i class="bi bi-tags"></i>
                        </div>
                        <div class="action-title">Manage Deals</div>
                        <div class="action-description">Update and manage current deals</div>
                    </a>
                    {{-- <a href="{{ route('employee.performance') }}" class="action-card">
                        <div class="action-icon">
                            <i class="bi bi-bar-chart"></i>
                        </div>
                        <div class="action-title">Performance</div>
                        <div class="action-description">View your performance metrics</div>
                    </a> --}}
                </div>
            </div>
        @endif

        <!-- Recent Activity (For all users) -->
        <div class="user-section">
            <h2 class="section-title">Recent Activity</h2>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Used Amazon Coupon</div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-star"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Saved Walmart Deal</div>
                        <div class="activity-time">Yesterday</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Updated Security Settings</div>
                        <div class="activity-time">2 days ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Animate stats cards on scroll
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = 'running';
            }
        });
    }, observerOptions);

    // Observe all animated elements
    document.querySelectorAll('.stat-card, .action-card, .feature-item, .activity-item').forEach(el => {
        observer.observe(el);
    });

    // Add hover effects
    document.querySelectorAll('.action-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Role-specific greetings
    const roleGreetings = {
        'admin': 'Administrator Access Granted',
        'employee': 'Employee Portal Ready',
        'user': 'Welcome to Your Dashboard'
    };

    // Display role-specific message
    const userRole = '{{ Auth::user()->role }}';
    if (roleGreetings[userRole]) {
        console.log(`🎉 ${roleGreetings[userRole]}`);
    }

    // Live stats update simulation
    function updateStats() {
        const stats = document.querySelectorAll('.stat-value');
        stats.forEach(stat => {
            const currentValue = parseInt(stat.textContent);
            if (Math.random() > 0.7) { // 30% chance to update
                const newValue = currentValue + Math.floor(Math.random() * 3);
                stat.textContent = newValue;
                
                // Add animation
                stat.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    stat.style.transform = 'scale(1)';
                }, 300);
            }
        });
    }

    // Update stats every 30 seconds
    setInterval(updateStats, 30000);
</script>
@endpush