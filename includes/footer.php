<!-- Footer -->
<footer class="footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-section brand">
        <h3>ShopHub</h3>
        <p>Your premium shopping destination for quality products at unbeatable prices.</p>
        <div class="social-links">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>

      <div class="footer-section">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="index.php?page=products">Products</a></li>
          <li><a href="index.php?page=cart">Cart</a></li>
          <li><a href="index.php?page=login">Sign In</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Categories</h4>
        <ul>
          <li><a href="index.php?page=products&category=electronics">Electronics</a></li>
          <li><a href="index.php?page=products&category=fashion">Fashion</a></li>
          <li><a href="index.php?page=products&category=home">Home &amp; Garden</a></li>
          <li><a href="index.php?page=products&category=sports">Sports</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Customer Service</h4>
        <ul>
          <li><a href="#">Contact Us</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Shipping Info</a></li>
          <li><a href="#">Returns</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> ShopHub. All rights reserved.</p>
    </div>
  </div>
</footer>

<!-- Footer CSS -->
<style>
.footer {
  background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
  color: #e2e8f0;
  padding: 3rem 1rem 1rem;
  font-size: 0.95rem;
}
.footer .container {
  max-width: 1200px;
  margin: auto;
}
.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}
.footer-section h3,
.footer-section h4 {
  color: #ffffff;
  margin-bottom: 0.75rem;
  font-weight: 600;
}
.footer-section p {
  color: #cbd5e0;
  line-height: 1.6;
  margin-bottom: 1rem;
}
.footer-section ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-section ul li {
  margin-bottom: 0.5rem;
}
.footer-section ul li a {
  color: #cbd5e0;
  text-decoration: none;
  transition: color 0.3s;
}
.footer-section ul li a:hover {
  color: #63b3ed;
}
.social-links {
  display: flex;
  gap: 0.5rem;
}
.social-links a {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #2d3748;
  color: #cbd5e0;
  border-radius: 50%;
  transition: background 0.3s, transform 0.3s;
}
.social-links a:hover {
  background: #63b3ed;
  color: #1a202c;
  transform: translateY(-3px);
}
.footer-bottom {
  text-align: center;
  border-top: 1px solid #4a5568;
  padding-top: 1rem;
  font-size: 0.85rem;
  color: #a0aec0;
}

@media (max-width: 768px) {
  .footer-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  .footer-section ul li {
    display: inline-block;
    margin: 0.5rem 1rem;
  }
  .social-links {
    justify-content: center;
  }
}
</style>

<!-- Footer Scripts -->
<script src="assets/js/main.js"></script>
<script src="assets/js/auth.js"></script>
<script src="assets/js/cart.js"></script>
</body>
</html>
