<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2">Media Library</h1>
            <p class="text-secondary mb-0">Recently uploaded and bundled media assets available for articles.</p>
        </div>
        <a href="<?= e(url('admin/posts/create')) ?>" class="btn btn-primary">Create post</a>
    </div>
</section>

<?php if (!empty($success)): ?><div class="alert alert-success rounded-4"><?= e($success) ?></div><?php endif; ?>
<?php if (!empty($error)): ?><div class="alert alert-danger rounded-4"><?= e($error) ?></div><?php endif; ?>

<section class="admin-card p-4 mb-4">
    <form action="<?= e(url('admin/media/upload')) ?>" method="post" enctype="multipart/form-data" class="d-flex flex-column flex-md-row gap-3 align-items-md-end">
        <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
        <div class="flex-grow-1">
            <label class="form-label mb-1">Upload new media</label>
            <input type="file" name="file" class="form-control" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload file</button>
    </form>
</section>

<section class="admin-card p-4 p-lg-5">
    <div class="row g-4">
        <?php foreach (($mediaItems ?? []) as $media): ?>
            <div class="col-md-4 col-xl-3">
                <div class="surface-card p-3 h-100">
                    <img src="<?= e($media['url']) ?>" alt="<?= e($media['file_path']) ?>" class="story-image rounded-3 mb-3">
                    <div class="fw-semibold small text-break mb-2"><?= e($media['file_path']) ?></div>
                    <div class="small text-secondary mb-3"><?= e($media['type'] ?? 'file') ?></div>
                    <input type="text" class="form-control form-control-sm mb-2" readonly value="<?= e($media['file_path']) ?>" onclick="this.select()">
                    <?php if (!empty($media['deletable'])): ?>
                        <form action="<?= e(url('admin/media/delete')) ?>" method="post" onsubmit="return confirm('Delete this media file?');">
                            <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">
                            <input type="hidden" name="file_path" value="<?= e($media['file_path']) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?= render_pagination($pagination ?? []) ?>
</section>
