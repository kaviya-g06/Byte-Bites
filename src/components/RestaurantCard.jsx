export default function RestaurantCard({ restaurant }) {
  return (
    <a
      className="restaurant-card"
      href={`/restaurant/${restaurant.id}`}
      aria-label={`View ${restaurant.name}, rated ${restaurant.rating}`}
    >
      <div className="restaurant-image-wrap">
        <img
          className="restaurant-image"
          src={restaurant.image}
          alt={`${restaurant.cuisine} from ${restaurant.name}`}
          loading="lazy"
        />
        <span className="restaurant-offer">{restaurant.offer}</span>
        <button
          className="favorite-button"
          type="button"
          aria-label={`Save ${restaurant.name} to favorites`}
          onClick={(event) => event.preventDefault()}
        >
          ♡
        </button>
      </div>
      <div className="restaurant-info">
        <div className="restaurant-title-row">
          <h3>{restaurant.name}</h3>
          <span className="rating-badge">
            <span aria-hidden="true">★</span> {restaurant.rating}
          </span>
        </div>
        <p className="restaurant-cuisine">{restaurant.cuisine}</p>
        <div className="restaurant-meta">
          <span>
            <svg viewBox="0 0 20 20" aria-hidden="true">
              <circle cx="10" cy="10" r="7" />
              <path d="M10 6v4l2.5 1.5" />
            </svg>
            {restaurant.deliveryTime}
          </span>
          <i aria-hidden="true" />
          <span>{restaurant.priceForTwo}</span>
        </div>
      </div>
    </a>
  );
}
