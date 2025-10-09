<?php
$page_title = 'Quản lý Tours';
include 'partials/header.php';

$tours = json_decode(file_get_contents('../data/tours.json'), true);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="m-0">Danh sách Tours</h1>
    <a href="add_tour.php" class="btn btn-primary d-inline-flex align-items-center">
        <i data-feather="plus" class="me-2" style="width:20px; height:20px;"></i>
        Thêm Tour Mới
    </a>
</div>

<div class="card dashboard-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 40%;">Tên Tour</th>
                        <th>Thời gian</th>
                        <th class="text-center">Giá</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (is_array($tours) && !empty($tours)): ?>
                        <?php foreach ($tours as $tour): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($tour['name']) ?></strong></td>
                                <td><?= htmlspecialchars($tour['duration']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($tour['price']) ?></td>

                                <td class="text-center">
                                    <div class="btn-group" role="group" aria-label="Hành động">
                                        <a href="edit_tour.php?id=<?= htmlspecialchars($tour['id']) ?>"
                                            class="btn btn-sm btn-primary"
                                            title="Chỉnh sửa tour">
                                            <i data-feather="edit-2" style="width:16px; height:16px;"></i>
                                        </a>
                                        <form action="save.php" method="POST" class="d-inline-block"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa tour này không? Hành động này không thể hoàn tác.');">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars($tour['id']) ?>">
                                            <input type="hidden" name="file_type" value="tours">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Xóa tour">
                                                <i data-feather="trash-2" style="width:16px; height:16px;"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Chưa có tour nào.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>