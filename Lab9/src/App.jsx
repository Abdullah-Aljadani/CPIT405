import { useState } from "react";
import { Routes, Route, NavLink, Link } from "react-router-dom";
import Home from "./pages/Home";
import RecipeDetails from "./pages/RecipeDetails";
import About from "./pages/About";

export default function App() {
  // Search state lives here so results are still shown
  // when the user comes back from a recipe's details page.
  const [query, setQuery] = useState("");
  const [recipes, setRecipes] = useState([]);
  const [searched, setSearched] = useState(false);

  return (
    <div className="app">
      <header className="navbar">
        <div>
          <h1 className="logo">🍲 Recipe Finder</h1>
          <p className="student">Abdullah Aljadani · 2342239</p>
        </div>
        <nav>
          <NavLink to="/" end>
            Search
          </NavLink>
          <NavLink to="/about">About</NavLink>
        </nav>
      </header>

      <main>
        <Routes>
          <Route
            path="/"
            element={
              <Home
                query={query}
                setQuery={setQuery}
                recipes={recipes}
                setRecipes={setRecipes}
                searched={searched}
                setSearched={setSearched}
              />
            }
          />
          <Route path="/recipe/:id" element={<RecipeDetails />} />
          <Route path="/about" element={<About />} />
          <Route
            path="*"
            element={
              <div className="card">
                <h2>Page not found</h2>
                <Link to="/">← Back to search</Link>
              </div>
            }
          />
        </Routes>
      </main>

      <footer>CPIT405 – Lab 9 · Working with APIs in React.js</footer>
    </div>
  );
}
