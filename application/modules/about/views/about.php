<section id="home" class="hero-section">
  <img src="https://www.nasa.gov/wp-content/uploads/2025/05/54492396655-c6ba83df1d-o-1.jpg?resize=1536,1024"
       class="hero-bg-img" alt="NASA">

  <div class="container hero-content">
    <h1 class="hero-title">NASA News</h1>
  </div>
</section>
<style>.hero-section {
  position: relative;
  min-height: 90vh;
}
.hero-bg-img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.hero-content {
  position: relative;
  z-index: 2;
  padding-top: 120px;
}
.hero-title {
  font-size: 3.5rem;
  font-weight: 800;
  color: #fff;
  text-shadow: 2px 2px 10px rgba(0,0,0,.7);
}
@media(max-width:768px){
  .hero-title{font-size:2.5rem;}
  .hero-content{padding-top:80px;}
}
@media(max-width:576px){
  .hero-title{font-size:2rem;}
  .hero-content{padding-top:60px;}
}
</style>

<div class="container py-5">
  <div class="row g-4">

    <div class="col-12 col-lg-6">
      <div class="news-card large-card">
        <img src="https://www.nasa.gov/wp-content/uploads/2025/12/spacewalk.jpg?resize=768,512">
        <div class="news-overlay">
          <span class="badge bg-dark">NEWS RELEASE</span>
          <span class="read-time">3 MIN READ</span>
          <h3>NASA to Preview US Spacewalks at Space Station in January</h3>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="news-card">
        <img src="https://www.nasa.gov/wp-content/uploads/2025/12/nick-hague-12-23-25.jpg?resize=300,200">
        <div class="news-overlay">
          <span class="badge bg-dark">NEWS RELEASE</span>
          <span class="read-time">4 MIN READ</span>
          <h5>NASA Astronaut Nick Hague Retires</h5>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
      <div class="news-card small-card mb-4">
        <img src="https://www.nasa.gov/wp-content/uploads/2025/12/crew-12-compile.jpg?resize=300,168">
        <div class="news-overlay">
          <span class="badge bg-dark">NEWS RELEASE</span>
          <span class="read-time">5 MIN READ</span>
          <h6>NASA Shares SpaceX Crew-12 Assignments</h6>
        </div>
      </div>

      <div class="news-card small-card">
        <img src="https://images-assets.nasa.gov/image/iss073e1327464/iss073e1327464~large.jpg?w=300">
        <div class="news-overlay">
          <span class="badge bg-secondary">BLOG</span>
          <span class="read-time">3 MIN READ</span>
          <h6>Brain Research, Heart Health Wrap Up Work Week</h6>
        </div>
      </div>
    </div>

  </div>
</div>
<style>.news-card {
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  height: 420px;
}
.small-card{height:200px;}
.news-card img{
  width:100%;height:100%;object-fit:cover;
}
.news-overlay{
  position:absolute;
  bottom:0;left:0;right:0;
  padding:20px;
  background:linear-gradient(to top,rgba(0,0,0,.85),transparent);
  color:#fff;
}
.read-time{font-size:12px;display:block;margin-top:6px;}
</style>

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
<style>.signup-section{
  border-top:1px solid #ddd;
  padding:30px 0;
}
.signup-btn{
  width:45px;height:45px;
  background:#ff3d2e;color:#fff;
  border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  text-decoration:none;font-size:24px;
  transition:.3s;
}
.signup-btn:hover{background:#d62d21;}
</style>