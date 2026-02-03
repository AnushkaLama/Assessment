<?php
include_once '../config/db.php'; 
include_once '../includes/functions.php';

$action = $_GET['action'] ?? '';

// Handle POST actions sent as JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($action)) {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
}

switch ($action) {
    case 'search':
        $q = "%" . ($_GET['q'] ?? '') . "%";
        $status_filter = $_GET['status'] ?? '';
        $view = $_GET['view'] ?? 'list';

        // Use LEFT JOIN to easily filter by borrow status
        $sql = "SELECT b.*, ab.status as borrow_status 
                FROM Assessment_books b 
                LEFT JOIN Assessment_borrows ab ON b.id = ab.book_id AND ab.status = 'borrowed'
                WHERE b.title LIKE ?";

        $params = [$q];
        $types = "s";

        if ($status_filter === 'available') {
            $sql .= " AND ab.id IS NULL";
        } elseif ($status_filter === 'borrowed') {
            $sql .= " AND ab.id IS NOT NULL";
        }

        $sql .= " ORDER BY b.id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($r = $res->fetch_assoc()) {
            $is_borrowed = ($r['borrow_status'] === 'borrowed');
            if ($view === 'list') {
                echo "<tr>";
                echo "<td>" . e($r['title']) . "</td>";
                echo "<td>" . e($r['author']) . "</td>";
                echo "<td>" . e($r['genre']) . "</td>";
                echo "<td>" . e($r['publish_year']) . "</td>";
                echo "<td><div class='actions-cell'>";

                if ($is_borrowed) {
                    echo "<span class='badge borrowed'>Borrowed</span>";
                    if (is_admin()) {
                        echo "<a href='return.php?book_id=" . $r['id'] . "' class='btn-delete'>Return</a>";
                    }
                } else {
                    echo "<span class='badge available'>Available</span>";
                    if (is_admin()) {
                        echo "<a href='borrow.php?book_id=" . $r['id'] . "' class='btn-edit'>Borrow</a>";
                    }
                }

                echo "</div></td>";

                if (is_admin()) {
                    echo "<td><div class='actions-cell'>";
                    echo "<a href='edit.php?id=" . $r['id'] . "' class='btn-edit'>Edit</a> ";
                    echo "<a href='delete.php?id=" . $r['id'] . "' class='btn-delete' onclick=\"return confirm('Delete?')\">Del</a>";
                    echo "</div></td>";
                }

                echo "</tr>";
            } else {
                echo "<div class='book-card'>";
                echo "<div>";
                echo "<div style='display:flex; justify-content:space-between; align-items:flex-start'>";
                echo "<h3><span role='img' aria-label='book'>📖</span> " . e($r['title']) . "</h3>";

                if ($is_borrowed) {
                    echo "<span class='badge borrowed'>Borrowed</span>";
                } else {
                    echo "<span class='badge available'>Available</span>";
                }

                echo "</div>";
                echo "<div class='info-row'><strong>Author:</strong> " . e($r['author']) . "</div>";
                echo "<div class='info-row'><strong>Genre:</strong> " . e($r['genre']) . "</div>";
                echo "<div class='info-row'><strong>Year:</strong> " . e($r['publish_year']) . "</div>";
                echo "</div>";

                if (is_admin()) {
                    echo "<div class='card-actions'>";
                    if ($is_borrowed) {
                        echo "<a href='return.php?book_id=" . $r['id'] . "' class='btn-delete'>Return Book</a>";
                    } else {
                        echo "<a href='borrow.php?book_id=" . $r['id'] . "' class='btn-edit'>Borrow</a>";
                    }
                    echo "<a href='edit.php?id=" . $r['id'] . "' class='btn-edit'>Edit</a> ";
                    echo "<a href='delete.php?id=" . $r['id'] . "' class='btn-delete' onclick=\"return confirm('Delete?')\">Del</a>";
                    echo "</div>";
                }
                echo "</div>";
            }
        }
        break;

    case 'borrows_search':
        $q = isset($_GET['q']) ? "%" . $_GET['q'] . "%" : "%%";
        $sql = "SELECT b.*, bk.title FROM Assessment_borrows b 
                JOIN Assessment_books bk ON b.book_id = bk.id 
                WHERE (b.student_name LIKE ? OR b.student_email LIKE ? OR bk.title LIKE ?) 
                AND b.status = 'borrowed'
                ORDER BY b.borrowed_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $q, $q, $q);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            while ($r = $res->fetch_assoc()) {
                $borrowed_at = date('M d, Y H:i', strtotime($r['borrowed_at']));
                echo "<tr>";
                echo "<td><strong>" . e($r['title']) . "</strong></td>";
                echo "<td>" . e($r['student_name']) . "<br><small style='color:#666'>" . e($r['student_email']) . "</small></td>";
                echo "<td>$borrowed_at</td>";

                if (is_admin()) {
                    echo "<td>";
                    echo "<a href='return.php?book_id=" . $r['book_id'] . "' class='btn-delete' style='font-size:0.85em; text-decoration:none'>Return Book</a>";
                    echo "</td>";
                }
                echo "</tr>";
            }
        } else {
            $colspan = is_admin() ? 4 : 3;
            echo "<tr><td colspan='$colspan' style='text-align:center; padding:30px; color:#999'>No matching active borrows found.</td></tr>";
        }
        break;

    case 'accept_request':
        if (!is_admin()) {
            die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        }
        $data = json_decode(file_get_contents('php://input'), true);

        if (!book_exists($conn, $data['title'], $data['author'])) {
            $stmt = $conn->prepare("INSERT INTO Assessment_books (title, author, genre, publish_year) VALUES (?, ?, 'General', ?)");
            $stmt->bind_param("ssi", $data['title'], $data['author'], $data['year']);
            $stmt->execute();
        }
        $del = $conn->prepare("DELETE FROM Assessment_requests WHERE id = ?");
        $del->bind_param("i", $data['req_id']);
        $del->execute();
        echo json_encode(['status' => 'success']);
        break;

    case 'save_book':
        if (!is_admin()) {
            die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        }
        $data = json_decode(file_get_contents('php://input'), true);

        if (book_exists($conn, $data['title'], $data['author'])) {
            echo json_encode(['status' => 'error', 'message' => 'Book already exists!']);
        } else {
            $stmt = $conn->prepare("INSERT INTO Assessment_books (title, author, genre, publish_year) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $data['title'], $data['author'], $data['genre'], $data['year']);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to save book.']);
            }
        }
        break;

    case 'save_request':
        check_login();
        $data = json_decode(file_get_contents('php://input'), true);
        $title = $data['title'];
        $author = $data['author'];
        $req_text = "$title by $author";

        if (book_exists($conn, $title, $author)) {
            echo json_encode(['status' => 'error', 'message' => 'Already in Library!']);
            exit();
        }

        $check = $conn->prepare("SELECT id FROM Assessment_requests WHERE LOWER(title) = LOWER(?)");
        $check->bind_param("s", $req_text);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            echo json_encode(['status' => 'error', 'message' => 'Already requested by someone!']);
        } else {
            $stmt = $conn->prepare("INSERT INTO Assessment_requests (title) VALUES (?)");
            $stmt->bind_param("s", $req_text);

            if ($stmt->execute()) {
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to save request.']);
            }
        }
        break;

    default:
        die(json_encode(['status' => 'error', 'message' => 'Invalid action']));
}
