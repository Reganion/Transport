<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --success-color: #4cc9f0;
            --warning-color: #f72585;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
            --light-text: #6c757d;
            --border-color: #dee2e6;
            --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: white;
            color: var(--dark-text);
            display: flex;
            min-height: 100vh;
            position: relative;
        }
        
        /* Mobile menu toggle */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1000;
            background: var(--primary-color);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 5px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .sidebar {
            width: 240px;
            background: #f5f7fb;
            padding: 20px 0;
            height: 100vh;
            box-shadow: var(--card-shadow);
            position: fixed;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 999;
        }
        
        .logo {
            padding: 0 20px 20px;
            margin-bottom: 20px;
        }
        
       .logo img {
            width: 150px;
            transform: scale(1.15);
            transform-origin: center;
        }
        
        .sidebar-section {
            margin-bottom: 25px;
            padding: 0 20px;
        }
        
        .sidebar-section h4 {
            font-size: 12px;
            color: var(--light-text);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .sidebar-sectionn {
            margin-top: 67px;
            margin-bottom: 25px;
            padding: 0 20px;
        }
        
        .sidebar-sectionn h4 {
            font-size: 12px;
            color: var(--light-text);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .sidebar-menu {
            list-style: none;
            color: #686868;
            font-family: 'Poppins', sans-serif;
            font-weight: normal;
        }
        
        .sidebar-menu li {
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: all 0.3s;
        }
        
        .sidebar-menu li:hover {
            background-color: #9a979712;
        }
        
        .sidebar-menu li.active {
            color: #0a3360;
        }
        
        .sidebar-menu li i {
            margin-right: 10px;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }
        
        .sidebar-menu li.logout {
            color: var(--warning-color);
        }
        
        .main-content {
            flex: 1;
            margin-left: 240px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }
        
        .page-title {
            font-family: 'Poppins', sans-serif;
            font-weight: bold;
            margin-bottom: 25px;
            font-style: normal;
            color: #0a3360;
            font-size: 30.421px;
            white-space: nowrap;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #d9d9d9;
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .stat-card:nth-child(1) .stat-icon {
            color: var(--primary-color);
        }
        
        .stat-card:nth-child(2) .stat-icon {
            color: var(--warning-color);
        }
        
        .stat-card:nth-child(3) .stat-icon {
            color: var(--success-color);
        }
        
        .stat-card:nth-child(4) .stat-icon {
            color: var(--secondary-color);
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: var(--light-text);
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .stat-value {
            font-family: 'Poppins', sans-serif;
            font-weight: bold;
            font-style: normal;
            color: #0a3360;
            font-size: 30.2px;
        }
        
        .stat-change {
            font-size: 12px;
            display: flex;
            align-items: center;
        }
        
        .positive {
            color: #2ecc71;
        }
        
        .negative {
            color: #e74c3c;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 2px solid #d9d9d9;
            height: 495px;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .chart-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 545;
            margin-left: 10px;
            font-style: normal;
            color: #0a3360;
            font-size: 26.236px;
            white-space: nowrap;
            top: 315px;
            margin-top: 10px;
        }
        
        .card-label {
            font-family: 'Poppins', sans-serif;
            font-weight: normal;
            height: 27px;
            line-height: 0;
            font-style: normal;
            color: #686868;
            font-size: 18.963px;
            top: 25px;
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 8px;
        }
        
        .stat-header h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: normal;
            height: 27px;
            font-style: normal;
            color: #686868;
            font-size: 18.963px;
            margin: 0;
        }
        
        .stat-body {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 8px;
        }
        
        .stat-change {
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            font-weight: normal;
            font-style: normal;
            font-size: 16.812px;
            gap: 10px;
        }
        
        .stat-change img {
            width: 24px;
            height: 24px;
        }
        
        /* Top bar icons */
        .top-icons {
            position: absolute;
            right: 30px;
            top: 30px;
            display: flex;
            gap: 15px;
        }
        
        .notification-icon, .history-icon {
            width: 35.24px;
            height: 35.24px;
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 1024px) {
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .chart-card {
                height: auto;
                min-height: 400px;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: flex;
            }
            
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .page-title {
                font-size: 24px;
                margin-top: 10px;
                margin-bottom: 20px;
            }
            
            .chart-title {
                font-size: 20px;
            }
            
            .stat-value {
                font-size: 24px;
            }
            
            .top-icons {
                position: static;
                margin-bottom: 20px;
                justify-content: flex-end;
            }
            
            .chart-card {
                height: auto;
                min-height: 350px;
                padding: 15px;
            }
            
            .stat-card {
                padding: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }
            
            .page-title {
                font-size: 22px;
            }
            
            .stat-header h3 {
                font-size: 16px;
            }
            
            .stat-value {
                font-size: 22px;
            }
            
            .stat-change {
                font-size: 14px;
            }
            
            .chart-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="sidebar">
        <div class="logo">
            <img src="{{ asset('images/expresslogo.png') }}" alt="Express Logistic">
        </div>
        
        <div class="sidebar-section">
            <h4>Overview</h4>
            <ul class="sidebar-menu">
                <li class="active">
                    <img src="{{ asset('images/dashboardicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;">
                    Dashboard
                </li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <h4>Management</h4>
            <ul class="sidebar-menu">
                <li> <img src="{{ asset('images/apartmenticon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Companies</li>
                <li> <img src="{{ asset('images/truckicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Truckers</li>
            </ul>
        </div>
        
        <div class="sidebar-section">
            <h4>Trips</h4>
            <ul class="sidebar-menu">
                <li> <img src="{{ asset('images/tripicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Trip List</li>
                <li> <img src="{{ asset('images/pendingicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Pending Trips</li>
                <li> <img src="{{ asset('images/completedicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Completed Trips</li>
                <li> <img src="{{ asset('images/cancelicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Archive Trips</li>
            </ul>
        </div>
        
        <div class="sidebar-sectionn">
            <h4>Settings</h4>
            <ul class="sidebar-menu">
                <li class="logout"><i class="fa-solid fa-right-from-bracket"></i> Log out</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="top-icons">
            <div class="notification-icon">
                <img src="{{ asset('images/notity.png') }}" alt="Notification Icon">
            </div>
            <div class="history-icon">
                <img src="{{ asset('images/history.png') }}" alt="History Icon">
            </div>
        </div>
        
        <h1 class="page-title">Dashboard</h1>
        
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <img src="{{ asset('images/deliveryicon.png') }}" alt="Dashboard Icon" style="width:30px; height:30px; margin-right:8px; vertical-align:middle;">
                    </div>
                    <h3>Total Trips</h3>
                </div>
                <div class="stat-body">
                    <div class="stat-value">5,000</div>
                    <div class="stat-change positive">
                        <img src="{{ asset('images/trending_up.png') }}" alt="Trend Icon"> <span>20%</span>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <img src="{{ asset('images/pendingdash.png') }}" alt="Dashboard Icon" style="width:30px; height:30px; margin-right:8px; vertical-align:middle;">
                    </div>
                    <h3>Pending Trips</h3>
                </div>
                <div class="stat-body">
                    <div class="stat-value">3,465</div>
                    <div class="stat-change positive">
                        <img src="{{ asset('images/trending_up.png') }}" alt="Trend Icon"> <span>20%</span>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <img src="{{ asset('images/caricon.png') }}" alt="Dashboard Icon" style="width:30px; height:30px; margin-right:8px; vertical-align:middle;">
                    </div>
                    <h3>Completed Trips</h3>
                </div>
                <div class="stat-body">
                    <div class="stat-value">1,136</div>
                    <div class="stat-change positive">
                        <img src="{{ asset('images/trending_down.png') }}" alt="Trend Icon"> <span>20%</span>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <img src="{{ asset('images/companyicon.png') }}" alt="Dashboard Icon" style="width:30px; height:30px; margin-right:8px; vertical-align:middle;">
                    </div>
                    <h3>Companies</h3>
                </div>
                <div class="stat-body">
                    <div class="stat-value">1,789</div>
                    <div class="stat-change positive">
                        <img src="{{ asset('images/trending_up.png') }}" alt="Trend Icon"> <span>20%</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="dashboard-grid">
            <div class="chart-card">
                <div class="chart-header">
                    <div class="chart-title">Performance Status</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle functionality
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const sidebar = document.querySelector('.sidebar');
        
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !menuToggle.contains(event.target) &&
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
        
        // Simple interactive functionality for sidebar items
        document.querySelectorAll('.sidebar-menu li').forEach(item => {
            item.addEventListener('click', function() {
                if (!this.classList.contains('logout')) {
                    document.querySelectorAll('.sidebar-menu li').forEach(li => {
                        li.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    // Close sidebar on mobile after selection
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('active');
                    }
                }
            });
        });
    </script>
</body>
</html>