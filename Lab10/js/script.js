/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Labs 10, 11, 12 - Page behaviour
 *
 * Lab 10: dark mode, delete confirmation, table sorting
 * Labs 11/12 (Ajax): the player table is filtered and rows are deleted with XMLHttpRequest.
 *   JS event -> controllers/ApiController.php -> models -> array -> JSON or XML -> JS updates the DOM
 */

const API_URL = "../controllers/ApiController.php";
const root = document.documentElement;

// ===================== Dark mode (remembered in localStorage) =====================
const darkModeToggle = document.querySelector("#dark-mode-toggle");

function updateToggleLabel() {
	darkModeToggle.textContent = root.classList.contains("dark-mode") ? "Light mode" : "Dark mode";
}

if (darkModeToggle) {
	updateToggleLabel();
	darkModeToggle.addEventListener("click", () => {
		root.classList.toggle("dark-mode");
		localStorage.setItem("theme", root.classList.contains("dark-mode") ? "dark" : "light");
		updateToggleLabel();
	});
}

// ===================== Ajax helper =====================
// Sends a request and resolves with the parsed response as a plain JS object,
// whether the server answered in JSON or in XML.
function ajax(method, url, format, body = null) {
	return new Promise((resolve, reject) => {
		const request = new XMLHttpRequest();
		request.open(method, url);
		request.timeout = 10000;

		request.addEventListener("load", () => {
			let data;
			try {
				data = format === "xml" ? xmlToObject(request.responseXML) : JSON.parse(request.responseText);
			} catch {
				reject(new Error(`The server sent an unreadable response (HTTP ${request.status}).`));
				return;
			}
			if (request.status >= 200 && request.status < 300 && data.success) {
				resolve(data);
			} else {
				reject(new Error(data.message || `Request failed (HTTP ${request.status}).`));
			}
		});
		request.addEventListener("error", () => reject(new Error("Network error. Is Apache running?")));
		request.addEventListener("timeout", () => reject(new Error("The server took too long to answer.")));
		request.send(body);
	});
}

// Reads the XML built by ApiController (<response><success>…<players><player>…) with the DOM API
function xmlToObject(xml) {
	if (!xml || !xml.documentElement || xml.querySelector("parsererror")) {
		throw new Error("Invalid XML");
	}
	const response = xml.documentElement;
	const text = (parent, tag) => parent.querySelector(`:scope > ${tag}`)?.textContent ?? "";

	return {
		success: text(response, "success") === "true",
		message: text(response, "message"),
		total: Number(text(response, "total")),
		count: Number(text(response, "count")),
		players: [...response.querySelectorAll(":scope > players > player")].map((player) => ({
			id: Number(text(player, "id")),
			name: text(player, "name"),
			team: text(player, "team"),
			points: text(player, "points"),
			rebounds: text(player, "rebounds"),
			assists: text(player, "assists"),
		})),
	};
}

// ===================== Player table =====================
const table = document.querySelector("#player-stats");

