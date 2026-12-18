<section class="projects-hero">

    <div class="projects-hero-shape"></div>

    <div class="projects-hero-image">
        <?php if (!empty($heroImage)): ?>
            <img
                src="<?= e(asset_url($heroImage)) ?>"
                alt="Smart Tech office project"
            >
        <?php endif; ?>
    </div>

    <div class="projects-container">

        <div class="projects-hero-content">

            <span class="projects-eyebrow">Our Projects</span>

            <h1>
                Real Projects,<br>
                Real Business Impact
            </h1>

            <p>
                Explore some of our recent projects and see how
                Smart Tech has helped businesses across
                Sri Lanka with reliable technology solutions.
            </p>

            <a href="<?= e(site_url('/contact-us')) ?>" class="projects-btn projects-btn-primary">
                Discuss Your Project
                <i class="ti ti-arrow-right"></i>
            </a>

        </div>

    </div>

</section>

<section class="projects-main">

    <div class="projects-container">

        <div class="projects-filters">

            <button type="button" class="projects-filter active" data-filter="all" aria-pressed="true">
                All Projects
            </button>

            <?php foreach ($categories as $category): ?>

                <button
                    type="button"
                    class="projects-filter"
                    data-filter="<?= e($category['slug']) ?>"
                    aria-pressed="false"
                >
                    <i class="ti <?= e($category['icon']) ?>"></i>
                    <?= e($category['name']) ?>
                </button>

            <?php endforeach; ?>

        </div>

        <div class="projects-list">

            <?php foreach ($projects as $project): ?>

                <article class="projects-card" data-category="<?= e($project['category_slug']) ?>">

                    <div class="projects-card-image">

                        <?php if (!empty($project['image'])): ?>
                            <img
                                src="<?= e(asset_url($project['image'])) ?>"
                                alt="<?= e($project['title']) ?>"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <i class="ti <?= e($project['icon']) ?> projects-card-placeholder"></i>
                        <?php endif; ?>

                        <span class="projects-card-category">
                            <i class="ti <?= e($project['icon']) ?>"></i>
                            <?= e($project['category']) ?>
                        </span>

                    </div>

                    <div class="projects-card-content">

                        <h3><?= e($project['title']) ?></h3>

                        <p><?= e($project['description']) ?></p>

                        <a
                            href="<?= e($project['url']) ?>"
                            class="projects-card-link"
                            aria-label="View Project: <?= e($project['title']) ?>"
                        >
                            View Project
                            <i class="ti ti-arrow-right"></i>
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <p class="projects-empty">No projects found in this category.</p>

    </div>

</section>
<section class="projects-cta-section">

    <div class="projects-container">

        <div class="projects-cta">

            <div class="projects-cta-icon">
                <i class="ti ti-device-laptop"></i>
            </div>

            <div class="projects-cta-content">
                <h2>Have a Project in Mind?</h2>
                <p>Let&rsquo;s discuss your requirements and build the right solution for your business.</p>
            </div>

            <a href="<?= e(site_url('/contact-us')) ?>" class="projects-btn projects-btn-white">
                Get in Touch
                <i class="ti ti-arrow-right"></i>
            </a>

        </div>

    </div>

</section>
