<!-- ========================================= -->
<!-- ===== PROFESSIONAL NAVBAR ===== -->
<!-- ========================================= -->
<nav class="navbar navbar-expand-lg sticky-top" style="background: #0b2a3b; border-bottom: 3px solid #35b0a7; padding: 0.5rem 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
    <div class="container">
        
        <!-- ===== BRAND / LOGO ===== -->
        <a class="navbar-brand d-flex align-items-center" href="index.php" style="color: #fff; font-weight: 700; font-size: 1.6rem; text-decoration: none;">
            <i class="fas fa-heartbeat me-2" style="color: #35b0a7; font-size: 2rem;"></i>
            <span style="background: linear-gradient(145deg, #ffffff, #d4edf0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                MediCare
            </span>
        </a>

        <!-- ===== HAMBURGER TOGGLER (Mobile) ===== -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" 
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation" 
                style="color: #eaf6fa; font-size: 1.5rem; padding: 0.25rem 0.5rem;">
            <i class="fas fa-bars"></i>
        </button>

        <!-- ===== NAVBAR COLLAPSE ===== -->
        <div class="collapse navbar-collapse" id="navbarMain">
            
            <!-- ===== NAV LINKS (Left Side) ===== -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-2 gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" 
                       href="index.php" style="color: #eaf6fa; font-weight: 500; font-size: 1.05rem; border-bottom: 2px solid transparent; transition: 0.3s; padding: 0.5rem 0.2rem;">
                        <i class="fas fa-home me-1"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'medicines.php' ? 'active' : ''; ?>" 
                       href="medicines.php" style="color: #eaf6fa; font-weight: 500; font-size: 1.05rem; border-bottom: 2px solid transparent; transition: 0.3s; padding: 0.5rem 0.2rem;">
                        <i class="fas fa-pills me-1"></i> Medicines
                    </a>
                </li>
                <!-- ===== ORDERS REMOVED ===== -->
                <!-- ===== HEALTH REMOVED ===== -->
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" 
                       href="contact.php" style="color: #eaf6fa; font-weight: 500; font-size: 1.05rem; border-bottom: 2px solid transparent; transition: 0.3s; padding: 0.5rem 0.2rem;">
                        <i class="fas fa-phone-alt me-1"></i> Contact
                    </a>
                </li>
            </ul>

            <!-- ============================================== -->
            <!-- ===== SEARCH BAR (NEW - Orders/Health ki jagah) ===== -->
            <!-- ============================================== -->
            <form class="d-flex mx-2 mx-lg-3" role="search" action="medicines.php" method="GET" style="min-width: 200px;">
                <div class="input-group" style="border-radius: 30px; overflow: hidden; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);">
                    <input class="form-control border-0" type="search" name="search" 
                           placeholder="Search medicines..." 
                           aria-label="Search" 
                           style="background: transparent; color: #fff; padding: 0.5rem 1rem;"
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    <button class="btn" type="submit" style="background: transparent; color: #35b0a7; padding: 0.5rem 1rem;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- ============================================== -->
            <!-- ===== RIGHT ACTIONS (Sign In / Cart) ===== -->
            <!-- ============================================== -->
            <div class="d-flex gap-2 align-items-center">
                
                <!-- ===== IF USER LOGGED IN ===== -->
                <?php if(isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] == true): ?>
                    
                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-outline-light rounded-pill px-3 px-md-4 dropdown-toggle" 
                                type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                style="border-color: #58c7be; color: #eaf6fa; font-weight: 500; transition: 0.3s; white-space: nowrap;">
                            <i class="fas fa-user-circle me-1"></i> 
                            <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?>
                            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                                <span class="badge bg-danger ms-1" style="font-size: 0.6rem;">Admin</span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="border-radius: 12px; padding: 0.5rem; min-width: 200px;">
                            
                            <!-- Admin Dashboard Link (Only for Admin) -->
                            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2" href="admin/dashboard.php" style="transition: 0.2s;">
                                        <i class="fas fa-tachometer-alt me-2" style="color: #35b0a7;"></i> Admin Dashboard
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                            <?php endif; ?>
                            
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="profile.php" style="transition: 0.2s;">
                                    <i class="fas fa-user-circle me-2" style="color: #35b0a7;"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="orders.php" style="transition: 0.2s;">
                                    <i class="fas fa-shopping-bag me-2" style="color: #35b0a7;"></i> My Orders
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2" href="wishlist.php" style="transition: 0.2s;">
                                    <i class="fas fa-heart me-2" style="color: #35b0a7;"></i> Wishlist
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item rounded-2 py-2 text-danger fw-semibold" href="logout.php" style="transition: 0.2s;">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>

                <!-- ===== ELSE SHOW SIGN IN BUTTON ===== -->
                <?php else: ?>
                    
                    <a href="login.php" class="btn btn-outline-light rounded-pill px-3 px-md-4" 
                       style="border-color: #58c7be; color: #eaf6fa; font-weight: 500; transition: 0.3s; white-space: nowrap;">
                        <i class="fas fa-user-circle me-1"></i> Sign In
                    </a>

                <?php endif; ?>
                
                <!-- ===== CART BUTTON (Always Visible) ===== -->
                <?php
                // Calculate cart count
                $cart_count = 0;
                if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                    $cart_count = array_sum($_SESSION['cart']);
                }
                ?>
                <a href="cart.php" class="btn rounded-pill px-3 px-md-4 position-relative" 
                   style="background: #35b0a7; color: #0b2a3b; font-weight: 600; box-shadow: 0 4px 12px rgba(53, 176, 167, 0.3); transition: 0.3s; white-space: nowrap;">
                    <i class="fas fa-shopping-cart me-1"></i> Cart
                    
                    <?php if($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" 
                              style="background: #ff6b6b; font-size: 0.7rem; padding: 0.3rem 0.6rem; margin-top: -4px;">
                            <?php echo $cart_count; ?>
                            <span class="visually-hidden">items in cart</span>
                        </span>
                    <?php endif; ?>
                </a>

            </div>
            <!-- ===== RIGHT ACTIONS END ===== -->

        </div>
        <!-- ===== NAVBAR COLLAPSE END ===== -->

    </div>
    <!-- ===== CONTAINER END ===== -->
</nav>

<!-- ========================================= -->
<!-- ===== CUSTOM CSS FOR NAVBAR ===== -->
<!-- ========================================= -->
<style>
    /* === Nav Links Hover Effect === */
    .navbar-nav .nav-link {
        position: relative;
        padding: 0.5rem 0.2rem !important;
        transition: 0.3s ease;
    }
    
    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        width: 0;
        height: 2.5px;
        background: #35b0a7;
        transition: 0.3s ease;
        transform: translateX(-50%);
        border-radius: 4px;
    }
    
    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after {
        width: 80%;
    }
    
    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: #ffffff !important;
    }
    
    .navbar-nav .nav-link i {
        color: #7fc9c2;
        transition: 0.3s;
    }
    
    .navbar-nav .nav-link:hover i,
    .navbar-nav .nav-link.active i {
        color: #ffffff;
    }
    
    /* === Search Bar Styling === */
    .navbar .input-group {
        transition: 0.3s;
    }
    .navbar .input-group:focus-within {
        border-color: #35b0a7 !important;
        box-shadow: 0 0 0 2px rgba(53, 176, 167, 0.2);
    }
    .navbar .input-group input::placeholder {
        color: rgba(255,255,255,0.6);
    }
    .navbar .input-group input:focus {
        outline: none;
        box-shadow: none;
    }
    
    /* === Toggler === */
    .navbar-toggler:focus {
        box-shadow: none;
    }
    
    .navbar-toggler:hover {
        background: rgba(255,255,255,0.05);
        border-radius: 8px;
    }
    
    /* === Buttons Hover === */
    .btn-outline-light:hover {
        background: #35b0a7 !important;
        border-color: #35b0a7 !important;
        color: #0b2a3b !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(53, 176, 167, 0.4) !important;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(53, 176, 167, 0.4) !important;
    }
    
    /* === Dropdown === */
    .dropdown-item {
        transition: 0.2s;
        border-radius: 8px;
    }
    
    .dropdown-item:hover {
        background: #eaf6fa;
        transform: translateX(4px);
    }
    
    .dropdown-item.text-danger:hover {
        background: #fee2e2;
    }
    
    /* === Responsive === */
    @media (max-width: 991px) {
        .navbar-nav {
            gap: 0.5rem !important;
        }
        
        .navbar-nav .nav-link {
            padding: 0.5rem 0.8rem !important;
            border-radius: 8px;
        }
        
        .navbar-nav .nav-link::after {
            display: none;
        }
        
        .navbar-nav .nav-link:hover {
            background: rgba(53, 176, 167, 0.15);
        }
        
        .d-flex.gap-2 {
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }
        
        /* Search bar mobile */
        .navbar form {
            width: 100% !important;
            margin: 0.5rem 0 !important;
        }
        .navbar form .input-group {
            width: 100% !important;
        }
    }
    
    @media (max-width: 576px) {
        .navbar-brand {
            font-size: 1.3rem !important;
        }
        
        .navbar-brand i {
            font-size: 1.6rem !important;
        }
        
        .btn {
            font-size: 0.85rem !important;
            padding: 0.4rem 1rem !important;
        }
        
        .dropdown-menu {
            min-width: 180px !important;
        }
    }
</style>