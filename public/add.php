<?php
include_once '../includes/header.php';
check_login();

if (!is_admin()) {
    die("Admins only.");
}
?>

<div class="card">
    <h2>Find & Add Books ✨</h2>
    <div style="display: flex; gap: 10px;">
        <input type="text" id="api_search" placeholder="Type book title...">
        <button onclick="searchAPI()" class="btn-add" style="width:150px;">Search API</button>
    </div>
    <div id="api_results"></div>
</div>

<script>
    async function searchAPI() {
        const q = document.getElementById('api_search').value;
        const resDiv = document.getElementById('api_results');
        resDiv.innerHTML = "Searching...";

        const response = await fetch(`https://openlibrary.org/search.json?q=${encodeURIComponent(q)}&limit=10`);
        const data = await response.json();

        let html = "<table>";
        data.docs.forEach(b => {
            const t = b.title;
            const a = (b.author_name) ? b.author_name[0] : "Unknown";
            const y = b.first_publish_year || 0;
            const g = (b.subject) ? b.subject[0] : "General";

            html += `<tr>
                <td><strong>${t}</strong> by ${a}</td>
                <td>
                    <button onclick="saveBook(this,'${encodeURIComponent(t)}','${encodeURIComponent(a)}',${y},'${encodeURIComponent(g)}')" class="btn-edit">
                        + Add
                    </button>
                </td>
            </tr>`;
        });
        resDiv.innerHTML = html + "</table>";
    }

    async function saveBook(btn, t, a, y, g) {
        const res = await fetch('ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'save_book',
                title: decodeURIComponent(t),
                author: decodeURIComponent(a),
                year: y,
                genre: decodeURIComponent(g)
            })
        });

        const data = await res.json();
        if (data.status === 'success') {
            btn.innerText = "Added";
            btn.disabled = true;
        } else {
            alert(data.message);
        }
    }
</script>

<?php include_once '../includes/footer.php'; ?>