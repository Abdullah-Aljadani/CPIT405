import { useEffect } from "react";
import { useParams, Link } from "react-router-dom";

export default function Redirect({ links }) {
  const { code } = useParams();
  const link = links.find((l) => l.code.toLowerCase() === code.toLowerCase());

  useEffect(() => {
    if (link) window.location.replace(link.longUrl);
  }, [link]);

  if (link) {
    return (
      <section className="card">
        <h2>Redirecting…</h2>
        <p className="muted">
          Taking you to <a href={link.longUrl}>{link.longUrl}</a>
        </p>
      </section>
    );
  }

  return (
    <section className="card">
      <h2>Link not found</h2>
      <p className="muted">
        The short link <code>/{code}</code> does not exist.
      </p>
      <Link to="/" className="button-link">
        ← Create a short link
      </Link>
    </section>
  );
}
