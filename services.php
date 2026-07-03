<?php
require_once 'inc/header.php';
?>
<!-- Hero Section  -->
  <section class="about-hero">
    <img src="assets/image/dr.jpg" alt="About Background" class="bg-image">
    <div class="overlay">
        <p>Home / Services</p>
        <h1>Our Services</h1>
    </div>
</section>

<!-- Services Section -->

  <!-- ✅ Service Section with Hover -->
<div style="padding:80px 0; background:#f9f9f9; font-family:sans-serif; text-align:center;">


  <!-- ✅ Fixed 2 Row × 3 Column Grid -->
  <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:40px; max-width:1200px; margin:auto;">

    <!-- Service Card -->
    <div 
        style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 6px 14px rgba(0,0,0,0.1); min-height:420px; transition:all 0.3s ease; position:relative; cursor:pointer;" 
        onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 14px 28px rgba(0,0,0,0.2)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.1)';">

        <!-- Image -->
        <img src="assets/image/service-img.jpg" alt="Service" style="width:100%; height:240px; object-fit:cover;">

        <!-- Circle Icon -->
        <div style="width:55px; height:55px; border-radius:50%; background:#3b4ce2; display:flex; align-items:center; justify-content:center; position:absolute; top:200px; left:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15);">
          <span style="color:white; font-size:22px;">&#128138;</span>
        </div>

        <!-- Content -->
        <div style="padding:25px; text-align:left; margin-top:30px;">
          <h3 style="font-size:22px; margin:0 0 10px; color:#222;">Free Checkup</h3>
          <p style="font-size:15px; color:#555; margin-bottom:15px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat convallis felis vitae.</p>
          <a href="freecheckup.php" style="color:#3b4ce2; font-size:15px; font-weight:600; text-decoration:none;">Learn More →</a>
        </div>
      </div>

      <!-- 🔹 Service Card 2 -->
      <div 
        style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 6px 14px rgba(0,0,0,0.1); min-height:420px; transition:all 0.3s ease; position:relative; cursor:pointer;" 
        onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 14px 28px rgba(0,0,0,0.2)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.1)';">

        <img src="assets/image/service-img.jpg" alt="Service" style="width:100%; height:240px; object-fit:cover;">
        <div style="width:55px; height:55px; border-radius:50%; background:#e23b3b; display:flex; align-items:center; justify-content:center; position:absolute; top:200px; left:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15);">
          <span style="color:white; font-size:22px;">&#128137;</span>
        </div>
        <div style="padding:25px; text-align:left; margin-top:30px;">
          <h3 style="font-size:22px; margin:0 0 10px; color:#222;">Blood Test</h3>
          <p style="font-size:15px; color:#555; margin-bottom:15px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat convallis felis vitae.</p>
          <a href="freecheckup.php" target="_blank" style="color:#e23b3b; font-size:15px; font-weight:600; text-decoration:none;">
    Learn More >
