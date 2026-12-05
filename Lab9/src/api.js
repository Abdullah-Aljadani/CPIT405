// Spoonacular API helpers
// Get a free key from https://spoonacular.com/food-api/console#Profile
export const API_KEY = "2b4b568c3d724fb992bfaece2c395dd8";

const BASE_URL = "https://api.spoonacular.com";

// Turns a failed response into a readable error message
async function handleResponse(res) {
  if (res.ok) return res.json();
  if (res.status === 401) throw new Error("Invalid API key. Check your Spoonacular API key.");
  if (res.status === 402) throw new Error("Daily API quota reached. Try again tomorrow.");
  if (res.status === 404) throw new Error("Recipe not found.");
  throw new Error(`Request failed (${res.status}).`);
}

// GET /recipes/complexSearch?query=...
export async function searchRecipes(query, signal) {
  const params = new URLSearchParams({
    apiKey: API_KEY,
    query,
    number: "12",
  });
  const res = await fetch(`${BASE_URL}/recipes/complexSearch?${params}`, { signal });
  return handleResponse(res);
}

// GET /recipes/{id}/information
export async function getRecipeInformation(id, signal) {
  const params = new URLSearchParams({ apiKey: API_KEY });
  const res = await fetch(
    `${BASE_URL}/recipes/${encodeURIComponent(id)}/information?${params}`,
    { signal }
  );
  return handleResponse(res);
}
