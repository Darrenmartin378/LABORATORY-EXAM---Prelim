<?php
$page_title = "Profile - Lab Exam Library System";
include 'includes/header.php';
include 'includes/auth.php';

// Require authentication
requireAuth();

$user = getCurrentUser();
?>

<div class="container" style="margin-top: 2rem;">
    <h1 style="margin-bottom: 2rem; color: #333;">
        <i class="fas fa-user-circle"></i> User Profile
    </h1>

    <div class="row">
        <div class="col col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user"></i> Profile Information
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">User Type</label>
                        <input type="text" class="form-control" value="<?php echo ucfirst($user['type']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">User ID</label>
                        <input type="text" class="form-control" value="<?php echo $user['id']; ?>" readonly>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-cog"></i> Account Actions
                </div>
                <div class="card-body">
                    <p>Manage your account settings and preferences.</p>
                    
                    <a href="index.php" class="btn btn-primary">
                        <i class="fas fa-home"></i> Back to Dashboard
                    </a>
                    
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
