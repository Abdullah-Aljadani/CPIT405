export default function About() {
  return (
    <section className="card">
      <h2>About Recipe Finder</h2>
      <p>
        Recipe Finder lets you search thousands of recipes and view their ingredients,
        step-by-step instructions and images. Data comes from the{" "}
        <a href="https://spoonacular.com/food-api" target="_blank" rel="noreferrer">
          Spoonacular API
        </a>
        .
      </p>
      <h3>What this lab shows</h3>
      <ul>
        <li><strong>useState</strong> – holds the search text, results, loading and error state.</li>
        <li><strong>Event handling</strong> – the search form's submit event triggers a fetch.</li>
        <li><strong>useEffect</strong> – the details page fetches the recipe when it loads.</li>
        <li><strong>React Router</strong> – navigation between Search, Recipe Details and About.</li>
      </ul>
      <p className="muted">Abdullah Aljadani · 2342239 · CPIT405</p>
    </section>
  );
}
