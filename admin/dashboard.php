<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header('Location: login.php');
  exit;
}

// Define constants for header
define('IN_ADMIN', true);
$page_title = "Dashboard";
$current_page = "dashboard";

require '../config/db.php';

// ---------------- PAGINATION + SEARCH ----------------

// Search filter
$search = trim($_GET['search'] ?? '');
$search_query = '';
$params = [];

if ($search !== '') {
  $search_query = "WHERE client_name LIKE :search";
  $params[':search'] = "%$search%";
}

// Pagination setup
$limit = 25;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total records
$count_sql = "SELECT COUNT(*) FROM users $search_query";
$count_stmt = $pdo->prepare($count_sql);
foreach ($params as $k => $v) {
  $count_stmt->bindValue($k, $v);
}
$count_stmt->execute();
$total_records = $count_stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Fetch users with limit
$sql = "SELECT * FROM users $search_query ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
  $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll();

// Success message
$msg = $_GET['msg'] ?? '';
?>

<?php require '../includes/header.php'; ?>

<div class="Record_updated">
  <div class="container-fluid mt-1">

    <!-- Page Title -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="Client_Forms">
          <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="mb-0"><i class="fas fa-users"></i> All Client Forms</h5>

            <!-- Search Bar -->
            <form class="d-flex mt-2 mt-md-0" method="get" action="">
              <input type="text" name="search" class="form-control me-2" 
                     placeholder="Search by name ..." 
                     value="<?= htmlspecialchars($search) ?>" style="min-width:220px;">
              <button class="btn btn-primary top_search" type="submit"><i class="fas fa-search"></i></button>
              <?php if ($search !== ''): ?>
                <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Clear</a>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Alert -->
    <?php if ($msg === 'updated'): ?>
      <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> Record updated successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php elseif ($msg === 'deleted'): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-trash"></i> Record deleted successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Data Table -->
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-primary text-dark">
              <tr>
                <th class="">Serial Number</th>
                <th>Name</th>
                <th>Father's Name</th>
                <th>City</th>
                <!-- <th>Media</th> -->
                <th>Ip Address</th>
                <th>Date</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($users)): ?>
                <tr>
                  <td colspan="8" class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-2x mb-3"></i><br>
                    No data found
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($users as $u): ?>
                  <tr>
                    <td class=""><strong>Client Number <?= $u['id'] ?></strong></td>
                    <td><?= htmlspecialchars($u['client_name']) ?></td>
                    <td><?= htmlspecialchars($u['father_name']) ?></td>
                    <td><?= htmlspecialchars($u['city']) ?></td>
                    <!-- <td>
                      <span class="badge 
                        <?= $u['video_path'] == 'video' ? 'bg-danger' : 
                            ($u['video_path'] == 'image' ? 'bg-warning text-dark' : 'bg-info') ?>">
                        <?= ucfirst($u['video_path']) ?>
                      </span>
                    </td> -->
                    <td><?= htmlspecialchars($u['ip_address']) ?></td>
                    <td><?= date('d-m-Y', strtotime($u['created_at'])) ?></td>
                    <td class="text-center">
                      <div class="btn-group" role="group">
                        <!-- <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                          <i class="fas fa-edit"></i>
                        </a> -->
                        <a href="download_pdf.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-info text-white"
                          title="Download PDF">
                          <i class="fas fa-file-pdf"></i>
                        </a>
                        <a href="delete.php?id=<?= $u['id'] ?>" 
                          onclick="return confirm('Are you sure you want to delete this record?');"
                          class="btn btn-sm btn-danger" title="Delete">
                          <i class="fas fa-trash"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center flex-wrap">

          <!-- Previous -->
          <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">&laquo; Previous</a>
          </li>

          <!-- Page Numbers -->
          <?php
          $maxLinks = 5;
          $start = max(1, $page - floor($maxLinks / 2));
          $end = min($total_pages, $start + $maxLinks - 1);
          if ($end - $start + 1 < $maxLinks) {
            $start = max(1, $end - $maxLinks + 1);
          }
          ?>
          <?php for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
              <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <!-- Next -->
          <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">Next &raquo;</a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>

  </div>
</div>

<?php require '../includes/footer.php'; ?>
