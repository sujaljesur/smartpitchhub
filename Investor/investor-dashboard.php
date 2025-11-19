<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPitchHub - Investor Dashboard</title>
    <meta name="description"
        content="Comprehensive investor dashboard for discovering startups, managing investment portfolio, and connecting with entrepreneurs on SmartPitchHub platform.">
    <link rel="stylesheet" href="investor.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.400.0/lucide.min.css" rel="stylesheet">
</head>

<body>
    <!-- Dashboard Header -->
    <header class="dashboard-header">
        <div class="header-content">
            <!-- Left Side - Logo and Menu -->
            <div class="header-left">
                <button id="mobile-menu-btn" class="mobile-menu-btn">
                    <i data-lucide="menu"></i>
                </button>

                <div class="logo-section">
                    <div class="logo-icon">
                        <i data-lucide="trending-up"></i>
                    </div>
                    <div class="logo-text">
                        <h1>SmartPitchHub</h1>
                        <p>Investor Dashboard</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Actions and Profile -->
            <div class="header-right">
                <!-- Search -->
                <div class="search-container">
                    <input type="text" id="global-search" placeholder="Search startups..." class="search-input">
                    <i data-lucide="search" class="search-icon"></i>
                </div>

                <!-- Theme Toggle -->
                <button id="theme-toggle" class="theme-toggle">
                    <i data-lucide="sun" class="sun-icon"></i>
                    <i data-lucide="moon" class="moon-icon"></i>
                </button>

                <!-- Notifications -->
                <button class="notification-btn">
                    <i data-lucide="bell"></i>
                    <span class="notification-badge">8</span>
                </button>

                <!-- Profile Dropdown -->
                <div class="profile-dropdown">
                    <button id="profile-btn" class="profile-btn">
                        <div class="avatar">
                            <span>MS</span>
                        </div>
                    </button>
                    <div id="profile-menu" class="profile-menu">
                        <div class="profile-info">
                            <p class="profile-name">Michael Stevens</p>
                            <p class="profile-email">michael@venturecapital.com</p>
                            <div class="profile-badges">
                                <span class="badge secondary">Investor</span>
                                <span class="badge outline">VentureCapital LLC</span>
                            </div>
                        </div>
                        <div class="menu-separator"></div>
                        <a href="#" class="menu-item">
                            <i data-lucide="user"></i>Profile
                        </a>
                        <a href="#" class="menu-item">
                            <i data-lucide="settings"></i>Settings
                        </a>
                        <div class="menu-separator"></div>
                        <a href="#" class="menu-item destructive">
                            <i data-lucide="log-out"></i>Log out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebar-overlay" class="sidebar-overlay"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <div class="sidebar-content">
            <!-- Close Button (Mobile) -->
            <div class="sidebar-header">
                <h2>Navigation</h2>
                <button id="sidebar-close" class="sidebar-close">
                    <i data-lucide="x"></i>
                </button>
            </div>

            <!-- Navigation Items -->
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <h3>Main Navigation</h3>
                    <div class="nav-items">
                        <button class="nav-item active" data-tab="dashboard">
                            <i data-lucide="home"></i>
                            <span>Dashboard</span>
                        </button>
                        <button class="nav-item" data-tab="browse-startups">
                            <i data-lucide="search"></i>
                            <span>Browse Startups</span>
                        </button>
                        <button class="nav-item" data-tab="shortlisted">
                            <i data-lucide="bookmark"></i>
                            <span>Shortlisted</span>
                            <span class="nav-badge">12</span>
                        </button>
                        <button class="nav-item" data-tab="portfolio">
                            <i data-lucide="briefcase"></i>
                            <span>Portfolio</span>
                        </button>
                        <button class="nav-item" data-tab="deals">
                            <i data-lucide="handshake"></i>
                            <span>Active Deals</span>
                            <span class="nav-badge">3</span>
                        </button>
                    </div>
                </div>

                <div class="nav-section">
                    <h3>Investment Tools</h3>
                    <div class="nav-items">
                        <button class="nav-item" data-tab="pitches">
                            <i data-lucide="presentation"></i>
                            <span>Pitch Reviews</span>
                        </button>
                        <button class="nav-item" data-tab="analytics">
                            <i data-lucide="bar-chart"></i>
                            <span>Investment Analytics</span>
                        </button>
                        <!-- <button class="nav-item" data-tab="analyst">
                            <i data-lucide="brain"></i>
                            <span>Investment Analyst</span>
                        </button> -->
                        <button class="nav-item" data-tab="networking">
                            <i data-lucide="users"></i>
                            <span>Networking</span>
                        </button>
                        <!-- <button class="nav-item" data-tab="syndicate">
                            <i data-lucide="building"></i>
                            <span>Syndicate</span>
                        </button> -->
                    </div>
                </div>

                <div class="nav-section">
                    <h3>Account</h3>
                    <div class="nav-items">
                        <button class="nav-item" data-tab="profile">
                            <i data-lucide="user"></i>
                            <span>Profile Setup</span>
                        </button>
                        <button class="nav-item" data-tab="preferences">
                            <i data-lucide="filter"></i>
                            <span>Investment Preferences</span>
                        </button>
                        <button class="nav-item" data-tab="notifications">
                            <i data-lucide="bell"></i>
                            <span>Notifications</span>
                        </button>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Dashboard Overview -->
        <div id="dashboard-content" class="tab-content active">
            <div class="content-header">
                <h2>Investment Dashboard</h2>
                <p>Welcome back, Michael! Here's your investment overview.</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="eye"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Startups Reviewed</h3>
                        <p class="stat-number">147</p>
                        <span class="stat-change positive">+12 this week</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="bookmark"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Shortlisted</h3>
                        <p class="stat-number">23</p>
                        <span class="stat-change positive">+3 this week</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="handshake"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Active Investments</h3>
                        <p class="stat-number">8</p>
                        <span class="stat-change neutral">No change</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Portfolio Value</h3>
                        <p class="stat-number">$2.4M</p>
                        <span class="stat-change positive">+15% this quarter</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <button class="action-card" data-action="browse">
                    <i data-lucide="search"></i>
                    <h3>Browse New Startups</h3>
                    <p>Discover fresh opportunities</p>
                </button>
                <button class="action-card" data-action="review">
                    <i data-lucide="file-text"></i>
                    <h3>Review Pitches</h3>
                    <p>5 new pitches awaiting review</p>
                </button>
                <button class="action-card" data-action="connect">
                    <i data-lucide="message-circle"></i>
                    <h3>Connect with Entrepreneurs</h3>
                    <p>Schedule meetings</p>
                </button>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3>Recent Activity</h3>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i data-lucide="star"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>TechInnovate AI</strong> added to shortlist</p>
                            <span class="activity-time">2 hours ago</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i data-lucide="message-square"></i>
                        </div>
                        <div class="activity-content">
                            <p>New message from <strong>GreenTech Solutions</strong></p>
                            <span class="activity-time">5 hours ago</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i data-lucide="calendar"></i>
                        </div>
                        <div class="activity-content">
                            <p>Meeting scheduled with <strong>FinanceFlow</strong></p>
                            <span class="activity-time">1 day ago</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Browse Startups -->
        <div id="browse-startups-content" class="tab-content">
            <div class="content-header">
                <h2>Browse Startups</h2>
                <p>Discover innovative startups seeking investment</p>
            </div>

            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-box">
                    <input type="text" placeholder="Search startups by name, industry, or keywords..."
                        class="search-input-main">
                    <button class="search-btn">
                        <i data-lucide="search"></i>
                    </button>
                </div>

                <div class="filter-row">
                    <select class="filter-select">
                        <option>All Industries</option>
                        <option>Technology</option>
                        <option>Healthcare</option>
                        <option>Finance</option>
                        <option>E-commerce</option>
                        <option>AI/ML</option>
                        <option>Green Tech</option>
                    </select>
                    <select class="filter-select">
                        <option>All Funding Stages</option>
                        <option>Pre-Seed</option>
                        <option>Seed</option>
                        <option>Series A</option>
                        <option>Series B</option>
                        <option>Series C+</option>
                    </select>
                    <select class="filter-select">
                        <option>All Business Models</option>
                        <option>B2B</option>
                        <option>B2C</option>
                        <option>Marketplace</option>
                        <option>SaaS</option>
                        <option>Hardware</option>
                    </select>
                    <button class="filter-btn">
                        <i data-lucide="sliders-horizontal"></i>
                        More Filters
                    </button>
                </div>
            </div>

            <!-- Startup Grid -->
            <div class="startup-grid">
                <div class="startup-card">
                    <div class="startup-header">
                        <div class="startup-logo">
                            <img src="https://via.placeholder.com/60x60/8B5CF6/FFFFFF?text=AI" alt="TechInnovate AI">
                        </div>
                        <div class="startup-info">
                            <h3>TechInnovate AI</h3>
                            <p class="startup-tagline">Next-gen AI solutions for enterprise</p>
                            <div class="startup-meta">
                                <span class="badge primary">AI/ML</span>
                                <span class="badge outline">Series A</span>
                                <span class="badge success">Active</span>
                            </div>
                        </div>
                        <button class="bookmark-btn" data-startup="tech-innovate">
                            <i data-lucide="bookmark"></i>
                        </button>
                    </div>
                    <div class="startup-details">
                        <p>Revolutionary AI platform transforming how enterprises handle data analysis and
                            decision-making processes.</p>
                        <div class="startup-stats">
                            <div class="stat">
                                <span class="stat-label">Seeking</span>
                                <span class="stat-value">$2.5M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Valuation</span>
                                <span class="stat-value">$10M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Founded</span>
                                <span class="stat-value">2023</span>
                            </div>
                        </div>
                    </div>
                    <div class="startup-actions">
                        <button class="btn secondary" data-action="view-pitch" data-startup="tech-innovate">
                            <i data-lucide="presentation"></i>
                            View Pitch
                        </button>
                        <button class="btn primary" data-action="express-interest" data-startup="tech-innovate">
                            <i data-lucide="heart"></i>
                            Express Interest
                        </button>
                    </div>
                </div>

                <div class="startup-card">
                    <div class="startup-header">
                        <div class="startup-logo">
                            <img src="https://via.placeholder.com/60x60/10B981/FFFFFF?text=GT"
                                alt="GreenTech Solutions">
                        </div>
                        <div class="startup-info">
                            <h3>GreenTech Solutions</h3>
                            <p class="startup-tagline">Sustainable energy management platform</p>
                            <div class="startup-meta">
                                <span class="badge success">Green Tech</span>
                                <span class="badge outline">Seed</span>
                                <span class="badge warning">Hot</span>
                            </div>
                        </div>
                        <button class="bookmark-btn bookmarked" data-startup="greentech">
                            <i data-lucide="bookmark"></i>
                        </button>
                    </div>
                    <div class="startup-details">
                        <p>Smart energy solutions helping businesses reduce carbon footprint while optimizing energy
                            costs.</p>
                        <div class="startup-stats">
                            <div class="stat">
                                <span class="stat-label">Seeking</span>
                                <span class="stat-value">$1.2M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Valuation</span>
                                <span class="stat-value">$5M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Founded</span>
                                <span class="stat-value">2022</span>
                            </div>
                        </div>
                    </div>
                    <div class="startup-actions">
                        <button class="btn secondary" data-action="view-pitch" data-startup="greentech">
                            <i data-lucide="presentation"></i>
                            View Pitch
                        </button>
                        <button class="btn primary" data-action="express-interest" data-startup="greentech">
                            <i data-lucide="heart"></i>
                            Express Interest
                        </button>
                    </div>
                </div>

                <div class="startup-card">
                    <div class="startup-header">
                        <div class="startup-logo">
                            <img src="https://via.placeholder.com/60x60/3B82F6/FFFFFF?text=FF" alt="FinanceFlow">
                        </div>
                        <div class="startup-info">
                            <h3>FinanceFlow</h3>
                            <p class="startup-tagline">Next-generation fintech for small businesses</p>
                            <div class="startup-meta">
                                <span class="badge primary">FinTech</span>
                                <span class="badge outline">Pre-Seed</span>
                                <span class="badge success">New</span>
                            </div>
                        </div>
                        <button class="bookmark-btn" data-startup="financeflow">
                            <i data-lucide="bookmark"></i>
                        </button>
                    </div>
                    <div class="startup-details">
                        <p>Comprehensive financial management platform designed specifically for small and medium
                            enterprises.</p>
                        <div class="startup-stats">
                            <div class="stat">
                                <span class="stat-label">Seeking</span>
                                <span class="stat-value">$800K</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Valuation</span>
                                <span class="stat-value">$3.2M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Founded</span>
                                <span class="stat-value">2024</span>
                            </div>
                        </div>
                    </div>
                    <div class="startup-actions">
                        <button class="btn secondary" data-action="view-pitch" data-startup="financeflow">
                            <i data-lucide="presentation"></i>
                            View Pitch
                        </button>
                        <button class="btn primary" data-action="express-interest" data-startup="financeflow">
                            <i data-lucide="heart"></i>
                            Express Interest
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Setup -->
        <div id="profile-content" class="tab-content">
            <div class="content-header">
                <h2>Investor Profile Setup</h2>
                <p>Configure your investment preferences and profile information</p>
            </div>

            <div class="profile-sections">
                <!-- Basic Information -->
                <div class="profile-section">
                    <h3>Basic Information</h3>
                    <form class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullName">Full Name</label>
                                <input type="text" id="fullName" value="Michael Stevens" class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" value="michael@venturecapital.com" class="form-input">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="company">Investment Firm/Company</label>
                                <input type="text" id="company" value="VentureCapital LLC" class="form-input">
                            </div>
                            <div class="form-group">
                                <label for="position">Position/Title</label>
                                <input type="text" id="position" value="Managing Partner" class="form-input">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea id="bio" class="form-textarea"
                                rows="4">Experienced venture capitalist with 15+ years in technology investments. Focus on early-stage startups in AI, fintech, and sustainable technology sectors.</textarea>
                        </div>
                    </form>
                </div>

                <!-- Investment Preferences -->
                <div class="profile-section">
                    <h3>Investment Preferences</h3>
                    <form class="preferences-form">
                        <div class="form-group">
                            <label>Preferred Industries</label>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" checked>
                                    <span class="checkmark"></span>
                                    Technology
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" checked>
                                    <span class="checkmark"></span>
                                    AI/Machine Learning
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" checked>
                                    <span class="checkmark"></span>
                                    FinTech
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                    Healthcare
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" checked>
                                    <span class="checkmark"></span>
                                    Green Tech
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                    E-commerce
                                </label>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="minInvestment">Minimum Investment</label>
                                <select id="minInvestment" class="form-select">
                                    <option>$10,000</option>
                                    <option>$25,000</option>
                                    <option selected>$50,000</option>
                                    <option>$100,000</option>
                                    <option>$250,000</option>
                                    <option>$500,000</option>
                                    <option>$1,000,000+</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="maxInvestment">Maximum Investment</label>
                                <select id="maxInvestment" class="form-select">
                                    <option>$100,000</option>
                                    <option>$250,000</option>
                                    <option>$500,000</option>
                                    <option selected>$1,000,000</option>
                                    <option>$2,500,000</option>
                                    <option>$5,000,000</option>
                                    <option>$10,000,000+</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Preferred Funding Stages</label>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                    Pre-Seed
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" checked>
                                    <span class="checkmark"></span>
                                    Seed
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" checked>
                                    <span class="checkmark"></span>
                                    Series A
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                    Series B
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox">
                                    <span class="checkmark"></span>
                                    Series C+
                                </label>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn secondary">Reset</button>
                            <button type="submit" class="btn primary">Save Preferences</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Shortlisted Startups -->
        <div id="shortlisted-content" class="tab-content">
            <div class="content-header">
                <h2>Shortlisted Startups</h2>
                <p>Your saved startups for detailed review</p>
            </div>

            <!-- Search and Filters -->
            <div class="search-filters">
                <div class="search-box">
                    <input type="text" placeholder="Search shortlisted startups..." class="search-input-main">
                    <button class="search-btn">
                        <i data-lucide="search"></i>
                    </button>
                </div>

                <div class="filter-row">
                    <select class="filter-select">
                        <option>All Industries</option>
                        <option>Technology</option>
                        <option>Healthcare</option>
                        <option>Finance</option>
                        <option>E-commerce</option>
                        <option>AI/ML</option>
                        <option>Green Tech</option>
                    </select>
                    <select class="filter-select">
                        <option>All Stages</option>
                        <option>Pre-Seed</option>
                        <option>Seed</option>
                        <option>Series A</option>
                        <option>Series B</option>
                        <option>Series C+</option>
                    </select>
                    <button class="filter-btn">
                        <i data-lucide="sliders-horizontal"></i>
                        Sort By
                    </button>
                </div>
            </div>

            <!-- Shortlisted Startup Grid -->
            <div class="startup-grid">
                <div class="startup-card">
                    <div class="startup-header">
                        <div class="startup-logo">
                            <img src="https://via.placeholder.com/60x60/10B981/FFFFFF?text=GT"
                                alt="GreenTech Solutions">
                        </div>
                        <div class="startup-info">
                            <h3>GreenTech Solutions</h3>
                            <p class="startup-tagline">Sustainable energy management platform</p>
                            <div class="startup-meta">
                                <span class="badge success">Green Tech</span>
                                <span class="badge outline">Seed</span>
                                <span class="badge warning">Hot</span>
                            </div>
                        </div>
                        <button class="bookmark-btn bookmarked" data-startup="greentech">
                            <i data-lucide="bookmark"></i>
                        </button>
                    </div>
                    <div class="startup-details">
                        <p>Smart energy solutions helping businesses reduce carbon footprint while optimizing energy
                            costs.</p>
                        <div class="startup-stats">
                            <div class="stat">
                                <span class="stat-label">Seeking</span>
                                <span class="stat-value">$1.2M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Valuation</span>
                                <span class="stat-value">$5M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Founded</span>
                                <span class="stat-value">2022</span>
                            </div>
                        </div>
                    </div>
                    <div class="startup-actions">
                        <button class="btn secondary" data-action="view-pitch" data-startup="greentech">
                            <i data-lucide="presentation"></i>
                            View Pitch
                        </button>
                        <button class="btn primary" data-action="express-interest" data-startup="greentech">
                            <i data-lucide="heart"></i>
                            Express Interest
                        </button>
                    </div>
                </div>

                <div class="startup-card">
                    <div class="startup-header">
                        <div class="startup-logo">
                            <img src="https://via.placeholder.com/60x60/8B5CF6/FFFFFF?text=AI" alt="TechInnovate AI">
                        </div>
                        <div class="startup-info">
                            <h3>TechInnovate AI</h3>
                            <p class="startup-tagline">Next-gen AI solutions for enterprise</p>
                            <div class="startup-meta">
                                <span class="badge primary">AI/ML</span>
                                <span class="badge outline">Series A</span>
                                <span class="badge success">Active</span>
                            </div>
                        </div>
                        <button class="bookmark-btn bookmarked" data-startup="tech-innovate">
                            <i data-lucide="bookmark"></i>
                        </button>
                    </div>
                    <div class="startup-details">
                        <p>Revolutionary AI platform transforming how enterprises handle data analysis and
                            decision-making processes.</p>
                        <div class="startup-stats">
                            <div class="stat">
                                <span class="stat-label">Seeking</span>
                                <span class="stat-value">$2.5M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Valuation</span>
                                <span class="stat-value">$10M</span>
                            </div>
                            <div class="stat">
                                <span class="stat-label">Founded</span>
                                <span class="stat-value">2023</span>
                            </div>
                        </div>
                    </div>
                    <div class="startup-actions">
                        <button class="btn secondary" data-action="view-pitch" data-startup="tech-innovate">
                            <i data-lucide="presentation"></i>
                            View Pitch
                        </button>
                        <button class="btn primary" data-action="express-interest" data-startup="tech-innovate">
                            <i data-lucide="heart"></i>
                            Express Interest
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="portfolio-content" class="tab-content">
            <div class="content-header">
                <h2>Investment Portfolio</h2>
                <p>Track your current investments and their performance</p>
            </div>

            <!-- Portfolio Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Investments</h3>
                        <p class="stat-number">8</p>
                        <span class="stat-change positive">+2 this quarter</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Invested</h3>
                        <p class="stat-number">$3.2M</p>
                        <span class="stat-change positive">+15% vs last quarter</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="trending-up"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Portfolio Value</h3>
                        <p class="stat-number">$4.7M</p>
                        <span class="stat-change positive">+47% growth</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="target"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Success Rate</h3>
                        <p class="stat-number">75%</p>
                        <span class="stat-change positive">Above average</span>
                    </div>
                </div>
            </div>

            <!-- Portfolio List -->
            <div class="portfolio-container">
                <div class="portfolio-filters">
                    <select class="filter-select">
                        <option>All Industries</option>
                        <option>Technology</option>
                        <option>Healthcare</option>
                        <option>Finance</option>
                    </select>
                    <select class="filter-select">
                        <option>All Stages</option>
                        <option>Seed</option>
                        <option>Series A</option>
                        <option>Series B</option>
                    </select>
                    <button class="filter-btn">
                        <i data-lucide="download"></i>
                        Export
                    </button>
                </div>

                <div class="portfolio-grid">
                    <div class="portfolio-card">
                        <div class="portfolio-header">
                            <div class="company-info">
                                <img src="https://via.placeholder.com/50x50/8B5CF6/FFFFFF?text=AI" alt="TechInnovate AI">
                                <div>
                                    <h4>TechInnovate AI</h4>
                                    <p>Series A Investment</p>
                                </div>
                            </div>
                            <div class="investment-status">
                                <span class="badge success">Active</span>
                            </div>
                        </div>
                        <div class="portfolio-details">
                            <div class="detail-row">
                                <span class="detail-label">Invested Amount:</span>
                                <span class="detail-value">$500K</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Equity Stake:</span>
                                <span class="detail-value">5%</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Investment Date:</span>
                                <span class="detail-value">Jan 2024</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Current Value:</span>
                                <span class="detail-value">$750K</span>
                            </div>
                        </div>
                        <div class="portfolio-performance">
                            <div class="performance-metric">
                                <span class="metric-label">ROI</span>
                                <span class="metric-value positive">+50%</span>
                            </div>
                            <div class="performance-metric">
                                <span class="metric-label">Growth</span>
                                <span class="metric-value positive">+25%</span>
                            </div>
                        </div>
                        <div class="portfolio-actions">
                            <button class="btn secondary" data-action="view-details" data-portfolio="tech-innovate">
                                <i data-lucide="eye"></i>
                                View Details
                            </button>
                            <button class="btn primary" data-action="update-valuation" data-portfolio="tech-innovate">
                                <i data-lucide="edit"></i>
                                Update Valuation
                            </button>
                        </div>
                    </div>

                    <div class="portfolio-card">
                        <div class="portfolio-header">
                            <div class="company-info">
                                <img src="https://via.placeholder.com/50x50/10B981/FFFFFF?text=GT" alt="GreenTech Solutions">
                                <div>
                                    <h4>GreenTech Solutions</h4>
                                    <p>Seed Investment</p>
                                </div>
                            </div>
                            <div class="investment-status">
                                <span class="badge warning">Monitoring</span>
                            </div>
                        </div>
                        <div class="portfolio-details">
                            <div class="detail-row">
                                <span class="detail-label">Invested Amount:</span>
                                <span class="detail-value">$300K</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Equity Stake:</span>
                                <span class="detail-value">8%</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Investment Date:</span>
                                <span class="detail-value">Mar 2024</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Current Value:</span>
                                <span class="detail-value">$350K</span>
                            </div>
                        </div>
                        <div class="portfolio-performance">
                            <div class="performance-metric">
                                <span class="metric-label">ROI</span>
                                <span class="metric-value positive">+17%</span>
                            </div>
                            <div class="performance-metric">
                                <span class="metric-label">Growth</span>
                                <span class="metric-value neutral">+5%</span>
                            </div>
                        </div>
                        <div class="portfolio-actions">
                            <button class="btn secondary" data-action="view-details" data-portfolio="greentech">
                                <i data-lucide="eye"></i>
                                View Details
                            </button>
                            <button class="btn primary" data-action="schedule-review" data-portfolio="greentech">
                                <i data-lucide="calendar"></i>
                                Schedule Review
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="deals-content" class="tab-content">
            <div class="content-header">
                <h2>Active Deals</h2>
                <p>Manage your ongoing investment negotiations</p>
            </div>

            <!-- Deal Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="handshake"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Active Deals</h3>
                        <p class="stat-number">3</p>
                        <span class="stat-change positive">+1 this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Pending Review</h3>
                        <p class="stat-number">2</p>
                        <span class="stat-change neutral">Due this week</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Completed</h3>
                        <p class="stat-number">8</p>
                        <span class="stat-change positive">This quarter</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Value</h3>
                        <p class="stat-number">$4.7M</p>
                        <span class="stat-change positive">+25% vs last quarter</span>
                    </div>
                </div>
            </div>

            <!-- Active Deals List -->
            <div class="deals-container">
                <div class="deal-card">
                    <div class="deal-header">
                        <div class="deal-company">
                            <div class="company-logo">
                                <img src="https://via.placeholder.com/40x40/8B5CF6/FFFFFF?text=AI" alt="TechInnovate AI">
                            </div>
                            <div class="company-info">
                                <h4>TechInnovate AI</h4>
                                <p>Series A Round</p>
                            </div>
                        </div>
                        <div class="deal-status">
                            <span class="badge warning">In Progress</span>
                        </div>
                    </div>
                    <div class="deal-details">
                        <div class="deal-row">
                            <span class="deal-label">Investment Amount:</span>
                            <span class="deal-value">$500K</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Equity Stake:</span>
                            <span class="deal-value">5%</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Due Diligence:</span>
                            <span class="deal-value">In Progress</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Next Step:</span>
                            <span class="deal-value">Legal Review</span>
                        </div>
                    </div>
                    <div class="deal-timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p>Initial meeting completed</p>
                                <span class="timeline-date">2 days ago</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot active"></div>
                            <div class="timeline-content">
                                <p>Due diligence in progress</p>
                                <span class="timeline-date">Due in 5 days</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p>Legal review</p>
                                <span class="timeline-date">Pending</span>
                            </div>
                        </div>
                    </div>
                    <div class="deal-actions">
                        <button class="btn secondary" data-action="view-deal" data-deal="tech-innovate">
                            <i data-lucide="eye"></i>
                            View Details
                        </button>
                        <button class="btn primary" data-action="update-deal" data-deal="tech-innovate">
                            <i data-lucide="edit"></i>
                            Update Status
                        </button>
                    </div>
                </div>

                <div class="deal-card">
                    <div class="deal-header">
                        <div class="deal-company">
                            <div class="company-logo">
                                <img src="https://via.placeholder.com/40x40/10B981/FFFFFF?text=GT"
                                    alt="GreenTech Solutions">
                            </div>
                            <div class="company-info">
                                <h4>GreenTech Solutions</h4>
                                <p>Seed Round</p>
                            </div>
                        </div>
                        <div class="deal-status">
                            <span class="badge success">Final Review</span>
                        </div>
                    </div>
                    <div class="deal-details">
                        <div class="deal-row">
                            <span class="deal-label">Investment Amount:</span>
                            <span class="deal-value">$300K</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Equity Stake:</span>
                            <span class="deal-value">8%</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Due Diligence:</span>
                            <span class="deal-value">Completed</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Next Step:</span>
                            <span class="deal-value">Final Decision</span>
                        </div>
                    </div>
                    <div class="deal-timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p>Initial meeting completed</p>
                                <span class="timeline-date">1 week ago</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p>Due diligence completed</p>
                                <span class="timeline-date">2 days ago</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot active"></div>
                            <div class="timeline-content">
                                <p>Final review</p>
                                <span class="timeline-date">Due tomorrow</span>
                            </div>
                        </div>
                    </div>
                    <div class="deal-actions">
                        <button class="btn secondary" data-action="view-deal" data-deal="greentech">
                            <i data-lucide="eye"></i>
                            View Details
                        </button>
                        <button class="btn primary" data-action="approve-deal" data-deal="greentech">
                            <i data-lucide="check"></i>
                            Approve Deal
                        </button>
                    </div>
                </div>

                <div class="deal-card">
                    <div class="deal-header">
                        <div class="deal-company">
                            <div class="company-logo">
                                <img src="https://via.placeholder.com/40x40/3B82F6/FFFFFF?text=FF" alt="FinanceFlow">
                            </div>
                            <div class="company-info">
                                <h4>FinanceFlow</h4>
                                <p>Pre-Seed Round</p>
                            </div>
                        </div>
                        <div class="deal-status">
                            <span class="badge primary">Initial Review</span>
                        </div>
                    </div>
                    <div class="deal-details">
                        <div class="deal-row">
                            <span class="deal-label">Investment Amount:</span>
                            <span class="deal-value">$150K</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Equity Stake:</span>
                            <span class="deal-value">12%</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Due Diligence:</span>
                            <span class="deal-value">Pending</span>
                        </div>
                        <div class="deal-row">
                            <span class="deal-label">Next Step:</span>
                            <span class="deal-value">Due Diligence</span>
                        </div>
                    </div>
                    <div class="deal-timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot active"></div>
                            <div class="timeline-content">
                                <p>Initial meeting scheduled</p>
                                <span class="timeline-date">Today</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p>Due diligence</p>
                                <span class="timeline-date">Pending</span>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-content">
                                <p>Final decision</p>
                                <span class="timeline-date">Pending</span>
                            </div>
                        </div>
                    </div>
                    <div class="deal-actions">
                        <button class="btn secondary" data-action="schedule-meeting" data-deal="financeflow">
                            <i data-lucide="calendar"></i>
                            Schedule Meeting
                        </button>
                        <button class="btn primary" data-action="start-due-diligence" data-deal="financeflow">
                            <i data-lucide="search"></i>
                            Start Due Diligence
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="pitches-content" class="tab-content">
            <div class="content-header">
                <h2>Pitch Reviews</h2>
                <p>Review and analyze startup pitches</p>
            </div>

            <!-- Pitch Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="presentation"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Pitches</h3>
                        <p class="stat-number">47</p>
                        <span class="stat-change positive">+8 this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Pending Reviews</h3>
                        <p class="stat-number">5</p>
                        <span class="stat-change neutral">Due this week</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Reviewed</h3>
                        <p class="stat-number">42</p>
                        <span class="stat-change positive">This quarter</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="star"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Average Rating</h3>
                        <p class="stat-number">7.8</p>
                        <span class="stat-change positive">Above average</span>
                    </div>
                </div>
            </div>

            <!-- Pitch Filters -->
            <div class="search-filters">
                <div class="filter-row">
                    <select class="filter-select">
                        <option>All Industries</option>
                        <option>Technology</option>
                        <option>Healthcare</option>
                        <option>Finance</option>
                        <option>AI/ML</option>
                        <option>Green Tech</option>
                    </select>
                    <select class="filter-select">
                        <option>All Stages</option>
                        <option>Pre-Seed</option>
                        <option>Seed</option>
                        <option>Series A</option>
                        <option>Series B</option>
                    </select>
                    <select class="filter-select">
                        <option>All Ratings</option>
                        <option>High (8-10)</option>
                        <option>Medium (5-7)</option>
                        <option>Low (1-4)</option>
                    </select>
                    <button class="filter-btn">
                        <i data-lucide="download"></i>
                        Export Reviews
                    </button>
                </div>
            </div>

            <!-- Pitch List -->
            <div class="pitches-container">
                <div class="pitch-card">
                    <div class="pitch-header">
                        <div class="pitch-company">
                            <div class="company-logo">
                                <img src="https://via.placeholder.com/50x50/8B5CF6/FFFFFF?text=AI" alt="TechInnovate AI">
                            </div>
                            <div class="company-info">
                                <h4>TechInnovate AI</h4>
                                <p>Series A Pitch</p>
                                <div class="pitch-meta">
                                    <span class="badge primary">AI/ML</span>
                                    <span class="badge outline">Reviewed</span>
                                </div>
                            </div>
                        </div>
                        <div class="pitch-rating">
                            <div class="rating-score">
                                <span class="score">8.7</span>
                                <div class="rating-stars">
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="half"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pitch-summary">
                        <p>Strong AI platform with clear market differentiation. Excellent team with deep technical expertise. High growth potential in enterprise sector.</p>
                    </div>
                    <div class="pitch-details">
                        <div class="detail-row">
                            <span class="detail-label">Review Date:</span>
                            <span class="detail-value">Dec 15, 2024</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Reviewer:</span>
                            <span class="detail-value">Michael Stevens</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Recommendation:</span>
                            <span class="detail-value positive">Strong Buy</span>
                        </div>
                    </div>
                    <div class="pitch-actions">
                        <button class="btn secondary" data-action="view-pitch" data-pitch="tech-innovate">
                            <i data-lucide="eye"></i>
                            View Full Review
                        </button>
                        <button class="btn primary" data-action="schedule-followup" data-pitch="tech-innovate">
                            <i data-lucide="calendar"></i>
                            Schedule Follow-up
                        </button>
                    </div>
                </div>

                <div class="pitch-card">
                    <div class="pitch-header">
                        <div class="pitch-company">
                            <div class="company-logo">
                                <img src="https://via.placeholder.com/50x50/10B981/FFFFFF?text=GT" alt="GreenTech Solutions">
                            </div>
                            <div class="company-info">
                                <h4>GreenTech Solutions</h4>
                                <p>Seed Pitch</p>
                                <div class="pitch-meta">
                                    <span class="badge success">Green Tech</span>
                                    <span class="badge warning">Pending</span>
                                </div>
                            </div>
                        </div>
                        <div class="pitch-rating">
                            <div class="rating-score">
                                <span class="score">7.2</span>
                                <div class="rating-stars">
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star" class="filled"></i>
                                    <i data-lucide="star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pitch-summary">
                        <p>Promising clean energy solution with strong market alignment. Experienced team with industry expertise. Requires careful evaluation of regulatory risks.</p>
                    </div>
                    <div class="pitch-details">
                        <div class="detail-row">
                            <span class="detail-label">Submitted:</span>
                            <span class="detail-value">Dec 10, 2024</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Due Date:</span>
                            <span class="detail-value">Dec 20, 2024</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value warning">In Review</span>
                        </div>
                    </div>
                    <div class="pitch-actions">
                        <button class="btn secondary" data-action="start-review" data-pitch="greentech">
                            <i data-lucide="play"></i>
                            Start Review
                        </button>
                        <button class="btn primary" data-action="request-info" data-pitch="greentech">
                            <i data-lucide="message-square"></i>
                            Request More Info
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="analytics-content" class="tab-content">
            <div class="content-header">
                <h2>Investment Analytics</h2>
                <p>Analyze your investment performance and trends</p>
            </div>

            <!-- Analytics Overview -->
            <div class="analytics-overview">
                <div class="analytics-stats">
                    <div class="analytics-stat">
                        <div class="stat-icon">
                            <i data-lucide="trending-up"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Portfolio Growth</h4>
                            <p class="stat-value positive">+47%</p>
                            <span class="stat-period">vs last quarter</span>
                        </div>
                    </div>
                    <div class="analytics-stat">
                        <div class="stat-icon">
                            <i data-lucide="target"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Success Rate</h4>
                            <p class="stat-value">75%</p>
                            <span class="stat-period">Above industry avg</span>
                        </div>
                    </div>
                    <div class="analytics-stat">
                        <div class="stat-icon">
                            <i data-lucide="clock"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Avg Holding Period</h4>
                            <p class="stat-value">18 months</p>
                            <span class="stat-period">Per investment</span>
                        </div>
                    </div>
                    <div class="analytics-stat">
                        <div class="stat-icon">
                            <i data-lucide="dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Total Returns</h4>
                            <p class="stat-value">$1.5M</p>
                            <span class="stat-period">Realized gains</span>
                        </div>
                    </div>
                </div>

                <!-- Time Period Filters -->
                <div class="analytics-filters">
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-period="1M">1 Month</button>
                        <button class="filter-btn" data-period="3M">3 Months</button>
                        <button class="filter-btn" data-period="6M">6 Months</button>
                        <button class="filter-btn" data-period="1Y">1 Year</button>
                        <button class="filter-btn" data-period="ALL">All Time</button>
                    </div>
                    <div class="export-options">
                        <button class="btn secondary">
                            <i data-lucide="download"></i>
                            Export Report
                        </button>
                    </div>
                </div>
            </div>

            <!-- Performance Charts -->
            <div class="charts-section">
                <div class="chart-container">
                    <div class="chart-header">
                        <h3>Portfolio Performance</h3>
                        <select class="chart-type">
                            <option>Line Chart</option>
                            <option>Bar Chart</option>
                            <option>Area Chart</option>
                        </select>
                    </div>
                    <div class="chart-placeholder">
                        <div class="performance-chart">
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <span class="legend-color" style="background: #8B5CF6;"></span>
                                    <span>Portfolio Value</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color" style="background: #10B981;"></span>
                                    <span>Invested Capital</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color" style="background: #F59E0B;"></span>
                                    <span>Returns</span>
                                </div>
                            </div>
                            <div class="chart-data">
                                <div class="data-point" style="height: 60%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 75%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 45%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 80%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 90%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 85%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 95%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 88%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 92%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 87%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 95%; background: #8B5CF6;"></div>
                                <div class="data-point" style="height: 98%; background: #8B5CF6;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="chart-header">
                        <h3>Industry Distribution</h3>
                        <select class="chart-type">
                            <option>Pie Chart</option>
                            <option>Doughnut Chart</option>
                        </select>
                    </div>
                    <div class="chart-placeholder">
                        <div class="pie-chart">
                            <div class="pie-segment" style="background: #8B5CF6; --percentage: 35%;">AI/ML</div>
                            <div class="pie-segment" style="background: #10B981; --percentage: 25%;">Green Tech</div>
                            <div class="pie-segment" style="background: #3B82F6; --percentage: 20%;">FinTech</div>
                            <div class="pie-segment" style="background: #F59E0B; --percentage: 12%;">Healthcare</div>
                            <div class="pie-segment" style="background: #EF4444; --percentage: 8%;">Other</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Investment Breakdown -->
            <div class="breakdown-section">
                <h3>Investment Breakdown</h3>
                <div class="breakdown-grid">
                    <div class="breakdown-card">
                        <div class="breakdown-header">
                            <h4>By Stage</h4>
                            <i data-lucide="layers"></i>
                        </div>
                        <div class="breakdown-items">
                            <div class="breakdown-item">
                                <span class="item-label">Pre-Seed</span>
                                <span class="item-value">2 investments</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 25%;"></div>
                                </div>
                            </div>
                            <div class="breakdown-item">
                                <span class="item-label">Seed</span>
                                <span class="item-value">3 investments</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 37%;"></div>
                                </div>
                            </div>
                            <div class="breakdown-item">
                                <span class="item-label">Series A</span>
                                <span class="item-value">3 investments</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 38%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="breakdown-card">
                        <div class="breakdown-header">
                            <h4>By Industry</h4>
                            <i data-lucide="briefcase"></i>
                        </div>
                        <div class="breakdown-items">
                            <div class="breakdown-item">
                                <span class="item-label">AI/ML</span>
                                <span class="item-value">$1.2M</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 35%;"></div>
                                </div>
                            </div>
                            <div class="breakdown-item">
                                <span class="item-label">Green Tech</span>
                                <span class="item-value">$850K</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 25%;"></div>
                                </div>
                            </div>
                            <div class="breakdown-item">
                                <span class="item-label">FinTech</span>
                                <span class="item-value">$680K</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 20%;"></div>
                                </div>
                            </div>
                            <div class="breakdown-item">
                                <span class="item-label">Healthcare</span>
                                <span class="item-value">$400K</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 12%;"></div>
                                </div>
                            </div>
                            <div class="breakdown-item">
                                <span class="item-label">Other</span>
                                <span class="item-value">$270K</span>
                                <div class="item-bar">
                                    <div class="item-fill" style="width: 8%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="metrics-section">
                <h3>Key Performance Indicators</h3>
                <div class="metrics-grid">
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i data-lucide="percent"></i>
                        </div>
                        <div class="metric-content">
                            <h4>ROI Multiple</h4>
                            <p class="metric-value">1.47x</p>
                            <span class="metric-description">Average return multiple</span>
                        </div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i data-lucide="activity"></i>
                        </div>
                        <div class="metric-content">
                            <h4>Annualized Return</h4>
                            <p class="metric-value">32%</p>
                            <span class="metric-description">Compound annual growth</span>
                        </div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i data-lucide="shield-check"></i>
                        </div>
                        <div class="metric-content">
                            <h4>Risk Score</h4>
                            <p class="metric-value">6.2</p>
                            <span class="metric-description">Out of 10 (lower is better)</span>
                        </div>
                    </div>
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i data-lucide="users"></i>
                        </div>
                        <div class="metric-content">
                            <h4>Diversification Index</h4>
                            <p class="metric-value">0.78</p>
                            <span class="metric-description">Industry spread measure</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="analyst-content" class="tab-content">
            <div class="content-header">
                <h2>Investment Analyst</h2>
                <p>AI-powered insights and analysis for your investment decisions</p>
            </div>

            <!-- Analyst Overview -->
            <div class="analyst-overview">
                <div class="analyst-stats">
                    <div class="analyst-stat">
                        <div class="stat-icon">
                            <i data-lucide="trending-up"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Market Sentiment</h4>
                            <p class="stat-value positive">Bullish</p>
                            <span class="stat-trend">+15% this week</span>
                        </div>
                    </div>
                    <div class="analyst-stat">
                        <div class="stat-icon">
                            <i data-lucide="target"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Success Rate</h4>
                            <p class="stat-value">87%</p>
                            <span class="stat-trend">Above average</span>
                        </div>
                    </div>
                    <div class="analyst-stat">
                        <div class="stat-icon">
                            <i data-lucide="zap"></i>
                        </div>
                        <div class="stat-info">
                            <h4>Analysis Speed</h4>
                            <p class="stat-value">2.3s</p>
                            <span class="stat-trend">Average response</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Analysis -->
                <div class="quick-analysis">
                    <h3>Quick Startup Analysis</h3>
                    <div class="analysis-input">
                        <input type="text" id="startup-url" placeholder="Enter startup website URL or name..."
                            class="analysis-input-field">
                        <button id="analyze-btn" class="btn primary">
                            <i data-lucide="brain"></i>
                            Analyze
                        </button>
                    </div>
                </div>
            </div>

            <!-- Analysis Results -->
            <div class="analysis-results">
                <div class="results-header">
                    <h3>Recent Analyses</h3>
                    <button class="btn secondary">
                        <i data-lucide="refresh-cw"></i>
                        Refresh
                    </button>
                </div>

                <div class="analysis-grid">
                    <!-- TechInnovate AI Analysis -->
                    <div class="analysis-card">
                        <div class="analysis-header">
                            <div class="company-info">
                                <img src="https://via.placeholder.com/40x40/8B5CF6/FFFFFF?text=AI" alt="TechInnovate AI">
                                <div>
                                    <h4>TechInnovate AI</h4>
                                    <p>AI Solutions Platform</p>
                                </div>
                            </div>
                            <div class="analysis-score">
                                <div class="score-circle high">
                                    <span>8.7</span>
                                </div>
                                <span class="score-label">High Potential</span>
                            </div>
                        </div>

                        <div class="analysis-metrics">
                            <div class="metric">
                                <span class="metric-label">Market Fit</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 85%"></div>
                                </div>
                                <span class="metric-value">85%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Team Strength</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 92%"></div>
                                </div>
                                <span class="metric-value">92%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Technology</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 78%"></div>
                                </div>
                                <span class="metric-value">78%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Scalability</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 88%"></div>
                                </div>
                                <span class="metric-value">88%</span>
                            </div>
                        </div>

                        <div class="analysis-insights">
                            <h5>Key Insights</h5>
                            <ul class="insights-list">
                                <li class="insight-item positive">
                                    <i data-lucide="check-circle"></i>
                                    Strong technical team with AI expertise
                                </li>
                                <li class="insight-item positive">
                                    <i data-lucide="check-circle"></i>
                                    Clear market differentiation in enterprise AI
                                </li>
                                <li class="insight-item warning">
                                    <i data-lucide="alert-triangle"></i>
                                    High competition in AI space
                                </li>
                                <li class="insight-item positive">
                                    <i data-lucide="check-circle"></i>
                                    Scalable SaaS business model
                                </li>
                            </ul>
                        </div>

                        <div class="analysis-recommendation">
                            <div class="recommendation-header">
                                <i data-lucide="target"></i>
                                <span>Recommendation</span>
                            </div>
                            <p class="recommendation-text">
                                <strong>Strong investment opportunity.</strong> The company shows excellent potential with a
                                solid team and clear market positioning. Consider for Series A investment with thorough due
                                diligence on competitive landscape.
                            </p>
                        </div>

                        <div class="analysis-actions">
                            <button class="btn secondary" data-action="view-full-report" data-startup="tech-innovate">
                                <i data-lucide="file-text"></i>
                                Full Report
                            </button>
                            <button class="btn primary" data-action="add-to-watchlist" data-startup="tech-innovate">
                                <i data-lucide="plus"></i>
                                Add to Watchlist
                            </button>
                        </div>
                    </div>

                    <!-- GreenTech Solutions Analysis -->
                    <div class="analysis-card">
                        <div class="analysis-header">
                            <div class="company-info">
                                <img src="https://via.placeholder.com/40x40/10B981/FFFFFF?text=GT" alt="GreenTech Solutions">
                                <div>
                                    <h4>GreenTech Solutions</h4>
                                    <p>Clean Energy Platform</p>
                                </div>
                            </div>
                            <div class="analysis-score">
                                <div class="score-circle medium">
                                    <span>7.2</span>
                                </div>
                                <span class="score-label">Medium Potential</span>
                            </div>
                        </div>

                        <div class="analysis-metrics">
                            <div class="metric">
                                <span class="metric-label">Market Fit</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 72%"></div>
                                </div>
                                <span class="metric-value">72%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Team Strength</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 68%"></div>
                                </div>
                                <span class="metric-value">68%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Technology</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 75%"></div>
                                </div>
                                <span class="metric-value">75%</span>
                            </div>
                            <div class="metric">
                                <span class="metric-label">Scalability</span>
                                <div class="metric-bar">
                                    <div class="metric-fill" style="width: 70%"></div>
                                </div>
                                <span class="metric-value">70%</span>
                            </div>
                        </div>

                        <div class="analysis-insights">
                            <h5>Key Insights</h5>
                            <ul class="insights-list">
                                <li class="insight-item positive">
                                    <i data-lucide="check-circle"></i>
                                    Strong alignment with green energy trends
                                </li>
                                <li class="insight-item warning">
                                    <i data-lucide="alert-triangle"></i>
                                    Regulatory dependencies in energy sector
                                </li>
                                <li class="insight-item positive">
                                    <i data-lucide="check-circle"></i>
                                    Experienced founding team
                                </li>
                                <li class="insight-item warning">
                                    <i data-lucide="alert-triangle"></i>
                                    Capital intensive business model
                                </li>
                            </ul>
                        </div>

                        <div class="analysis-recommendation">
                            <div class="recommendation-header">
                                <i data-lucide="target"></i>
                                <span>Recommendation</span>
                            </div>
                            <p class="recommendation-text">
                                <strong>Consider with caution.</strong> Promising green tech opportunity but requires careful
                                evaluation of regulatory risks and capital requirements. Monitor progress for 6 months before
                                investment decision.
                            </p>
                        </div>

                        <div class="analysis-actions">
                            <button class="btn secondary" data-action="view-full-report" data-startup="greentech">
                                <i data-lucide="file-text"></i>
                                Full Report
                            </button>
                            <button class="btn primary" data-action="monitor-progress" data-startup="greentech">
                                <i data-lucide="eye"></i>
                                Monitor Progress
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Market Intelligence -->
            <div class="market-intelligence">
                <h3>Market Intelligence</h3>
                <div class="intelligence-grid">
                    <div class="intelligence-card">
                        <div class="intelligence-header">
                            <h4>AI/ML Sector Trends</h4>
                            <span class="intelligence-badge hot">Hot</span>
                        </div>
                        <p>AI investments up 45% YoY. Focus shifting to enterprise applications and vertical-specific solutions.</p>
                        <div class="intelligence-metrics">
                            <span class="metric">Avg Deal Size: $3.2M</span>
                            <span class="metric">Success Rate: 23%</span>
                        </div>
                    </div>

                    <div class="intelligence-card">
                        <div class="intelligence-header">
                            <h4>Green Tech Opportunities</h4>
                            <span class="intelligence-badge growing">Growing</span>
                        </div>
                        <p>Clean energy startups attracting significant investor interest. Battery tech and smart grid solutions leading.</p>
                        <div class="intelligence-metrics">
                            <span class="metric">Avg Deal Size: $1.8M</span>
                            <span class="metric">Success Rate: 18%</span>
                        </div>
                    </div>

                    <div class="intelligence-card">
                        <div class="intelligence-header">
                            <h4>FinTech Innovation</h4>
                            <span class="intelligence-badge stable">Stable</span>
                        </div>
                        <p>FinTech sector showing steady growth with focus on embedded finance and B2B payment solutions.</p>
                        <div class="intelligence-metrics">
                            <span class="metric">Avg Deal Size: $2.1M</span>
                            <span class="metric">Success Rate: 31%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="networking-content" class="tab-content">
            <div class="content-header">
                <h2>Networking Hub</h2>
                <p>Connect with other investors and industry professionals</p>
            </div>

            <!-- Networking Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="users"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Connections</h3>
                        <p class="stat-number">247</p>
                        <span class="stat-change positive">+15 this month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="message-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Active Conversations</h3>
                        <p class="stat-number">12</p>
                        <span class="stat-change neutral">3 new today</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="calendar"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Scheduled Meetings</h3>
                        <p class="stat-number">8</p>
                        <span class="stat-change positive">This month</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i data-lucide="handshake"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Co-Investment Deals</h3>
                        <p class="stat-number">5</p>
                        <span class="stat-change positive">+2 this quarter</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <button class="action-card" data-action="find-investors">
                    <i data-lucide="search"></i>
                    <h3>Find Investors</h3>
                    <p>Discover potential co-investors</p>
                </button>
                <button class="action-card" data-action="schedule-meeting">
                    <i data-lucide="calendar"></i>
                    <h3>Schedule Meeting</h3>
                    <p>Arrange investor meetups</p>
                </button>
                <button class="action-card" data-action="join-syndicate">
                    <i data-lucide="building"></i>
                    <h3>Join Syndicate</h3>
                    <p>Collaborate on deals</p>
                </button>
            </div>

            <!-- Connection Requests -->
            <div class="networking-section">
                <h3>Connection Requests</h3>
                <div class="requests-container">
                    <div class="request-card">
                        <div class="request-header">
                            <div class="user-info">
                                <div class="user-avatar">
                                    <img src="https://via.placeholder.com/40x40/3B82F6/FFFFFF?text=SA" alt="Sarah Anderson">
                                </div>
                                <div class="user-details">
                                    <h4>Sarah Anderson</h4>
                                    <p>Angel Investor • Tech Focus</p>
                                    <div class="user-badges">
                                        <span class="badge primary">AI/ML</span>
                                        <span class="badge success">Active</span>
                                    </div>
                                </div>
                            </div>
                            <div class="request-actions">
                                <button class="btn primary" data-action="accept-request" data-user="sarah">
                                    <i data-lucide="check"></i>
                                    Accept
                                </button>
                                <button class="btn secondary" data-action="decline-request" data-user="sarah">
                                    <i data-lucide="x"></i>
                                    Decline
                                </button>
                            </div>
                        </div>
                        <div class="request-message">
                            <p>"Hi Michael! I'm interested in connecting to discuss potential co-investment opportunities in the AI space. I've seen your portfolio and think we could collaborate well."</p>
                        </div>
                        <div class="request-meta">
                            <span class="request-time">2 hours ago</span>
                            <span class="mutual-connections">3 mutual connections</span>
                        </div>
                    </div>

                    <div class="request-card">
                        <div class="request-header">
                            <div class="user-info">
                                <div class="user-avatar">
                                    <img src="https://via.placeholder.com/40x40/10B981/FFFFFF?text=DC" alt="David Chen">
                                </div>
                                <div class="user-details">
                                    <h4>David Chen</h4>
                                    <p>VC Partner • GreenTech Ventures</p>
                                    <div class="user-badges">
                                        <span class="badge success">Green Tech</span>
                                        <span class="badge warning">Busy</span>
                                    </div>
                                </div>
                            </div>
                            <div class="request-actions">
                                <button class="btn primary" data-action="accept-request" data-user="david">
                                    <i data-lucide="check"></i>
                                    Accept
                                </button>
                                <button class="btn secondary" data-action="decline-request" data-user="david">
                                    <i data-lucide="x"></i>
                                    Decline
                                </button>
                            </div>
                        </div>
                        <div class="request-message">
                            <p>"Michael, I'd like to connect regarding a potential syndicate opportunity in the clean energy sector. Your experience in sustainable tech would be valuable."</p>
                        </div>
                        <div class="request-meta">
                            <span class="request-time">1 day ago</span>
                            <span class="mutual-connections">1 mutual connection</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Conversations -->
            <div class="networking-section">
                <h3>Active Conversations</h3>
                <div class="conversations-container">
                    <div class="conversation-item">
                        <div class="conversation-avatar">
                            <img src="https://via.placeholder.com/40x40/EF4444/FFFFFF?text=JR" alt="Jennifer Rodriguez">
                        </div>
                        <div class="conversation-content">
                            <div class="conversation-header">
                                <h4>Jennifer Rodriguez</h4>
                                <span class="conversation-time">5 min ago</span>
                            </div>
                            <p class="conversation-preview">Thanks for sharing that pitch deck. The AI startup looks promising...</p>
                            <div class="conversation-badges">
                                <span class="badge primary">AI/ML</span>
                                <span class="badge outline">Deal Discussion</span>
                            </div>
                        </div>
                        <div class="conversation-actions">
                            <button class="btn secondary" data-action="view-conversation" data-user="jennifer">
                                <i data-lucide="message-circle"></i>
                                Reply
                            </button>
                        </div>
                    </div>

                    <div class="conversation-item">
                        <div class="conversation-avatar">
                            <img src="https://via.placeholder.com/40x40/F59E0B/FFFFFF?text=MK" alt="Marcus Kim">
                        </div>
                        <div class="conversation-content">
                            <div class="conversation-header">
                                <h4>Marcus Kim</h4>
                                <span class="conversation-time">2 hours ago</span>
                            </div>
                            <p class="conversation-preview">Are you available for a quick call tomorrow? I have a startup that might fit your criteria...</p>
                            <div class="conversation-badges">
                                <span class="badge success">Green Tech</span>
                                <span class="badge outline">Meeting Request</span>
                            </div>
                        </div>
                        <div class="conversation-actions">
                            <button class="btn secondary" data-action="view-conversation" data-user="marcus">
                                <i data-lucide="message-circle"></i>
                                Reply
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Investor Directory -->
            <div class="networking-section">
                <h3>Investor Directory</h3>
                <div class="directory-filters">
                    <select class="filter-select">
                        <option>All Industries</option>
                        <option>Technology</option>
                        <option>Healthcare</option>
                        <option>Finance</option>
                        <option>AI/ML</option>
                        <option>Green Tech</option>
                    </select>
                    <select class="filter-select">
                        <option>All Types</option>
                        <option>Angel Investor</option>
                        <option>VC Partner</option>
                        <option>Corporate Investor</option>
                        <option>Family Office</option>
                    </select>
                    <div class="search-box">
                        <input type="text" placeholder="Search investors..." class="search-input-main">
                        <button class="search-btn">
                            <i data-lucide="search"></i>
                        </button>
                    </div>
                </div>

                <div class="directory-grid">
                    <div class="investor-card">
                        <div class="investor-header">
                            <div class="investor-avatar">
                                <img src="https://via.placeholder.com/50x50/8B5CF6/FFFFFF?text=RA" alt="Robert Adams">
                            </div>
                            <div class="investor-info">
                                <h4>Robert Adams</h4>
                                <p>Senior Partner, TechVentures Capital</p>
                                <div class="investor-badges">
                                    <span class="badge primary">AI/ML</span>
                                    <span class="badge success">Active</span>
                                </div>
                            </div>
                            <div class="connection-status">
                                <span class="status-indicator online"></span>
                            </div>
                        </div>
                        <div class="investor-details">
                            <div class="investor-stats">
                                <div class="stat">
                                    <span class="stat-label">Investments</span>
                                    <span class="stat-value">47</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Success Rate</span>
                                    <span class="stat-value">68%</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Avg Deal</span>
                                    <span class="stat-value">$2.1M</span>
                                </div>
                            </div>
                            <p class="investor-bio">Experienced VC with 20+ years in enterprise software and AI investments. Focus on Series A and B rounds.</p>
                        </div>
                        <div class="investor-actions">
                            <button class="btn secondary" data-action="view-profile" data-investor="robert">
                                <i data-lucide="eye"></i>
                                View Profile
                            </button>
                            <button class="btn primary" data-action="connect" data-investor="robert">
                                <i data-lucide="user-plus"></i>
                                Connect
                            </button>
                        </div>
                    </div>

                    <div class="investor-card">
                        <div class="investor-header">
                            <div class="investor-avatar">
                                <img src="https://via.placeholder.com/50x50/10B981/FFFFFF?text=LP" alt="Lisa Park">
                            </div>
                            <div class="investor-info">
                                <h4>Lisa Park</h4>
                                <p>Angel Investor, GreenTech Focus</p>
                                <div class="investor-badges">
                                    <span class="badge success">Green Tech</span>
                                    <span class="badge warning">Selective</span>
                                </div>
                            </div>
                            <div class="connection-status">
                                <span class="status-indicator away"></span>
                            </div>
                        </div>
                        <div class="investor-details">
                            <div class="investor-stats">
                                <div class="stat">
                                    <span class="stat-label">Investments</span>
                                    <span class="stat-value">23</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Success Rate</span>
                                    <span class="stat-value">74%</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-label">Avg Deal</span>
                                    <span class="stat-value">$850K</span>
                                </div>
                            </div>
                            <p class="investor-bio">Former clean energy executive turned angel investor. Passionate about sustainable technology and climate solutions.</p>
                        </div>
                        <div class="investor-actions">
                            <button class="btn secondary" data-action="view-profile" data-investor="lisa">
                                <i data-lucide="eye"></i>
                                View Profile
                            </button>
                            <button class="btn primary" data-action="connect" data-investor="lisa">
                                <i data-lucide="user-plus"></i>
                                Connect
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="syndicate-content" class="tab-content">
            <div class="content-header">
                <h2>Syndicate Management</h2>
                <p>Coordinate co-investments with other investors</p>
            </div>
            <div class="coming-soon">
                <i data-lucide="building"></i>
                <h3>Syndicate Tools</h3>
                <p>Feature coming soon...</p>
            </div>
        </div>

        <div id="preferences-content" class="tab-content">
            <div class="content-header">
                <h2>Investment Preferences</h2>
                <p>Fine-tune your investment criteria and alerts</p>
            </div>
            <div class="coming-soon">
                <i data-lucide="filter"></i>
                <h3>Advanced Preferences</h3>
                <p>Feature coming soon...</p>
            </div>
        </div>

        <div id="notifications-content" class="tab-content">
            <div class="content-header">
                <h2>Notification Settings</h2>
                <p>Manage your alerts and communication preferences</p>
            </div>
            <div class="coming-soon">
                <i data-lucide="bell"></i>
                <h3>Notification Center</h3>
                <p>Feature coming soon...</p>
            </div>
        </div>
    </main>

    <!-- Pitch Modal -->
    <div id="pitch-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Startup Pitch</h3>
                <button class="modal-close">
                    <i data-lucide="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Filled dynamically by investor.js -->
            </div>
        </div>
    </div>


    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script src="investor.js"></script>
</body>

</html>