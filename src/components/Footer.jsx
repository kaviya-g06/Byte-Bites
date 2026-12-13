export default function Footer() {
  return (
    <footer className="site-footer" id="about">
      <div className="footer-main page-shell">
        <div className="footer-brand-block">
          <a className="brand footer-brand" href="/" aria-label="FoodieHub home">
            <span className="brand-mark" aria-hidden="true">
              f
            </span>
            <span>
              foodie<span>hub</span>
            </span>
          </a>
          <p>
            Bringing the neighborhood’s
            <br />
            best bites right to your door.
          </p>
          <div className="social-links" aria-label="Social media">
            <a href="https://www.instagram.com/" aria-label="Instagram">
              ig
            </a>
            <a href="https://www.facebook.com/" aria-label="Facebook">
              f
            </a>
            <a href="https://www.linkedin.com/" aria-label="LinkedIn">
              in
            </a>
          </div>
        </div>
        <div className="footer-column">
          <h2>Explore</h2>
          <a href="/">Home</a>
          <a href="#restaurants">Restaurants</a>
          <a href="#categories">Food categories</a>
        </div>
        <div className="footer-column">
          <h2>FoodieHub</h2>
          <a href="#about">About us</a>
          <a href="mailto:hello@foodiehub.example">Contact</a>
          <a href="mailto:hello@foodiehub.example">Work with us</a>
        </div>
        <div className="footer-note">
          <span aria-hidden="true">♡</span>
          <p>Made for food lovers, delivered with love.</p>
        </div>
      </div>
      <div className="footer-bottom page-shell">
        <span>© 2025 FoodieHub. Made with love and a little extra sauce.</span>
        <a href="mailto:hello@foodiehub.example">Need a hand? Get in touch</a>
      </div>
    </footer>
  );
}
