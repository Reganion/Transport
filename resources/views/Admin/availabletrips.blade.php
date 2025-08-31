<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Trips</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --warning-color: #f72585;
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
            color: #212529;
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
        
        /* Top bar icons */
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
        }

        /* Stats container */
        .stats-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stats-cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        /* Stat card styles */
        .stat-card.custom {
            background: #f0f8ff;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: relative; /* make it a positioning context */
    overflow: hidden;   /* prevent icon overflow */
        }

        .stat-card.custom .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-card.custom .stat-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .stat-card.custom .stat-body {
            margin-bottom: 15px;
        }

        .stat-card.custom .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #002147;
        }

        .stat-card.custom .stat-footer {
            display: flex;
            justify-content: space-between;
        }

        .stat-card.custom .stat-footer div {
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-card.custom .stat-footer div:first-child {
            color: #005AAF;
        }

        .stat-card.custom .stat-footer div:last-child {
            color: #11C298;
        }

        .stat-card.custom .stat-footer img {
            width: 18px;
            height: 18px;
            margin-right: 6px;
        }

     .stat-card.custom .truck-icon {
    position: absolute;
   top: -20px;    /* adjust as needed */
    right: -15px;   /* adjust as needed */
    width: 100px;
    height: 100px;
    
    pointer-events: none; /* make sure it's not clickable */
    z-index: 0; /* behind text */
}
.stat-card.custom *:not(.truck-icon) {
    position: relative;
 
}
   /* Stat card styles */
        .stat-card.completed {
            background: #def1df;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: relative; /* make it a positioning context */
    overflow: hidden;   /* prevent icon overflow */
        }

        .stat-card.completed .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-card.completed .stat-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #00960A;
            margin: 0;
        }

        .stat-card.completed .stat-body {
            margin-bottom: 15px;
        }

        .stat-card.completed .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #00960A;
        }

        .stat-card.completed .stat-footer {
            display: flex;
            justify-content: space-between;
        }

        .stat-card.completed .stat-footer div {
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
        }

       .stat-card.completed .stat-footer div:first-child {
            color: #005AAF;
        }

        .stat-card.completed .stat-footer div:last-child {
            color: #11C298;
        }

        .stat-card.completed .stat-footer img {
            width: 18px;
            height: 18px;
            margin-right: 6px;
        }

     .stat-card.completed .truck-icon {
    position: absolute;
   top: -20px;    /* adjust as needed */
    right: -15px;   /* adjust as needed */
    width: 100px;
    height: 100px;
    
    pointer-events: none; /* make sure it's not clickable */
    z-index: 0; /* behind text */
}
.stat-card.completed *:not(.truck-icon) {
    position: relative;
 
}
        /* Stat card styles */
        .stat-card.chilled {
            background: #FFF7DE;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            position: relative; /* make it a positioning context */
    overflow: hidden;   /* prevent icon overflow */
        }

        .stat-card.chilled .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-card.chilled .stat-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: #FBBC00;
            margin: 0;
        }

        .stat-card.chilled .stat-body {
            margin-bottom: 15px;
        }

        .stat-card.chilled .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #FBBC00;
        }

        .stat-card.chilled .stat-footer {
            display: flex;
            justify-content: space-between;
        }

        .stat-card.chilled .stat-footer div {
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-card.chilled .stat-footer div:first-child {
            color: #005AAF;
        }

        .stat-card.chilled .stat-footer div:last-child {
            color: #11C298;
        }

        .stat-card.chilled .stat-footer img {
            width: 18px;
            height: 18px;
            margin-right: 6px;
        }

     .stat-card.chilled .truck-icon {
    position: absolute;
   top: -20px;    /* adjust as needed */
    right: -15px;   /* adjust as needed */
    width: 100px;
    height: 100px;
    
    pointer-events: none; /* make sure it's not clickable */
    z-index: 0; /* behind text */
}
.stat-card.chilled *:not(.truck-icon) {
    position: relative;
 
}
        /* Button styling */
        .add-btn {
            background-color: #00B0F3;
            color: #fff;
            border: none;
            padding: 17px 30px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s ease;
            height: fit-content;
            margin-top: 100px;
        }

        .add-btn:hover {
            background-color: #0056b3;
        }

        /* Table */
        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-top: 20px;
        }

        .companies-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            font-family: 'Poppins', sans-serif;
        }

        .companies-table thead tr {
            background: #0a3360;
            color: white;
        }

        .companies-table th,
        .companies-table td {
            padding: 12px;
            text-align: left;
        }

        .companies-table tbody tr {
            background: #f9f9f9;
            border-radius: 8px;
            transition: 0.2s;
        }

        .companies-table tbody tr:hover {
            background: #f1f5ff;
        }

        /* Action Buttons */
        .action-buttons {
            text-align: center;
        }

        .btn {
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            color: white;
            margin: 0 3px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn.edit {
            background: #ffc107;
        }
        
        .btn.delete {
            background: #dc3545;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
            align-items: center;
        }

        .pagination button {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background: #f5f5f5;
            cursor: pointer;
            transition: 0.3s;
        }

        .pagination button.active {
            background: #0a3360;
            color: white;
        }

        .pagination button:hover:not(.active):not(:disabled) {
            background: #ddd;
        }

        .pagination button:disabled {
            cursor: not-allowed;
            opacity: 0.6;
        }
        /* Round the top-left corner */
table thead th:first-child {
    border-top-left-radius: 10px;
}

/* Round the top-right corner */
table thead th:last-child {
    border-top-right-radius: 10px;
}

/* Optional: add background so radius shows */
table thead th {
  
    padding: 12px;
}
/* Position filter dropdowns under icons */
.filter-dropdown {
    display: none;
    position: absolute;
    background: #1e1010;
    border: 1px solid #ccc;
    padding: 8px;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    margin-top: 4px;
    z-index: 100;
}

.filter-dropdown label {
    display: block;
    font-size: 14px;
    margin: 4px 0;
    cursor: pointer;
}

th {
    position: relative;
}

.filter-toggle {
    margin-left: 6px;
    cursor: pointer;
    font-size: 17px;
    color: #ffff;
}
.filter-toggle:hover {
    color: #000;
}

        
        /* Mobile Responsiveness */
        @media (max-width: 1024px) {
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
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
            
            .top-icons {
                position: static;
                margin-bottom: 20px;
                justify-content: flex-end;
            }
            
            .stat-card.custom {
                width: 100%;
            }
            
            .stats-container {
                flex-direction: column;
            }
            
            .add-btn {
                margin-left: 0;
                width: 100%;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }
            
            .page-title {
                font-size: 22px;
            }
            
            .stat-card.custom .stat-value {
                font-size: 24px;
            }
            
            .stat-card.custom .stat-footer {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
    
    @include('AdminSidebar.tripsidebar')

    <div class="main-content">
        <div class="top-icons">
            <div class="notification-icon">
                <img src="{{ asset('images/notity.png') }}" alt="Notification Icon">
            </div>
            <div class="history-icon">
                <img src="{{ asset('images/history.png') }}" alt="History Icon">
            </div>
        </div>

        <h1 class="page-title">Available Trips</h1>
        
        <div class="stats-container">
            <div class="stats-cards">
                <div class="stat-card custom">
                    <div class="stat-header">
                        <div style="display:flex; align-items:center;">
                            <img src="{{ asset('images/deliveryiconb.png') }}" alt="Dashboard Icon" style="width:24px; height:24px; margin-right:8px;">
                            <h3>Total Trips</h3>
                        </div>
                        <img src="{{ asset('images/deliveryicond.png') }}" alt="Truck Icon" class="truck-icon">
                    </div>
                    <div class="stat-body">
                        <div class="stat-value">5,000</div>
                    </div>
                    <div class="stat-footer">
                        <div>
                            <img src="{{ asset('images/location_icon.png') }}" alt="Location Icon">
                            300.00 miles
                        </div>
                        <div>
                            <img src="{{ asset('images/dollar_icon.png') }}" alt="Dollar Icon">
                            $ 5000
                        </div>
                    </div>
                </div>
                
                <div class="stat-card completed">
                    <div class="stat-header">
                        <div style="display:flex; align-items:center;">
                            <img src="{{ asset('images/dryiconb.png') }}" alt="Dashboard Icon" style="width:24px; height:24px; margin-right:8px;">
                            <h3>Dry Deliveries</h3>
                        </div>
                        <img src="{{ asset('images/dryicon.png') }}" alt="Truck Icon" class="truck-icon">
                    </div>
                    <div class="stat-body">
                        <div class="stat-value">3,250</div>
                    </div>
                    <div class="stat-footer">
                        <div>
                            <img src="{{ asset('images/location_icon.png') }}" alt="Location Icon">
                            195.00 miles
                        </div>
                        <div>
                            <img src="{{ asset('images/dollar_icon.png') }}" alt="Dollar Icon">
                            $ 3250
                        </div>
                    </div>
                </div>
                
                <div class="stat-card chilled">
                    <div class="stat-header">
                        <div style="display:flex; align-items:center;">
                            <img src="{{ asset('images/chillediconb.png') }}" alt="Dashboard Icon" style="width:24px; height:24px; margin-right:8px;">
                            <h3>Chilled Deliveries</h3>
                        </div>
                        <img src="{{ asset('images/chilledicon.png') }}" alt="Truck Icon" class="truck-icon">
                    </div>
                    <div class="stat-body">
                        <div class="stat-value">750</div>
                    </div>
                    <div class="stat-footer">
                        <div>
                            <img src="{{ asset('images/location_icon.png') }}" alt="Location Icon">
                            45.00 miles
                        </div>
                        <div>
                            <img src="{{ asset('images/dollar_icon.png') }}" alt="Dollar Icon">
                            $ 750
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Add Trip button on the right side -->
            <button class="add-btn">
                <i class="fa fa-plus"></i> Add Trip
            </button>
        </div>
<div class="table-wrapper">
    <table class="companies-table">
        <thead>
            <tr>
                <th>Transaction ID</th>

                <!-- Type column with filter -->
                <th>
                    Type 
                    <i class="fas fa-caret-down filter-toggle"></i>
                    <div class="filter-dropdown">
                        <label><input type="checkbox" value="Dry"> Dry</label>
                        <label><input type="checkbox" value="Refrigerated"> Refrigerated</label>
                        <label><input type="checkbox" value="Frozen"> Frozen</label>
                    </div>
                </th>

                <th>Distance (km)</th>
                <th>Cost</th>
                <th>Recipient</th>
                <th>Destination</th>
                <th>Client Number</th>

                <!-- SDC column with filter -->
                <th>
                    SDC 
                    <i class="fas fa-caret-down filter-toggle"></i>
                    <div class="filter-dropdown">
                        <label><input type="checkbox" value="Aug 29, 2025"> Aug 29, 2025</label>
                        <label><input type="checkbox" value="Aug 30, 2025"> Aug 30, 2025</label>
                        <label><input type="checkbox" value="Aug 31, 2025"> Aug 31, 2025</label>
                    </div>
                </th>

                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
              <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
              <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
               <tr>
                <td>1F79N9QX</td>
                <td>Dry</td>
                <td>100 km</td>
                <td>$1000</td>
                <td>Kyle Reganion</td>
                <td>Cebu City</td>
                <td>(+63) 9506794599</td>
                <td>Aug 29, 2025</td>
                <td class="action-buttons">
                    <button class="btn edit"><i class="fa fa-edit"></i></button>
                    <button class="btn delete"><i class="fa fa-times-circle"></i></button>
                </td>
            </tr>
        </tbody>
    </table>
</div>



        <!-- Pagination -->
        <div class="pagination">
            <button disabled>&lt;</button>
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
            <button>&gt;</button>
        </div>
    </div>
<script>
document.querySelectorAll('.filter-toggle').forEach(icon => {
    icon.addEventListener('click', () => {
        // close all first
        document.querySelectorAll('.filter-dropdown').forEach(dd => dd.style.display = 'none');
        // open the one next to clicked icon
        let dropdown = icon.nextElementSibling;
        dropdown.style.display = (dropdown.style.display === 'block') ? 'none' : 'block';
    });
});

// Close dropdown if clicking outside
document.addEventListener('click', (e) => {
    if (!e.target.closest('th')) {
        document.querySelectorAll('.filter-dropdown').forEach(dd => dd.style.display = 'none');
    }
});
</script>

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