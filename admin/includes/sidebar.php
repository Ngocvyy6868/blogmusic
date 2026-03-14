<div class="sidebar" data-background-color="dark">
  <div class="sidebar-logo">
    <!-- Logo Header -->
    <div class="logo-header" data-background-color="dark">
      <a href="index.php" class="logo">
        <img
          src="assets/img/kaiadmin/logo_light.svg"
          alt="navbar brand"
          class="navbar-brand"
          height="20"/>
      </a>
      <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar">
          <i class="gg-menu-right"></i>
        </button>
        <button class="btn btn-toggle sidenav-toggler">
          <i class="gg-menu-left"></i>
        </button>
      </div>
      <button class="topbar-toggler more">
        <i class="gg-more-vertical-alt"></i>
      </button>
    </div>
    <!-- End Logo Header -->
  </div>
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
      <ul class="nav nav-secondary">
        <li class="nav-item ">
           <a class="<?php echo setActive('dashboard') ?>" href="index.php"><i class="fas fa-home"></i>Dashboard</a>
        </li>
        <li class="nav-section">
          <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
          </span>
          <h4 class="text-section">Blog Music</h4>
        </li>
        <li class="nav-item">
          <a class="<?php echo setActive('blogs') ?>" href="index.php?page=blogs">
            <i class="fa fa-music"></i> Blogs</a>
        <?php
        /*Admin - Mod menu*/
        if($_SESSION['user_role']>=1){
        ?>
        </li>
        <li class="nav-item">
          <a class="<?php echo setActive('blogcategories') ?>" href="index.php?page=blogcategories"><i class="fas fa-th-list"></i> Blog Categories</a>
        </li>
        <li class="nav-item">
          <a href="index.php?page=comments">
            <i class="fas fa-regular fa-comment-dots"></i>
            <p>Comments</p>
          </a>
        </li>
        <li class="nav-item">
          <a class="<?php echo setActive('subscribers') ?>" href="index.php?page=subscribers"><i class="fas fa-regular fa-comment-dots"></i> Subscribers</a>
        </li>
        <li class="nav-item">
          <a class="<?php echo setActive('users') ?>" href="index.php?page=users"><i class="fas fa-user"></i> Users</a>
        </li>
        <?php
        }
        /*Admin menu*/
        if($_SESSION['user_role']==2){
        ?>
        <li class="nav-item">
          <a data-bs-toggle="collapse" href="#submenu">
            <i class="fas fa-bars"></i>
            <p>Manage Website</p>
            <span class="caret"></span>
          </a>
          <div class="collapse" id="submenu">
            <ul class="nav nav-collapse">
              <li>
                <a href="index.php?page=socials" class="<?php echo setActive('socials') ?>">
                  <span class="sub-item" >Socials Links</span>
                </a>
                <a href="index.php?page=links">
                  <span class="sub-item" class="<?php echo setActive('links') ?>">Links Menu </span>
                </a>
                <a href="index.php?page=sliders">
                  <span class="sub-item" class="<?php echo setActive('sliders') ?>">Sliders</span>
                </a>
                <a href="index.php?page=settings">
                  <span class="sub-item" class="<?php echo setActive('settings') ?>">Settings</span>
                </a>
                <a href="index.php?page=mailsettings">
                  <span class="sub-item" class="<?php echo setActive('mailsettings') ?>"> Mail Settings</span>
                </a>
                <a href="index.php?page=about">
                  <span class="sub-item" class="<?php echo setActive('about') ?>">About</span>
                </a>
                <a href="index.php?page=contact">
                  <span class="sub-item" class="<?php echo setActive('contact') ?>">Contact</span>
                </a>
                <a href="index.php?page=terms">
                  <span class="sub-item" class="<?php echo setActive('terms') ?>">Terms</span>
                </a>
              </li>
            <?php  
            }
            ?>
            </ul>
          </div>
        </li>
      </ul>
    </div>
  </div>
</div>