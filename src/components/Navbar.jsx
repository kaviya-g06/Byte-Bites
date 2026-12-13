export default function Navbar() {
  return (
    <header className="site-header">
      <nav className="navbar page-shell" aria-label="Main navigation">
        <a className="brand" href="/" aria-label="FoodieHub home">
          <span className="brand-mark" aria-hidden="true">
            f
          </span>
          <span>
            foodie<span>hub</span>
          </span>
        </a>

        <div className="nav-links">
          <a className="nav-link nav-link-active" href="/">
            Home
          </a>
          <a className="nav-link" href="#restaurants">
            Restaurants
          </a>
          <a className="nav-link" href="#about">
            About
          </a>
        </div>

        <div className="nav-actions">
          <a className="login-link" href="/login">
            Log in
          </a>
          <a className="cart-button" href="/cart">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 1.9-1.4L21 8H6" />
              <circle cx="10" cy="20" r="1.2" />
              <circle cx="18" cy="20" r="1.2" />
            </svg>
            <span>Cart</span>
          </a>
        </div>
      </nav>
    </header>
  );
}
