const categories = [
  { name: "Biryani", icon: "🍛", color: "peach" },
  { name: "Pizza", icon: "🍕", color: "yellow" },
  { name: "Burger", icon: "🍔", color: "pink" },
  { name: "Dosa", icon: "🥞", color: "green" },
  { name: "Chinese", icon: "🥡", color: "blue" },
  { name: "Desserts", icon: "🍰", color: "lavender" },
];

export default function Categories({ selectedCategory, onSelectCategory }) {
  return (
    <section
      className="categories-section page-shell"
      id="categories"
      aria-labelledby="category-title"
    >
      <div className="section-heading category-heading">
        <div>
          <p className="section-kicker">A LITTLE SOMETHING FOR EVERY CRAVING</p>
          <h2 id="category-title">What are you craving?</h2>
        </div>
        <span className="heading-note">Pick a mood. We’ll find the food.</span>
      </div>
      <div className="category-list">
        <button
          className={`category-item category-all ${
            selectedCategory === "" ? "category-selected" : ""
          }`}
          type="button"
          onClick={() => onSelectCategory("")}
          aria-pressed={selectedCategory === ""}
        >
          <span className="category-icon">✦</span>
          <span>All food</span>
        </button>
        {categories.map((category) => (
          <button
            className={`category-item ${
              selectedCategory === category.name ? "category-selected" : ""
            }`}
            key={category.name}
            type="button"
            onClick={() =>
              onSelectCategory(
                selectedCategory === category.name ? "" : category.name,
              )
            }
            aria-pressed={selectedCategory === category.name}
          >
            <span className={`category-icon category-${category.color}`}>
              {category.icon}
            </span>
            <span>{category.name}</span>
          </button>
        ))}
      </div>
    </section>
  );
}
