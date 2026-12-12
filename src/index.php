<?php
require __DIR__ . '/bootstrap.php';
page_header('Student Portfolio & Assessment Management');
?>
<section class="hero">
  <p class="eyebrow">LEARN · DOCUMENT · IMPROVE</p>
  <h2>Your learning journey, in one place.</h2>
  <p>Keep evidence of your work, follow assessment progress, and reflect on your development.</p>
  <p><a class="button" href="register.php">Create student account</a> <a class="button secondary" href="login.php">Sign in</a></p>
</section>
<section class="grid">
  <article><h3>Portfolio</h3><p>Record projects, skills and learning evidence.</p></article>
  <article><h3>Assessments</h3><p>Review assessment titles, marks and feedback.</p></article>
  <article><h3>Progress</h3><p>Use a single dashboard to monitor learning activity.</p></article>
</section>
<?php page_footer(); ?>