</a>

        </div>
      </div>

      <!-- 🔹 Service Card 3 -->
      <div 
        style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 6px 14px rgba(0,0,0,0.1); min-height:420px; transition:all 0.3s ease; position:relative; cursor:pointer;" 
        onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 14px 28px rgba(0,0,0,0.2)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.1)';">

        <img src="assets/image/service-img.jpg" alt="Service" style="width:100%; height:240px; object-fit:cover;">
        <div style="width:55px; height:55px; border-radius:50%; background:#f39c12; display:flex; align-items:center; justify-content:center; position:absolute; top:200px; left:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15);">
          <span style="color:white; font-size:22px;">&#128657;</span>
        </div>
        <div style="padding:25px; text-align:left; margin-top:30px;">
          <h3 style="font-size:22px; margin:0 0 10px; color:#222;">Emergency Care</h3>
          <p style="font-size:15px; color:#555; margin-bottom:15px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat convallis felis vitae.</p>
          <a href="#" style="color:#f39c12; font-size:15px; font-weight:600; text-decoration:none;">Learn More →</a>
        </div>
      </div>

      <!-- 🔹 Service Card 4 -->
      <div 
        style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 6px 14px rgba(0,0,0,0.1); min-height:420px; transition:all 0.3s ease; position:relative; cursor:pointer;" 
        onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 14px 28px rgba(0,0,0,0.2)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.1)';">

        <img src="assets/image/service-img.jpg" alt="Service" style="width:100%; height:240px; object-fit:cover;">
        <div style="width:55px; height:55px; border-radius:50%; background:#16a085; display:flex; align-items:center; justify-content:center; position:absolute; top:200px; left:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15);">
          <span style="color:white; font-size:22px;">&#128104;&#8205;&#127891;</span>
        </div>
        <div style="padding:25px; text-align:left; margin-top:30px;">
          <h3 style="font-size:22px; margin:0 0 10px; color:#222;">Expert Doctors</h3>
          <p style="font-size:15px; color:#555; margin-bottom:15px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat convallis felis vitae.</p>
          <a href="#" style="color:#16a085; font-size:15px; font-weight:600; text-decoration:none;">Learn More →</a>
        </div>
      </div>

      <!-- 🔹 Service Card 5 -->
      <div 
        style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 6px 14px rgba(0,0,0,0.1); min-height:420px; transition:all 0.3s ease; position:relative; cursor:pointer;" 
        onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 14px 28px rgba(0,0,0,0.2)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.1)';">

        <img src="assets/image/service-img.jpg" alt="Service" style="width:100%; height:240px; object-fit:cover;">
        <div style="width:55px; height:55px; border-radius:50%; background:#8e44ad; display:flex; align-items:center; justify-content:center; position:absolute; top:200px; left:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15);">
          <span style="color:white; font-size:22px;">&#128300;</span>
        </div>
        <div style="padding:25px; text-align:left; margin-top:30px;">
          <h3 style="font-size:22px; margin:0 0 10px; color:#222;">Lab Services</h3>
          <p style="font-size:15px; color:#555; margin-bottom:15px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat convallis felis vitae.</p>
          <a href="#" style="color:#8e44ad; font-size:15px; font-weight:600; text-decoration:none;">Learn More →</a>
        </div>
      </div>

      <!-- 🔹 Service Card 6 -->
      <div 
        style="background:#fff; border:1px solid #ddd; border-radius:12px; overflow:hidden; box-shadow:0 6px 14px rgba(0,0,0,0.1); min-height:420px; transition:all 0.3s ease; position:relative; cursor:pointer;" 
        onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 14px 28px rgba(0,0,0,0.2)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.1)';">

        <img src="assets/image/service-img.jpg" alt="Service" style="width:100%; height:240px; object-fit:cover;">
        <div style="width:55px; height:55px; border-radius:50%; background:#2c3e50; display:flex; align-items:center; justify-content:center; position:absolute; top:200px; left:20px; box-shadow:0 4px 8px rgba(0,0,0,0.15);">
          <span style="color:white; font-size:22px;">&#128222;</span>
        </div>
        <div style="padding:25px; text-align:left; margin-top:30px;">
          <h3 style="font-size:22px; margin:0 0 10px; color:#222;">24/7 Support</h3>
          <p style="font-size:15px; color:#555; margin-bottom:15px;">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat convallis felis vitae.</p>
                <a href="freecheckup.php" style="color:#e23b3b; font-size:15px; font-weight:600; text-decoration:none;">Learn More ></a>
        </div>
      </div>

    </div>
  </div>

 <!-- Contact Section -->
<section class="contact-section">
    <h3 class="contact-subtitle">GET IN TOUCH</h3>
    <h2 class="contact-title">Contact</h2>

    <div class="contact-grid">
        <div class="contact-card light">
            <i class="icon">📞</i>
            <h4>EMERGENCY</h4>
            <p>(237) 681-812-255</p>
            <p>(237) 666-331-894</p>
        </div>
        <div class="contact-card light">
            <i class="icon">📍</i>
            <h4>LOCATION</h4>
            <p>0123 Some place</p>
            <p>9876 Some country</p>
        </div>
        <div class="contact-card light">
            <i class="icon">✉️</i>
            <h4>EMAIL</h4>
            <p>fildineeesoe@gmail.com</p>
            <p>myebstudios@gmail.com</p>
        </div>
        <div class="contact-card light">
            <i class="icon">⏰</i>
            <h4>WORKING HOURS</h4>
            <p>Mon-Sat 09:00-20:00</p>
            <p>Sunday Emergency only</p>
        </div>
    </div>
</section>
<?php
require_once 'inc/footer.php';
?>