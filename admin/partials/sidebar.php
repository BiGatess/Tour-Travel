<div id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-route"></i> Travel</h3>
    </div>
    <ul class="sidebar-nav">
        <li>
            <?php 
            $is_dashboard = (basename($_SERVER['PHP_SELF']) == 'index.php'); ?>
            <a href="index.php" class="nav-item <?= $is_dashboard ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li>
            <?php 
            $tour_pages = ['manage_tours.php', 'edit_tour.php'];
            $is_tour_page = in_array(basename($_SERVER['PHP_SELF']), $tour_pages);
            ?>
            <a href="manage_tours.php" class="nav-item <?= $is_tour_page ? 'active' : '' ?>">
                 <i class="fas fa-plane-departure"></i> Quản lý Tours
            </a>
        </li>
         <li>
            <?php 
            $dest_pages = ['manage_destinations.php', 'edit_destination.php'];
            $is_dest_page = in_array(basename($_SERVER['PHP_SELF']), $dest_pages);
            ?>
            <!-- <a href="manage_destinations.php" class="nav-item <?= $is_dest_page ? 'active' : '' ?>">
                 <i class="fas fa-map-marked-alt"></i> Quản lý Destinations
            </a> -->
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i> Đăng xuất
        </a>
    </div>
</div>