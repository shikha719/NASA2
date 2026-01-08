<!-- Hero Section -->
<section id="home" class="hero-section">
  <div class="hero-image-wrapper">
    <img src="https://st2.depositphotos.com/1011081/10635/i/450/depositphotos_106350372-stock-photo-astronaut-in-outer-space-spacewalk.jpg"
      alt="Packers and Movers Delhi" class="hero-bg-img">
  </div>

  <div class="container pt-2 hero-content">
    <h1 class="hero-title">MOON BOUND</h1>
   <h4>Artemis || and it's upcoming test flight around the Moon will transform plans preparation into execution and exploration when four astronauts test NASA's new systems and hardware for lunar exploration for the first time with crew.</h4>

   <button class="btn btn-danger px-5 py-2 rounded-0">
  WATCH
</button>

  </div>
</section>

<style>
.hero-section {
  position: relative;
  width: 100%;
  min-height: 90vh;
  overflow: hidden;
}

.hero-image-wrapper {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
}

.hero-bg-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
}

.hero-content {
  position: relative;
  z-index: 2;
  padding-top: 100px !important;
  text-align: left;
}

.hero-title {
  font-size: 3.5rem !important;
  font-weight: 800;
  color: white;
  margin-bottom: 20px;
  line-height: 1.2;
  text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
}

.hero-subtitle {
  font-size: 1.8rem !important;
  font-weight: 400;
  color: white;
  text-shadow: 1px 1px 8px rgba(0, 0, 0, 0.6);
  margin-bottom: 30px;
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 2.5rem !important;
  }
  
  .hero-subtitle {
    font-size: 1.3rem !important;
  }
  
  .hero-content {
    padding-top: 70px !important;
  }
}

@media (max-width: 576px) {
  .hero-title {
    font-size: 2rem !important;
  }
  
  .hero-subtitle {
    font-size: 1.1rem !important;
  }
  
  .hero-content {
    padding-top: 50px !important;
  }
}
</style>
<?php
$cards = [
  [
    "time" => "00:19:46",
    "title" => "Our Alien Earth: The Lava Tubes of Mauna Loa, Hawai‘i",
    "category" => "DOCUMENTARIES",
    "image" => "https://images.unsplash.com/photo-1541872705-1f73c6400ec9"
  ],
  [
    "time" => "00:22:15",
    "title" => "Moonbound | Charting the Course",
    "category" => "ARTEMIS II",
    "image" => "https://images.unsplash.com/photo-1446776811953-b23d57bd21aa"
  ],
  [
    "time" => "00:23:31",
    "title" => "Far Out: \"Sailing On Sunlight\"",
    "category" => "SCIENCE",
    "image" => "https://plus.nasa.gov/wp-content/uploads/2025/08/image-2-e1754418829163.png?w=1024"
  ],
  [
    "time" => "LIVE",
    "title" => "NASA’s SpaceX Crew-11 Launch",
    "category" => "CREW-11",
    "image" => "https://images.unsplash.com/photo-1446776811953-b23d57bd21aa"
  ]
  
];
?>

  <style>
    body {
      background: #0f1115;
      color: white;
      font-family: Arial, sans-serif;
    }
    .section-title {
      font-size: 28px;
      font-weight: 600;
    }
    .card-nasa {
      position: relative;
      border-radius: 10px;
      overflow: hidden;
      background: #1a1c20;
      border: none;
    }
    .card-nasa img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .time-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: rgba(0,0,0,0.7);
      padding: 4px 8px;
      font-size: 12px;
      border-radius: 4px;
    }
    .card-title {
      font-size: 16px;
      font-weight: 500;
    }
    .category {
      font-size: 12px;
      color: #f3f0f0ff;
    }
    .scroll-row {
      overflow-x: auto;
      white-space: nowrap;
    }
    .scroll-row .col {
      display: inline-block;
      float: none;
    }
  </style>


<div class="container py-5">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="section-title">Explore New Releases</div>
    <a href="#" class="text-danger text-decoration-none">See All →</a>
  </div>

  <div class="row scroll-row g-3">

    <?php foreach($cards as $card): ?>
      <div class="col-10 col-md-3">
        <div class="card card-nasa">
          <span class="time-badge"><?= $card['time'] ?></span>
          <img src="<?= $card['image'] ?>" alt="">
          <div class="card-body">
            <div class="card-title"><?= $card['title'] ?></div>
            <div class="category"><?= $card['category'] ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

  </div>

</div>


