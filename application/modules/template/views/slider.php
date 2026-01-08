<!-- Hero Section -->
<section id="home" class="hero-section">
  <div class="hero-image-wrapper">
    <img src="https://www.nasa.gov/wp-content/uploads/2025/12/54995017202-c9bd6293f3-o.jpg?resize=1536,1283"
      alt="Packers and Movers Delhi" class="hero-bg-img">
  </div>

  <div class="container pt-2 hero-content">
    <h1 class="hero-title">Return to the moon</h1>
    <p class="hero-subtitle">On Dec. 20, the four astronauts set to fly around the moon during NASA's artemis || test flight - NASA astronauts Victor Glover ,Reis Wiseman, and Christina Koch, and Canadian Space Agency astronaut jeremy Hansen-completed a launch day rehearsal, also known as a countdown demonstration test </p>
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