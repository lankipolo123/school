<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASHIER DASHBOARD - Escuela De Sto. Rosario</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/school-main/assets/css/pages/cashier_dashboard.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="header-title">
                <h1><i class="fas fa-graduation-cap"></i> Escuela De Sto. Rosario</h1>
                <h2>Cashier Dashboard</h2>
            </div>
            <div class="header-actions">
                <a href="admin_manage_fee.php" class="manage-button">
                    <i class="fas fa-cog"></i> Manage Fees
                </a>
                <a href="cashier_login.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>

    <!-- Main Dashboard -->
    <div class="dashboard-container">
        <!-- Success Message (would be shown conditionally) -->
        <!-- <div class="success">
            <i class="fas fa-check-circle"></i> Payment recorded, enrollment updated, and email sent successfully.
        </div> -->

        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-value">₱25,450.00</div>
                <div class="stat-label">Total Collections</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value">156</div>
                <div class="stat-label">Enrolled Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value">12</div>
                <div class="stat-label">Pending Payments</div>
            </div>
        </div>

        <!-- Add Payment Form -->
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-plus-circle"></i>
                Add New Payment
            </h2>
            
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Select Student</option>
                            <option value="1">Dela Cruz, Juan</option>
                            <option value="2">Santos, Maria</option>
                            <option value="3">Garcia, Pedro</option>
                            <option value="4">Reyes, Ana</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Type</label>
                        <select name="payment_type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="Enrollment Fee">Enrollment Fee</option>
                            <option value="Miscellaneous Fee">Miscellaneous Fee</option>
                            <option value="Tuition Fee">Tuition Fee</option>
                            <option value="Monthly Payment">Monthly Payment</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Amount</label>
                        <input type="number" name="amount" class="form-input" step="0.01" placeholder="0.00" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select" required>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Add Payment
                </button>
            </form>
        </div>

        <!-- Filter Section -->
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-filter"></i>
                Filter Payments
            </h2>

            <form method="GET" action="cashier_dashboard.php#filterForm" id="filterForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Grade Level</label>
                        <select name="filter_grade_level" class="form-select">
                            <option value="">All Grades</option>
                            <option value="Grade 1">Grade 1</option>
                            <option value="Grade 2">Grade 2</option>
                            <option value="Grade 3">Grade 3</option>
                            <option value="Grade 4">Grade 4</option>
                            <option value="Grade 5">Grade 5</option>
                            <option value="Grade 6">Grade 6</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Type</label>
                        <select name="filter_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="Enrollment Fee">Enrollment Fee</option>
                            <option value="Miscellaneous Fee">Miscellaneous Fee</option>
                            <option value="Tuition Fee">Tuition Fee</option>
                            <option value="Monthly Payment">Monthly Payment</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Payment Status</label>
                        <select name="filter_status" class="form-select">
                            <option value="">All Status</option>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-search"></i> Apply Filter
                    </button>
                    <a href="cashier_dashboard.php" class="btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Payment Records -->
        <div class="card">
            <h2 class="card-title">
                <i class="fas fa-table"></i>
                Payment Records
            </h2>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-calendar"></i> Date</th>
                            <th><i class="fas fa-user"></i> Student</th>
                            <th><i class="fas fa-tag"></i> Type</th>
                            <th><i class="fas fa-peso-sign"></i> Amount</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                            <th><i class="fas fa-clock"></i> Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2025-08-22</td>
                            <td>Dela Cruz, Juan</td>
                            <td>Enrollment Fee</td>
                            <td><span class="amount">₱ 2,500.00</span></td>
                            <td><span class="status-badge status-paid">Paid</span></td>
                            <td>2025-08-22 09:15:30</td>
                        </tr>
                        <tr>
                            <td>2025-08-22</td>
                            <td>Santos, Maria</td>
                            <td>Tuition Fee</td>
                            <td><span class="amount">₱ 3,200.00</span></td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td>2025-08-22 10:30:45</td>
                        </tr>
                        <tr>
                            <td>2025-08-21</td>
                            <td>Garcia, Pedro</td>
                            <td>Miscellaneous Fee</td>
                            <td><span class="amount">₱ 850.00</span></td>
                            <td><span class="status-badge status-paid">Paid</span></td>
                            <td>2025-08-21 14:22:10</td>
                        </tr>
                        <tr>
                            <td>2025-08-21</td>
                            <td>Reyes, Ana</td>
                            <td>Monthly Payment</td>
                            <td><span class="amount">₱ 1,500.00</span></td>
                            <td><span class="status-badge status-paid">Paid</span></td>
                            <td>2025-08-21 16:45:22</td>
                        </tr>
                        <tr>
                            <td>2025-08-20</td>
                            <td>Lopez, Carlos</td>
                            <td>Enrollment Fee</td>
                            <td><span class="amount">₱ 2,500.00</span></td>
                            <td><span class="status-badge status-paid">Paid</span></td>
                            <td>2025-08-20 11:30:15</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Simple form validation and UX improvements
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading state to buttons
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                        submitBtn.disabled = true;
                    }
                });
            });

            // Auto-format amount input
            const amountInput = document.querySelector('input[name="amount"]');
            if (amountInput) {
                amountInput.addEventListener('input', function(e) {
                    let value = parseFloat(e.target.value);
                    if (!isNaN(value)) {
                        e.target.value = value.toFixed(2);
                    }
                });
            }
        });
    </script>
</body>
</html>