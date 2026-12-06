<template>
  <div class="page-container">
    <!-- Hero Banner matching Figure B.7 -->
    <section class="about-hero">
      <span class="about-side">Basket</span>
      <img src="/images/hero-cart.svg" alt="Fresh produce shelves at Basket Bazaar" class="about-hero-img" />
      <span class="about-side">Bazaar</span>
    </section>

    <div class="tagline-pill">Trust in every basket</div>

    <!-- 4 Value Pillars -->
    <section class="pillars-grid">
      <div class="pillar">
        <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.8">
          <circle cx="12" cy="9" r="6" />
          <path d="M8.5 14.5L7 22l5-3 5 3-1.5-7.5" />
        </svg>
        <span>Quality Products</span>
      </div>
      <div class="pillar">
        <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
          <circle cx="7" cy="7" r="1.5" fill="currentColor" />
        </svg>
        <span>Great Offers</span>
      </div>
      <div class="pillar">
        <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.8">
          <circle cx="9" cy="20" r="1.5" />
          <circle cx="18" cy="20" r="1.5" />
          <path d="M2 3h3l2.6 11h11l2-7H6.5" />
        </svg>
        <span>Easy Shopping</span>
      </div>
      <div class="pillar">
        <svg viewBox="0 0 24 24" width="38" height="38" fill="none" stroke="currentColor" stroke-width="1.8">
          <circle cx="12" cy="8" r="3" />
          <circle cx="6" cy="10" r="2.5" />
          <circle cx="18" cy="10" r="2.5" />
          <path d="M4 20c0-2.5 2-4 4-4M16 16c2 0 4 1.5 4 4M8 20c0-3 1.8-5 4-5s4 2 4 5" />
        </svg>
        <span>Friendly Service</span>
      </div>
    </section>

    <!-- Our Story Card -->
    <section class="card story-card">
      <div class="story-text">
        <h2>Our Story</h2>
        <p>
          Basket Bazar is a local supermarket located in Akkaraipattu, Sri Lanka, providing groceries,
          fresh produce, beverages, household essentials, and personal care products to the local community.
        </p>
      </div>
      <div class="story-img-wrap">
        <img src="/images/categories/groceries.svg" alt="Basket Bazaar Store" />
      </div>
    </section>

    <!-- What we Offer? -->
    <section class="offer-showcase">
      <h2>What we Offer?</h2>
      <div class="offer-thumbs">
        <img src="/images/categories/fruits-veg.svg" alt="Fresh Fruits and Vegetables" />
        <img src="/images/categories/household.svg" alt="Groceries and Household" />
        <img src="/images/categories/beverages.svg" alt="Beverages" />
      </div>
      <router-link to="/categories" class="btn-primary shop-now-btn">SHOP NOW</router-link>
    </section>
  </div>
</template>

<style scoped>
.about-hero {
  background: var(--bb-green);
  border-radius: 14px;
  padding: 20px;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: space-around;
  gap: 16px;
}

.about-side {
  font-size: clamp(1.2rem, 2.5vw, 1.8rem);
  font-weight: 700;
}

.about-hero-img {
  width: 240px;
  max-width: 55%;
  border-radius: 10px;
}

.tagline-pill {
  margin: 16px 0;
  background: var(--bb-green-soft);
  color: var(--bb-green-dark);
  text-align: center;
  padding: 16px;
  border-radius: 12px;
  font-size: 1.35rem;
  font-weight: 700;
}

.pillars-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 14px;
  margin: 22px 0;
}

.pillar {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  color: var(--bb-green);
  text-align: center;
  font-weight: 600;
  font-size: 0.92rem;
}

.pillar span {
  color: var(--bb-text);
}

.story-card {
  padding: 22px;
  display: grid;
  grid-template-columns: 1.4fr 1fr;
  gap: 20px;
  align-items: center;
}

.story-text h2 {
  margin: 0 0 10px;
}

.story-text p {
  margin: 0;
  line-height: 1.6;
  color: #374151;
}

.story-img-wrap {
  display: flex;
  justify-content: center;
}

.story-img-wrap img {
  max-width: 180px;
}

.offer-showcase {
  margin-top: 28px;
  text-align: center;
}

.offer-showcase h2 {
  margin: 0 0 16px;
}

.offer-thumbs {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 14px;
  max-width: 680px;
  margin: 0 auto 20px;
}

.offer-thumbs img {
  width: 100%;
  max-height: 140px;
  border-radius: 10px;
  border: 1px solid var(--bb-border);
  background: #ffffff;
}

.shop-now-btn {
  display: inline-block;
  padding: 12px 34px;
  font-weight: 700;
}

@media (max-width: 640px) {
  .pillars-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .story-card {
    grid-template-columns: 1fr;
  }
}
</style>
