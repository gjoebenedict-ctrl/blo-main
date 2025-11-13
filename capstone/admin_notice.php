<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "connection.php";

// 🔒 ADMIN ACCESS ONLY
if (!isset($_SESSION['employee_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

/* ---------- Optional: mini user header data ---------- */
$employee = ['full_name' => 'Guest User', 'profile_picture' => 'default-profile.png'];
if (isset($_SESSION['employee_id'])) {
  if ($stmt = $conn->prepare("SELECT full_name, profile_picture FROM employees WHERE employee_id=?")) {
    $stmt->bind_param("i", $_SESSION['employee_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) $employee = $res->fetch_assoc();
    $stmt->close();
  }
}

/* ---------- helpers ---------- */
function post($k, $d=''){ return isset($_POST[$k]) ? trim($_POST[$k]) : $d; }
function iget($k){ return isset($_GET[$k]) ? (int)$_GET[$k] : null; }
function back_here(){ header("Location: ".$_SERVER['PHP_SELF']); exit; }

/* =========================================================
   INSERT / UPDATE
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  /* === WSUA ===
     Table: wsua(content_id AI, content_title, content_description, content_subdesc, created DATETIME)
     If your column is spelled content_subdec, replace below occurrences of content_subdesc with content_subdec.
  */
  if (isset($_POST['wsua_submit'])) {
    $id    = post('wsua_id') !== '' ? (int)post('wsua_id') : null;
    $title = post('content_title');
    $desc  = post('content_description');
    $subd  = post('content_subdesc'); // change to 'content_subdec' if that is your schema

    if ($id) {
      $stmt = $conn->prepare("UPDATE wsua SET content_title=?, content_description=?, content_subdesc=? WHERE content_id=?");
      $stmt->bind_param("sssi", $title, $desc, $subd, $id);
      $stmt->execute(); $stmt->close();
    } else {
      $stmt = $conn->prepare("INSERT INTO wsua (content_title, content_description, content_subdesc, created) VALUES (?, ?, ?, NOW())");
      $stmt->bind_param("sss", $title, $desc, $subd);
      $stmt->execute(); $stmt->close();
    }
    back_here();
  }

  /* === PRACTICE AREAS ===
     Table: practice(practice_id AI, title, description, image BLOB, alt_text, pr_created DATETIME)
  */
  if (isset($_POST['pa_submit'])) {
    $id    = post('practice_id') !== '' ? (int)post('practice_id') : null;
    $title = post('practice_title');
    $desc  = post('practice_description');
    $alt   = post('practice_alt_text');

    $hasFile = isset($_FILES['practice_image']) && $_FILES['practice_image']['error'] === UPLOAD_ERR_OK;

    if ($id) {
      if ($hasFile) {
        $blob = file_get_contents($_FILES['practice_image']['tmp_name']);
        $stmt = $conn->prepare("UPDATE practice SET title=?, description=?, image=?, alt_text=? WHERE practice_id=?");
        $null = NULL;
        $stmt->bind_param("ssbsi", $title, $desc, $null, $alt, $id);
        $stmt->send_long_data(2, $blob);
        $stmt->execute(); $stmt->close();
      } else {
        $stmt = $conn->prepare("UPDATE practice SET title=?, description=?, alt_text=? WHERE practice_id=?");
        $stmt->bind_param("sssi", $title, $desc, $alt, $id);
        $stmt->execute(); $stmt->close();
      }
    } else {
      if ($hasFile) {
        $blob = file_get_contents($_FILES['practice_image']['tmp_name']);
        $stmt = $conn->prepare("INSERT INTO practice (title, description, image, alt_text, pr_created) VALUES (?, ?, ?, ?, NOW())");
        $null = NULL;
        $stmt->bind_param("ssbs", $title, $desc, $null, $alt);
        $stmt->send_long_data(2, $blob);
        $stmt->execute(); $stmt->close();
      } else {
        $stmt = $conn->prepare("INSERT INTO practice (title, description, image, alt_text, pr_created) VALUES (?, ?, NULL, ?, NOW())");
        $stmt->bind_param("sss", $title, $desc, $alt);
        $stmt->execute(); $stmt->close();
      }
    }
    back_here();
  }

  /* === NEWS & UPDATES ===
     Table: `update`(update_id AI, title, description, date DATETIME)
  */
  if (isset($_POST['news_submit'])) {
    $id    = post('news_id') !== '' ? (int)post('news_id') : null;
    $title = post('news_title');
    $desc  = post('news_description');

    if ($id) {
      $stmt = $conn->prepare("UPDATE `update` SET title=?, description=? WHERE update_id=?");
      $stmt->bind_param("ssi", $title, $desc, $id);
      $stmt->execute(); $stmt->close();
    } else {
      $stmt = $conn->prepare("INSERT INTO `update` (title, description, date) VALUES (?, ?, NOW())");
      $stmt->bind_param("ss", $title, $desc);
      $stmt->execute(); $stmt->close();
    }
    back_here();
  }
}

/* =========================================================
   DELETE
   ========================================================= */
if ($id = iget('delete_wsua')) {
  $stmt = $conn->prepare("DELETE FROM wsua WHERE content_id=?");
  $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close(); back_here();
}
if ($id = iget('delete_practice')) {
  $stmt = $conn->prepare("DELETE FROM practice WHERE practice_id=?");
  $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close(); back_here();
}
if ($id = iget('delete_news')) {
  $stmt = $conn->prepare("DELETE FROM `update` WHERE update_id=?");
  $stmt->bind_param("i", $id); $stmt->execute(); $stmt->close(); back_here();
}

/* =========================================================
   EDIT (fetch row)
   ========================================================= */
$edit_wsua = null;
if ($id = iget('edit_wsua')) {
  $stmt = $conn->prepare("SELECT * FROM wsua WHERE content_id=?");
  $stmt->bind_param("i", $id); $stmt->execute();
  $r = $stmt->get_result(); $edit_wsua = $r? $r->fetch_assoc() : null; $stmt->close();
}

$edit_pa = null;
if ($id = iget('edit_practice')) {
  $stmt = $conn->prepare("SELECT practice_id, title, description, alt_text FROM practice WHERE practice_id=?");
  $stmt->bind_param("i", $id); $stmt->execute();
  $r = $stmt->get_result(); $edit_pa = $r? $r->fetch_assoc() : null; $stmt->close();
}

$edit_news = null;
if ($id = iget('edit_news')) {
  $stmt = $conn->prepare("SELECT * FROM `update` WHERE update_id=?");
  $stmt->bind_param("i", $id); $stmt->execute();
  $r = $stmt->get_result(); $edit_news = $r? $r->fetch_assoc() : null; $stmt->close();
}

/* =========================================================
   LISTS
   ========================================================= */
$wsua_rows = $conn->query("SELECT * FROM wsua ORDER BY created DESC");
$pa_rows   = $conn->query("SELECT practice_id, title, description, alt_text, image, pr_created FROM practice ORDER BY pr_created DESC");
$news_rows = $conn->query("SELECT * FROM `update` ORDER BY date DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Homepage Update</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Styles -->
  <link rel="stylesheet" href="sidebarextra.css" />
  <link rel="stylesheet" href="homepage-update.css">

  <style>
    /* small helper for blob thumbnails in table */
    .hp-thumb{ width:56px;height:56px;object-fit:cover;border-radius:8px;display:block;border:1px solid var(--hp-accent); }
  </style>
</head>
<body>
  <?php include 'sidebar_admin.php'?>
  <main class="hp-admin">
    <div class="hp-shell">

      <!-- ===================== WHAT SETS US APART ===================== -->
      <div class="hp-section">
        <div class="hp-section-label"><i class="fa-solid fa-star"></i> What Sets Us Apart</div>
        <div class="hp-card">
          <form class="hp-form" id="wsua-form" method="post" novalidate>
            <input type="hidden" name="wsua_id" value="<?= htmlspecialchars($edit_wsua['content_id'] ?? '') ?>">
            <div class="hp-row">
              <input class="hp-input" name="content_title" placeholder="Title" required
                     value="<?= htmlspecialchars($edit_wsua['content_title'] ?? '') ?>">
              <textarea class="hp-textarea" name="content_description" placeholder="Description" rows="3" required><?= htmlspecialchars($edit_wsua['content_description'] ?? '') ?></textarea>
              <textarea class="hp-textarea" name="content_subdesc" placeholder="Sub Description" rows="3"><?= htmlspecialchars($edit_wsua['content_subdesc'] ?? '') ?></textarea>
            </div>
            <div class="hp-actions">
              <button type="button" class="hp-btn ghost" id="wsua-clear"><i class="fa-solid fa-eraser"></i> Clear</button>
              <button type="submit" class="hp-btn primary" name="wsua_submit" value="1" id="wsua-insert">
                <i class="fa-solid fa-floppy-disk"></i> <?= $edit_wsua ? 'Update' : 'Insert' ?>
              </button>
            </div>
          </form>

          <div class="hp-table-wrap">
            <div class="hp-table-scroller">
              <table class="hp-table" id="wsua-table">
                <thead>
                  <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Sub Description</th>
                    <th>Created</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($wsua_rows && $wsua_rows->num_rows): while($r = $wsua_rows->fetch_assoc()): ?>
                    <tr>
                      <td><?= htmlspecialchars($r['content_title']) ?></td>
                      <td><?= nl2br(htmlspecialchars($r['content_description'])) ?></td>
                      <td><?= nl2br(htmlspecialchars($r['content_subdesc'])) ?></td>
                      <td><?= htmlspecialchars($r['created']) ?></td>
                      <td>
                        <div class="hp-cell-actions">
                          <a class="hp-btn ghost" href="?edit_wsua=<?= (int)$r['content_id'] ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                          <a class="hp-btn danger" href="?delete_wsua=<?= (int)$r['content_id'] ?>"><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; else: ?>
                    <tr><td colspan="5">No entries yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ===================== PRACTICE AREAS ===================== -->
      <div class="hp-section">
        <div class="hp-section-label"><i class="fa-solid fa-scale-balanced"></i> Practice Areas</div>
        <div class="hp-card">
          <form class="hp-form" id="pa-form" method="post" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="practice_id" value="<?= htmlspecialchars($edit_pa['practice_id'] ?? '') ?>">
            <div class="hp-group">
              <div class="hp-row">
                <input class="hp-input" name="practice_title" placeholder="Title" required
                       value="<?= htmlspecialchars($edit_pa['title'] ?? '') ?>">
                <textarea class="hp-textarea" name="practice_description" placeholder="Description" rows="3" required><?= htmlspecialchars($edit_pa['description'] ?? '') ?></textarea>
                <input class="hp-input" name="practice_alt_text" placeholder="Alternative Text"
                       value="<?= htmlspecialchars($edit_pa['alt_text'] ?? '') ?>">
              </div>
                      <br>
              <div class="hp-media">
                <div class="hp-avatar" id="pa-preview" aria-label="Image preview">
                  <span><i class="fa-regular fa-image"></i>&nbsp;Preview</span>
                </div>
                <div class="hp-upload">
                  <input type="file" accept="image/*" id="pa-file" class="hp-file" name="practice_image">
                  <label for="pa-file" class="hp-btn ghost" id="pa-choose"><i class="fa-solid fa-image"></i> Add Picture</label>
                  <span class="hp-note">PNG/JPG/WebP recommended • Square works best</span>
                </div>
              </div>
            </div>

            <div class="hp-actions">
              <button type="button" class="hp-btn ghost" id="pa-clear"><i class="fa-solid fa-eraser"></i> Clear</button>
              <button type="submit" class="hp-btn primary" name="pa_submit" value="1" id="pa-insert">
                <i class="fa-solid fa-floppy-disk"></i> <?= $edit_pa ? 'Update' : 'Insert' ?>
              </button>
            </div>
          </form>

          <div class="hp-table-wrap">
            <div class="hp-table-scroller">
              <table class="hp-table" id="pa-table">
                <thead>
                  <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Alternative Text</th>
                    <th>Created</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($pa_rows && $pa_rows->num_rows): while($r = $pa_rows->fetch_assoc()): ?>
                    <tr>
                      <td>
                        <?php if (!is_null($r['image'])): ?>
                          <img class="hp-thumb" src="data:image/png;base64,<?= base64_encode($r['image']) ?>" alt="<?= htmlspecialchars($r['alt_text']) ?>">
                        <?php else: ?>
                          <span class="hp-chip"><i class="fa-regular fa-image"></i> No image</span>
                        <?php endif; ?>
                      </td>
                      <td><?= htmlspecialchars($r['title']) ?></td>
                      <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
                      <td><?= htmlspecialchars($r['alt_text']) ?></td>
                      <td><?= htmlspecialchars($r['pr_created']) ?></td>
                      <td>
                        <div class="hp-cell-actions">
                          <a class="hp-btn ghost" href="?edit_practice=<?= (int)$r['practice_id'] ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                          <a class="hp-btn danger" href="?delete_practice=<?= (int)$r['practice_id'] ?>"><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; else: ?>
                    <tr><td colspan="6">No entries yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ===================== NEWS & UPDATES ===================== -->
      <div class="hp-section">
        <div class="hp-section-label"><i class="fa-solid fa-newspaper"></i> News &amp; Updates</div>
        <div class="hp-card">
          <form class="hp-form" id="news-form" method="post" novalidate>
            <input type="hidden" name="news_id" value="<?= htmlspecialchars($edit_news['update_id'] ?? '') ?>">
            <div class="hp-row">
              <input class="hp-input" name="news_title" placeholder="Title" required
                     value="<?= htmlspecialchars($edit_news['title'] ?? '') ?>">
              <textarea class="hp-textarea" name="news_description" placeholder="Description" rows="3" required><?= htmlspecialchars($edit_news['description'] ?? '') ?></textarea>
              <div></div>
            </div>
            <div class="hp-actions">
              <button type="button" class="hp-btn ghost" id="news-clear"><i class="fa-solid fa-eraser"></i> Clear</button>
              <button type="submit" class="hp-btn primary" name="news_submit" value="1" id="news-insert">
                <i class="fa-solid fa-floppy-disk"></i> <?= $edit_news ? 'Update' : 'Insert' ?>
              </button>
            </div>
          </form>

          <div class="hp-table-wrap">
            <div class="hp-table-scroller">
              <table class="hp-table" id="news-table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($news_rows && $news_rows->num_rows): while($r = $news_rows->fetch_assoc()): ?>
                    <tr>
                      <td><?= htmlspecialchars($r['date']) ?></td>
                      <td><?= htmlspecialchars($r['title']) ?></td>
                      <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
                      <td>
                        <div class="hp-cell-actions">
                          <a class="hp-btn ghost" href="?edit_news=<?= (int)$r['update_id'] ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                          <a class="hp-btn danger" href="?delete_news=<?= (int)$r['update_id'] ?>"><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                      </td>
                    </tr>
                  <?php endwhile; else: ?>
                    <tr><td colspan="4">No entries yet.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <script src="homepage-update.js"></script>
</body>
</html>
