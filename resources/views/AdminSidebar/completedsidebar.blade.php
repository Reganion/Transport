<div class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/expresslogo.png') }}" alt="Express Logistic">
    </div>
    
    <div class="sidebar-section">
        <h4>Overview</h4>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; color: inherit;">
                    <img src="{{ asset('images/dashboardicon.png') }}" 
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
                <li> <img src="{{ asset('images/apartmenticon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Companies</li>
            </a>
            <a href="{{ route('admin.trucker') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('images/truckicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Truckers</li>
            </a>
        </ul>
    </div>
    
    <div class="sidebar-section">
        <h4>Trips</h4>
        <ul class="sidebar-menu">
            <a href="{{ route('admin.availabletrips') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('images/tripicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Available Trips</li>
            </a>
            <a href="{{ route('admin.pendingtrip') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('images/pendingicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Pending Trips</li>
            </a>
            <a href="{{ route('admin.completedtrip') }}" style="text-decoration: none; color: inherit;">
                <li  class="active"> <img src="{{ asset('images/completediconb.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Completed Trips</li>
            </a>
            <a href="{{ route('admin.cancelledtrip') }}" style="text-decoration: none; color: inherit;">
                <li> <img src="{{ asset('images/cancelicon.png') }}" alt="Dashboard Icon" style="width:20px; height:20px; margin-right:8px; vertical-align:middle;"> Cancelled Trips</li>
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