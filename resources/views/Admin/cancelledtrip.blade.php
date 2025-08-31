<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelled Trips</title>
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
    position: absolute;   /* position it relative to sidebar */
    bottom: 25px;         /* stick 25px above bottom */
    left: 0;
    width: 100%;          /* span full sidebar width */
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
        
        .top-icons {
            position: absolute;
            right: 30px;
            top: 30px;
            display: flex;
            gap: 15px;
        }
        
        .notification-icon {
            width: 35.24px;
            height: 35.24px;
            cursor: pointer;
            background-size: cover;
            background-position: center;
            transition: 0.3s;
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
            
            .page-title {
                font-size: 24px;
                margin-top: 10px;
                margin-bottom: 20px;
            }
            
            .top-icons {
                position: static;
                margin-bottom: 20px;
                justify-content: flex-end;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }
            
            .page-title {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <!-- Include the sidebar partial -->
    @include('AdminSidebar.cancelsidebar')

    <div class="main-content">
        <div class="top-icons">
            <div class="notification-icon">
                <img src="{{ asset('images/notity.png') }}" alt="Notification Icon">
            </div>
            <div class="history-icon">
                <img src="{{ asset('images/history.png') }}" alt="History Icon">
            </div>
        </div>

        <h1 class="page-title">Cancelled Trips</h1>
        
        <!-- Your main content for cancelled trips goes here -->
        
    </div>

    <script>
        // Mobile menu toggle functionality
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (menuToggle && sidebar) {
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
        }
    </script>
</body>
</html>