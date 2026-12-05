import { useState, useEffect } from "react";
import { useParams, Link } from "react-router-dom";
import { getRecipeInformation } from "../api";

// The API returns instructions as HTML; convert it to plain text safely.
function htmlToText(html) {
  return new DOMParser().parseFromString(html || "", "text/html").body.textContent.trim();
}

// Details page: uses fetch with useEffect when the component loads
export default function RecipeDetails() {
  const { id } = useParams();
  const [recipe, setRecipe] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    const controller = new AbortController();
    setLoading(true);
    setError("");

    getRecipeInformation(id, controller.signal)
      .then((data) => setRecipe(data))
      .catch((err) => {
        if (err.name !== "AbortError") setError(err.message || "Could not load recipe.");
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoading(false);
      });

    // Cancel the request if the user leaves the page before it finishes
    return () => controller.abort();
  }, [id]);

  if (loading) return <p className="muted center">Loading recipe…</p>;

  if (error) {
    return (
      <div className="card">
        <p className="error">{error}</p>
        <Link to="/">← Back to search</Link>
      </div>
    );
  }

  // Prefer the step-by-step instructions; fall back to the plain instructions text
  const steps = recipe.analyzedInstructions?.[0]?.steps ?? [];
  const instructionsText = htmlToText(recipe.instructions);

  return (
    <article className="card details">
      <Link to="/" className="back">
        ← Back to search
      </Link>

      <h2>{recipe.title}</h2>

      <div className="badges">
        <span>⏱ {recipe.readyInMinutes} min</span>
        <span>🍽 {recipe.servings} servings</span>
        {recipe.vegetarian && <span>🥦 Vegetarian</span>}
        {recipe.glutenFree && <span>🌾 Gluten free</span>}
      </div>

      {recipe.image && <img className="hero" src={recipe.image} alt={recipe.title} />}

      <h3>Ingredients</h3>
      <ul className="ingredients">
        {recipe.extendedIngredients?.map((ing, i) => (
          <li key={`${ing.id}-${i}`}>{ing.original}</li>
        ))}
      </ul>

      <h3>Instructions</h3>
      {steps.length > 0 ? (
        <ol className="steps">
          {steps.map((step) => (
            <li key={step.number}>{step.step}</li>
          ))}
        </ol>
      ) : instructionsText ? (
        <p>{instructionsText}</p>
      ) : (
        <p className="muted">No instructions available for this recipe.</p>
      )}

      {recipe.sourceUrl && (
        <p className="muted">
          Source:{" "}
          <a href={recipe.sourceUrl} target="_blank" rel="noreferrer">
            {recipe.sourceName || recipe.sourceUrl}
          </a>
        </p>
      )}
    </article>
  );
}
