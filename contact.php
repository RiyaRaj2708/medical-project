<?php
require_once 'inc/header.php';
?>

<!-- Hero Section  -->
  <section class="about-hero">
    <img src="assets/image/dr.jpg" alt="About Background" class="bg-image">
    <div class="overlay">
        <p>Home / Contact</p>
        <h1>Our Contact</h1>
    </div>
</section>

<!-- ✅ Map Embed -->
<div style="width:100%; max-width:1000px; margin:40px auto; text-align:center;">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.019458611!2d-122.0842499!3d37.4219999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808fb24c2f69f7a9%3A0x67b7b7a98c7e54df!2sGoogleplex!5e0!3m2!1sen!2sin!4v1700000000000"
    width="100%" height="350" style="border:0; border-radius:8px;" allowfullscreen="" loading="lazy">
  </iframe>
</div>


<!-- ✅ Contact Section Wrapper -->
<div style="display:flex; justify-content:center; gap:30px; flex-wrap:wrap; margin:40px 0;">

  <!-- Left Form (chhota box) -->
  <div style="flex:0 0 45%; max-width:500px; background:#0a1d56; padding:20px; color:#fff; border-radius:8px;">
    <h3 style="margin-bottom:15px;">Contact</h3>
    <form>
      <input type="text" placeholder="Name" style="width:48%; padding:10px; margin-bottom:10px; margin-right:4%; border:none; border-radius:4px;">
      <input type="email" placeholder="Email" style="width:48%; padding:10px; margin-bottom:10px; border:none; border-radius:4px;">
      <input type="text" placeholder="Subject" style="width:100%; padding:10px; margin-bottom:10px; border:none; border-radius:4px;">
      <textarea placeholder="Message" style="width:100%; height:100px; padding:10px; margin-bottom:10px; border:none; border-radius:4px;"></textarea>
      <button type="submit" style="background:#fff; color:#0a1d56; font-weight:bold; padding:10px 20px; border:none; border-radius:4px; cursor:pointer;">
        SUBMIT
      </button>
    </form>
  </div>

  <!-- Right Info (chhota box) -->
  <div style="flex:0 0 45%; max-width:400px; display:grid; grid-template-columns:1fr; gap:15px;">
    <div style="background:#dbe9ff; padding:15px; border-radius:8px;">
      <strong>EMERGENCY</strong><br>(237) 681-812-255<br>(237) 666-331-894
    </div>
    <div style="background:#dbe9ff; padding:15px; border-radius:8px;">
      <strong>LOCATION</strong><br>0123 Some place<br>9876 Some country
    </div>
    <div style="background:#dbe9ff; padding:15px; border-radius:8px;">
      <strong>EMAIL</strong><br>fldineeseoe@gmail.com<br>mybestudios@gmail.com
    </div>
    <div style="background:#dbe9ff; padding:15px; border-radius:8px;">
      <strong>WORKING HOURS</strong><br>Mon-Sat 09:00 - 20:00<br>Sunday Emergency only
    </div>
  </div>

</div>


<!-- point section -->

<section class="news-section">
  <h4 class="sub-heading">BETTER INFORMATION, BETTER HEALTH</h4>
  <h2 class="main-heading">News</h2>

  <div class="news-grid">
    <!-- News Card 1 -->
    <div class="news-card">
      <img src="assets/image/news-img.png" alt="news image">
      <div class="news-content">
        <p class="date">Monday 05, September 2021 | <a href="#">By Author</a></p>
        <h3 class="title">This Article’s Title goes Here, but not too long.</h3>
        <div class="stats">
          <span>👁 68</span>
          <span>❤️ 86</span>
        </div>
      </div>
    </div>

    <!-- News Card 2 -->
    <div class="news-card">
      <img src="assets/image/news-img.png" alt="news image">
      <div class="news-content">
        <p class="date">Monday 05, September 2021 | <a href="#">By Author</a></p>
        <h3 class="title">This Article’s Title goes Here, but not too long.</h3>
        <div class="stats">
          <span>👁 68</span>
          <span>❤️ 86</span>
        </div>
      </div>
    </div>

    <!-- News Card 3 -->
    <div class="news-card">
      <img src="assets/image/news-img.png" alt="news image">
      <div class="news-content">
        <p class="date">Monday 05, September 2021 | <a href="#">By Author</a></p>
        <h3 class="title">This Article’s Title goes Here, but not too long.</h3>
        <div class="stats">
          <span>👁 68</span>
          <span>❤️ 86</span>
        </div>
      </div>
    </div>

    <!-- News Card 4 -->
    <div class="news-card">
      <img src="assets/image/news-img.png" alt="news image">
      <div class="news-content">
        <p class="date">Monday 05, September 2021 | <a href="#">By Author</a></p>
        <h3 class="title">This Article’s Title goes Here, but not too long.</h3>
        <div class="stats">
          <span>👁 68</span>
          <span>❤️ 86</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Pagination dots -->
  <div class="pagination-dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>
</section>
<?php
require_once 'inc/footer.php';
?>