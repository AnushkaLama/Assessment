<?php
include_once '../includes/header.php';
check_login();

if (!is_admin()) {
    die("Denied");
}

if (isset($_GET['del'])) {
    $stmt = $conn->prepare("DELETE FROM Assessment_requests WHERE id = ?");
    $stmt->bind_param("i", $_GET['del']);
    $stmt->execute();
    header("Location: view_requests.php");
}
?>
<div class="card">
    <h2>User Requests 💌</h2>
    <table>
        <tr>
            <th>User</th>
            <th>Book Details</th>
            <th>Action</th>
        </tr>
        <?php
        $res = $conn->query("SELECT * FROM Assessment_requests ORDER BY id DESC");
        while ($r = $res->fetch_assoc()) : ?>
            <tr id="row-<?= $r['id'] ?>">
                <td>Guest</td>
                <td><?= e($r['title']) ?></td>
                <td>
                    <button onclick="acceptReq('<?= $r['id'] ?>','<?= e($r['title']) ?>')" class="btn-edit" id="abtn-<?= $r['id'] ?>">
                        Accept & Fetch
                    </button>
                    <a href="view_requests.php?del=<?= $r['id'] ?>" class="btn-delete">Clear</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
<script>
    async function acceptReq(id, title) {
        const btn = document.getElementById('abtn-' + id);
        btn.innerText = "...";

        const response = await fetch(`https://openlibrary.org/search.json?q=${encodeURIComponent(title)}&limit=1`);
        const data = await response.json();
        const b = (data.docs && data.docs.length > 0) ? data.docs[0] : null;

        const author = (b && b.author_name) ? b.author_name[0] : "Unknown";
        const year = (b && b.first_publish_year) ? b.first_publish_year : 0;

        const save = await fetch('ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'accept_request',
                req_id: id,
                title: title,
                author: author,
                year: year
            })
        });

        const result = await save.json();
        if (result.status === 'success') {
            document.getElementById('row-' + id).remove();
        }
    }
</script>
<?php include_once '../includes/footer.php'; ?>