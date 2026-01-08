<nav class="navbar navbar-expand-lg sticky-top custom-navbar shadow-sm py-2">
  <div class="container">

    <!-- Brand Logo -->
    <a class="navbar-brand" href="<?= site_url("") ?>">
      <img src="<?= base_url('assets/images/logo/nasa logo.png') ?>" class="navbar-logo" alt="Logo">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">NEWS & EVENTS</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= site_url('about') ?>">News & Events</a></li>
            <li><a class="dropdown-item" href="<?= site_url('news-releases') ?>">News Releases</a></li>
            <li><a class="dropdown-item" href="<?= site_url('about/recent') ?>">Recently Published</a></li>
            <li><a class="dropdown-item" href="<?= site_url('news/videos') ?>">Video Series on NASA+</a></li>
            <li><a class="dropdown-item" href="<?= site_url('news/podcasts') ?>">Podcasts & Audio</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown ms-4">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Multimedia</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= site_url('multimedia/nasa_plus') ?>">NASA+</a></li>
            <li><a class="dropdown-item" href="<?= site_url('multimedia/images') ?>">Images</a></li>
            <li><a class="dropdown-item" href="<?= site_url('multimedia/live') ?>">NASA Live</a></li>
            <li><a class="dropdown-item" href="<?= site_url('multimedia/apps') ?>">Apps</a></li>
            <li><a class="dropdown-item" href="<?= site_url('multimedia/ebooks') ?>">e-Books</a></li>
          </ul>
        </li>

        <li class="nav-item ms-4">
          <a class="nav-link" href="<?= site_url('nasa') ?>">NASA+</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
<style>.navbar-logo {
  height: 42px;
  width: auto;
}

.custom-navbar {
  background-color: #091229ff !important;
}

.custom-navbar .nav-link,
.custom-navbar .navbar-brand {
  color: #fff !important;
}

.custom-navbar .dropdown-menu {
  background-color: #111;
  border: none;
}

.custom-navbar .dropdown-item {
  color: #fff;
}

.custom-navbar .dropdown-item:hover {
  background-color: #222;
  color: #00bfff;
}
</style>