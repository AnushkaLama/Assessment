<?php
include_once '../includes/header.php';
check_login();
?>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; gap:20px">
        <h2 style="margin:0">Active Borrows 📚</h2>
        <div style="flex:1; max-width:400px">
            <input type="text" id="borrows_search" placeholder="Search student name, email or book..." style="width:100%; padding:10px; border-radius:8px; border:1px solid #ffe4e1">
        </div>
        <div>
            <?php
            $activeCountQuery = "SELECT COUNT(*) FROM Assessment_borrows WHERE status = 'borrowed'";
            $activeCount = $conn->query($activeCountQuery)->fetch_row()[0];
            ?>
            <span class="badge" style="background:#e3f2fd; color:#1565c0; padding:4px 10px; border-radius:15px; font-size:0.9em">
                Active: <?= $activeCount ?>
            </span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Book Title</th>
                <th>Student</th>
                <th>Borrowed Date</th>
                <?php if (is_admin()) : ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody id="borrows_table_body">
            <?php
            $sql = "SELECT b.*, bk.title 
                    FROM Assessment_borrows b 
                    JOIN Assessment_books bk ON b.book_id = bk.id 
                    WHERE b.status = 'borrowed' 
                    ORDER BY b.borrowed_at DESC";
            $res = $conn->query($sql);

            while ($r = $res->fetch_assoc()) :
            ?>
                <tr>
                    <td><strong><?= e($r['title']) ?></strong></td>
                    <td>
                        <?= e($r['student_name']) ?><br>
                        <small style="color:#666"><?= e($r['student_email']) ?></small>
                    </td>
                    <td><?= date('M d, Y H:i', strtotime($r['borrowed_at'])) ?></td>
                    <?php if (is_admin()) : ?>
                        <td>
                            <a href="return.php?book_id=<?= $r['book_id'] ?>" class="btn-delete" style="font-size:0.85em; text-decoration:none">
                                Return Book
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endwhile; ?>

            <?php if ($res->num_rows == 0) : ?>
                <tr>
                    <td colspan="<?= is_admin() ? 4 : 3 ?>" style="text-align:center; padding:30px; color:#999">
                        No active borrows found.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    document.getElementById('borrows_search').addEventListener('input', async function(e) {
        const q = e.target.value;
        const res = await fetch(`ajax.php?action=borrows_search&q=${encodeURIComponent(q)}`);
        const data = await res.text();
        document.getElementById('borrows_table_body').innerHTML = data;
    });
</script>

<?php include_once '../includes/footer.php'; ?>
