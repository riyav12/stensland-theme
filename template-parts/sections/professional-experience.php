<?php
/**
 * Professional Experience Block Template
 */
$experiences = get_field('experience_items');
if (!$experiences) return;
?>

<section class="professional-experience-section">
  <div class="professional-experience-container">
    
    <!-- Left Heading -->
    <div class="experience-left">
      <h2>Professional<br>Experience</h2>
    </div>

    <!-- Right Timeline -->
    <div class="experience-right">
      <?php
      $count = 0;
      foreach ($experiences as $index => $exp):
          $count++;
          $visible_attr = $count <= 3 ? '' : 'style="display:none;"';
      ?>
        <div 
          class="experience-item" 
          data-index="<?php echo esc_attr($index); ?>" 
          <?php echo $visible_attr; ?>
        >
          <h3><?php echo esc_html($exp['year_range']); ?></h3>
          <p><?php echo nl2br(esc_html($exp['description'])); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <!-- Mobile Arrows -->
<div class="exp-mobile-arrows">
    <button class="exp-prev">←</button>
    <button class="exp-next">→</button>
</div>

  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    setTimeout(function() {

        // ✅ Only mobile < 600px
        if (!window.matchMedia("(max-width: 600px)").matches) return;

        const items = document.querySelectorAll(".experience-item");
        const prevBtn = document.querySelector(".exp-prev");
        const nextBtn = document.querySelector(".exp-next");

        if (!prevBtn || !nextBtn) return;

        let currentStart = 0;
        const chunk = 3;
        const total = items.length;

        function updateArrows() {
            // disable left arrow at start
            if (currentStart === 0) {
                prevBtn.classList.add("disabled");
            } else {
                prevBtn.classList.remove("disabled");
            }

            // disable right arrow at end
            if (currentStart + chunk >= total) {
                nextBtn.classList.add("disabled");
            } else {
                nextBtn.classList.remove("disabled");
            }
        }

        function showItems() {
            items.forEach((item, index) => {
                if (index >= currentStart && index < currentStart + chunk) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });

            updateArrows();
        }

        nextBtn.addEventListener("click", () => {
            if (currentStart + chunk < total) {
                currentStart += chunk;
                nextBtn.classList.add("tap-animate");   // animation
                showItems();
            }
        });

        prevBtn.addEventListener("click", () => {
            if (currentStart - chunk >= 0) {
                currentStart -= chunk;
                prevBtn.classList.add("tap-animate");   // animation
                showItems();
            }
        });

        // Remove animation class after animation ends
        document.querySelectorAll(".exp-mobile-arrows button").forEach(btn => {
            btn.addEventListener("animationend", () => {
                btn.classList.remove("tap-animate");
            });
        });

        showItems();

    }, 300);
});
</script>

