<?php
$pageTitle = 'Enquiries';
$currentPage = 'enquiries';
require_once 'includes/header.php';

// Handle status update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $conn->real_escape_string($_GET['status']);
    $conn->query("UPDATE enquiries SET status = '$status' WHERE id = $id");
    header("Location: enquiries.php?message=" . urlencode('Status updated!'));
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    $conn->query("DELETE FROM enquiries WHERE id = $deleteId");
    header("Location: enquiries.php?message=" . urlencode('Enquiry deleted!'));
    exit;
}

// Get enquiries
$filter = $_GET['filter'] ?? '';
$whereClause = $filter ? "WHERE e.status = '$filter'" : "";
$enquiries = $conn->query("SELECT e.*, p.name as product_name FROM enquiries e 
    LEFT JOIN products p ON e.product_id = p.id 
    $whereClause
    ORDER BY e.created_at DESC");

$message = $_GET['message'] ?? '';

// View single enquiry
$viewId = isset($_GET['view']) ? (int)$_GET['view'] : 0;
$viewEnquiry = null;
if ($viewId) {
    $viewEnquiry = $conn->query("SELECT e.*, p.name as product_name FROM enquiries e 
        LEFT JOIN products p ON e.product_id = p.id 
        WHERE e.id = $viewId")->fetch_assoc();
    
    // Mark as read
    if ($viewEnquiry && $viewEnquiry['status'] == 'new') {
        $conn->query("UPDATE enquiries SET status = 'read' WHERE id = $viewId");
    }
}
?>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($viewEnquiry): ?>
<!-- View Enquiry -->
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Enquiry Details</h5>
        <a href="enquiries.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Back</a>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <table class="table">
                <tr>
                    <th width="150">Name</th>
                    <td><?php echo htmlspecialchars($viewEnquiry['name']); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><a href="mailto:<?php echo $viewEnquiry['email']; ?>"><?php echo htmlspecialchars($viewEnquiry['email']); ?></a></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><a href="tel:<?php echo $viewEnquiry['phone']; ?>"><?php echo htmlspecialchars($viewEnquiry['phone']); ?></a></td>
                </tr>
                <tr>
                    <th>Product</th>
                    <td><?php echo htmlspecialchars($viewEnquiry['product_name'] ?? 'General Enquiry'); ?></td>
                </tr>
                <tr>
                    <th>Date</th>
                    <td><?php echo date('F d, Y h:i A', strtotime($viewEnquiry['created_at'])); ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge bg-<?php echo $viewEnquiry['status'] == 'new' ? 'warning' : ($viewEnquiry['status'] == 'read' ? 'info' : 'success'); ?>">
                            <?php echo ucfirst($viewEnquiry['status']); ?>
                        </span>
                    </td>
                </tr>
            </table>
        </div>
        <div class="col-md-6">
            <div class="bg-light rounded p-4">
                <h6>Message</h6>
                <p class="mb-0"><?php echo nl2br(htmlspecialchars($viewEnquiry['message'] ?: 'No message provided')); ?></p>
            </div>
        </div>
    </div>
    
    <hr>
    
    <div class="d-flex gap-2">
        <a href="mailto:<?php echo $viewEnquiry['email']; ?>" class="btn btn-primary">
            <i class="fas fa-reply me-2"></i>Reply via Email
        </a>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $viewEnquiry['phone']); ?>" class="btn btn-success" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>WhatsApp
        </a>
        <a href="enquiries.php?id=<?php echo $viewEnquiry['id']; ?>&status=replied" class="btn btn-outline-success">
            <i class="fas fa-check me-2"></i>Mark as Replied
        </a>
        <a href="enquiries.php?delete=<?php echo $viewEnquiry['id']; ?>" class="btn btn-outline-danger" onclick="return confirmDelete()">
            <i class="fas fa-trash me-2"></i>Delete
        </a>
    </div>
</div>

<?php else: ?>
<!-- Enquiries List -->
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">All Enquiries</h5>
        <div class="btn-group">
            <a href="enquiries.php" class="btn btn-outline-secondary <?php echo !$filter ? 'active' : ''; ?>">All</a>
            <a href="enquiries.php?filter=new" class="btn btn-outline-warning <?php echo $filter == 'new' ? 'active' : ''; ?>">New</a>
            <a href="enquiries.php?filter=read" class="btn btn-outline-info <?php echo $filter == 'read' ? 'active' : ''; ?>">Read</a>
            <a href="enquiries.php?filter=replied" class="btn btn-outline-success <?php echo $filter == 'replied' ? 'active' : ''; ?>">Replied</a>
        </div>
    </div>
    
    <?php if ($enquiries->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($e = $enquiries->fetch_assoc()): ?>
                <tr class="<?php echo $e['status'] == 'new' ? 'table-warning' : ''; ?>">
                    <td><strong><?php echo htmlspecialchars($e['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($e['email']); ?></td>
                    <td><?php echo htmlspecialchars($e['phone']); ?></td>
                    <td><?php echo htmlspecialchars($e['product_name'] ?? 'General'); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $e['status'] == 'new' ? 'warning' : ($e['status'] == 'read' ? 'info' : 'success'); ?>">
                            <?php echo ucfirst($e['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($e['created_at'])); ?></td>
                    <td>
                        <a href="enquiries.php?view=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="enquiries.php?delete=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete()">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
        <h5>No enquiries found</h5>
        <p class="text-muted">Enquiries from customers will appear here</p>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
