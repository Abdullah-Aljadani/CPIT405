/*
 * Name: Abdullah Aljadani
 * ID: 2342239
 * CPIT-405 Lab 11 - Exercise 3: request a PHP script in JSON format with Ajax
 * and show the result in the console
 */

const statusMessage = document.querySelector("#status");
const table = document.querySelector("#result");

function loadTable() {
	const request = new XMLHttpRequest();
	request.open("GET", "lab11-table-json.php");

	request.onload = function () {
		if (request.status !== 200) {
			console.error("Request failed:", request.status);
			statusMessage.textContent = `Request failed (HTTP ${request.status}).`;
			return;
		}

		const rows = JSON.parse(request.responseText);
		console.log("JSON from lab11-table-json.php:", request.responseText);
		console.table(rows);

		// Also show the rows on the page
		const body = table.querySelector("tbody");
		body.replaceChildren();
		rows.forEach((row) => {
			const tr = document.createElement("tr");
			[row.Name, row.Total].forEach((value) => {
				const td = document.createElement("td");
				td.textContent = value;
				tr.append(td);
			});
			body.append(tr);
		});
		table.hidden = false;
		statusMessage.textContent = `Loaded ${rows.length} rows.`;
	};

	request.onerror = function () {
		console.error("Network error");
		statusMessage.textContent = "Network error. Is Apache running?";
	};

	request.send();
}

document.querySelector("#load").addEventListener("click", loadTable);
loadTable();
