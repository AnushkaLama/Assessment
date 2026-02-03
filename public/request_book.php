<?php
include_once '../includes/header.php';
check_login();
?>

<div class="card">
    <h2>Request a Book 📖</h2>
    <div style="display: flex; gap: 10px;">
        <input type="text" id="req_search" placeholder="Book title...">
        <button onclick="searchReq()" class="btn-add" style="width:150px;">Find</button>
    </div>
    <div id="req_results"></div>
</div>

<script>
    async function searchReq() {
        const q = document.getElementById('req_search').value;
        const response = await fetch(`https://openlibrary.org/search.json?q=${encodeURIComponent(q)}&limit=1`);
        const data = await response.json();

        let html = "<table>";
        data.docs.forEach(b => {
            const t = b.title;
            const a = (b.author_name) ? b.author_name[0] : "Unknown";

            html += `<tr>
                <td>${t} (${a})</td>
                <td>
                    <button onclick="sendReq(this,'${encodeURIComponent(t)}','${encodeURIComponent(a)}')" class="btn-edit">
                        Request 💌
                    </button>
                </td>
            </tr>`;
        });
        document.getElementById('req_results').innerHTML = html + "</table>";
    }

    async function sendReq(btn, t, a) {
        const res = await fetch('ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'save_request',
                title: decodeURIComponent(t),
                author: decodeURIComponent(a)
            })
        });

        const data = await res.json();
        if (data.status === 'success') {
            btn.innerText = "Requested";
            btn.disabled = true;
        } else {
            alert(data.message);
        }
    }
</script>

<?php include_once '../includes/footer.php'; ?>