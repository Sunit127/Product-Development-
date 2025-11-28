<?php
require_once 'config.php';

session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.html');
    exit();
}

// Get statistics and inquiries
$conn = getDBConnection();

if (!$conn) {
    die("Database connection failed. Please check your configuration.");
}

// Get total inquiries
$totalInquiries = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM inquiries");
if ($result) {
    $row = $result->fetch_assoc();
    $totalInquiries = $row['total'];
}

// Get inquiries by type
$inquiryTypes = [
    'demo_request' => 0,
    'virtual_assistant' => 0,
    'prototyping' => 0,
    'general' => 0,
    'other' => 0
];
$result = $conn->query("SELECT inquiry_type, COUNT(*) as count FROM inquiries GROUP BY inquiry_type");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (isset($inquiryTypes[$row['inquiry_type']])) {
            $inquiryTypes[$row['inquiry_type']] = $row['count'];
        }
    }
}

// Get event registrations count
$totalEventRegistrations = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM event_registrations");
if ($result) {
    $row = $result->fetch_assoc();
    $totalEventRegistrations = $row['total'];
}

// Get newsletter subscribers count
$totalNewsletterSubscribers = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM newsletter_subscribers WHERE status = 'active'");
if ($result) {
    $row = $result->fetch_assoc();
    $totalNewsletterSubscribers = $row['total'];
}

// Get new inquiries (today)
$newInquiries = 0;
$result = $conn->query("SELECT COUNT(*) as total FROM inquiries WHERE DATE(created_at) = CURDATE()");
if ($result) {
    $row = $result->fetch_assoc();
    $newInquiries = $row['total'];
}

// Get inquiries by status
$statusCounts = ['new' => 0, 'in_progress' => 0, 'completed' => 0];
$result = $conn->query("SELECT status, COUNT(*) as count FROM inquiries GROUP BY status");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if (isset($statusCounts[$row['status']])) {
            $statusCounts[$row['status']] = $row['count'];
        }
    }
}

// Get inquiries by country (top 5)
$countriesData = [];
$result = $conn->query("SELECT country, COUNT(*) as count FROM inquiries GROUP BY country ORDER BY count DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $countriesData[] = $row;
    }
}

// Get customer satisfaction metrics
$avgSatisfaction = 0;
$totalRated = 0;
$ratingBreakdown = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

$result = $conn->query("SELECT AVG(satisfaction_rating) as avg_rating, COUNT(*) as total 
                        FROM inquiries WHERE satisfaction_rating IS NOT NULL");
if ($result) {
    $row = $result->fetch_assoc();
    $avgSatisfaction = $row['avg_rating'] ? round($row['avg_rating'], 2) : 0;
    $totalRated = $row['total'];
}

$result = $conn->query("SELECT satisfaction_rating, COUNT(*) as count 
                        FROM inquiries 
                        WHERE satisfaction_rating IS NOT NULL 
                        GROUP BY satisfaction_rating");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        if ($row['satisfaction_rating'] >= 1 && $row['satisfaction_rating'] <= 5) {
            $ratingBreakdown[$row['satisfaction_rating']] = $row['count'];
        }
    }
}

$satisfactionRate = $totalInquiries > 0 ? round(($totalRated / $totalInquiries) * 100, 1) : 0;

// Get all inquiries
$inquiries = [];
$result = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $inquiries[] = $row;
    }
}

