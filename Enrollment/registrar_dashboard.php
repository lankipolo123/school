<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Dashboard - Escuela De Sto. Rosario</title>
    <link rel="stylesheet" href="/school-main/assets/css/pages/registrar_dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="header-content">
        <div class="header-title">
            <h1><i class="fas fa-clipboard-list"></i> Escuela De Sto. Rosario</h1>
            <h2>Registrar Dashboard</h2>
        </div>
        <div class="header-actions">
            <a href="add_student.php" class="manage-button"><i class="fas fa-user-plus"></i> Add Student</a>
            <a href="bulk_import.php" class="manage-button"><i class="fas fa-file-import"></i> Bulk Import</a>
            <a href="registrar_login.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>
</header>

<main class="dashboard-container">

    <!-- Statistics -->
    <section class="stats-grid">
        <?php 
        $stats = [
            ['icon' => 'fas fa-users', 'value' => 342, 'label' => 'Total Enrolled Students'],
            ['icon' => 'fas fa-user-check', 'value' => 298, 'label' => 'Activated Accounts'],
            ['icon' => 'fas fa-user-clock', 'value' => 44, 'label' => 'Pending Activation'],
            ['icon' => 'fas fa-graduation-cap', 'value' => 12, 'label' => 'Grade Levels']
        ];
        foreach ($stats as $stat): ?>
        <div class="stat-card">
            <div class="stat-icon"><i class="<?= $stat['icon'] ?>"></i></div>
            <div class="stat-value"><?= $stat['value'] ?></div>
            <div class="stat-label"><?= $stat['label'] ?></div>
        </div>
        <?php endforeach; ?>
    </section>

    <!-- Filter & Search -->
    <section class="card filter-card">
        <h2 class="card-title"><i class="fas fa-filter"></i> Filter & Search Students</h2>
        <form method="GET" action="" class="filter-form">
            <div class="form-grid">
                <!-- Grade Filter -->
                <div class="form-group">
                    <label for="grade_filter"><i class="fas fa-layer-group"></i> Grade Level</label>
                    <select name="grade_filter" id="grade_filter" class="form-select" onchange="this.form.submit()">
                        <option value="">All Grades</option>
                        <!-- Add dynamic options here -->
                    </select>
                </div>
                <!-- Status Filter -->
                <div class="form-group">
                    <label for="status_filter"><i class="fas fa-toggle-on"></i> Account Status</label>
                    <select name="status_filter" id="status_filter" class="form-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="activated">Activated</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <!-- Search -->
                <div class="form-group">
                    <label for="search"><i class="fas fa-search"></i> Search Student</label>
                    <input type="text" name="search" id="search" class="form-input" placeholder="Enter student name..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Search & Filter</button>
                <a href="?" class="btn-secondary"><i class="fas fa-undo"></i> Reset</a>
                <button type="button" class="btn-export" onclick="exportToCSV()"><i class="fas fa-download"></i> Export CSV</button>
            </div>
        </form>
    </section>

    <!-- Students Table -->
    <section class="card students-table-card">
        <div class="card-header">
            <h2 class="card-title"><i class="fas fa-table"></i> Registered Students</h2>
            <div class="table-actions">
                <button class="btn-small btn-primary" onclick="selectAll()"><i class="fas fa-check-square"></i> Select All</button>
                <button class="btn-small btn-secondary" onclick="bulkActivate()"><i class="fas fa-user-check"></i> Bulk Activate</button>
            </div>
        </div>

        <div class="table-container">
            <table class="data-table" id="studentsTable">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()"></th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Grade Level</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td><input type="checkbox" class="student-checkbox" value="<?= $student['id'] ?>"></td>
                        <td><?= $student['id'] ?></td>
                        <td>
                            <div class="name-with-avatar">
                                <div class="avatar"><?= strtoupper(substr($student['name'], 0, 1)) ?></div>
                                <?= $student['name'] ?>
                            </div>
                        </td>
                        <td><?= $student['grade'] ?></td>
                        <td><?= $student['email'] ?></td>
                        <td>
                            <span class="status-badge <?= $student['activated'] ? 'status-active' : 'status-pending' ?>">
                                <i class="fas <?= $student['activated'] ? 'fa-check-circle' : 'fa-clock' ?>"></i>
                                <?= $student['activated'] ? 'Activated' : 'Pending' ?>
                            </span>
                        </td>
                        <td class="action-buttons">
                            <a href="edit_student.php?id=<?= $student['id'] ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
                            <a href="view_student.php?id=<?= $student['id'] ?>" class="btn-action btn-view"><i class="fas fa-eye"></i></a>
                            <?php if (!$student['activated']): ?>
                            <button onclick="activateStudent('<?= $student['id'] ?>')" class="btn-action btn-activate"><i class="fas fa-user-check"></i></button>
                            <?php endif; ?>
                            <button onclick="deleteStudent('<?= $student['id'] ?>')" class="btn-action btn-delete"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <button class="pagination-btn"><i class="fas fa-chevron-left"></i> Previous</button>
            <span class="pagination-info">Showing 1-5 of 342 students</span>
            <button class="pagination-btn">Next <i class="fas fa-chevron-right"></i></button>
        </div>
    </section>

    <!-- Quick Actions -->
    <section class="card quick-actions-card">
        <h2 class="card-title"><i class="fas fa-bolt"></i> Quick Actions</h2>
        <div class="quick-actions-grid">
            <a href="generate_reports.php" class="action-card"><i class="fas fa-chart-bar"></i> Generate Reports</a>
            <a href="bulk_email.php" class="action-card"><i class="fas fa-envelope-bulk"></i> Bulk Email</a>
            <a href="grade_management.php" class="action-card"><i class="fas fa-layer-group"></i> Grade Management</a>
            <a href="backup_data.php" class="action-card"><i class="fas fa-database"></i> Backup Data</a>
        </div>
    </section>

</main>

<!-- Student Modal -->
<div id="studentModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-user"></i> Student Details</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <div class="modal-body"></div>
    </div>
</div>

<script src="/school-main/assets/js/registrar_dashboard.js"></script>
</body>
</html>
