import { useState } from "react";
import Categories from "../components/Categories.jsx";
import Footer from "../components/Footer.jsx";
import Hero from "../components/Hero.jsx";
import Navbar from "../components/Navbar.jsx";
import Offers from "../components/Offers.jsx";
import RestaurantList from "../components/RestaurantList.jsx";
import { restaurants } from "../data/restaurants.js";
import "../styles/Home.css";

export default function Home() {
  const [searchTerm, setSearchTerm] = useState("");
  const [selectedCategory, setSelectedCategory] = useState("");

  return (
    <>
      <Navbar />
      <main>
        <Hero searchTerm={searchTerm} onSearch={setSearchTerm} />
        <Categories
          selectedCategory={selectedCategory}
          onSelectCategory={setSelectedCategory}
        />
        <RestaurantList
          restaurants={restaurants}
          searchTerm={searchTerm}
          selectedCategory={selectedCategory}
        />
        <Offers />
      </main>
      <Footer />
    </>
  );
}
