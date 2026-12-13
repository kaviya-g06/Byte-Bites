export default function Offers() {
  return (
    <section className="offers-section page-shell" aria-label="Special offers">
      <article className="offer-card offer-card-primary">
        <div className="offer-copy">
          <span className="offer-label">A LITTLE TREAT FROM US</span>
          <h2>Good food tastes even better with a deal.</h2>
          <p>Save up to ₹150 on your first order.</p>
          <a href="#restaurants" className="offer-link">
            Find your first feast <span aria-hidden="true">→</span>
          </a>
        </div>
        <div className="offer-art offer-art-primary" aria-hidden="true">
          <span>₹</span>
          <strong>150</strong>
          <small>OFF</small>
        </div>
        <span className="offer-spark offer-spark-one" aria-hidden="true">
          ✦
        </span>
        <span className="offer-spark offer-spark-two" aria-hidden="true">
          ✳
        </span>
      </article>
      <article className="offer-card offer-card-secondary">
        <div className="offer-copy">
          <span className="offer-label">MAKE IT A MEAL</span>
          <h2>More to share. More to love.</h2>
          <p>Free delivery on orders over ₹499.</p>
          <a href="#restaurants" className="offer-link">
            Explore restaurants <span aria-hidden="true">→</span>
          </a>
        </div>
        <div className="offer-art offer-art-secondary" aria-hidden="true">
          <span>✿</span>
          <strong>YUM!</strong>
        </div>
      </article>
    </section>
  );
}
