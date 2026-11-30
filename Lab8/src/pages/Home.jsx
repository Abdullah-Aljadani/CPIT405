import { useState } from "react";

const CHARS =
  "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
const RESERVED = ["about"];

function generateCode(existing, length = 6) {
  let code;
  do {
    code = Array.from(
      { length },
      () => CHARS[Math.floor(Math.random() * CHARS.length)]
    ).join("");
  } while (existing.has(code.toLowerCase()));
  return code;
}

function isValidUrl(value) {
  try {
    const url = new URL(value);
    return url.protocol === "http:" || url.protocol === "https:";
  } catch {
    return false;
  }
}

export default function Home({ links, onAdd, onDelete }) {
  const [longUrl, setLongUrl] = useState("");
  const [customCode, setCustomCode] = useState("");
  const [error, setError] = useState("");
  const [result, setResult] = useState(null);
  const [copied, setCopied] = useState("");

  const baseUrl = window.location.origin + "/";

  const handleSubmit = (e) => {
    e.preventDefault();
    setError("");
    setResult(null);

    let url = longUrl.trim();
    if (url && !/^https?:\/\//i.test(url)) url = "https://" + url;
    if (!isValidUrl(url)) {
      setError("Please enter a valid URL (e.g. https://example.com/page).");
      return;
    }

    const existing = new Set(links.map((l) => l.code.toLowerCase()));
    let code = customCode.trim();

    if (code) {
      if (!/^[a-zA-Z0-9_-]{3,30}$/.test(code)) {
        setError(
          "Custom alias must be 3-30 characters: letters, numbers, - or _."
        );
        return;
      }
      if (RESERVED.includes(code.toLowerCase())) {
        setError(`"${code}" is reserved. Please choose another alias.`);
        return;
      }
      if (existing.has(code.toLowerCase())) {
        setError(`The alias "${code}" is already taken.`);
        return;
      }
    } else {
      code = generateCode(existing);
    }

    const link = { code, longUrl: url, createdAt: Date.now() };
    onAdd(link);
    setResult(link);
    setLongUrl("");
    setCustomCode("");
  };

  const handleCopy = async (code) => {
    try {
      await navigator.clipboard.writeText(baseUrl + code);
      setCopied(code);
      setTimeout(() => setCopied(""), 1500);
    } catch {
      setError("Could not copy to clipboard.");
    }
  };

  const handleDelete = (code) => {
    onDelete(code);
    if (result && result.code === code) setResult(null);
  };

  return (
    <section className="home">
      <div className="card">
        <h2>Shorten a long link</h2>
        <p className="muted">
          Paste a long URL, optionally choose your own alias, and get a short,
          shareable link.
        </p>

        <form onSubmit={handleSubmit}>
          <label htmlFor="longUrl">Long URL</label>
          <input
            id="longUrl"
            type="text"
            placeholder="https://www.example.com/a/very/long/link?with=params"
            value={longUrl}
            onChange={(e) => setLongUrl(e.target.value)}
          />

          <label htmlFor="customCode">Custom alias (optional)</label>
          <div className="alias-input">
            <span className="prefix">{baseUrl}</span>
            <input
              id="customCode"
              type="text"
              placeholder="my-link"
              value={customCode}
              onChange={(e) => setCustomCode(e.target.value)}
            />
          </div>

          {error && <p className="error">{error}</p>}

          <button type="submit" disabled={!longUrl.trim()}>
            Shrink it!
          </button>
        </form>

        {result && (
          <div className="result">
            <span>Your short link:</span>
            <a href={"/" + result.code} target="_blank" rel="noreferrer">
              {baseUrl + result.code}
            </a>
            <button
              className="secondary"
              onClick={() => handleCopy(result.code)}
            >
              {copied === result.code ? "Copied!" : "Copy"}
            </button>
          </div>
        )}
      </div>

      {links.length > 0 && (
        <div className="card">
          <h2>Your links ({links.length})</h2>
          <ul className="link-list">
            {links.map((link) => (
              <li key={link.code}>
                <div className="link-info">
                  <a href={"/" + link.code} target="_blank" rel="noreferrer">
                    {baseUrl + link.code}
                  </a>
                  <span className="long" title={link.longUrl}>
                    {link.longUrl}
                  </span>
                </div>
                <div className="actions">
                  <button
                    className="secondary"
                    onClick={() => handleCopy(link.code)}
                  >
                    {copied === link.code ? "Copied!" : "Copy"}
                  </button>
                  <button
                    className="danger"
                    onClick={() => handleDelete(link.code)}
                  >
                    Delete
                  </button>
                </div>
              </li>
            ))}
          </ul>
        </div>
      )}
    </section>
  );
}
