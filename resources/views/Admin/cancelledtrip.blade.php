<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelled Trips</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>

        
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
        .notification-icon:hover {
    background-image: url("{{ asset('../icons/notify.png') }}"); /* image when hover */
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
                <img src="{{ asset('icons/notity.png') }}" alt="Notification Icon">
            </div>
            <div class="history-icon">
                <img src="{{ asset('icons/history.png') }}" alt="History Icon">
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