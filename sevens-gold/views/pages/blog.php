<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Jewelry Guide & Blog</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/">Home</a></li>
                <li class="breadcrumb-item active">Blog</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Blog Section -->
<section class="blog-section">
    <div class="container">
        <?php if (!empty($posts)): ?>
        <div class="row">
            <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <article class="blog-card">
                    <div class="blog-image">
                        <a href="<?php echo SITE_URL; ?>/blog/<?php echo $post['slug']; ?>">
                            <img src="<?php echo SITE_URL; ?>/public/images/blog/<?php echo $post['featured_image'] ?: 'default-blog.jpg'; ?>" alt="<?php echo $post['title']; ?>">
                        </a>
                        <?php if ($post['category']): ?>
                        <span class="blog-category"><?php echo $post['category']; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($post['published_at'])); ?></span>
                            <span><i class="fas fa-eye"></i> <?php echo $post['view_count']; ?> views</span>
                        </div>
                        <h3><a href="<?php echo SITE_URL; ?>/blog/<?php echo $post['slug']; ?>"><?php echo $post['title']; ?></a></h3>
                        <p><?php echo substr($post['excerpt'] ?? strip_tags($post['content']), 0, 150); ?>...</p>
                        <a href="<?php echo SITE_URL; ?>/blog/<?php echo $post['slug']; ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="pagination-nav">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?php echo $currentPage === $i ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <div class="no-posts text-center py-5">
            <i class="fas fa-newspaper fa-4x mb-3" style="color: #d4af37;"></i>
            <h3>Coming Soon</h3>
            <p>Our jewelry guides and articles are on the way. Stay tuned!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Blog Categories -->
<section class="blog-categories">
    <div class="container">
        <h3>Topics</h3>
        <div class="category-tags">
            <a href="?category=care-tips" class="tag">Care Tips</a>
            <a href="?category=styling" class="tag">Styling Guide</a>
            <a href="?category=trends" class="tag">Trends</a>
            <a href="?category=gemstones" class="tag">Gemstone Guide</a>
            <a href="?category=bridal" class="tag">Bridal Tips</a>
            <a href="?category=gold" class="tag">Gold Guide</a>
        </div>
    </div>
</section>
