<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link  rel="stylesheet" href="adminpanel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
       
        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .dashboard .card {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .dashboard .card:hover {
            transform: translateY(-5px);
        }

        .dashboard .card i {
            font-size: 2em;
            color: #3498db;
            margin-bottom: 10px;
        }

        .dashboard .card h3 {
            margin-bottom: 10px;
        }

      
      
    </style>
</head>
<body>

   
    <div class="sidebar">
        <div class="logo">Admin Panel</div>
        <ul>
            <li><a href="#dashboard"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
            <li><a href="user_display.php"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="#categories"><i class="fas fa-list"></i> <span>Categories</span></a></li>
            <li><a href="pac_dis.php"><i class="fas fa-box"></i> <span>Packages</span></a></li>
            <li><a href="display_booking.php"><i class="fas fa-book"></i> <span>Bookings</span></a></li>
            <li><a href="#settings"><i class="fas fa-cogs"></i> <span>Settings</span></a></li>
            <li><a href="#logout"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="toggle-btn"><i class="fas fa-bars"></i></div>
            <div class="profile">
                <!-- <img src="https://via.placeholder.com/40" alt="Admin"> -->
                <span>Admin</span>
            </div>
        </div>

        <!-- Dashboard -->
        <div class="dashboard">
            <div class="card">
                <i class="fas fa-users"></i>
                <h3>120</h3>
                <p>Users</p>
            </div>
            <div class="card">
                <i class="fas fa-list"></i>
                <h3>15</h3>
                <p>Categories</p>
            </div>
            <div class="card">
                <i class="fas fa-box"></i>
                <h3>30</h3>
                <p>Packages</p>
            </div>
            <div class="card">
                <i class="fas fa-book"></i>
                <h3>45</h3>
                <p>Bookings</p>
            </div>
        </div>
    </div>

    <script>
        // Toggle Sidebar
        const toggleBtn = document.querySelector('.toggle-btn');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('collapsed');
        });
    </script>

</body>
</html>

