<template>
  <footer class="bb-footer">
    <div class="bb-footer-inner">
      <div>
        <h4>Basket Bazaar</h4>
        <p>Trust in every basket — Local supermarket in Akkaraipattu, Sri Lanka.</p>
      </div>
      <div>
        <h4>Delivery Areas</h4>
        <p>Akkaraipattu · Addalaichenai · Palamunai</p>
        <p>Cash on Delivery (COD) · Open 7am to 12am</p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <div class="bb-footer-links">
          <router-link to="/categories">Categories</router-link>
          <router-link to="/offers">Offers</router-link>
          <router-link to="/about">About</router-link>
          <router-link to="/contact">Contact Us</router-link>
          <a href="http://localhost:5174" target="_blank" rel="noopener">Admin Panel</a>
        </div>
      </div>
    </div>
    <div class="bb-footer-bottom">
      Basket Bazaar Official Supermarket Website · Group 59 (EER4189) · Open University of Sri Lanka
    </div>
  </footer>
</template>

<style scoped>
.bb-footer {
  background: #142808;
  color: #e5f5d6;
  margin-top: 40px;
}

.bb-footer-inner {
  max-width: 1120px;
  margin: 0 auto;
  padding: 28px 16px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 20px;
}

h4 {
  margin: 0 0 8px;
  color: #ffffff;
  font-size: 1rem;
}

p {
  margin: 4px 0;
  font-size: 0.88rem;
  color: #cde4bb;
}

.bb-footer-links {
  display: flex;
  flex-wrap: wrap;
  gap: 10px 14px;
  font-size: 0.88rem;
}

.bb-footer-links a:hover {
  text-decoration: underline;
  color: #ffffff;
}

.bb-footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.14);
  text-align: center;
  padding: 12px 16px;
  font-size: 0.8rem;
  color: #b7d79f;
}
</style>