// Get recent event registrations
$eventRegistrations = [];
$result = $conn->query("SELECT * FROM event_registrations ORDER BY created_at DESC LIMIT 50");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $eventRegistrations[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AI-Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 0 30px;
            margin-bottom: 40px;
        }

        .sidebar-header h2 {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 30px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid white;
            padding-left: 26px;
        }

        .sidebar-menu i {
            font-size: 1.2rem;
            width: 20px;
        }

        .sidebar-footer {
            padding: 0 30px;
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: white;
            color: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .logout-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 2rem;
            margin-bottom: 5px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            color: #64748b;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .stat-card.active {
            border: 2px solid #667eea;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .stat-icon.blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .stat-icon.yellow {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }

        .stat-content h3 {
            font-size: 0.95rem;
            color: #64748b;
            margin-bottom: 8px;
        }

        .stat-content .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* Charts Section */
        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .chart-card h3 {
            margin-bottom: 20px;
            color: #1e293b;
        }

        .country-list {
            list-style: none;
        }

        .country-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .country-item:hover {
            background: #f8fafc;
            padding-left: 10px;
        }

        .country-item:last-child {
            border-bottom: none;
        }

        .country-bar {
            flex: 1;
            height: 8px;
            background: #e2e8f0;
            border-radius: 10px;
            margin: 0 15px;
            overflow: hidden;
        }

        .country-bar-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .country-count {
            font-weight: 600;
            color: #667eea;
        }

        /* Inquiries Table */
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-header h3 {
            color: #1e293b;
        }

        .filter-info {
            background: #dbeafe;
            color: #1e40af;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            display: none;
        }

        .filter-info.active {
            display: block;
        }

        .clear-filter {
            background: #ef4444;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-left: 10px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 10px;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 250px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #64748b;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-new {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-in_progress {
            background: #fef3c7;
            color: #92400e;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-registered {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-confirmed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-attended {
            background: #e0e7ff;
            color: #4338ca;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Type badges */
        .type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .type-demo_request {
            background: #dbeafe;
            color: #1e40af;
        }

        .type-virtual_assistant {
            background: #fef3c7;
            color: #92400e;
        }

        .type-prototyping {
            background: #e0e7ff;
            color: #4338ca;
        }

        .type-general {
            background: #f3f4f6;
            color: #374151;
        }

        .type-other {
            background: #fce7f3;
            color: #831843;
        }

        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            margin-right: 5px;
        }

        .btn-view {
            background: #e0e7ff;
            color: #4338ca;
        }

        .btn-view:hover {
            background: #c7d2fe;
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-delete:hover {
            background: #fecaca;
        }

        .btn-small {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn-small:hover {
            background: #d97706;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h3 {
            font-size: 1.5rem;
            color: #1e293b;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #64748b;
        }

        .detail-row {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
        }

        .detail-value {
            color: #1e293b;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .analytics-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .analytics-card h4 {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .analytics-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-brain"></i> AI-Solutions</h2>
            </div>
            
            <ul class="sidebar-menu">
                <li><a href="#" class="menu-link active" data-section="dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="#" class="menu-link" data-section="inquiries"><i class="fas fa-envelope"></i> All Inquiries</a></li>
                <li><a href="#" class="menu-link" data-section="events"><i class="fas fa-calendar-alt"></i> Event Registrations</a></li>
                <li><a href="#" class="menu-link" data-section="analytics"><i class="fas fa-chart-bar"></i> Analytics</a></li>
                <li><a href="#" class="menu-link" data-section="settings"><i class="fas fa-cog"></i> Settings</a></li>
            </ul>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">A</div>
                    <div>
                        <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
                        <p style="font-size: 0.85rem; opacity: 0.9;">Administrator</p>
                    </div>
                </div>
                <form action="logout.php" method="POST">
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Section -->
            <div class="content-section active" id="dashboard-section">
                <div class="header">
                    <h1>Dashboard</h1>
                    <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>! Here's what's happening today.</p>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card" onclick="filterByStatus('all')" data-filter="all">
                        <div class="stat-icon blue">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Total Inquiries</h3>
                            <div class="stat-number"><?php echo $totalInquiries; ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="filterByType('demo_request')" data-filter="demo_request">
                        <div class="stat-icon green">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Demo Requests</h3>
                            <div class="stat-number"><?php echo $inquiryTypes['demo_request']; ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="filterByType('virtual_assistant')" data-filter="virtual_assistant">
                        <div class="stat-icon orange">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Virtual Assistant</h3>
                            <div class="stat-number"><?php echo $inquiryTypes['virtual_assistant']; ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card" onclick="filterByType('prototyping')" data-filter="prototyping">
                        <div class="stat-icon purple">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Prototyping</h3>
                            <div class="stat-number"><?php echo $inquiryTypes['prototyping']; ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Event Registrations</h3>
                            <div class="stat-number"><?php echo $totalEventRegistrations; ?></div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Newsletter Subscribers</h3>
                            <div class="stat-number"><?php echo $totalNewsletterSubscribers; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Customer Satisfaction Metrics -->
                <div class="chart-card" style="margin-bottom: 30px;">
                    <h3><i class="fas fa-smile"></i> Customer Satisfaction Metrics</h3>
                    
                    <div class="stats-grid" style="margin-top: 20px;">
                        <div class="stat-card">
                            <div class="stat-icon yellow">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Average Rating</h3>
                                <div class="stat-number"><?php echo $avgSatisfaction > 0 ? $avgSatisfaction : '0'; ?>/5</div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon green">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Total Responses</h3>
                                <div class="stat-number"><?php echo $totalRated; ?></div>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon blue">
                                <i class="fas fa-percentage"></i>
                            </div>
                            <div class="stat-content">
                                <h3>Response Rate</h3>
                                <div class="stat-number"><?php echo $satisfactionRate; ?>%</div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 30px;">
                        <h4 style="margin-bottom: 20px; color: #1e293b;">Rating Distribution</h4>
                        <?php for ($i = 5; $i >= 1; $i--): 
                            $count = $ratingBreakdown[$i];
                            $percentage = $totalRated > 0 ? round(($count / $totalRated) * 100, 1) : 0;
                        ?>
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                <span>
                                    <?php for ($s = 0; $s < $i; $s++): ?>
                                        <i class="fas fa-star" style="color: #fbbf24;"></i>
                                    <?php endfor; ?>
                                </span>
                                <span style="font-weight: 600; color: #64748b;"><?php echo $count; ?> (<?php echo $percentage; ?>%)</span>
                            </div>
                            <div style="background: #e2e8f0; height: 10px; border-radius: 5px; overflow: hidden;">
                                <div style="width: <?php echo $percentage; ?>%; height: 100%; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); transition: width 0.5s ease;"></div>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Charts -->
                <div class="charts-grid">
                    <div class="chart-card">
                        <h3><i class="fas fa-chart-pie"></i> Inquiries by Status</h3>
                        <canvas id="statusChart" height="100"></canvas>
                    </div>
                    
                    <div class="chart-card">
                        <h3><i class="fas fa-globe"></i> Top Countries</h3>
                        <ul class="country-list">
                            <?php foreach ($countriesData as $country): ?>
                            <li class="country-item" onclick="filterByCountry('<?php echo htmlspecialchars($country['country']); ?>')">
                                <span><?php echo htmlspecialchars($country['country']); ?></span>
                                <div class="country-bar">
                                    <div class="country-bar-fill" style="width: <?php echo ($country['count'] / max($totalInquiries, 1)) * 100; ?>%"></div>
                                </div>
                                <span class="country-count"><?php echo $country['count']; ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Inquiries Table -->
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fas fa-table"></i> Recent Inquiries</h3>
                        <div>
                            <span class="filter-info" id="filterInfo"></span>
                            <button class="clear-filter" id="clearFilter" style="display:none;" onclick="clearFilter()">Clear Filter</button>
                        </div>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Search inquiries...">
                        </div>
                    </div>
                    
                    <div class="table-wrapper">
                        <table id="inquiriesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Company</th>
                                    <th>Country</th>
                                    <th>Job Title</th>
                                    <th>Purpose</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Satisfaction</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inquiries as $inquiry): ?>
                                <tr data-status="<?php echo $inquiry['status']; ?>" 
                                    data-country="<?php echo htmlspecialchars($inquiry['country']); ?>"
                                    data-type="<?php echo isset($inquiry['inquiry_type']) ? $inquiry['inquiry_type'] : 'general'; ?>">
                                    <td>#<?php echo $inquiry['id']; ?></td>
                                    <td>
                                        <span class="type-badge type-<?php echo isset($inquiry['inquiry_type']) ? $inquiry['inquiry_type'] : 'general'; ?>">
                                            <?php 
                                            $typeLabels = [
                                                'demo_request' => 'Demo',
                                                'virtual_assistant' => 'Virtual Assistant',
                                                'prototyping' => 'Prototyping',
                                                'general' => 'General',
                                                'other' => 'Other'
                                            ];
                                            $type = isset($inquiry['inquiry_type']) ? $inquiry['inquiry_type'] : 'general';
                                            echo isset($typeLabels[$type]) ? $typeLabels[$type] : 'General';
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['company']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['country']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['job_title']); ?></td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" 
                                             title="<?php echo htmlspecialchars($inquiry['job_details']); ?>">
                                            <?php echo htmlspecialchars(substr($inquiry['job_details'], 0, 50) . '...'); ?>
                                        </div>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $inquiry['status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $inquiry['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (isset($inquiry['satisfaction_rating']) && $inquiry['satisfaction_rating']): ?>
                                            <?php for ($s = 0; $s < $inquiry['satisfaction_rating']; $s++): ?>
                                                <i class="fas fa-star" style="color: #fbbf24; font-size: 0.9rem;"></i>
                                            <?php endfor; ?>
                                        <?php else: ?>
                                            <span style="color: #94a3b8; font-size: 0.85rem;">No rating</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="action-btn btn-view" onclick='viewInquiry(<?php echo json_encode($inquiry); ?>)'>
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteInquiry(<?php echo $inquiry['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- All Inquiries Section -->
            <div class="content-section" id="inquiries-section">
                <div class="header">
                    <h1>All Inquiries</h1>
                    <p>Complete list of all customer inquiries</p>
                </div>
                
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fas fa-list"></i> All Inquiries (<?php echo $totalInquiries; ?>)</h3>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput2" placeholder="Search inquiries...">
                        </div>
                    </div>
                    
                    <div class="table-wrapper">
                        <table id="allInquiriesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Company</th>
                                    <th>Country</th>
                                    <th>Job Title</th>
                                    <th>Purpose</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Satisfaction</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($inquiries as $inquiry): ?>
                                <tr>
                                    <td>#<?php echo $inquiry['id']; ?></td>
                                    <td>
                                        <span class="type-badge type-<?php echo isset($inquiry['inquiry_type']) ? $inquiry['inquiry_type'] : 'general'; ?>">
                                            <?php 
                                            $typeLabels = [
                                                'demo_request' => 'Demo',
                                                'virtual_assistant' => 'Virtual Assistant',
                                                'prototyping' => 'Prototyping',
                                                'general' => 'General',
                                                'other' => 'Other'
                                            ];
                                            $type = isset($inquiry['inquiry_type']) ? $inquiry['inquiry_type'] : 'general';
                                            echo isset($typeLabels[$type]) ? $typeLabels[$type] : 'General';
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['company']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['country']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['job_title']); ?></td>
                                    <td>
                                        <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" 
                                             title="<?php echo htmlspecialchars($inquiry['job_details']); ?>">
                                            <?php echo htmlspecialchars(substr($inquiry['job_details'], 0, 50) . '...'); ?>
                                        </div>
                                    </td>
                                    <td><?php echo date('M d, Y H:i', strtotime($inquiry['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $inquiry['status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $inquiry['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (isset($inquiry['satisfaction_rating']) && $inquiry['satisfaction_rating']): ?>
                                            <?php for ($s = 0; $s < $inquiry['satisfaction_rating']; $s++): ?>
                                                <i class="fas fa-star" style="color: #fbbf24; font-size: 0.9rem;"></i>
                                            <?php endfor; ?>
                                        <?php else: ?>
                                            <span style="color: #94a3b8; font-size: 0.85rem;">No rating</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="action-btn btn-view" onclick='viewInquiry(<?php echo json_encode($inquiry); ?>)'>
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                        <button class="action-btn btn-delete" onclick="deleteInquiry(<?php echo $inquiry['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Event Registrations Section -->
            <div class="content-section" id="events-section">
                <div class="header">
                    <h1>Event Registrations</h1>
                    <p>All event registrations and attendees</p>
                </div>
                
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fas fa-calendar-alt"></i> Event Registrations (<?php echo $totalEventRegistrations; ?>)</h3>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchEvents" placeholder="Search events...">
                        </div>
                    </div>
                    
                    <div class="table-wrapper">
                        <table id="eventsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Event Name</th>
                                    <th>Event Date</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Company</th>
                                    <th>Registered</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($eventRegistrations as $reg): ?>
                                <tr>
                                    <td>#<?php echo $reg['id']; ?></td>
                                    <td><?php echo htmlspecialchars($reg['event_name']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['event_date']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['name']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['email']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($reg['company'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($reg['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $reg['status']; ?>">
                                            <?php echo ucfirst($reg['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="action-btn btn-view" onclick='viewEventRegistration(<?php echo json_encode($reg); ?>)'>
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Analytics Section -->
            <div class="content-section" id="analytics-section">
                <div class="header">
                    <h1>Analytics</h1>
                    <p>Detailed statistics and insights</p>
                </div>

                <div class="analytics-grid">
                    <div class="analytics-card">
                        <h4>Total Inquiries</h4>
                        <div class="number"><?php echo $totalInquiries; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Demo Requests</h4>
                        <div class="number"><?php echo $inquiryTypes['demo_request']; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Virtual Assistant</h4>
                        <div class="number"><?php echo $inquiryTypes['virtual_assistant']; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Prototyping</h4>
                        <div class="number"><?php echo $inquiryTypes['prototyping']; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Event Registrations</h4>
                        <div class="number"><?php echo $totalEventRegistrations; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Newsletter Subscribers</h4>
                        <div class="number"><?php echo $totalNewsletterSubscribers; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>New Status</h4>
                        <div class="number"><?php echo $statusCounts['new']; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>In Progress</h4>
                        <div class="number"><?php echo $statusCounts['in_progress']; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Completed</h4>
                        <div class="number"><?php echo $statusCounts['completed']; ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Avg Satisfaction</h4>
                        <div class="number" style="color: #fbbf24;"><?php echo $avgSatisfaction > 0 ? $avgSatisfaction : '0'; ?>/5</div>
                    </div>
                    <div class="analytics-card">
                        <h4>Countries</h4>
                        <div class="number"><?php echo count($countriesData); ?></div>
                    </div>
                    <div class="analytics-card">
                        <h4>Today's Inquiries</h4>
                        <div class="number"><?php echo $newInquiries; ?></div>
                    </div>
                </div>

                <div class="chart-card" style="margin-top: 30px;">
                    <h3><i class="fas fa-globe"></i> All Countries</h3>
                    <ul class="country-list">
                        <?php 
                        $conn2 = getDBConnection();
                        $allCountries = $conn2->query("SELECT country, COUNT(*) as count FROM inquiries GROUP BY country ORDER BY count DESC");
                        if ($allCountries) {
                            while ($country = $allCountries->fetch_assoc()): 
                        ?>
                        <li class="country-item">
                            <span><?php echo htmlspecialchars($country['country']); ?></span>
                            <div class="country-bar">
                                <div class="country-bar-fill" style="width: <?php echo ($country['count'] / max($totalInquiries, 1)) * 100; ?>%"></div>
                            </div>
                            <span class="country-count"><?php echo $country['count']; ?></span>
                        </li>
                        <?php 
                            endwhile;
                        }
                        $conn2->close();
                        ?>
                    </ul>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="content-section" id="settings-section">
                <div class="header">
                    <h1>Settings</h1>
                    <p>Manage your account settings</p>
                </div>

                <div class="chart-card">
                    <h3><i class="fas fa-user"></i> Account Information</h3>
                    <div class="detail-row">
                        <div class="detail-label">Username</div>
                        <div class="detail-value"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Role</div>
                        <div class="detail-value">Administrator</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Last Login</div>
                        <div class="detail-value"><?php echo date('F d, Y H:i'); ?></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal for viewing inquiry details -->
    <div class="modal" id="inquiryModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Inquiry Details</h3>
                <button class="close-modal" onclick="closeModal()"><i class="fas fa-times"></i></button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Global variables
        let currentFilter = 'all';
        let allInquiries = <?php echo json_encode($inquiries); ?>;

        // Sidebar menu navigation
        document.querySelectorAll('.menu-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                document.querySelectorAll('.menu-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                
                document.querySelectorAll('.content-section').forEach(section => {
                    section.classList.remove('active');
                });
                
                const sectionId = this.dataset.section + '-section';
                document.getElementById(sectionId).classList.add('active');
            });
        });

        // Filter by status
        function filterByStatus(status) {
            currentFilter = status;
            const table = document.getElementById('inquiriesTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            document.querySelectorAll('.stat-card').forEach(card => card.classList.remove('active'));
            const card = document.querySelector(`[data-filter="${status}"]`);
            if (card) card.classList.add('active');
            
            const filterInfo = document.getElementById('filterInfo');
            const clearBtn = document.getElementById('clearFilter');
            
            if (status === 'all') {
                filterInfo.classList.remove('active');
                clearBtn.style.display = 'none';
            } else {
                filterInfo.textContent = `Showing: ${status.replace('_', ' ').toUpperCase()} inquiries`;
                filterInfo.classList.add('active');
                clearBtn.style.display = 'inline-block';
            }
            
            for (let row of rows) {
                if (status === 'all') {
                    row.style.display = '';
                } else {
                    row.style.display = row.dataset.status === status ? '' : 'none';
                }
            }
        }

        // Filter by inquiry type
        function filterByType(type) {
            const table = document.getElementById('inquiriesTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            document.querySelectorAll('.stat-card').forEach(card => card.classList.remove('active'));
            const card = document.querySelector(`[data-filter="${type}"]`);
            if (card) card.classList.add('active');
            
            const filterInfo = document.getElementById('filterInfo');
            const clearBtn = document.getElementById('clearFilter');
            
            filterInfo.textContent = `Showing: ${type.replace('_', ' ').toUpperCase()} inquiries`;
            filterInfo.classList.add('active');
            clearBtn.style.display = 'inline-block';
            
            for (let row of rows) {
                row.style.display = row.dataset.type === type ? '' : 'none';
            }
        }

        // Filter by country
        function filterByCountry(country) {
            const table = document.getElementById('inquiriesTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            const filterInfo = document.getElementById('filterInfo');
            const clearBtn = document.getElementById('clearFilter');
            
            filterInfo.textContent = `Showing: ${country} inquiries`;
            filterInfo.classList.add('active');
            clearBtn.style.display = 'inline-block';
            
            for (let row of rows) {
                row.style.display = row.dataset.country === country ? '' : 'none';
            }
        }

        // Clear filter
        function clearFilter() {
            filterByStatus('all');
        }

        // Status Chart
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['New', 'In Progress', 'Completed'],
                datasets: [{
                    data: [
                        <?php echo $statusCounts['new']; ?>,
                        <?php echo $statusCounts['in_progress']; ?>,
                        <?php echo $statusCounts['completed']; ?>
                    ],
                    backgroundColor: [
                        'rgba(99, 102, 241, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(16, 185, 129, 0.8)'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('inquiriesTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });

        document.getElementById('searchInput2').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('allInquiriesTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });

        const searchEventsInput = document.getElementById('searchEvents');
        if (searchEventsInput) {
            searchEventsInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const table = document.getElementById('eventsTable');
                const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

                for (let row of rows) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                }
            });
        }

        // View inquiry details with satisfaction data
        function viewInquiry(inquiry) {
            const modal = document.getElementById('inquiryModal');
            const modalBody = document.getElementById('modalBody');
            
            const typeLabels = {
                'demo_request': 'Demo Request',
                'virtual_assistant': 'Virtual Assistant',
                'prototyping': 'Prototyping',
                'general': 'General',
                'other': 'Other'
            };
            
            const inquiryType = inquiry.inquiry_type || 'general';
            
            let satisfactionHtml = '';
            if (inquiry.satisfaction_rating) {
                let stars = '';
                for (let i = 1; i <= 5; i++) {
                    stars += `<i class="fas fa-star" style="color: ${i <= inquiry.satisfaction_rating ? '#fbbf24' : '#e2e8f0'}; font-size: 1.5rem;"></i> `;
                }
                satisfactionHtml = `
                    <div class="detail-row" style="background: linear-gradient(135deg, rgba(251, 191, 36, 0.1), rgba(245, 158, 11, 0.1)); padding: 20px; border-radius: 10px; border-left: 4px solid #fbbf24; margin-bottom: 20px;">
                        <div class="detail-label" style="font-size: 1.2rem; color: #f59e0b;">
                            <i class="fas fa-star"></i> Customer Satisfaction
                        </div>
                        <div class="detail-value" style="font-size: 1.5rem; margin-top: 10px;">
                            ${stars}
                            <span style="font-size: 1rem; color: #64748b;">(${inquiry.satisfaction_rating}/5)</span>
                        </div>
                        ${inquiry.satisfaction_feedback ? `
                            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(245, 158, 11, 0.2);">
                                <div style="font-weight: 600; color: #1e293b; margin-bottom: 8px;">Feedback:</div>
                                <div style="color: #64748b; font-style: italic;">"${inquiry.satisfaction_feedback}"</div>
                            </div>
                        ` : ''}
                        <div style="margin-top: 10px; font-size: 0.9rem; color: #64748b;">
                            Submitted: ${new Date(inquiry.satisfaction_submitted_at).toLocaleString()}
                        </div>
                    </div>
                `;
            } else if (inquiry.status === 'completed') {
                satisfactionHtml = `
                    <div class="detail-row" style="background: #fef3c7; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                            <span style="color: #92400e;"><i class="fas fa-exclamation-circle"></i> No satisfaction rating yet</span>
                            <button onclick="sendSatisfactionRequest(${inquiry.id}, '${inquiry.email}')" class="btn-small">
                                Send Survey Link
                            </button>
                        </div>
                    </div>
                `;
            }
            
            modalBody.innerHTML = `
                ${satisfactionHtml}
                <div class="detail-row" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1)); padding: 20px; border-radius: 10px; border-left: 4px solid #6366f1; margin-bottom: 20px;">
                    <div class="detail-label" style="font-size: 1.2rem; color: #6366f1;">
                        <i class="fas fa-bullseye"></i> Inquiry Purpose
                    </div>
                    <div class="detail-value" style="font-size: 1.1rem; margin-top: 10px; line-height: 1.8; color: #1e293b;">
                        ${inquiry.job_details}
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Inquiry ID</div>
                    <div class="detail-value">#${inquiry.id}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Inquiry Type</div>
                    <div class="detail-value">${typeLabels[inquiryType]}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Name</div>
                    <div class="detail-value">${inquiry.name}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:${inquiry.email}">${inquiry.email}</a></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value"><a href="tel:${inquiry.phone}">${inquiry.phone}</a></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Company</div>
                    <div class="detail-value">${inquiry.company}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Country</div>
                    <div class="detail-value">${inquiry.country}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Job Title</div>
                    <div class="detail-value">${inquiry.job_title}</div>
                </div>
                ${inquiry.preferred_demo_date ? `
                <div class="detail-row">
                    <div class="detail-label">Preferred Demo Date</div>
                    <div<div class="detail-value">${new Date(inquiry.preferred_demo_date).toLocaleString()}</div>
                </div>
                ` : ''}
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <select onchange="updateStatus(${inquiry.id}, this.value)" style="padding: 8px; border-radius: 5px; border: 1px solid #e2e8f0;">
                            <option value="new" ${inquiry.status === 'new' ? 'selected' : ''}>New</option>
                            <option value="in_progress" ${inquiry.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                            <option value="completed" ${inquiry.status === 'completed' ? 'selected' : ''}>Completed</option>
                        </select>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Submitted On</div>
                    <div class="detail-value">${new Date(inquiry.created_at).toLocaleString()}</div>
                </div>
            `;
            
            modal.classList.add('active');
        }

        function sendSatisfactionRequest(inquiryId, email) {
            const surveyLink = `${window.location.origin}/customer-satisfaction.html?id=${inquiryId}`;
            const message = `Satisfaction survey link:\n\n${surveyLink}\n\nCopy this link and send it to: ${email}`;
            
            // Copy to clipboard
            navigator.clipboard.writeText(surveyLink).then(() => {
                alert(`${message}\n\n✓ Link copied to clipboard!`);
            }).catch(() => {
                alert(message);
            });
        }

        // View event registration
        function viewEventRegistration(registration) {
            const modal = document.getElementById('inquiryModal');
            const modalBody = document.getElementById('modalBody');
            
            modalBody.innerHTML = `
                <div class="detail-row">
                    <div class="detail-label">Registration ID</div>
                    <div class="detail-value">#${registration.id}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Event Name</div>
                    <div class="detail-value">${registration.event_name}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Event Date</div>
                    <div class="detail-value">${registration.event_date}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Name</div>
                    <div class="detail-value">${registration.name}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><a href="mailto:${registration.email}">${registration.email}</a></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Phone</div>
                    <div class="detail-value"><a href="tel:${registration.phone}">${registration.phone}</a></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Company</div>
                    <div class="detail-value">${registration.company || 'N/A'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Job Title</div>
                    <div class="detail-value">${registration.job_title || 'N/A'}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <select onchange="updateEventStatus(${registration.id}, this.value)" style="padding: 8px; border-radius: 5px; border: 1px solid #e2e8f0;">
                            <option value="registered" ${registration.status === 'registered' ? 'selected' : ''}>Registered</option>
                            <option value="confirmed" ${registration.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                            <option value="attended" ${registration.status === 'attended' ? 'selected' : ''}>Attended</option>
                            <option value="cancelled" ${registration.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Registered On</div>
                    <div class="detail-value">${new Date(registration.created_at).toLocaleString()}</div>
                </div>
            `;
            
            modal.classList.add('active');
        }

        function closeModal() {
            document.getElementById('inquiryModal').classList.remove('active');
        }

        // Update inquiry status
        async function updateStatus(id, status) {
            try {
                const response = await fetch('update-inquiry.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id, status })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Status updated successfully!');
                    location.reload();
                } else {
                    alert('Failed to update status');
                }
            } catch (error) {
                alert('An error occurred');
            }
        }

        // Update event registration status
        async function updateEventStatus(id, status) {
            try {
                const response = await fetch('update-event.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id, status })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Status updated successfully!');
                    location.reload();
                } else {
                    alert('Failed to update status');
                }
            } catch (error) {
                alert('An error occurred');
            }
        }

        // Delete inquiry
        async function deleteInquiry(id) {
            if (!confirm('Are you sure you want to delete this inquiry?')) {
                return;
            }
            
            try {
                const response = await fetch('delete-inquiry.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Inquiry deleted successfully!');
                    location.reload();
                } else {
                    alert('Failed to delete inquiry');
                }
            } catch (error) {
                alert('An error occurred');
            }
        }

        // Close modal when clicking outside
        document.getElementById('inquiryModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>