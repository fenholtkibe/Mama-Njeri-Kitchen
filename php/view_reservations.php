<?php
// Simple admin page listing all stored reservations
require "db_connect.php";

$result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservations | Mama Njeri's Kitchen</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <section>
    <div class="container">
      <div class="section-heading">
        <p class="eyebrow">Admin</p>
        <h2>Stored Reservations</h2>
        <p><a href="../html/index.html">&larr; Back to website</a></p>
      </div>
      <div class="menu-panel" style="overflow-x:auto">
        <table>
          <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Date</th><th>Guests</th><th>Meal</th><th>Requests</th><th>Submitted</th></tr>
          </thead>
          <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= e($row["id"]) ?></td>
                <td><?= e($row["full_name"]) ?></td>
                <td><?= e($row["email"]) ?></td>
                <td><?= e($row["phone"]) ?></td>
                <td><?= e($row["reservation_date"]) ?></td>
                <td><?= e($row["guests"]) ?></td>
                <td><?= e($row["preferred_meal"]) ?></td>
                <td><?= e($row["special_requests"]) ?></td>
                <td><?= e($row["created_at"]) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="9">No reservations yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</body>
</html>
<?php $conn->close(); ?>
