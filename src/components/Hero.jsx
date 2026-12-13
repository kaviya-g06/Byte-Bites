export default function Hero({ searchTerm, onSearch }) {
  return (
    <section className="hero">
      <div className="hero-glow" aria-hidden="true" />
      <div className="hero-content page-shell">
        <div className="hero-copy">
          <p className="eyebrow">
            <span className="eyebrow-dot" />
            GOOD FOOD. GOOD MOOD.
          </p>
          <h1>
            Discover the Best
            <br />
            Food <span>Near You</span>
          </h1>
          <p className="hero-description">
            From your favorite comfort food to something new, the good stuff is
            just a few taps away.
          </p>
          <form
            className="search-bar"
            role="search"
            onSubmit={(event) => event.preventDefault()}
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="10.8" cy="10.8" r="6.8" />
              <path d="m16 16 4.2 4.2" />
            </svg>
            <input
              aria-label="Search restaurants or food"
              type="search"
              placeholder="Search restaurants or food..."
              value={searchTerm}
              onChange={(event) => onSearch(event.target.value)}
            />
            <button type="submit">Find food</button>
          </form>
          <p className="hero-footnote">
            <span aria-hidden="true">✦</span> Fresh picks, delivered with love
          </p>
        </div>
        <div className="hero-art" aria-label="A delicious meal ready to enjoy">
          <div className="hero-image-frame">
            <img
              src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1000&q=90"
              alt="Colorful fresh meal in a bowl"
            />
          </div>
          <div className="hero-sticker">
            <span>GOOD</span>
            <strong>food</strong>
            <span>HAPPY YOU</span>
          </div>
          <div className="hero-delivery-pill">
            <span aria-hidden="true">🛵</span>
            <span>
              <strong>At your door</strong>
              <small>in about 30 mins</small>
            </span>
          </div>
        </div>
      </div>
      <div className="hero-bottom-shape" aria-hidden="true" />
    </section>
  );
}
