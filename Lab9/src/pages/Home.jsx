import { useState } from "react";
import { Link } from "react-router-dom";
import { searchRecipes } from "../api";

// Search page: uses fetch with useState in response to a user event (form submit)
export default function Home({ query, setQuery, recipes, setRecipes, searched, setSearched }) {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const handleSubmit = async (event) => {
    event.preventDefault();
    const text = query.trim();
    if (!text) {
      setError("Please type something to search for.");
      return;
    }

    setLoading(true);
    setError("");
    try {
      const data = await searchRecipes(text);
      setRecipes(data.results);
      setSearched(true);
    } catch (err) {
      setError(err.message || "Something went wrong. Please try again.");
      setRecipes([]);
    } finally {
      setLoading(false);
    }
  };

  return (
    <>
      <section className="card">
        <h2>Search for recipes</h2>
        <form className="search-form" onSubmit={handleSubmit}>
          <input
            type="text"
            placeholder="e.g. pasta, chicken curry, pancakes"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            aria-label="Recipe search"
          />
          <button type="submit" disabled={loading}>
            {loading ? "Searching…" : "Search"}
          </button>
        </form>
        {error && <p className="error">{error}</p>}
      </section>

      {loading && <p className="muted center">Loading recipes…</p>}

      {!loading && searched && recipes.length === 0 && !error && (
        <p className="muted center">No recipes found. Try a different search.</p>
      )}

      {!loading && recipes.length > 0 && (
        <section className="grid">
          {recipes.map((recipe) => (
            <Link to={`/recipe/${recipe.id}`} className="recipe-card" key={recipe.id}>
              <img src={recipe.image} alt={recipe.title} loading="lazy" />
              <h3>{recipe.title}</h3>
            </Link>
          ))}
        </section>
      )}
    </>
  );
}
