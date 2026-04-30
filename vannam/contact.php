 <?php include('header.php')?>
   <section class="contact-section py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Contact Clara Furniture</h2>
      <p>We’d love to help you create a calm, beautiful space.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <div class="contact-info p-4 h-100">
          <h4>Get in Touch</h4>

          <p><strong>Address:</strong><br>
            Clara Furniture, Main Road, Chennai, India
          </p>

          <p><strong>Phone:</strong><br>
            +91 98765 43210
          </p>

          <p><strong>Email:</strong><br>
            hello@clarafurniture.com
          </p>

          <p><strong>Working Hours:</strong><br>
            Monday - Saturday: 10:00 AM - 7:00 PM
          </p>
        </div>
      </div>

      <div class="col-md-7">
        <form class="contact-info p-4">
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" placeholder="Enter your name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control" placeholder="Enter your email" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="number" class="form-control" placeholder="Enter your phone number"required>
          </div>

          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" rows="5" placeholder="Tell us about your furniture needs"></textarea>
          </div>

          <button type="submit" class="btn btn-dark px-4">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>
   <?php include('footer.php')?>