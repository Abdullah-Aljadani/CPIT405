import { Link } from "react-router-dom";

export default function About() {
  return (
    <section className="card about">
      <h2>About Us</h2>
      <p>
        <strong>Link Shrinker</strong> is a small React application built for
        CPIT405 (Lab 8). It turns long, messy URLs into short links that are
        easy to share.
      </p>

      <h3>Features</h3>
      <ul>
        <li>Shorten any http/https URL with a random 6-character code.</li>
        <li>Create custom short URLs with your own alias.</li>
        <li>Copy links to the clipboard with one click.</li>
        <li>Short links redirect to the original URL.</li>
      </ul>

      <h3>Built with</h3>
      <ul>
        <li>
          <code>useState</code> for state management
        </li>
        <li>Event handlers for form input, submit, copy and delete</li>
        <li>React Router for navigation between pages</li>
      </ul>

      <Link to="/" className="button-link">
        ← Back to the shortener
      </Link>
    </section>
  );
}
