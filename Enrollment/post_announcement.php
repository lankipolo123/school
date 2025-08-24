<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Announcement</title>
  <style>
  </style>
<script src="tinymce_7.8.0_dev/tinymce/tinymce.min.js"></script>
<script>
tinymce.init({
  selector: 'textarea[name=message]',
  plugins: 'image link media code',
  toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | outdent indent | link image media | code',
  height: 400,
  // Optional: to allow image upload handler (we'll discuss this later)
  images_upload_url: 'upload_image.php',
  automatic_uploads: true
});
</script>

<link rel="stylesheet" href="/school-main/Assets/css/post_announcement.css">

</head>
<body>

<header>
  <h1>Escuela De Sto. Rosario</h1>
  <p>Post an Announcement</p>
</header>

<div class="center-button">
  <a href="admin_dashboard.php" class="manage-button">Back to Dashboard</a>
</div>

<div class="container">
  <h2>Send Announcement</h2>
  <form action="submit_announcement.php" method="POST">
      <label for="subject">Subject:</label>
      <input type="text" name="subject" required>

    <label for="message">Message:</label><br>
    <textarea name="message" required></textarea><br><br>


      <label for="grades">Send To:</label>
      <select name="grades[]" multiple required>
          <option value="everyone">Everyone</option>
          <option value="preschool">Pre-School</option>
          <option value="k1">Kinder-1</option>
          <option value="k2">Kinder-2</option>
          <option value="g1">Grade-1</option>
          <option value="g2">Grade-2</option>
          <option value="g3">Grade-3</option>
          <option value="g4">Grade-4</option>
          <option value="g5">Grade-5</option>
          <option value="g6">Grade-6</option>
          <option value="g7">Grade-7</option>
          <option value="g8">Grade-8</option>
          <option value="g9">Grade-9</option>
          <option value="g10">Grade-10</option>
          <option value="g11">Grade-11</option>
          <option value="g12">Grade-12</option>
      </select>

      <input type="submit" value="Send Announcement">
  </form>
</div>

</body>
</html>
