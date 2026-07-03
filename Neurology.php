<?php
require_once 'inc/header.php';
?>
<!-- Hero Section  -->
  <section class="about-hero">
    <img src="assets/image/dr.jpg" alt="About Background" class="bg-image">
    <div class="overlay">
        <p>Home / Doctor</p>
        <h1>Our Doctor</h1>
    </div>
</section>

<!-- container -->
<div class="container">
    <div class="sidebar">
      <div class="menu active">
        <div class="icon">🔵</div>
        <p>Free Checkup</p>
      </div>
      <div class="menu selected">
        <div class="icon">💗</div>
        <p>Cardiogram</p>
      </div>
      <div class="menu">
        <div class="icon">➕</div>
        <p>Dna Testing</p>
      </div>
      <div class="menu">
        <div class="icon">💧</div>
        <p>Blood Bank</p>
      </div>
      <div class="view-all">View All</div>
    </div>

    <div class="main-content">
      <h4>CARE YOU CAN BELIEVE IN</h4>
      <h2>Our Services</h2>
      <h3>A passion for putting patients first.</h3>

      <div class="features">
        <ul>
          <li>🔵 A Passion for Healing</li>
          <li>🔵 All our best</li>
          <li>🔵 A Legacy of Excellence</li>
        </ul>
        <ul>
          <li>🔵 5-Star Care</li>
          <li>🔵 Believe in Us</li>
          <li>🔵 Always Caring</li>
        </ul>
      </div>
      
      <div class="right-image-section">
        <div class="text-column">
          <p class="desc">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat scelerisque tortor ornare ornare. Quisque placerat scelerisque tortor ornare ornare Convallis felis vitae tortor augue. Velit nascetur proin massa in. Consequat faucibus porttitor enim et.
          </p>
          <p class="desc">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque placerat scelerisque. Convallis felis vitae tortor augue. Velit nascetur proin massa in.
          </p>
        </div>
      </div>
      <!-- <div class="image-column">
          <img src="assets/image/image1.jpg" alt="Doctor 1" />
          <img src="assets/image/image2.png" alt="Doctor 2" />
        </div> -->
</div>
  </div>


  <!-- email section  -->
 <section class="appointment-section">
    <div class="container">
        <!-- Left Side -->
        <div class="left-content">
            <h2>Book an Appointment</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
                Quisque placerat scelerisque tortor ornare ornare. 
                Convallis felis vitae tortor augue. Velit nascetur proin massa in. 
                Consequat faucibus porttitor enim et.
            </p>
        </div>

        <!-- Right Side Form -->
        <div class="form-container">
            <form>
                <div class="form-row">
                    <input type="text" placeholder="Name">
                    <select>
                        <option>Gender</option>
                        <option>Male</option>
                        <option>Female</option>
                    </select>
                </div>
                <div class="form-row">
                    <input type="email" placeholder="Email">
                    <input type="tel" placeholder="Phone">
                </div>
                <div class="form-row">
                    <input type="date">
                    <select>
                        <option>Time</option>
                    </select>
                </div>
                <div class="form-row">
                    <select>
                        <option>Doctor</option>
                    </select>
                    <select>
                        <option>Department</option>
                    </select>
                </div>
                <textarea placeholder="Message"></textarea>
                <button type="submit">SUBMIT</button>
            </form>
        </div>
    </div>
</section>

<!-- paragraph section -->

<section class="about-paragraph">
  <div class="overlay-paragraoh">
    <div class="quote-icon">❝</div>
    <p class="quote-text">
      Lorem ipsum dolor sit amet, consectetur adipiscing elit.
      Quisque placerat scelerisque tortor ornare ornare. Quisque placerat
      scelerisque felis vitae tortor augue. Velit nascetur
      consequat faucibus porttitor enim et.
    </p>
    <div class="author">John Doe</div>
    <div class="dots">
      <span class="dot active"></span>
      <span class="dot"></span>
      <span class="dot"></span>
    </div>
  </div>
</section>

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