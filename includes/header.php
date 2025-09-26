<?php
include_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Library System'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="row" style="align-items: center; justify-content: space-between;">
                <!-- Left Section: Theme Toggle -->
                <div class="col-auto">
                    <button class="theme-toggle" onclick="toggleTheme()">
                        <i class="fas fa-sun"></i>
                        <i class="fas fa-moon"></i>
                        <span class="theme-text">Light</span>
                    </button>
                </div>
                
                <!-- Center Section: Brand & Navigation -->
                <div class="col-auto" style="flex: 1; display: flex; justify-content: center;">
                    <div style="display: flex; align-items: center; gap: 3rem;">
                        <!-- Brand Logo -->
                        <a href="index.php" class="navbar-brand">
                            <i class="fas fa-book"></i>Library System
                        </a>
                        
                        <!-- Navigation Menu -->
                        <?php if (isLoggedIn()): ?>
                            <nav class="main-navigation">
                                <ul class="navbar-nav">
                                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                                    <li><a href="students.php"><i class="fas fa-users"></i><span>Students</span></a></li>
                                    <li><a href="books.php"><i class="fas fa-book"></i><span>Books</span></a></li>
                                    <li><a href="authors.php"><i class="fas fa-user-edit"></i><span>Authors</span></a></li>
                                    <li><a href="categories.php"><i class="fas fa-tags"></i><span>Categories</span></a></li>
                                    <li><a href="borrow_return.php"><i class="fas fa-exchange-alt"></i><span>Borrow/Return</span></a></li>
                                    <li><a href="librarian.php"><i class="fas fa-user-tie"></i><span>Librarian</span></a></li>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Right Section: User Menu -->
                <div class="col-auto">
                    <?php if (isLoggedIn()): ?>
                        <div class="user-menu">
                            <div class="dropdown">
                                <a href="#" class="user-dropdown-toggle" onclick="toggleDropdown(event)">
                                    <div class="user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="user-info">
                                        <span class="user-name"><?php echo htmlspecialchars(getCurrentUser()['name']); ?></span>
                                        <span class="user-role"><?php echo ucfirst(getCurrentUser()['type']); ?></span>
                                    </div>
                                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                                </a>
                                <div id="userDropdown" style="position: absolute; top: 100%; right: 0; background: #2d2d2d; border-radius: 16px; box-shadow: 0 8px 25px rgba(0,0,0,0.4); min-width: 280px; opacity: 0; visibility: hidden; transform: translateY(-15px) scale(0.95); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); z-index: 9999; margin-top: 0.75rem; border: 1px solid #404040; overflow: visible; pointer-events: none; max-height: none;">
                                    <!-- User Header -->
                                    <div style="padding: 1.5rem; background: rgba(0,0,0,0.3); display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 50px; height: 50px; background: #4a9eff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div style="display: flex; flex-direction: column; flex: 1;">
                                            <span style="font-weight: 600; font-size: 1rem; color: #ffffff; line-height: 1.2;"><?php echo htmlspecialchars(getCurrentUser()['name']); ?></span>
                                            <span style="font-size: 0.8rem; color: #b0b0b0; margin-top: 0.25rem;"><?php echo htmlspecialchars(getCurrentUser()['email']); ?></span>
                                        </div>
                                    </div>
                                    
                                    <!-- Divider -->
                                    <div style="height: 1px; background: #404040; margin: 0;"></div>
                                    
                                    <!-- Profile Link -->
                                    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid #404040;">
                                        <a href="profile.php" style="display: flex; align-items: center; gap: 0.75rem; color: #ffffff; text-decoration: none; font-weight: 500;">
                                            <i class="fas fa-user-circle"></i>
                                            <span>Profile Settings</span>
                                        </a>
                                    </div>
                                    
                                    <!-- Logout Link - SIMPLE AND GUARANTEED -->
                                    <div style="padding: 1rem 1.5rem; background: rgba(220, 53, 69, 0.1); border-top: 1px solid #404040;">
                                        <a href="logout.php" onclick="return confirm('Are you sure you want to sign out?')" style="display: flex; align-items: center; gap: 0.75rem; color: #dc3545; text-decoration: none; font-weight: 600; font-size: 1rem; width: 100%; padding: 0.5rem; border-radius: 8px; background: rgba(220, 53, 69, 0.2);">
                                            <i class="fas fa-sign-out-alt" style="font-size: 1.2rem;"></i>
                                            <span>SIGN OUT</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="sign-in-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Sign In</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
    function toggleDropdown(event) {
        event.preventDefault();
        event.stopPropagation();
        
        const dropdown = document.getElementById('userDropdown');
        const isOpen = dropdown.style.opacity === '1' || dropdown.style.visibility === 'visible';
        
        console.log('Toggle dropdown called, isOpen:', isOpen);
        
        if (!isOpen) {
            // Show dropdown
            dropdown.style.opacity = '1';
            dropdown.style.visibility = 'visible';
            dropdown.style.transform = 'translateY(0) scale(1)';
            dropdown.style.pointerEvents = 'auto';
            dropdown.style.display = 'block';
            dropdown.style.position = 'absolute';
            dropdown.style.zIndex = '9999';
            dropdown.style.top = '100%';
            dropdown.style.right = '0';
            dropdown.style.background = '#2d2d2d';
            dropdown.style.borderRadius = '16px';
            dropdown.style.boxShadow = '0 8px 25px rgba(0,0,0,0.4)';
            dropdown.style.minWidth = '280px';
            dropdown.style.border = '1px solid #404040';
            dropdown.style.overflow = 'visible';
            dropdown.style.maxHeight = 'none';
            dropdown.style.marginTop = '0.75rem';
            
            console.log('Dropdown SHOWN - Logout should be visible now');
            console.log('Dropdown element:', dropdown);
            console.log('All links in dropdown:', dropdown.querySelectorAll('a'));
        } else {
            // Hide dropdown
            dropdown.style.opacity = '0';
            dropdown.style.visibility = 'hidden';
            dropdown.style.transform = 'translateY(-15px) scale(0.95)';
            dropdown.style.pointerEvents = 'none';
            console.log('Dropdown HIDDEN');
        }
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const toggle = document.querySelector('.user-dropdown-toggle');
        
        if (dropdown && toggle) {
            if (!dropdown.contains(event.target) && !toggle.contains(event.target)) {
                dropdown.classList.remove('show');
                dropdown.style.pointerEvents = 'none';
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
                dropdown.style.transform = 'translateY(-15px) scale(0.95)';
                console.log('Dropdown closed by outside click'); // Debug log
            }
        }
    });
    
    // Close dropdown on escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.remove('show');
                menu.style.pointerEvents = 'none';
                menu.style.opacity = '0';
                menu.style.visibility = 'hidden';
                menu.style.transform = 'translateY(-15px) scale(0.95)';
            });
            console.log('Dropdown closed by escape key'); // Debug log
        }
    });
    
            // Ensure dropdown is properly initialized
            document.addEventListener('DOMContentLoaded', function() {
                const dropdown = document.getElementById('userDropdown');
                if (dropdown) {
                    console.log('Dropdown element found:', dropdown); // Debug log
                } else {
                    console.log('Dropdown element not found!'); // Debug log
                }
                
            // Initialize theme
            initializeTheme();
            
            // Debug function to test dropdown
            window.testDropdown = function() {
                const dropdown = document.getElementById('userDropdown');
                console.log('Testing dropdown...');
                console.log('Dropdown element:', dropdown);
                console.log('Dropdown children:', dropdown.children);
                console.log('All links:', dropdown.querySelectorAll('a'));
                
                // Force show dropdown for testing
                dropdown.style.opacity = '1';
                dropdown.style.visibility = 'visible';
                dropdown.style.transform = 'translateY(0) scale(1)';
                dropdown.style.pointerEvents = 'auto';
                dropdown.style.display = 'block';
                dropdown.style.position = 'absolute';
                dropdown.style.zIndex = '9999';
                dropdown.style.background = '#2d2d2d';
                dropdown.style.borderRadius = '16px';
                dropdown.style.boxShadow = '0 8px 25px rgba(0,0,0,0.4)';
                dropdown.style.minWidth = '280px';
                dropdown.style.border = '1px solid #404040';
                dropdown.style.top = '100%';
                dropdown.style.right = '0';
                dropdown.style.marginTop = '0.75rem';
                
                console.log('Dropdown forced to show - check if logout is visible');
            };
        });
            
            // Dark Mode Toggle Functionality
            function toggleTheme() {
                const body = document.body;
                const currentTheme = body.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                body.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                // Update theme text
                const themeText = document.querySelector('.theme-text');
                if (themeText) {
                    themeText.textContent = newTheme === 'dark' ? 'Dark' : 'Light';
                }
                
                console.log('Theme switched to:', newTheme);
            }
            
            function initializeTheme() {
                const savedTheme = localStorage.getItem('theme') || 'light';
                document.body.setAttribute('data-theme', savedTheme);
                
                const themeText = document.querySelector('.theme-text');
                if (themeText) {
                    themeText.textContent = savedTheme === 'dark' ? 'Dark' : 'Light';
                }
                
                console.log('Theme initialized:', savedTheme);
            }
            </script>