if (table) {
	const playerRows = table.querySelector("#player-rows");
	const headers = [...table.querySelectorAll("thead th")];
	const filtersForm = document.querySelector(".table-filters");
	const searchInput = document.querySelector("#search");
	const teamFilter = document.querySelector("#team-filter");
	const resultCount = document.querySelector("#result-count");
	const emptyMessage = document.querySelector("#empty-message");
	const clearLink = document.querySelector("#clear-filters");
	const statusMessage = document.querySelector("#ajax-status");

	let latestRequest = 0;
	let searchTimer;

	const selectedFormat = () => filtersForm.querySelector("input[name='format']:checked").value;

	function showStatus(message, isError = false) {
		statusMessage.textContent = message;
		statusMessage.classList.toggle("notice-error", isError);
		statusMessage.hidden = false;
	}

	function updateCount(shown, total) {
		resultCount.textContent = `${shown} of ${total} players`;
		emptyMessage.hidden = shown > 0;
	}

	// ----- Building rows with the DOM -----
	function createCell(text) {
		const cell = document.createElement("td");
		cell.textContent = text;
		return cell;
	}

	function createHiddenInput(name, value) {
		const input = document.createElement("input");
		input.type = "hidden";
		input.name = name;
		input.value = value;
		return input;
	}

	function createDeleteForm(player) {
		const form = document.createElement("form");
		form.className = "delete-form";
		form.action = "../controllers/PlayerController.php";
		form.method = "post";
		form.dataset.confirm = `Delete ${player.name}? Their comments will be deleted too.`;
		form.append(createHiddenInput("action", "delete"), createHiddenInput("id", player.id));

		const button = document.createElement("button");
		button.type = "submit";
		button.className = "danger-button";
		button.textContent = "Delete";
		const hiddenName = document.createElement("span");
		hiddenName.className = "sr-only";
		hiddenName.textContent = ` ${player.name}`;
		button.append(hiddenName);
		form.append(button);
		return form;
	}

	function createRow(player) {
		const row = document.createElement("tr");
		row.append(
			createCell(player.name),
			createCell(player.team),
			createCell(player.points),
			createCell(player.rebounds),
			createCell(player.assists),
		);
		const actions = document.createElement("td");
		actions.append(createDeleteForm(player));
		row.append(actions);
		return row;
	}

	// ----- Ajax: load the filtered list -----
	async function loadPlayers() {
		const search = searchInput.value.trim();
		const team = teamFilter.value;
		const format = selectedFormat();
		const params = new URLSearchParams({ action: "players", search, team, format });
		const requestId = ++latestRequest;

		resultCount.textContent = "Loading…";
		try {
			const data = await ajax("GET", `${API_URL}?${params}`, format);
			if (requestId !== latestRequest) return; // a newer search already started

			playerRows.replaceChildren(...data.players.map(createRow));
			updateCount(data.count, data.total);
			reapplySort();
			statusMessage.hidden = true;
			console.log(`Loaded ${data.count} players as ${format.toUpperCase()}`, data);

			// Keep the filters in the address bar so a reload shows the same list
			const pageParams = new URLSearchParams();
			if (search) pageParams.set("search", search);
			if (team !== "0") pageParams.set("team", team);
			history.replaceState(null, "", pageParams.size ? `?${pageParams}` : location.pathname);
			clearLink.hidden = !search && team === "0";
		} catch (error) {
			if (requestId !== latestRequest) return;
			resultCount.textContent = "";
			showStatus(`Could not load players: ${error.message}`, true);
		}
	}

	filtersForm.addEventListener("submit", (event) => {
		event.preventDefault();
		loadPlayers();
	});
	searchInput.addEventListener("input", () => {
		clearTimeout(searchTimer);
		searchTimer = setTimeout(loadPlayers, 250);
	});
	teamFilter.addEventListener("change", loadPlayers);
	filtersForm.querySelectorAll("input[name='format']").forEach((radio) => radio.addEventListener("change", loadPlayers));
	clearLink.addEventListener("click", (event) => {
		event.preventDefault();
		searchInput.value = "";
		teamFilter.value = "0";
		loadPlayers();
	});

	// ----- Ajax: delete a player and remove the row -----
	async function deletePlayer(form) {
		const row = form.closest("tr");
		const button = form.querySelector("button");
		const name = row.cells[0].textContent;
		const format = selectedFormat();
		const body = new FormData();
		body.append("action", "delete_player");
		body.append("id", form.elements.id.value);
		body.append("format", format);

		button.disabled = true;
		try {
			const data = await ajax("POST", API_URL, format, body);
			row.remove();
			updateCount(playerRows.rows.length, data.total);
			showStatus(`${name} was deleted.`);
		} catch (error) {
			button.disabled = false;
			showStatus(`Could not delete ${name}: ${error.message}`, true);
		}
	}

	// ----- Sorting by column heading (Lab 10) -----
	function cellValue(row, index, type) {
		const text = row.children[index].textContent.trim();
		return type === "number" ? parseFloat(text) || 0 : text.toLowerCase();
	}

	function sortRows(header, direction) {
		const index = headers.indexOf(header);
		const type = header.dataset.type;
		const rows = [...playerRows.rows].sort((a, b) => {
			const first = cellValue(a, index, type);
			const second = cellValue(b, index, type);
			const comparison = type === "number" ? first - second : first.localeCompare(second);
			return direction === "ascending" ? comparison : -comparison;
		});
		headers.forEach((th) => th.removeAttribute("aria-sort"));
		header.setAttribute("aria-sort", direction);
		playerRows.append(...rows);
	}

	function sortBy(header) {
		// Click the same column again to flip the direction; numbers start high-to-low
		const current = header.getAttribute("aria-sort");
		const direction = current === "descending" ? "ascending"
			: current === "ascending" ? "descending"
			: header.dataset.type === "number" ? "descending" : "ascending";
		sortRows(header, direction);
	}

	// New rows from Ajax keep the column the user sorted by
	function reapplySort() {
		const sorted = headers.find((th) => th.hasAttribute("aria-sort"));
		if (sorted) sortRows(sorted, sorted.getAttribute("aria-sort"));
	}

	headers.filter((th) => !th.classList.contains("no-sort")).forEach((header) => {
		header.tabIndex = 0;
		header.addEventListener("click", () => sortBy(header));
		header.addEventListener("keydown", (event) => {
			if (event.key === "Enter" || event.key === " ") {
				event.preventDefault();
				sortBy(header);
			}
		});
	});

	// Delete buttons in the table use Ajax (rows added later are covered too)
	playerRows.addEventListener("submit", (event) => {
		const form = event.target.closest(".delete-form");
		if (!form) return;
		event.preventDefault();
		if (confirm(form.dataset.confirm)) deletePlayer(form);
	});
}

// ===================== Other delete forms (comments page): confirm first =====================
document.addEventListener("submit", (event) => {
	const form = event.target;
	if (event.defaultPrevented || !form.dataset.confirm) return;
	if (!confirm(form.dataset.confirm)) event.preventDefault();
});
