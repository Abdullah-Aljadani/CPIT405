import { useState, useEffect } from "react";
import { Routes, Route, NavLink } from "react-router-dom";
import Home from "./pages/Home.jsx";
import About from "./pages/About.jsx";
import Redirect from "./pages/Redirect.jsx";

const STORAGE_KEY = "link-shrinker-links";

function loadLinks() {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
  } catch {
    return [];
  }
}

export default function App() {
  // App state: list of { code, longUrl, createdAt }
  const [links, setLinks] = useState(loadLinks);

  // Persist links so short URLs still work after a page refresh
  useEffect(() => {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(links));
    } catch {
      // storage unavailable: keep links in memory only
    }
  }, [links]);

  const addLink = (link) => setLinks((prev) => [link, ...prev]);
  const deleteLink = (code) =>
    setLinks((prev) => prev.filter((l) => l.code !== code));

  return (
    <div className="app">
      <header className="navbar">
        <div>
          <h1 className="logo">🔗 Link Shrinker</h1>
          <p className="student">Abdullah Aljadani · 2342239</p>
        </div>
        <nav>
          <NavLink to="/" end>
            Home
          </NavLink>
          <NavLink to="/about">About Us</NavLink>
        </nav>
      </header>

      <main>
        <Routes>
          <Route
            path="/"
            element={
              <Home links={links} onAdd={addLink} onDelete={deleteLink} />
            }
          />
          <Route path="/about" element={<About />} />
          <Route path="/:code" element={<Redirect links={links} />} />
        </Routes>
      </main>

      <footer>CPIT405 – Lab 8 · React.js</footer>
    </div>
  );
}
