<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Escuela De Sto. Rosario</title>
  <link rel="stylesheet" href="/school-main/assets/css/pages/admin_dashboard.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <!-- Include TinyMCE -->
  <script src="tinymce_7.8.0_dev/tinymce/tinymce.min.js"></script>
  <script>
    tinymce.init({
      selector: 'textarea[name=message]',
      plugins: 'image link media code lists table',
      toolbar: 'undo redo | styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | link image media table | code',
      height: 400,
      images_upload_url: 'upload_image.php',
      automatic_uploads: true,
      skin: 'oxide',
      content_css: 'default'
    });
  </script>
</head>
<body>

<header class="header">
  <div class="header-content">
    <div class="header-title">
      <h1><i class="fas fa-user-shield"></i> Escuela De Sto. Rosario</h1>
      <h2>Admin Dashboard</h2>
    </div>
    <div class="header-actions">
      <a href="admin_login.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </div>
  </div>
</header>

<div class="dashboard-container">
  <!-- Quick Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-bullhorn"></i>
      </div>
      <div class="stat-value">24</div>
      <div class="stat-label">Active Announcements</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-users"></i>
      </div>
      <div class="stat-value">342</div>
      <div class="stat-label">Total Students</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-chalkboard-teacher"></i>
      </div>
      <div class="stat-value">28</div>
      <div class="stat-label">Teachers</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <div class="stat-value">12</div>
      <div class="stat-label">Grade Levels</div>
    </div>
  </div>

  <!-- Announcement Form -->
  <div class="card">
    <h2 class="card-title">
      <i class="fas fa-plus-circle"></i>
      Post New Announcement
    </h2>
    
    <form action="submit_announcement.php" method="POST" class="announcement-form">
      <div class="form-grid">
        <div class="form-group full-width">
          <label for="subject" class="form-label">
            <i class="fas fa-heading"></i>
            Subject
          </label>
          <input type="text" name="subject" id="subject" class="form-input" placeholder="Enter announcement subject..." required>
        </div>

        <div class="form-group full-width">
          <label for="message" class="form-label">
            <i class="fas fa-edit"></i>
            Message
          </label>
          <textarea name="message" id="message" required placeholder="Type your announcement message here..."></textarea>
        </div>

        <div class="form-group full-width">
          <label for="grades" class="form-label">
            <i class="fas fa-users-cog"></i>
            Send To (Hold Ctrl/Cmd to select multiple)
          </label>
          <div class="select-wrapper">
            <select name="grades[]" id="grades" class="form-select" multiple required>
              <option value="everyone">📢 Everyone</option>
              <optgroup label="Early Education">
                <option value="preschool">🎈 Pre-School</option>
                <option value="k1">🌟 Kinder-1</option>
                <option value="k2">⭐ Kinder-2</option>
              </optgroup>
              <optgroup label="Elementary">
                <option value="g1">📚 Grade-1</option>
                <option value="g2">📖 Grade-2</option>
                <option value="g3">📝 Grade-3</option>
                <option value="g4">✏️ Grade-4</option>
                <option value="g5">📊 Grade-5</option>
                <option value="g6">🎯 Grade-6</option>
              </optgroup>
              <optgroup label="Junior High School">
                <option value="g7">🔬 Grade-7</option>
                <option value="g8">🧮 Grade-8</option>
                <option value="g9">🌍 Grade-9</option>
                <option value="g10">🎓 Grade-10</option>
              </optgroup>
              <optgroup label="Senior High School">
                <option value="g11">🎯 Grade-11</option>
                <option value="g12">🏆 Grade-12</option>
              </optgroup>
            </select>
            <div class="select-help">
              <i class="fas fa-info-circle"></i>
              Hold Ctrl (Windows) or Cmd (Mac) to select multiple grades
            </div>
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-primary">
          <i class="fas fa-paper-plane"></i>
          Send Announcement
        </button>
        <button type="reset" class="btn-secondary">
          <i class="fas fa-undo"></i>
          Reset Form
        </button>
      </div>
    </form>
  </div>

  <!-- Quick Actions -->
  <div class="card">
    <h2 class="card-title">
      <i class="fas fa-bolt"></i>
      Quick Actions
    </h2>
    
    <div class="quick-actions-grid">
      <a href="manage_students.php" class="action-card">
        <div class="action-icon">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="action-content">
          <h3>Manage Students</h3>
          <p>View and manage student records</p>
        </div>
      </a>

      <a href="manage_teachers.php" class="action-card">
        <div class="action-icon">
          <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="action-content">
          <h3>Manage Teachers</h3>
          <p>Add or update teacher information</p>
        </div>
      </a>

      <a href="view_announcements.php" class="action-card">
        <div class="action-icon">
          <i class="fas fa-list"></i>
        </div>
        <div class="action-content">
          <h3>View Announcements</h3>
          <p>See all posted announcements</p>
        </div>
      </a>

      <a href="reports.php" class="action-card">
        <div class="action-icon">
          <i class="fas fa-chart-bar"></i>
        </div>
        <div class="action-content">
          <h3>Reports</h3>
          <p>Generate system reports</p>
        </div>
      </a>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Form submission handling
    const form = document.querySelector('.announcement-form');
    form.addEventListener('submit', function(e) {
      const submitBtn = form.querySelector('button[type="submit"]');
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
      submitBtn.disabled = true;
    });

    // Multiple select helper
    const selectElement = document.getElementById('grades');
    const selectHelp = document.querySelector('.select-help');
    
    selectElement.addEventListener('focus', function() {
      selectHelp.style.opacity = '1';
    });
    
    selectElement.addEventListener('blur', function() {
      selectHelp.style.opacity = '0.7';
    });

    // Form validation
    const subjectInput = document.getElementById('subject');
    subjectInput.addEventListener('input', function(e) {
      if (e.target.value.length > 100) {
        e.target.style.borderColor = '#dc2626';
      } else {
        e.target.style.borderColor = '#e5e7eb';
      }
    });
  });
</script>

</body>
</html>