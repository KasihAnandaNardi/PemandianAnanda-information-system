<?php $pager->setSurroundCount(2) ?>

<nav aria-label="Page navigation">
    <ul class="pagination justify-content-end mb-0">
        
        <!-- Tombol First (Awal) -->
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="First">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">first_page</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getPrevious() ?>" aria-label="Previous">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">chevron_left</span>
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled">
                <span class="page-link">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">first_page</span>
                </span>
            </li>
            <li class="page-item disabled">
                <span class="page-link">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">chevron_left</span>
                </span>
            </li>
        <?php endif ?>

        <!-- Nomor Halaman -->
        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <!-- Tombol Next (Lanjut) -->
        <?php if ($pager->hasNext()) : ?>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getNext() ?>" aria-label="Next">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">chevron_right</span>
                </a>
            </li>
            <li class="page-item">
                <a class="page-link" href="<?= $pager->getLast() ?>" aria-label="Last">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">last_page</span>
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled">
                <span class="page-link">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">chevron_right</span>
                </span>
            </li>
            <li class="page-item disabled">
                <span class="page-link">
                    <span class="material-symbols-rounded align-middle" style="font-size: 18px;">last_page</span>
                </span>
            </li>
        <?php endif ?>
    </ul>
</nav>