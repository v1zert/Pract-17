<?php
include 'includes/db.php';
include 'includes/header.php';
?>

<main>

  <section class="featured">
    <h2>Популярные товары</h2>
    <div class="product-list">
      <?php
      $result = $mysqli->query("SELECT * FROM products LIMIT 4");
      while ($product = $result->fetch_assoc()) {
          echo '<div class="product-card">';
          echo '<img src="images/' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '" loading="lazy">';
          echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
          echo '<p>' . htmlspecialchars($product['description']) . '</p>';
          echo '<span class="price">' . htmlspecialchars($product['price']) . ' Р</span>';
          echo '<button class="details-btn" data-name="' . htmlspecialchars($product['name']) . '" data-desc="' . htmlspecialchars($product['description']) . '" data-price="' . htmlspecialchars($product['price']) . '">Подробнее</button>';
          echo '</div>';
      }
      ?>
    </div>
  </section>
</main>


<?php include 'includes/footer.php'; ?>