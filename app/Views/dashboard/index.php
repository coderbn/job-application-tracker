<?php use App\Core\Session; ?>
<div class="dashboard-header">
    <div>
        <h1>Dashboard</h1>
        <p>
            Welcome back, <?= htmlspecialchars(Session::get('user_name')) ?>.
            Here's an overview of your job applications.
        </p>
    </div>

    <div class="dashboard-actions">
        <a href="<?= url('/applications/create') ?>" class="button">
            + Add New Application
        </a>
        <a href="<?= url('/resumes') ?>" class="button button-secondary">
            Manage Resumes
        </a>
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <span class="stat-label">Applications</span>
        <strong><?=$stats['total'] ?></strong>
    </div>

    <div class="stat-card">
        <span class="stat-label">Interviews</span>
        <strong><?= $stats['interviews'] ?></strong>
    </div>

    <div class="stat-card">
        <span class="stat-label">Offers</span>
        <strong><?= $stats['offers'] ?></strong>
    </div>

    <div class="stat-card">
        <span class="stat-label">Rejected</span>
        <strong><?= $stats['rejected'] ?></strong>
    </div>

</div>

<div class="dashboard-grid">

    <section class="dashboard-card">
        <div class="section-header">
            <h2>Recent Applications</h2>
            <a href="<?= url('/applications') ?>">View all</a>
        </div>

        <?php if (empty($recentApplications)): ?>

            <p>You haven't added any applications yet.</p>

            <a href="<?= url('/applications/create') ?>" class="button">
                Add your first application
            </a>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Position</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($recentApplications as $application): ?>

                        <tr>
                            <td>
                                <a href="<?= url('/applications/' . $application['id']) ?>">
                                    <?= htmlspecialchars($application['company']) ?>
                                </a>
                            </td>

                            <td>
                                <?= htmlspecialchars($application['position']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($application['status_name']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    </section>

        <section class="dashboard-card">

        <div class="section-header">
            <h2>By Status</h2>
        </div>

        <?php foreach ($statusBreakdown as $status): ?>

            <div class="status-row">

                <div class="status-info">
                    <span>
                        <?= htmlspecialchars($status['name']) ?>
                    </span>

                    <strong>
                        <?= $status['count'] ?>
                    </strong>
                </div>

                <div class="status-bar">
                    <div
                        class="status-bar-fill"
                        style="width: <?= $status['percentage'] ?>%;"
                    ></div>
                </div>

            </div>

        <?php endforeach; ?>

    </section>

</div>