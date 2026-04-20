<?php
require_once '../config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle report submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $report_type = $_POST['report_type'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO reports (user_id, report_type, location, description, latitude, longitude, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$user_id, $report_type, $location, $description, $latitude, $longitude]);
        $success_message = "Report submitted successfully! Our team will review it shortly.";
    } catch(PDOException $e) {
        $error_message = "Error submitting report: " . $e->getMessage();
    }
}

// Fetch user's reports
$stmt = $pdo->prepare("SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$user_reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Traffic Smart Transport</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        <?php include '../components/sidebar.php'; ?>
        
        <main class="dashboard-main">
            <?php include '../components/navbar.php'; ?>
            
            <div class="dashboard-content">
                <div class="page-header">
                    <h1>Traffic Reports</h1>
                    <p>Report traffic issues and view your submitted reports</p>
                </div>
                
                <?php if($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if($error_message): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <div class="reports-grid">
                    <div class="card">
                        <div class="card-header">
                            <h2>Submit New Report</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="" class="report-form" id="reportForm">
                                <div class="form-group">
                                    <label for="report_type">Report Type *</label>
                                    <select id="report_type" name="report_type" required>
                                        <option value="">Select report type</option>
                                        <option value="traffic_jam">Traffic Jam</option>
                                        <option value="accident">Accident</option>
                                        <option value="road_construction">Road Construction</option>
                                        <option value="broken_traffic_light">Broken Traffic Light</option>
                                        <option value="road_hazard">Road Hazard</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="location">Location *</label>
                                    <input type="text" id="location" name="location" placeholder="e.g., Main Street and 5th Ave" required>
                                    <button type="button" class="btn-location" onclick="getCurrentLocation()">Use My Location</button>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="latitude">Latitude</label>
                                        <input type="text" id="latitude" name="latitude" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="longitude">Longitude</label>
                                        <input type="text" id="longitude" name="longitude" readonly>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="description">Description *</label>
                                    <textarea id="description" name="description" rows="4" placeholder="Please provide detailed information about the issue..." required></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label for="photo">Upload Photo (Optional)</label>
                                    <input type="file" id="photo" name="photo" accept="image/*">
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="submit_report" class="btn-primary">Submit Report</button>
                                    <button type="reset" class="btn-secondary">Clear Form</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2>My Recent Reports</h2>
                            <button class="btn-refresh" onclick="location.reload()">Refresh</button>
                        </div>
                        <div class="card-body">
                            <?php if(empty($user_reports)): ?>
                                <div class="empty-state">
                                    <p>You haven't submitted any reports yet.</p>
                                    <p>Use the form to report traffic issues in your area.</p>
                                </div>
                            <?php else: ?>
                                <div class="reports-list">
                                    <?php foreach($user_reports as $report): ?>
                                    <div class="report-item">
                                        <div class="report-header">
                                            <span class="report-type <?php echo str_replace('_', '-', $report['report_type']); ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $report['report_type'])); ?>
                                            </span>
                                            <span class="report-status <?php echo $report['status']; ?>">
                                                <?php echo ucfirst($report['status']); ?>
                                            </span>
                                            <span class="report-date">
                                                <?php echo date('M j, Y g:i A', strtotime($report['created_at'])); ?>
                                            </span>
                                        </div>
                                        <div class="report-body">
                                            <h4><?php echo htmlspecialchars($report['location']); ?></h4>
                                            <p><?php echo htmlspecialchars($report['description']); ?></p>
                                        </div>
                                        <?php if($report['status'] == 'resolved'): ?>
                                        <div class="report-footer">
                                            <span class="resolution-note">✓ Resolved on <?php echo date('M j, Y', strtotime($report['resolved_at'] ?? $report['created_at'])); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h2>Report Guidelines</h2>
                    </div>
                    <div class="card-body">
                        <ul class="guidelines-list">
                            <li>✓ Provide accurate location information</li>
                            <li>✓ Include detailed description of the issue</li>
                            <li>✓ Upload photos when possible for better assessment</li>
                            <li>✓ Reports are reviewed within 24 hours</li>
                            <li>✓ Emergency situations should be reported to local authorities</li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        function getCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;
                    
                    // Reverse geocoding to get location name
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${position.coords.latitude}&lon=${position.coords.longitude}&zoom=18&addressdetails=1`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.display_name) {
                                document.getElementById('location').value = data.display_name;
                            }
                        });
                    
                    alert('Location captured successfully!');
                }, function(error) {
                    alert('Error getting location: ' + error.message);
                });
            } else {
                alert('Geolocation is not supported by your browser');
            }
        }
    </script>
</body>
</html>