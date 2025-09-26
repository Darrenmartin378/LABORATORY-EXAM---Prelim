<?php
$page_title = "Dashboard - Library System";
include 'includes/header.php';
include 'config/database.php';
include 'includes/auth.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$stats = [];

$query = "SELECT COUNT(*) as total FROM Books";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_books'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total Students
$query = "SELECT COUNT(*) as total FROM Students";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['total_students'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Borrowed Books
$query = "SELECT COUNT(*) as total FROM Borrowed_Books WHERE Date_Returned IS NULL";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['borrowed_books'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Returned Books
$query = "SELECT COUNT(*) as total FROM Borrowed_Books WHERE Date_Returned IS NOT NULL";
$stmt = $db->prepare($query);
$stmt->execute();
$stats['returned_books'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Get recent borrowed books
$query = "SELECT bb.*, b.Title, s.Name as StudentName 
          FROM Borrowed_Books bb 
          JOIN Books b ON bb.Book_ID = b.Book_ID 
          JOIN Students s ON bb.Student_ID = s.Student_ID 
          ORDER BY bb.Date_Borrowed DESC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 1rem; color: var(--text-primary);">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </h1>
    
    <?php 
    $user = getCurrentUser();
    $user_type = ucfirst($user['type']);
    $welcome_message = "Welcome back, " . htmlspecialchars($user['name']) . "!";
    ?>
    
    <div class="card" style="background: var(--bg-primary); color: var(--text-light); margin-bottom: 2rem;">
        <div class="card-body" style="text-align: center;">
            <h2 style="margin: 0; font-size: 1.5rem;">
                <i class="fas fa-hand-wave"></i> <?php echo $welcome_message; ?>
            </h2>
            <p style="margin: 0.5rem 0 0 0; opacity: 0.9;">
                You are logged in as a <strong><?php echo $user_type; ?></strong>
            </p>
        </div>
    </div>

    <!-- Dashboard Cards -->
    <div class="row">
        <div class="col col-md-6 col-lg-3">
            <div class="card dashboard-card" style="background: var(--bg-primary); color: var(--text-light);">
                <div class="card-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="card-number"><?php echo $stats['total_books']; ?></div>
                <div class="card-label">Total Books</div>
            </div>
        </div>
        <div class="col col-md-6 col-lg-3">
            <div class="card dashboard-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-number"><?php echo $stats['total_students']; ?></div>
                <div class="card-label">Total Students</div>
            </div>
        </div>
        <div class="col col-md-6 col-lg-3">
            <div class="card dashboard-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                <div class="card-icon">
                    <i class="fas fa-book-reader"></i>
                </div>
                <div class="card-number"><?php echo $stats['borrowed_books']; ?></div>
                <div class="card-label">Borrowed Books</div>
            </div>
        </div>
        <div class="col col-md-6 col-lg-3">
            <div class="card dashboard-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                <div class="card-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="card-number"><?php echo $stats['returned_books']; ?></div>
                <div class="card-label">Returned Books</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Borrowed Books -->
        <div class="col col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-clock"></i> Recent Borrowed Books
                </div>
                <div class="card-body">
                    <?php if (count($recent_borrows) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Book Title</th>
                                        <th>Student</th>
                                        <th>Date Borrowed</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_borrows as $borrow): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($borrow['Title']); ?></td>
                                            <td><?php echo htmlspecialchars($borrow['StudentName']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($borrow['Date_Borrowed'])); ?></td>
                                            <td>
                                                <?php if ($borrow['Date_Returned']): ?>
                                                    <span class="btn btn-success btn-sm">Returned</span>
                                                <?php else: ?>
                                                    <span class="btn btn-warning btn-sm">Borrowed</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-center">No recent borrows found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Left Side APIs - Time & Weather -->
        <div class="col col-lg-4">
            <!-- Current Time -->
            <div class="api-section" style="margin-bottom: 1.5rem;">
                <h3><i class="fas fa-clock"></i> Current Time</h3>
                <div class="api-content">
                    <div id="time-info">
                        <div class="loading"></div>
                        <p>Loading time...</p>
                    </div>
                </div>
            </div>

            <!-- Weather API -->
            <div class="api-section" style="margin-bottom: 1.5rem;">
                <h3><i class="fas fa-cloud-sun"></i> Weather Information</h3>
                <div class="api-content">
                    <div id="weather-info">
                        <div class="loading"></div>
                        <p>Loading weather data...</p>
                    </div>
                </div>
            </div>


            <!-- Quote API -->
            <div class="api-section" style="margin-bottom: 1.5rem;">
                <h3><i class="fas fa-quote-left"></i> Daily Quote</h3>
                <div class="api-content">
                    <div id="quote-info">
                        <div class="loading"></div>
                        <p>Loading quote...</p>
                    </div>
                </div>
            </div>

            <!-- Random Facts API -->
            <div class="api-section" style="margin-bottom: 1.5rem;">
                <h3><i class="fas fa-lightbulb"></i> Random Fact</h3>
                <div class="api-content">
                    <div id="fact-info">
                        <div class="loading"></div>
                        <p>Loading fact...</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
// OpenWeatherMap API Integration via Server-Side API
async function fetchWeather() {
    try {
        // Use our server-side weather API
        const response = await fetch('api/weather.php?city=Manila');
        const result = await response.json();
        
        if (result.success) {
            const data = result.data;
            const currentTime = new Date().toLocaleTimeString('en-US', { 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: true 
            });
            
            document.getElementById('weather-info').innerHTML = `
                <div style="text-align: center;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-bottom: 1rem;">
                        <img src="${data.icon_url}" alt="${data.description}" style="width: 50px; height: 50px;">
                        <h4 style="margin: 0;">${data.city}, ${data.country}</h4>
                    </div>
                    
                    <div style="font-size: 2.5rem; margin: 1rem 0; font-weight: bold; color: #fff;">
                        <i class="fas fa-thermometer-half"></i> ${data.temperature}°C
                    </div>
                    
                    <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 10px; margin: 1rem 0;">
                        <p style="margin: 0.5rem 0; font-size: 1.1rem;"><strong>${data.description.charAt(0).toUpperCase() + data.description.slice(1)}</strong></p>
                        <p style="margin: 0.5rem 0; font-size: 0.9rem;">Feels like ${data.feels_like}°C</p>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; font-size: 0.9rem;">
                        <div style="background: rgba(255,255,255,0.1); padding: 0.5rem; border-radius: 5px;">
                            <i class="fas fa-tint"></i> ${data.humidity}%
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 0.5rem; border-radius: 5px;">
                            <i class="fas fa-wind"></i> ${data.wind_speed} m/s ${data.wind_direction}
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 0.5rem; border-radius: 5px;">
                            <i class="fas fa-eye"></i> ${data.visibility} km
                        </div>
                        <div style="background: rgba(255,255,255,0.1); padding: 0.5rem; border-radius: 5px;">
                            <i class="fas fa-compress-arrows-alt"></i> ${data.pressure} hPa
                        </div>
                    </div>
                    
                    <p style="margin: 1rem 0 0 0; font-size: 0.8rem; opacity: 0.8;">
                        <i class="fas fa-clock"></i> Updated at ${currentTime}
                    </p>
                </div>
            `;
        } else {
            document.getElementById('weather-info').innerHTML = `
                <div style="text-align: center; padding: 1rem;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p>Weather data unavailable. Please check API configuration.</p>
                    <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 10px; margin: 1rem 0; text-align: left;">
                        <h5 style="margin: 0 0 0.5rem 0;">To enable weather data:</h5>
                        <ol style="margin: 0; padding-left: 1.5rem; font-size: 0.9rem;">
                            <li>Get a free API key from <a href="https://openweathermap.org/api" target="_blank" style="color: #fff; text-decoration: underline;">OpenWeatherMap</a></li>
                            <li>Update the API key in <code>config/weather.php</code></li>
                            <li>Free tier includes 1,000 calls per day</li>
                        </ol>
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.8rem; opacity: 0.8;">Error: ${result.error || 'Unknown error'}</p>
                    </div>
                </div>
            `;
        }
    } catch (error) {
        document.getElementById('weather-info').innerHTML = `
            <div style="text-align: center; padding: 1rem;">
                <i class="fas fa-wifi" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <p>Weather data unavailable. Please check your internet connection.</p>
                <p style="font-size: 0.8rem; opacity: 0.8;">Error: ${error.message}</p>
            </div>
        `;
    }
}


// Quote API Integration
async function fetchQuote() {
    try {
        const response = await fetch('https://api.quotable.io/random');
        const data = await response.json();
        
        document.getElementById('quote-info').innerHTML = `
            <div style="text-align: center;">
                <blockquote style="font-style: italic; margin: 0 0 1rem 0; color: var(--text-primary);">
                    "${data.content}"
                </blockquote>
                <cite style="font-size: 0.9rem; color: var(--text-secondary);">— ${data.author}</cite>
            </div>
        `;
    } catch (error) {
        document.getElementById('quote-info').innerHTML = `
            <div style="text-align: center;">
                <blockquote style="font-style: italic; margin: 0 0 1rem 0; color: var(--text-primary);">
                    "The only way to do great work is to love what you do."
                </blockquote>
                <cite style="font-size: 0.9rem; color: var(--text-secondary);">— Steve Jobs</cite>
            </div>
        `;
    }
}

// Time & Date API
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit',
        hour12: true 
    });
    const dateString = now.toLocaleDateString('en-US', { 
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    document.getElementById('time-info').innerHTML = `
        <div style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--accent-color); margin-bottom: 0.5rem;">
                <i class="fas fa-clock"></i> ${timeString}
            </div>
            <div style="font-size: 0.9rem; color: var(--text-secondary);">
                ${dateString}
            </div>
        </div>
    `;
}

// Random Facts API
async function fetchFact() {
    try {
        const response = await fetch('https://uselessfacts.jsph.pl/random.json?language=en');
        const data = await response.json();
        
        document.getElementById('fact-info').innerHTML = `
            <div style="text-align: center;">
                <div style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--accent-color);">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <p style="font-style: italic; color: var(--text-primary); margin: 0;">
                    ${data.text}
                </p>
            </div>
        `;
    } catch (error) {
        document.getElementById('fact-info').innerHTML = `
            <div style="text-align: center;">
                <div style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--accent-color);">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <p style="font-style: italic; color: var(--text-primary); margin: 0;">
                    The human brain contains approximately 86 billion neurons.
                </p>
            </div>
        `;
    }
}



// Quick Stats
function updateQuickStats() {
    const now = new Date();
    const dayOfYear = Math.floor((now - new Date(now.getFullYear(), 0, 0)) / (1000 * 60 * 60 * 24));
    const weekOfYear = Math.ceil(dayOfYear / 7);
    const daysLeft = 365 - dayOfYear;
    
    document.getElementById('quick-stats').innerHTML = `
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; font-size: 0.9rem;">
            <div style="background: rgba(255,255,255,0.1); padding: 0.75rem; border-radius: 8px; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--accent-color);">${dayOfYear}</div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Day of Year</div>
            </div>
            <div style="background: rgba(255,255,255,0.1); padding: 0.75rem; border-radius: 8px; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--success-color);">${weekOfYear}</div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Week of Year</div>
            </div>
            <div style="background: rgba(255,255,255,0.1); padding: 0.75rem; border-radius: 8px; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--warning-color);">${daysLeft}</div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Days Left</div>
            </div>
            <div style="background: rgba(255,255,255,0.1); padding: 0.75rem; border-radius: 8px; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--info-color);">${now.getHours()}</div>
                <div style="font-size: 0.8rem; color: var(--text-secondary);">Current Hour</div>
            </div>
        </div>
    `;
}

// Today's Tasks
function updateTasks() {
    const tasks = [
        { text: "Check library inventory", completed: false, priority: "high" },
        { text: "Process book returns", completed: false, priority: "medium" },
        { text: "Update student records", completed: true, priority: "low" },
        { text: "Review overdue books", completed: false, priority: "high" },
        { text: "Prepare monthly report", completed: false, priority: "medium" }
    ];
    
    let tasksHTML = '<div style="max-height: 200px; overflow-y: auto;">';
    tasks.forEach((task, index) => {
        const priorityColor = task.priority === 'high' ? '#dc3545' : task.priority === 'medium' ? '#ffc107' : '#28a745';
        const completedClass = task.completed ? 'text-decoration: line-through; opacity: 0.6;' : '';
        
        tasksHTML += `
            <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                <div style="width: 8px; height: 8px; border-radius: 50%; background: ${priorityColor};"></div>
                <span style="${completedClass} font-size: 0.9rem; color: var(--text-primary);">${task.text}</span>
                ${task.completed ? '<i class="fas fa-check" style="color: var(--success-color); margin-left: auto;"></i>' : ''}
            </div>
        `;
    });
    tasksHTML += '</div>';
    
    document.getElementById('tasks-info').innerHTML = tasksHTML;
}

// Load all APIs on page load
document.addEventListener('DOMContentLoaded', function() {
    fetchWeather();
    fetchQuote();
    updateTime();
    fetchFact();
    updateQuickStats();
    updateTasks();
    
    // Update time every second
    setInterval(updateTime, 1000);
    
    // Update quick stats every minute
    setInterval(updateQuickStats, 60000);
});
</script>

<?php include 'includes/footer.php'; ?>
