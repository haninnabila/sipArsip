<?php
$current = $pager->getCurrentPageNumber();
$total   = $pager->getPageCount();

$request = \Config\Services::request();
$uri = $request->getUri();
$segments = $uri->getSegments();
$group = end($segments);

$baseUrl = current_url(false);
?>

<nav aria-label="Page navigation">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <!-- Dropdown Page -->
        <div class="d-flex align-items-center">
            <span class="page-info-text">Page</span>
            <select class="page-select" onchange="window.location.href=this.value">
                <?php for ($i = 1; $i <= $total; $i++): ?>
                    <option value="<?= $baseUrl . '?page_' . $group . '=' . $i ?>" <?= $i == $current ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
            <span class="page-info-text">of <?= $total ?></span>
        </div>

        <ul class="pagination align-items-center">
            <!-- Previous -->
            <li class="page-item <?= !$pager->hasPreviousPage() ? 'disabled' : '' ?>">
                <a class="page-link prev-btn" href="<?= $pager->hasPreviousPage() ? $pager->getPreviousPage() : '#' ?>">
                    Prev
                </a>
            </li>

            <!-- Halaman 1 -->
            <?php if ($current > 3): ?>
                <li class="page-item"><a class="page-link num-btn" href="<?= $baseUrl . '?page_' . $group . '=1' ?>">1</a></li>
                <?php if ($current > 4): ?>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Halaman sekitar current -->
            <?php for ($i = max(1, $current - 2); $i <= min($total, $current + 2); $i++): ?>
                <li class="page-item <?= $i == $current ? 'active' : '' ?>">
                    <a class="page-link num-btn" href="<?= $baseUrl . '?page_' . $group . '=' . $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <!-- Halaman terakhir -->
            <?php if ($current < $total - 2): ?>
                <?php if ($current < $total - 3): ?>
                    <li class="page-item disabled"><span class="page-link">...</span></li>
                <?php endif; ?>
                <li class="page-item"><a class="page-link num-btn" href="<?= $baseUrl . '?page_' . $group . '=' . $total ?>"><?= $total ?></a></li>
            <?php endif; ?>

            <!-- Next -->
            <li class="page-item <?= !$pager->hasNextPage() ? 'disabled' : '' ?>">
                <a class="page-link next-btn" href="<?= $pager->hasNextPage() ? $pager->getNextPage() : '#' ?>">
                    Next
                </a>
            </li>
        </ul>
    </div>
</nav>