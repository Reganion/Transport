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
            color: red;
        }
        

</style>
<div class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/expresslogo.png') }}" alt="Express Logistic">
    </div>
    
    <div class="sidebar-section">
        <h4>Overview</h4>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; color: inherit;">
                    <img src="{{ asset('icons/dashboardicon.png') }}" 
                         alt="Dashboard Icon" 
                         style="width:20px; height:20px; margin-right:8px; vertical-align:middle;">
                    Dashboard
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-section">
        <h4>Management</h4>
        <ul class="sidebar-menu">
            <a href="{{ route('admin.company') }}" style="text-decoration: none; color: inherit;">
                <li class="active"> <img src="{{ asset('icons/apartmenticonb.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Companies</li>
            </a>
            <a href="{{ route('admin.trucker') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('icons/truckicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Truckers</li>
            </a>
        </ul>
    </div>
    
    <div class="sidebar-section">
        <h4>Trips</h4>
        <ul class="sidebar-menu">
            <a href="{{ route('admin.availabletrips') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('icons/tripicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Available Trips</li>
            </a>
            <a href="{{ route('admin.pendingtrip') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('icons/pendingicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Pending Trips</li>
            </a>
            <a href="{{ route('admin.completedtrip') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('icons/completedicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Completed Trips</li>
            </a>
            <a href="{{ route('admin.cancelledtrip') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('icons/cancelicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Cancelled Trips</li>
            </a>
        </ul>
    </div>
    
    <div class="sidebar-sectionn">
        <h4>Settings</h4>
        <ul class="sidebar-menu">
            <a href="{{ route('welcome') }}" style="text-decoration: none; color: inherit;">
                <li class="logout"><i class="fa-solid fa-right-from-bracket"></i> Log out</li>
            </a>
        </ul>
    </div>
</div>