import RestaurantCard from "./RestaurantCard.jsx";

export default function RestaurantList({
  restaurants,
  searchTerm,
  selectedCategory,
}) {
  const normalizedSearch = searchTerm.trim().toLowerCase();
  const normalizedCategory = selectedCategory.toLowerCase();
  const filteredRestaurants = restaurants.filter((restaurant) => {
    const matchesSearch =
      !normalizedSearch ||
      [restaurant.name, restaurant.cuisine, ...restaurant.tags]
        .join(" ")
        .toLowerCase()
        .includes(normalizedSearch);
    const matchesCategory =
      !normalizedCategory || restaurant.tags.includes(normalizedCategory);

    return matchesSearch && matchesCategory;
  });

  return (
    <section
      className="restaurant-section page-shell"
      id="restaurants"
      aria-labelledby="restaurant-title"
    >
      <div className="section-heading restaurant-heading">
        <div>
          <p className="section-kicker">HANDPICKED FOR YOU</p>
          <h2 id="restaurant-title">
            {selectedCategory
              ? `${selectedCategory} favorites`
              : "Popular near you"}
          </h2>
        </div>
        <p className="restaurant-count">
          {filteredRestaurants.length} places to make you smile
        </p>
      </div>

      {filteredRestaurants.length > 0 ? (
        <div className="restaurant-grid">
          {filteredRestaurants.map((restaurant) => (
            <RestaurantCard key={restaurant.id} restaurant={restaurant} />
          ))}
        </div>
      ) : (
        <div className="empty-results">
          <span aria-hidden="true">🍽️</span>
          <h3>No bites found just yet</h3>
          <p>Try another search or choose a different category.</p>
        </div>
      )}
    </section>
  );
}
