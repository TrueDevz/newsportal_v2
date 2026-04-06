<?php
$isEditing = !empty($postId);
$action = $isEditing ? url('admin/posts/' . $postId . '/edit') : url('admin/posts/create');
$currentImage = $post['image'] ?? '';
?>
<section class="mb-4">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-2"><?= e($pageTitle) ?></h1>
            <p class="text-secondary mb-0">Manage article details, publication state, SEO metadata, and featured imagery.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= e(url('admin/media')) ?>" class="btn btn-outline-secondary">Open media library</a>
            <a href="<?= e(url('admin/posts')) ?>" class="btn btn-outline-primary">Back to posts</a>
        </div>
    </div>
</section>

<section class="admin-card p-4 p-lg-5">
    <form action="<?= e($action) ?>" method="post" enctype="multipart/form-data" class="row g-4">
        <input type="hidden" name="_token" value="<?= e(\Core\Session::csrfToken()) ?>">

        <div class="col-12">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control<?= !empty($errors['title']) ? ' is-invalid' : '' ?>" value="<?= e($post['title'] ?? '') ?>" required>
            <?php if (!empty($errors['title'])): ?><div class="invalid-feedback"><?= e($errors['title']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control<?= !empty($errors['slug']) ? ' is-invalid' : '' ?>" value="<?= e($post['slug'] ?? '') ?>" placeholder="auto-generated-from-title">
            <?php if (!empty($errors['slug'])): ?><div class="invalid-feedback"><?= e($errors['slug']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Featured image upload</label>
            <input type="file" name="image_upload" class="form-control<?= !empty($errors['image_upload']) ? ' is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.gif,.webp,.svg,image/*">
            <?php if (!empty($errors['image_upload'])): ?><div class="invalid-feedback"><?= e($errors['image_upload']) ?></div><?php endif; ?>
            <div class="form-text">Optional. Upload a new image or choose one from the media library below.</div>
        </div>

        <?php if ($currentImage !== ''): ?>
            <div class="col-12">
                <div class="surface-card p-3 d-inline-flex align-items-center gap-3">
                    <img src="<?= e(media_url($currentImage)) ?>" alt="Current image" width="120" class="rounded-3 object-fit-cover">
                    <div>
                        <div class="fw-semibold">Current image</div>
                        <div class="small text-secondary"><?= e($currentImage) ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (($mediaItems ?? []) !== []): ?>
            <div class="col-12">
                <label class="form-label d-block">Or choose from media library</label>
                <div class="row g-3">
                    <?php foreach ($mediaItems as $media): ?>
                        <div class="col-md-4 col-xl-3">
                            <label class="surface-card p-2 d-block h-100 cursor-pointer">
                                <input type="radio" class="form-check-input ms-2 mt-2" name="selected_image" value="<?= e($media['file_path']) ?>" <?= ($currentImage === $media['file_path']) ? 'checked' : '' ?>>
                                <img src="<?= e($media['url']) ?>" alt="<?= e($media['file_path']) ?>" class="story-image rounded-3 mt-2">
                                <div class="small text-secondary p-2 text-break"><?= e($media['file_path']) ?></div>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <input type="hidden" name="selected_image" value="<?= e($currentImage) ?>">
        <?php endif; ?>

        <div class="col-12">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="<?= e($post['subtitle'] ?? '') ?>">
        </div>

        <div class="col-12">
            <label class="form-label">Excerpt</label>
            <textarea name="excerpt" rows="3" class="form-control"><?= e($post['excerpt'] ?? '') ?></textarea>
        </div>

        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label mb-0">Content</label>
                <div class="btn-group btn-group-sm" data-editor data-target="#post-content">
                    <button type="button" class="btn btn-outline-secondary" data-wrap="<strong>" data-close="</strong>" data-placeholder="Bold text">Bold</button>
                    <button type="button" class="btn btn-outline-secondary" data-wrap="<em>" data-close="</em>" data-placeholder="Italic text">Italic</button>
                    <button type="button" class="btn btn-outline-secondary" data-block="h2" data-placeholder="Section heading">H2</button>
                    <button type="button" class="btn btn-outline-secondary" data-block="p" data-placeholder="Paragraph text">P</button>
                    <button type="button" class="btn btn-outline-secondary" data-wrap="<a href=\"#\">" data-close="</a>" data-placeholder="Link text">Link</button>
                </div>
            </div>
            <textarea id="post-content" name="content" rows="10" class="form-control<?= !empty($errors['content']) ? ' is-invalid' : '' ?>" required><?= e($post['content'] ?? '') ?></textarea>
            <?php if (!empty($errors['content'])): ?><div class="invalid-feedback"><?= e($errors['content']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select<?= !empty($errors['category_id']) ? ' is-invalid' : '' ?>" required>
                <option value="">Select category</option>
                <?php foreach (($categories ?? []) as $category): ?>
                    <option value="<?= (int) $category['id'] ?>" <?= (int) ($post['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['category_id'])): ?><div class="invalid-feedback"><?= e($errors['category_id']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label">Author</label>
            <select name="author_id" class="form-select<?= !empty($errors['author_id']) ? ' is-invalid' : '' ?>" required>
                <option value="">Select author</option>
                <?php foreach (($users ?? []) as $user): ?>
                    <option value="<?= (int) $user['id'] ?>" <?= (int) ($post['author_id'] ?? 0) === (int) $user['id'] ? 'selected' : '' ?>><?= e($user['name']) ?> (<?= e($user['role']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['author_id'])): ?><div class="invalid-feedback"><?= e($errors['author_id']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select<?= !empty($errors['status']) ? ' is-invalid' : '' ?>">
                <option value="draft" <?= ($post['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
            </select>
            <?php if (!empty($errors['status'])): ?><div class="invalid-feedback"><?= e($errors['status']) ?></div><?php endif; ?>
        </div>

        <div class="col-md-6">
            <label class="form-label">Publish date/time</label>
            <input type="text" name="published_at" class="form-control" value="<?= e($post['published_at'] ?? '') ?>" placeholder="YYYY-MM-DD HH:MM:SS">
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="is_featured" value="1" <?= !empty($post['is_featured']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_featured">Featured on homepage</label>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label">Meta title</label>
            <input type="text" name="meta_title" class="form-control" value="<?= e($post['meta_title'] ?? '') ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Keywords</label>
            <input type="text" name="keywords" class="form-control" value="<?= e($post['keywords'] ?? '') ?>" placeholder="news, politics, technology">
        </div>

        <div class="col-12">
            <label class="form-label">Meta description</label>
            <textarea name="meta_description" rows="3" class="form-control"><?= e($post['meta_description'] ?? '') ?></textarea>
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?= $isEditing ? 'Save changes' : 'Create post' ?></button>
            <a href="<?= e(url('admin/posts')) ?>" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</section>
