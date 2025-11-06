document.addEventListener("DOMContentLoaded", () => {

    const tabs = document.querySelectorAll(".tabs-list .tab");
    const grids = document.querySelectorAll(".projects-grid");
  
    if (!grids.length) return;
  
    // Hide all grids first
    grids.forEach(g => {
      g.classList.add("hidden-grid");
      g.classList.remove("active-grid");
    });
  
    // Make first visible
    grids[0].classList.remove("hidden-grid");
    grids[0].classList.add("active-grid");
  
    activateTab(0);
  
    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => activateTab(i));
    });
  
    function activateTab(index) {
      tabs.forEach((t, i) => t.classList.toggle("active", i === index));
      grids.forEach((g, i) => {
        g.classList.toggle("active-grid", i === index);
        g.classList.toggle("hidden-grid", i !== index);
      });
  
      // setup slider arrows for the active grid
      setupSlider(grids[index]);
    }
  
    // ✅ Keep single arrows only
    function clearAllArrows(section) {
      const arrows = section.querySelectorAll(".mobile-project-arrows");
      arrows.forEach(a => a.remove());
    }
  
    function setupSlider(grid) {
      const section = grid.closest(".projects-section");
      clearAllArrows(section); // ✅ remove old arrows
  
      if (window.innerWidth > 768) return; // ✅ no arrows on desktop
  
      const items = grid.querySelectorAll(".project-item");
      if (items.length <= 1) return; // no need for arrows
  
      // ✅ create ONE arrow container
      const arrows = document.createElement("div");
      arrows.className = "mobile-project-arrows";
  
      arrows.innerHTML = `
        <button class="proj-arrow prev-arrow">←</button>
        <button class="proj-arrow next-arrow">→</button>
      `;
  
      grid.insertAdjacentElement("afterend", arrows);
  
      let index = 0;
  
      function update() {
        grid.scrollTo({
          left: grid.clientWidth * index,
          behavior: "smooth"
        });
  
        arrows.querySelector(".prev-arrow").disabled = index === 0;
        arrows.querySelector(".next-arrow").disabled = index === items.length - 1;
      }
  
      arrows.querySelector(".prev-arrow").onclick = () => {
        if (index > 0) index--;
        update();
      };
  
      arrows.querySelector(".next-arrow").onclick = () => {
        if (index < items.length - 1) index++;
        update();
      };
  
      update();
    }
  
    // ✅ Recreate arrows on resize
    window.addEventListener("resize", () => {
      const active = document.querySelector(".projects-grid.active-grid");
      if (active) setupSlider(active);
    });
  });
  