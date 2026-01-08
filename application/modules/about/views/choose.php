<h3 class="text-center my-4">Receive NASA News Releases</h3>

<section class="signup-section">
  <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">

    <div class="d-flex align-items-center gap-3">
      <img src="https://www.nasa.gov/wp-content/uploads/2023/04/nasa-logo-web-rgb.png?w=300" width="45">
      <h2 class="m-0">Sign Up</h2>
    </div>

    <p class="m-0 text-center">Sign up to receive NASA news releases and other information.</p>

    <a href="#" class="signup-btn">→</a>

  </div>
</section>

<style>
.signup-section {
  border-top: 1px solid #ddd;
  padding: 30px 0;
  background: #fff;
}
.signup-btn {
  width: 45px;
  height: 45px;
  background: #ff3d2e;
  color: #fff;
  font-size: 24px;
  text-decoration: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: 0.3s;
}
.signup-btn:hover {
  background: #d62d21;
}
</style>
<div class="container my-5">

  <div class="news-card">
    <img src="https://www.nasa.gov/wp-content/uploads/2025/12/spacewalk.jpg?resize=768,512" class="news-img">
    <div class="news-content">
      <h2>NASA to Preview US Spacewalks at Space Station in January</h2>
      <div class="news-meta">3 MIN READ</div>
      <p>NASA astronauts will conduct a pair of spacewalks in January outside of the International Space Station...</p>
      <div class="news-tag">📰 NEWS RELEASE</div>
    </div>
  </div>

  <div class="news-card">
    <img src="https://www.nasa.gov/wp-content/uploads/2025/12/nick-hague-12-23-25.jpg?resize=300,200" class="news-img">
    <div class="news-content">
      <h2>NASA Astronaut Nick Hague Retires</h2>
      <div class="news-meta">4 MIN READ</div>
      <p>NASA astronaut Brig. Gen. Nick Hague has retired from the agency...</p>
      <div class="news-tag">📰 NEWS RELEASE</div>
    </div>
  </div>

  <div class="news-card">
    <img src="https://www.nasa.gov/wp-content/uploads/2025/12/crew-12-compile.jpg?resize=300,168" class="news-img">
    <div class="news-content">
      <h2>NASA Shares SpaceX Crew-12 Assignments for Space Station Mission</h2>
      <div class="news-meta">5 MIN READ</div>
      <p>As part of NASA’s SpaceX Crew-12 mission, four crew members from three space agencies will launch...</p>
      <div class="news-tag">📰 NEWS RELEASE</div>
    </div>
  </div>

  <div class="news-card">
    <img src="https://www.nasa.gov/wp-content/uploads/2025/12/54991408427-3ba642e1fd-k.jpg?resize=300,193" class="news-img">
    <div class="news-content">
      <h2>NASA Welcomes 15th Administrator Jared Isaacman</h2>
      <div class="news-meta">2 MIN READ</div>
      <p>Jared Isaacman was sworn in Thursday as NASA’s 15th administrator...</p>
      <div class="news-tag">📰 NEWS RELEASE</div>
    </div>
  </div>

  <div class="news-card">
    <img src="https://www.nasa.gov/wp-content/uploads/2025/12/lee-morin-pr-pic.jpg?resize=300,225" class="news-img">
    <div class="news-content">
      <h2>NASA Astronaut Lee Morin to Retire After 30 Years of Innovation</h2>
      <div class="news-meta">3 MIN READ</div>
      <p>NASA astronaut and retired United States Navy Capt. Lee Morin has retired...</p>
      <div class="news-tag">📰 NEWS RELEASE</div>
    </div>
  </div>

</div>


  <!-- repeat similarly -->
</div>

<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

.news-container {
  max-width: 1100px;
  margin: auto;
  padding: 20px;
}

.news-card {
  display: flex;
  gap: 20px;
  padding: 25px 0;
  border-bottom: 1px solid #ddd;
  align-items: flex-start;
}

.news-card img {
  width: 260px;
  height: 180px;
  object-fit: cover;
  border-radius: 8px;
}

.news-content h2 {
  font-size: 24px;
  margin-bottom: 6px;
}

.news-meta {
  font-size: 12px;
  letter-spacing: 2px;
  color: #666;
  display: block;
  margin-bottom: 10px;
}

.news-content p {
  font-size: 16px;
  line-height: 1.5;
  color: #333;
}

.news-tag {
  font-size: 12px;
  color: #666;
  display: block;
  margin-top: 8px;
}

/* Tablet */
@media (max-width: 992px) {
  .news-card img {
    width: 220px;
    height: 160px;
  }
  .news-content h2 {
    font-size: 20px;
  }
}

/* Mobile */
@media (max-width: 768px) {
  .news-card {
    flex-direction: column;
  }
  .news-card img {
    width: 100%;
    height: auto;
  }
}

/* Small mobile */
@media (max-width: 480px) {
  .news-content h2 {
    font-size: 18px;
  }
  .news-content p {
    font-size: 14px;
  }
}



</style>
