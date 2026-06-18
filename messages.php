<?php
$page_title = "Messages Log";

$file_path = 'data/messages.json';

// Handle clear action
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    header("Location: messages.php");
    exit;
}

// Read messages
$messages = [];
if (file_exists($file_path)) {
    $json_data = file_get_contents($file_path);
    $messages = json_decode($json_data, true);
    if (is_array($messages)) {
        // Reverse array to show newest messages first
        $messages = array_reverse($messages);
    } else {
        $messages = [];
    }
}

include_once 'includes/header.php';
include_once 'includes/navbar.php';
?>

<section class="section" style="padding-top: 130px; min-height: 80vh;">
    <div class="container">
        <div class="section-header scroll-animate">
            <h2>Messages Log</h2>
            <p>Dashboard sederhana untuk memantau pesan yang dikirim melalui formulir kontak.</p>
        </div>
        
        <div class="admin-card scroll-animate">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 style="font-size: 1.4rem;"><i class="fa-solid fa-inbox" style="color: var(--primary-accent); margin-right: 8px;"></i> Daftar Pesan (<?php echo count($messages); ?>)</h3>
                
                <?php if (count($messages) > 0): ?>
                    <a href="messages.php?action=clear" class="btn btn-outline" style="border-color: #ef4444; color: #ef4444; padding: 8px 16px; font-size: 0.85rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus semua pesan? Tindakan ini tidak dapat dibatalkan.');">
                        <i class="fa-solid fa-trash-can"></i> Hapus Semua Pesan
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if (empty($messages)): ?>
                <div class="no-messages">
                    <i class="fa-regular fa-folder-open"></i>
                    <p>Belum ada pesan yang masuk.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="messages-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pengirim</th>
                                <th>Email</th>
                                <th>Subjek</th>
                                <th>Isi Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td class="msg-date"><?php echo isset($msg['created_at']) ? htmlspecialchars($msg['created_at']) : '-'; ?></td>
                                    <td class="msg-name"><?php echo htmlspecialchars($msg['name']); ?></td>
                                    <td class="msg-email"><a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>"><?php echo htmlspecialchars($msg['email']); ?></a></td>
                                    <td><strong><?php echo htmlspecialchars($msg['subject']); ?></strong></td>
                                    <td class="msg-body"><?php echo htmlspecialchars($msg['message']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include_once 'includes/footer.php';
?>
