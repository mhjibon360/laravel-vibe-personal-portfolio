 <div class="main-sidebar sidebar-style-2">
     <aside id="sidebar-wrapper">
         <div class="sidebar-brand">
             <a href="index.html">personal Portfolio</a>
         </div>
         <div class="sidebar-brand sidebar-brand-sm">
             <a href="index.html">St</a>
         </div>
         <ul class="sidebar-menu">

             <li class="menu-header">Dashboard</li>
             <li><a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-fire"></i>
                     <span>Dashboard</span></a></li>

            <li class="menu-header">Home</li>
            <li class="{{ request()->routeIs('home-hero.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('home-hero.edit') }}"><i class="fas fa-home"></i>
                    <span>Hero</span></a></li>
            <li class="{{ request()->routeIs('hero-typewriters.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('hero-typewriters.index') }}"><i class="fas fa-keyboard"></i>
                    <span>Typewriter</span></a></li>
            <li class="menu-header">Portfolio</li>
            <li class="{{ request()->routeIs('features.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('features.index') }}"><i class="fas fa-star"></i>
                    <span>Features</span></a></li>
            <li class="{{ request()->routeIs('skills.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('skills.index') }}"><i class="fas fa-code"></i>
                    <span>Skills</span></a></li>
            <li class="{{ request()->routeIs('about.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('about.edit') }}"><i class="fas fa-address-card"></i>
                    <span>About</span></a></li>
            <li class="{{ request()->routeIs('experience.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('experience.edit') }}"><i class="fas fa-briefcase"></i>
                    <span>Experience</span></a></li>
            <li class="{{ request()->routeIs('clients.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('clients.index') }}"><i class="fas fa-users"></i>
                    <span>Clients</span></a></li>

            <li class="menu-header">Portfolio Catalog</li>
            <li class="{{ request()->routeIs('portfolio-categories.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('portfolio-categories.index') }}"><i class="fas fa-th-list"></i>
                    <span>Portfolio Categories</span></a></li>
            <li class="{{ request()->routeIs('portfolio-items.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('portfolio-items.index') }}"><i class="fas fa-image"></i>
                    <span>Portfolio Items</span></a></li>

            <li class="menu-header">Blog</li>
            <li class="{{ request()->routeIs('blog-categories.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('blog-categories.index') }}"><i class="fas fa-folder"></i>
                    <span>Blog Categories</span></a></li>
            <li class="{{ request()->routeIs('blog-posts.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('blog-posts.index') }}"><i class="fas fa-file-alt"></i>
                    <span>Blog Posts</span></a></li>

            <li class="menu-header">Messages</li>
            <li class="{{ request()->routeIs('user-messages.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('user-messages.index') }}"><i class="fas fa-envelope"></i>
                    <span>User Messages</span></a></li>

            <li class="menu-header">Settings</li>
            <li class="{{ request()->routeIs('setting.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('setting.edit') }}"><i class="fas fa-cog"></i>
                    <span>Setting</span></a></li>
            <li class="{{ request()->routeIs('site-caption.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('site-caption.edit') }}"><i class="fas fa-heading"></i>
                    <span>Site Caption</span></a></li>
            <li class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}"><a class="nav-link"
                    href="{{ route('maintenance.edit') }}"><i class="fas fa-tools"></i>
                    <span>Maintenance Mode</span></a></li>
        </ul>

         <div class="mt-4 mb-4 p-3 hide-sidebar-mini">
             <a href="https://getstisla.com/docs" class="btn btn-primary btn-lg btn-block btn-icon-split">
                 <i class="fas fa-rocket"></i> Documentation
             </a>
         </div>
     </aside>
 </div>
