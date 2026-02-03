<?php
include_once '../includes/header.php';
check_login();
?>

<div class="card">
    <h2>Library Collection 📚</h2>

    <div style="display: flex; gap: 10px; margin-bottom: 20px;">
        <input type="text" id="live_search" placeholder="Search by title..." style="flex:2" aria-label="Search books by title">
        <select id="filter_status" style="flex:1" aria-label="Filter books by status">
            <option value="">All Status</option>
            <option value="available">Available</option>
            <option value="borrowed">Borrowed</option>
        </select>
    </div>

    <div class="view-toggle">
        <button onclick="toggleView('list')" id="btn-list" class="active" aria-label="Toggle list view">List View</button>
        <button onclick="toggleView('card')" id="btn-card" aria-label="Toggle card view">Card View</button>
    </div>

    <div id="list_view">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Year</th>
                    <th>Status</th>
                    <?php if (is_admin()) : ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody id="book_table_body">
                <?php
                $sql = "SELECT b.*, (SELECT status FROM Assessment_borrows WHERE book_id = b.id AND status = 'borrowed' LIMIT 1) as borrow_status 
                        FROM Assessment_books b 
                        ORDER BY b.id DESC";
                $res = $conn->query($sql);

                while ($r = $res->fetch_assoc()) :
                    $is_borrowed = ($r['borrow_status'] === 'borrowed');
                ?>
                    <tr>
                        <td><?= e($r['title']) ?></td>
                        <td><?= e($r['author']) ?></td>
                        <td><?= e($r['genre']) ?></td>
                        <td><?= e($r['publish_year']) ?></td>
                        <td>
                            <div class="actions-cell">
                                <?php if ($is_borrowed) : ?>
                                    <span class="badge borrowed">Borrowed</span>
                                    <?php if (is_admin()) : ?>
                                        <a href="return.php?book_id=<?= $r['id'] ?>" class="btn-delete">Return</a>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <span class="badge available">Available</span>
                                    <?php if (is_admin()) : ?>
                                        <a href="borrow.php?book_id=<?= $r['id'] ?>" class="btn-edit">Borrow</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php if (is_admin()) : ?>
                            <td>
                                <div class="actions-cell">
                                    <a href="edit.php?id=<?= $r['id'] ?>" class="btn-edit">Edit</a>
                                    <a href="delete.php?id=<?= $r['id'] ?>" class="btn-delete" onclick="return confirm('Delete?')">Del</a>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div id="card_view" class="hidden">
        <div id="book_grid" class="book-grid">
            <?php
            $res->data_seek(0);
            while ($r = $res->fetch_assoc()) :
                $is_borrowed = ($r['borrow_status'] === 'borrowed');
            ?>
                <div class="book-card">
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:flex-start">
                            <h3><span role="img" aria-label="book">📖</span> <?= e($r['title']) ?></h3>
                            <?php if ($is_borrowed) : ?>
                                <span class="badge borrowed">Borrowed</span>
                            <?php else : ?>
                                <span class="badge available">Available</span>
                            <?php endif; ?>
                        </div>
                        <div class="info-row"><strong>Author:</strong> <?= e($r['author']) ?></div>
                        <div class="info-row"><strong>Genre:</strong> <?= e($r['genre']) ?></div>
                        <div class="info-row"><strong>Year:</strong> <?= e($r['publish_year']) ?></div>
                    </div>
                    <?php if (is_admin()) : ?>
                        <div class="card-actions">
                            <?php if ($is_borrowed) : ?>
                                <a href="return.php?book_id=<?= $r['id'] ?>" class="btn-delete">Return Book</a>
                            <?php else : ?>
                                <a href="borrow.php?book_id=<?= $r['id'] ?>" class="btn-edit">Borrow</a>
                            <?php endif; ?>
                            <a href="edit.php?id=<?= $r['id'] ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $r['id'] ?>" class="btn-delete" onclick="return confirm('Delete?')">Del</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<script>
    let currentView = localStorage.getItem('library_view') || 'list';

    function toggleView(view) {
        // Force card view on small screens
        if (window.innerWidth <= 768) {
            view = 'card';
        }
        
        currentView = view;
        localStorage.setItem('library_view', view);
        document.getElementById('list_view').classList.toggle('hidden', view !== 'list');
        document.getElementById('card_view').classList.toggle('hidden', view !== 'card');
        
        const btnList = document.getElementById('btn-list');
        const btnCard = document.getElementById('btn-card');
        if (btnList && btnCard) {
            btnList.classList.toggle('active', view === 'list');
            btnCard.classList.toggle('active', view === 'card');
        }
        
        searchFetch();
    }

    document.addEventListener("DOMContentLoaded", () => {
        toggleView(currentView);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth <= 768 && currentView !== 'card') {
            toggleView('card');
        }
    });

    async function searchFetch() {
        const q = document.getElementById('live_search').value;
        const s = document.getElementById('filter_status').value;
        const view = localStorage.getItem('library_view') || 'list';

        const res = await fetch(`ajax.php?action=search&q=${encodeURIComponent(q)}&status=${encodeURIComponent(s)}&view=${view}`);
        const data = await res.text();

        if (view === 'list') {
            document.getElementById('book_table_body').innerHTML = data;
        } else {
            document.getElementById('book_grid').innerHTML = data;
        }
    }

    ['live_search', 'filter_status'].forEach(id => {
        document.getElementById(id).addEventListener('input', searchFetch);
    });
</script>

<?php include_once '../includes/footer.php'; ?>
