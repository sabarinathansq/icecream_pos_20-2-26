<style>
  /* */
  .help-block {
    color: red !important;
  }

  /* ================= THEME VARIABLES ================= */
  :root {

    /* Content */
    --content-bg: #f8f9fa;
    --content-text: #333333;
    /* Primary */
    --primary-color: #0d6efd;

    /* Transition Speed */
    --transition-speed: 0.3s;
    /* Layout sizes (used to ensure content doesn't sit under the fixed header/sidebar/footer) */


    --main-gutter: 0px;
    --modal-header-height: 300px;
    /* adjust to your header's actual height */
    --billing-height: 88px;
  }



  /* On smaller screens, reduce the title font size to make more room */
  @media (max-width: 480px) {
    .navbar-title {
      font-size: 0.9rem;
    }
  }


  /* ================= MAIN CONTENT ================= KAMAL*/
  .main-content {
    /* leave space for the fixed sidebar on the left, plus a small gutter */
    margin-left: calc(var(--sidebar-width) + var(--main-gutter));
    /* keep content away from the fixed navbar and footer */
    /* slightly reduced vertical padding to give more viewport space so billing fits */
    padding-top: calc(var(--navbar-height) + 0.5rem);
    /* make extra room so the fixed footer does not visually overlap the last rows of products */
    padding-bottom: calc(var(--footer-height) + 1.25rem);
    padding-left: 1.5rem;
    padding-right: 1.5rem;
    transition: margin-left var(--transition-speed);

  }

  .left-section {
    max-height: calc(100vh - 120px) !important;
    overflow-y: auto !important;
    overflow-x: hidden;
    /* prevent horizontal scroll */
    padding-right: 5px;
    /* avoid content cutoff on right */

    /* Firefox Scrollbar */
    scrollbar-width: thin;
    scrollbar-color: #888 #f0f0f0;
  }

  /* Chrome, Edge, Safari */
  .left-section::-webkit-scrollbar {
    width: 6px;
  }

  .left-section::-webkit-scrollbar-track {
    background: #f0f0f0;
  }

  .left-section::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 10px;
  }






  @media (min-width: 768px) {

    /* 2. Target the Products Container (CRITICAL SCROLL ACTIVATION) */
    .left-section .products-container {
      flex-grow: 1;
      /* Allow this container to fill the available space */
      box-sizing: border-box;
      min-height: 0;
      /* Prevents the container from overflowing its parent */


      /* CRITICAL: Activates the vertical scrollbar */
      overflow-y: auto !important;
      /* Added !important to guarantee it's not overridden */

      padding-right: 0.5rem;
    }
  }

  /* Add Scrollbar Styling (Optional, but recommended for better visibility) */
  @media (min-width: 768px) {
    .left-section .products-container::-webkit-scrollbar {
      width: 10px;
    }

    .left-section .products-container::-webkit-scrollbar-thumb {
      background: rgba(90, 90, 90, 0.35);
      border-radius: 8px;
      border: 2px solid rgba(0, 0, 0, 0.03);
    }

    .left-section .products-container {
      scrollbar-width: thin;
      scrollbar-color: rgba(90, 90, 90, 0.35) rgba(0, 0, 0, 0.03);
    }
  }

  /* IMPORTANT: The main content wrapper must NOT have overflow: hidden or auto for this to work */
  .main-content {
    /* Ensure the main wrapper does not cut off the left section's scroll */
    overflow-x: hidden;
    overflow-y: visible;
  }

  /* =================== CATEGORY ================= KAMAL */

  .category-header {
    display: flex;
    justify-content: space-between;
  }

  .category-header>h2 {
    font-size: 1.2rem;
    font-weight: 600;
  }

  .category-count {
    font-size: 0.9rem;
    color: gray;
  }



  .category-scroll-container {
    -ms-overflow-style: none;
    /* IE/Edge */
    scrollbar-width: none;
    /* Firefox */
  }

  .category-item {
    display: flex;
    /* flex-direction: column; */
    justify-content: center;
    align-items: center;
    padding: 3px 10px;
    gap: 5px;
    border: 1px solid rgb(226, 224, 224);
    border-radius: 5px;
    transition: all 0.2 ease;
    font-size: 0.8rem;
    font-weight: 600;
  }

  .category-item:hover {
    background-color: #b9f6ca;
    color: #1b5e20;
  }

  .category-item.active {
    background-color: #81c784;
    /* slightly darker mint on hover */
    color: #fff;
    box-shadow: 0 3px 6px rgba(231, 51, 112, 0.3);
  }

  /* Category carousel navigation buttons */
  .category-scroll-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    /* ensure navs align to the vertical middle of the category row */
  }

  :root {
    /* small UI variable for category nav size */
    --cat-nav-size: 24px;
  }

  .category-nav {
    position: absolute;
    top: 38%;
    transform: translateY(-50%);
    width: var(--cat-nav-size);
    height: var(--cat-nav-size);
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #e9ecef;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    cursor: pointer;
    z-index: 5;
    padding: 0;
    /* ensure icon centering */
  }

  .category-nav.left {
    left: -12px;
  }

  .category-nav.right {
    right: -12px;
  }

  .category-nav i {
    font-size: 0.7rem;
    color: #333;
    display: block;
    line-height: 1;
  }

  /* Hide nav when not overflowed on small screens */
  @media (max-width: 576px) {
    .category-nav {
      display: none;
      width: 30px;
      height: 30px;
    }
  }

  .category-scroll-container {
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    /* Forces items onto one line */
    /* ... rest of scrolling CSS ... */
  }

  /* =============== PRODUCTS ==================== KAMAL */

  .products-header {
    display: flex;
    justify-content: space-between;
  }

  /* ================= CARD ================== KAMAL*/

  /* reduce horizontal and vertical gaps */
  .products-container[data-view="card-view"] .row {
    row-gap: 0rem;
    column-gap: 0rem;
    margin-left: 0;
    margin-right: 0;
  }

  /* square card: image defines the square; body is inside */
  .product-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 0.4rem;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 0;
    /* ensure no outer margin on the card */
    padding: 0.4rem;
  }

  /* max-height: calc(100vh - var(--modal-header-height, 56px) - var(--billing-height, 88px) - 48px) !important; */
  /* @media (max-width: 992px) {
  .product-card{

  /* Extra high-specificity CSS to ensure desktop shows scrollbar only on the
     products list inside the modal. If Bootstrap or other rules override
     overflow, these selectors and !important will take precedence. */
  @media (min-width: 768px) {
    #cartModal.modal.modal-fullscreen .modal-body {
      overflow: hidden !important;
    }

    #cartModal.modal.modal-fullscreen .right-section {
      overflow: visible !important;
    }

    #cartModal.modal.modal-fullscreen .right-section .order-details {
      overflow-y: auto !important;
      max-height: calc(100vh - var(--modal-header-height, 56px) - var(--billing-height, 88px) - 48px) !important;
      scrollbar-width: thin !important;
    }

    #cartModal.modal.modal-fullscreen .right-section .order-details::-webkit-scrollbar {
      width: 10px !important;
    }

    #cartModal.modal.modal-fullscreen .right-section .order-details::-webkit-scrollbar-thumb {
      background: rgba(90, 90, 90, 0.45) !important;
      border-radius: 8px !important;
      border: 2px solid rgba(0, 0, 0, 0.03) !important;
    }
  }

  .product-card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
  }

  /* tighten text spacing */
  .card-body {
    padding: 0.25rem 0 0 0;
    text-align: center;
  }

  .card-title {
    font-size: 0.85rem;
    font-weight: 600;
    margin: 0.15rem 0 0.05rem 0;
  }

  .card-body>p {
    color: red;
    font-weight: 600;
    font-size: 0.8rem;
    margin: 0;
  }

  .product-card .card-img-top {
    width: 100%;
    aspect-ratio: 1 / 1;
    /* square */
    object-fit: cover;
    border-radius: 6px;
    background: #f8f9fa;
  }

  .card-img-top {
    width: 100%;
    height: 80px;
    object-fit: cover;
    border-radius: 6px;
    background: #f8f9fa;
  }

  .add-btn {
    width: 100%;
    /* max-height: 30px; */
    margin-top: 2px;
    background-color: #b9f6ca;
    color: #1b5e20;
    border: none;
    border-radius: 4px;
    font-size: 0.9rem;
    padding: 4px 0;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 2px 5px rgba(76, 175, 80, 0.3);
  }

  .add-btn:hover {
    background-color: #81c784;
    /* slightly darker mint on hover */
    color: #fff;
    box-shadow: 0 4px 10px rgba(76, 175, 80, 0.4);
    transform: translateY(-2px);
  }

  /* ================= ORDER DETAILS =================== KAMAL*/

  .col-lg-custom {
    background-color: #fff;
    /* align with Bootstrap's 4-column width to avoid leftover right margin */
    flex: 0 0 33.3333%;
    max-width: 33.3333%;
    /* make the right column a vertical flex container so we can keep billing visible */
    display: flex;
    flex-direction: column;
    gap: 8px;
    /* slightly reduced gap to save vertical space */
    /* limit height so internal scroll can take effect; subtract navbar + footer and keep a small gutter */
    max-height: calc(100vh - var(--navbar-height) - var(--footer-height) - 1rem);
    /* allow the flex child (.order-details) to shrink properly so internal scrolling works */
    min-height: 0;
  }

  .order-details {
    background-color: #f9fafb;
    border-radius: 10px;
    padding: 0.6rem;
    /* reduced padding to save vertical space */
    /* allow the items area to grow and scroll internally */
    flex: 1 1 auto;
    overflow-y: auto;
    /* reduce reserved bottom padding slightly so the column fits better in shorter viewports */
    padding-bottom: calc(var(--footer-height) + 0.25rem);
  }

  /* Each item row */
  .order-item {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 0.4rem 0.6rem;
    /* slightly compact item padding */
    transition: box-shadow 0.2s ease;
  }

  .order-item:hover {
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  }

  /* Image + name group */
  .item-img {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 6px;
  }

  .item-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  /* ensure order details match page font sizing */
  .order-details {
    font-size: 0.8rem;
    background-color: #fff;
  }

  /* Make billing section use same font-size as order-details */
  .billing-section {
    font-size: 0.8rem;
    /* keep billing visible at bottom */
    flex: 0 0 auto;
    background-color: #fff;
    padding: 0.6rem;
    /* reduce padding so billing fits without page scroll */
  }

  /* compact inline contact row inside billing */
  .billing-contacts {
    display: block;
  }

  .billing-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
  }

  .billing-label {
    width: 28%;
    min-width: 80px;
    font-size: 0.82rem;
  }

  .billing-input {
    flex: 1 1 auto;
  }

  /* smaller input padding for compact look */
  .billing-section .form-control-sm {
    padding: 0.25rem 0.45rem;
    font-size: 0.82rem;
  }

  @media (max-width: 420px) {
    .billing-row {
      flex-direction: row;
    }

    .billing-label {
      min-width: 64px;
      width: 32%;
    }
  }

  /* Desktop: keep a balanced vertical split in the right column so billing
   doesn't dominate the visible area when extra inputs are added. We only
   apply this for wide viewports; mobile/modal layout is unchanged. */
  @media (min-width: 992px) {
    .right-section {
      /* CRITICAL ADDITION: Make it a vertical flex container */
      display: flex;
      flex-direction: column;
      /* Ensure padding is consistent */
      padding-top: 1rem;
      padding-bottom: 1rem;

      /* The entire section is already fixed and overflow-y: auto, but let's constrain height */
      height: calc(100vh - var(--navbar-height, 56px) - var(--footer-height, 50px));
      overflow-y: hidden;
      /* We now manage scroll inside .order-details */
    }

    .order-details {
      background-color: #f9fafb;
      border-radius: 10px;
      padding: 0.6rem;

      /* CRITICAL: Allow this section to grow but force scroll if exceeded */
      flex-grow: 1;
      flex-shrink: 1;
      overflow-y: auto;

      /* Calculate remaining height (approximate value for safe scrolling) */
      /* This calculation is complex but ensures it doesn't overlap the Billing section */
      max-height: calc(100vh - var(--navbar-height, 56px) -
          /* Space for Top Nav */
          var(--footer-height, 50px) -
          /* Space for Bottom Footer */
          100px -
          /* Estimated fixed height of Order Options + Billing Section + all paddings/margins */
          1rem) !important;
    }

    .col-lg-custom {
      /* share available height roughly equally with billing */
      flex: 1 1 50%;
      min-height: 0;
      /* allow internal scrolling */
      overflow-y: auto;
    }

    .billing-section {
      font-size: 0.8rem;
      background-color: #fff;
      padding: 0.6rem;

      /* CRITICAL: It must NOT shrink or grow; it takes its minimum required height */
      flex-shrink: 0;
      flex-grow: 0;
    }

    .col-lg-custom {
      /* allow billing to take approximately half the column height but still
       shrink if content is small */
      /* keep billing compact and not scrollable; products area should scroll */
      flex: 0 0 auto;
      overflow: visible;
      /* billing should not scroll internally */
      box-shadow: none;
      /* keep visual compact */
    }
  }

  /* Small visual: add inner padding scroll space so last item isn't hidden under billing */
  .order-details ul {
    padding-bottom: 6px;
  }

  .item-content>div {
    display: flex;
    justify-content: space-between;
  }

  .item-name {
    font-weight: 600;
    font-size: 0.8rem;

  }

  .trash-icon {
    font-size: 0.8rem;
    /* Keep size consistent with old icon */
    color: red !important;
    vertical-align: -0.125em;
    /* Adjust vertical alignment if needed */
  }


  /* Compact themed quantity controls */
  .qty-controls {
    display: flex;
    align-items: center;
    gap: 2px;
    background: transparent;
    /* lighter look */
    border: none;
    padding: 0;
    border-radius: 6px;
  }

  .qty-btn {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: 1px solid transparent;
    background: #f4f8f4;
    /* subtle green tint */
    color: #1b5e20;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    /* slightly smaller */
    line-height: 1;
    cursor: pointer;
    transition: transform 0.12s ease, box-shadow 0.12s ease;
  }

  .qty-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(76, 175, 80, 0.08);
  }

  .qty-display {
    min-width: 18px;
    text-align: center;
    font-weight: 700;
    color: #333;
    font-size: 0.85rem;
  }

  .remove-btn {
    border: none;
    background: transparent;
    color: #d9534f;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px 0 0;
    position: relative;
    z-index: 2;
    /* keep trash above qty controls */
  }

  .remove-btn i {
    font-size: 0.85rem;
  }

  /* Ensure left block is flexible and leaves gap to qty controls */
  .order-item .item-info {
    flex: 1 1 auto;
    min-width: 0;
    /* allow truncation */
    margin-right: 14px;
    /* stable gap between left block and qty-controls */
  }

  /* Truncate long names so they don't push controls */
  .item-name {
    display: inline-block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  /* Give qty-controls a lower stacking context so remove-btn stays visible */
  .qty-controls {
    z-index: 1;
  }

  /* Price */
  .item-price {
    font-size: 0.8rem;
    font-weight: 600;
  }

  /* --- TABLET/MEDIUM SCREEN ADJUSTMENTS (768px - 991.98px) --- */
  @media (min-width: 768px) and (max-width: 991.98px) {

    /* --- COLUMN WIDTH ADJUSTMENTS --- */
    .col-md-4.right-section {
      flex: 0 0 40%;
      max-width: 40%;
      padding-left: 0.8rem;
      padding-right: 0.8rem;
      display: flex;
      flex-direction: column;
    }

    .col-md-7.left-section {
      flex: 0 0 60%;
      max-width: 60%;
    }

    /* --- ORDER ITEM STABILITY (CRITICAL FIX) --- */
    .order-item {
      /* Makes the row an explicit, non-wrapping flex container */
      display: flex !important;
      flex-wrap: nowrap !important;
      align-items: center;
      justify-content: space-between;
      padding: 0.3rem 0.5rem;
    }

    /* 1. Product Info (Allows shrinking/truncating) */
    .order-item .item-info {
      flex: 1 1 50%;
      /* Allow it to take up space, but it's the primary shrink target */
      min-width: 0;
      margin-right: 10px;
    }

    .order-item .item-info {
      flex: 1 1 50%;
      min-width: 0;
      margin-right: 10px;
    }

    /* 2. Quantity Controls (Fixed Position) */
    .order-item .qty-controls {
      flex-shrink: 0 !important;
      /* CRITICAL: Must NOT shrink */
      min-width: 80px;
      /* Give it enough room for the buttons */
      transform: scale(0.9);
      justify-content: flex-end;
      margin-left: 5px;
    }

    /* 3. Remove/Trash Button (Fixed Position) */
    .order-item .remove-btn {
      flex-shrink: 0 !important;
      /* CRITICAL: Must NOT shrink */
      padding-left: 5px;
    }

    /* Ensure the trash button is stable and doesn't push */
    .order-item .remove-btn {
      flex-shrink: 0 !important;
      padding-left: 5px;
    }

    /* Truncate Product Name (Prevents overflow onto buttons) */
    .order-item .item-name {
      font-size: 0.75rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .order-item .item-name {
      font-size: 0.75rem;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .item-price {
      font-size: 0.75rem;
    }

    /* Price Text */
    .item-price {
      font-size: 0.75rem;
    }

    /* Combine quantity controls and remove button into a stable group */
    .order-item .d-flex.align-items-center {
      flex-shrink: 0;
    }
  }

  /* Responsive adjustments for Order Items */
  @media (max-width: 992px) {
    .order-item .item-info {
      width: auto;
      flex: 1 1 auto;
    }

    .order-item .qty-controls {
      flex: 0 0 120px;
      justify-content: flex-end;
      margin: 0;
    }
  }

  /* Tweak alignment so image, name, price and delete icon sit neatly on small screens
     without changing existing responsive breakpoints. Keep the overall stacked layout
     but align the left block to start and push qty-controls to the row-end. */
  .order-item {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
  }

  .order-item .item-info {
    width: auto;
    /* let the left block size naturally */
    flex: 1 1 auto;
    justify-content: flex-start;
    align-items: center;
    margin-bottom: 0;
    min-width: 0;
    /* allow truncation */
  }

  .order-item .item-content>div {
    align-items: center;
    display: flex;
    justify-content: space-between;
  }

  /* Move qty controls to the row end instead of centered */
  .order-item .qty-controls {
    margin: 0 0 0 8px;
    order: 2;
  }

  /* Make price align with the name (left-aligned in the left block) */
  .order-item .item-content>div:last-child {
    justify-content: flex-start;
    /* ensure single-column price sits to the left */
  }

  .order-item .item-price {
    text-align: left;
    order: 1;
    margin-left: 0;
  }
  }









  /* Extra mobile tweaks for the right column and order list
   - make the right column full-width on small phones
   - remove the fixed max-height so page can scroll naturally
   - ensure each order row wraps cleanly and qty controls stay usable
*/
  @media (max-width: 600px) {
    .col-lg-custom {
      flex: 0 0 100% !important;
      max-width: 100% !important;
      display: block;
      /* don't force column flex behavior on very small screens */
      gap: 10px;
      border-left: none;
      /* avoid unnecessary vertical divider on narrow screens */
      max-height: none;
      /* allow document scrolling */
      padding-left: 0.25rem;
      padding-right: 0.25rem;
    }

    /* Let the order-details flow normally and not try to internally scroll */
    .col-lg-custom .order-details {
      flex: none;
      overflow: visible;
      max-height: none;
      padding: 0.75rem;
    }

    /* Make billing full width and push it below the list naturally */
    .col-lg-custom .billing-section {
      width: 100%;
      box-sizing: border-box;
      padding: 0.75rem;
    }

    .col-lg-custom {
      position: static;
    }

    /* Keep each order row on a single line and avoid wrapping which pushes qty below */
    .order-item {
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 8px;
      flex-wrap: nowrap;
      /* prevent controls dropping to next line */
    }

    /* Left block should flex and truncate if needed */
    .order-item .item-info {
      flex: 1 1 65%;
      min-width: 0;
      /* allow truncation */
      margin-right: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Qty controls sit to the right and keep a stable width */
    .order-item .qty-controls {
      flex: 0 0 120px;
      /* fixed-ish area for buttons + qty */
      width: auto;
      justify-content: flex-end;
      margin: 0;
    }

    /* Slightly larger touch targets on very small devices */
    .qty-btn {
      width: 30px;
      height: 30px;
      font-size: 0.85rem;
    }

    .qty-display {
      min-width: 26px;
    }

    /* Ensure remove button doesn't push layout on tiny screens */
    .remove-btn {
      padding-right: 2px;
      margin-left: 6px;
    }

    /* If content is very long, item-name should shrink and show ellipsis */
    .order-item .item-content .item-name {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      display: block;
    }
  }

  /* Desktop / laptop: ensure order list has a sensible max-height and internal scrollbar
   so adding many items won't push content off-screen. This is CSS-only and won't run
   any JS. Adjust the subtraction value if you need more/less breathing room. */
  @media (min-width: 768px) {
    .col-lg-custom .order-details {
      box-sizing: border-box;
      min-height: 0;
      /* allow flex child to shrink */
      /* viewport minus navbar/footer and allowance for billing & paddings */
      max-height: calc(100vh - var(--navbar-height) - var(--footer-height) - 220px);
      overflow-y: auto;
      -webkit-overflow-scrolling: touch;
    }

    /* Make the scrollbar visible and consistent on desktop/laptop
     - Firefox uses scrollbar-width / scrollbar-color
     - WebKit browsers use ::-webkit-scrollbar pseudo elements
     This is still CSS-only and should help on systems that auto-hide native scrollbars. */
    .col-lg-custom .order-details {
      /* Firefox */
      scrollbar-width: thin;
      scrollbar-color: rgba(90, 90, 90, 0.5) rgba(0, 0, 0, 0.03);
    }

    .col-lg-custom .order-details::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }

    .col-lg-custom .order-details::-webkit-scrollbar-thumb {
      background: rgba(90, 90, 90, 0.45);
      border-radius: 8px;
      border: 2px solid rgba(0, 0, 0, 0.03);
    }

    .col-lg-custom .order-details::-webkit-scrollbar-track {
      background: rgba(0, 0, 0, 0.03);
      border-radius: 8px;
    }

    /* Mobile modal layout: for narrow viewports the billing box can grow
     because of added inputs and consume too much space. Instead of
     absolute positioning, switch the billing into the normal flow and cap
     its height so the products list remains the primary scroller. */
    @media (max-width: 600px) {
      .modal .right-section {
        /* keep column flow inside modal */
        display: flex;
        flex-direction: column;
        padding: 0.75rem;
        padding-bottom: 0.5rem;
        overflow: hidden;
      }

      .modal .right-section .order-details {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        /* leave room for header and a small gap; use JS-updated --vh when available */
        max-height: calc((var(--vh, 1vh) * 100) - var(--modal-header-height, 56px) - 12px);
      }

      .modal .billing-section {
        /* billing stays in normal flow on mobile but should not scroll internally */
        position: static;
        width: auto;
        left: auto;
        right: auto;
        bottom: auto;
        margin-top: 8px;
        max-height: none;
        overflow: visible;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        border-radius: 8px;
        padding: 0.6rem;
      }
    }
  }



  /* Mobile: replace left-only border with an outer card and add top spacing
   This targets the right column when it stacks under the products on small screens.
*/
  @media (max-width: 600px) {
    .col-lg-custom.border-start {
      border-left: none !important;
      /* remove the left divider */
      border: 1px solid #e9ecef !important;
      /* full border on all sides */
      border-radius: 10px;
      margin-top: 1rem;
      /* space from the products above */
      padding: 0.5rem;
      /* gentle inner spacing */
      background: #fff;
      /* stand out as a card */
    }

    /* avoid double borders inside the boxed column — make internal sections blend */
    .col-lg-custom.border-start .order-details,
    .col-lg-custom.border-start .billing-section {
      border: none;
      box-shadow: none;
      background: transparent;
      padding: 0.5rem 0;
      /* keep inner spacing but no extra border */
    }
  }

  /* Vertical divider between left and right columns */
  /* Make the row stretch between navbar and footer and ensure the divider fills that height */
  .main-content .row {
    position: relative;
    align-items: stretch;
    /* make children stretch vertically */
    min-height: calc(100vh - var(--navbar-height) - var(--footer-height) - 2rem);
    /* viewport minus navbar/footer and some padding */
  }

  .vertical-line {
    flex: 0 0 1px;
    /* keep it narrow */
    width: 1px;
    background: #e9ecef;
    margin: 0;
    padding: 0;
    align-self: stretch;
    /* stretch to row height */
    display: block;
  }

  /* Make sure the vertical divider always sits above the right column so
     it doesn't get visually overlapped; also ensure the right-section starts
     to the right of the divider. */
  .vertical-line {
    position: relative;
    z-index: 50;
  }

  .right-section {
    position: relative;
    z-index: 1;
    margin-left: 0;
  }

  /* Large-viewport custom column helpers: divider (1px) + right-col width */
  @media (min-width: 992px) {
    .col-lg-divider {
      flex: 0 0 1px !important;
      max-width: 1px !important;
      width: 1px !important;
      margin-right: 1rem !important;
    }

    .col-lg-right-custom {
      flex: 0 0 34% !important;
      max-width: 34% !important;
      display: flex !important;
      flex-direction: column !important;
      gap: 8px;
      min-height: 0;
    }

    .col-lg-right-custom>.order-details {
      flex: 1 1 50% !important;
      min-height: 0 !important;
      overflow-y: auto !important;
    }

    .col-lg-right-custom>.billing-section {
      flex: 0 0 auto !important;
      overflow: visible !important;
    }
  }

  /* Hide the divider on small screens where layout stacks (include tablets) */
  @media (max-width: 991.98px) {
    .vertical-line {
      display: none;
    }

    .main-content .row {
      min-height: auto;
    }
  }

  /* Right section padding & alignment */
  .right-section {
    padding-left: 1.4rem;
    /* keep content away from vertical divider */
    padding-right: 1.5rem;
    /* give a bit more room so inner borders are visible */
    box-sizing: border-box;
    background: #fff;
  }

  /* Global: ensure right-section has consistent visible border and spacing
   across all viewports (moved here so it applies on large screens too). */
  .right-section,
  .modal .right-section,
  #cartModal.modal.modal-fullscreen .right-section {
    border: 1px solid #e9ecef !important;
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
    margin-top: 0.5rem !important;
    margin-bottom: 0.5rem !important;
  }

  /* Ensure internal sections have comfortable inner padding */
  .right-section .order-options,
  .right-section .order-details,
  .right-section .order-options,
  .right-section .billing-section {
    padding-left: 0.5rem;
    padding-right: 0.85rem;
    /* slightly larger so right border isn't clipped */
    box-sizing: border-box;
    width: 100%;
    /* keep overflow default here so media-query-specific rules control scrolling
       (removed overflow: visible which was unintentionally overriding desktop rules) */
  }

  /* Preserve mobile stacking behavior: explicitly allow order-details to flow on narrow screens */
  @media (max-width: 600px) {
    .right-section .order-details {
      overflow: visible;
    }
  }

  /* Make the dine-in / take-away buttons distribute evenly and respect padding */
  .right-section .order-options .btn {
    /* flex: 1 1 0; */
  }

  /* On small screens increase right padding a bit to avoid edge touch */
  @media (max-width: 600px) {
    .right-section {
      padding-left: 0.75rem;
      padding-right: 0.75rem;
    }
  }

  /* Mobile floating cart button (bottom-right) */
  .mobile-cart-btn {
    position: fixed;
    right: 16px;
    bottom: calc(var(--footer-height, 50px) + 12px);
    z-index: 1150;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    background: var(--primary-color);
    color: #fff;
    border: none;
    padding: 0;
  }

  .mobile-cart-btn .cart-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 20px;
    height: 20px;
    font-size: 0.68rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
  }

  /* Hide the in-page right column on small screens — the modal will present the cart instead */
  @media (max-width: 600px) {
    .col-lg-custom {
      display: none !important;
    }

    /* Ensure the right-section is visible when moved into modal */
    .modal .right-section {
      display: block !important;
    }
  }

  /* Hide floating cart on larger viewports (desktop/tablet) */
  @media (min-width: 768px) {
    .mobile-cart-btn {
      display: none;
    }
  }

  /* When the right-section is shown inside the modal make it fill the modal and
     keep billing visible inside the modal. We make the modal content/body
     flex containers so the order list can scroll while the billing stays sticky
     at the bottom of the modal. */
  .modal-dialog.modal-fullscreen .modal-content {
    /* Use a JS-updated --vh variable instead of 100vh to avoid mobile browser
       UI (address bar) issues where 100vh can be larger than the visible
       viewport. The JS below sets --vh to the actual innerHeight/100. */
    height: calc(var(--vh, 1vh) * 100);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    position: relative;
    /* allow absolutely positioned billing inside modal */
  }

  .modal .modal-body {
    /* occupy remaining modal height below header. Make the modal body the
       primary scroll container so the absolute-positioned billing bar remains
       visible at the bottom and the products list scrollbar is confined to
       the products area. */
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
    padding: 0;
    overflow: auto;
    /* allow modal body to scroll when needed */
    -webkit-overflow-scrolling: touch;
  }

  /* On larger viewports we want the products list itself to be the scroller
     and avoid showing a scrollbar on the entire modal body/right-section. */
  @media (min-width: 768px) {
    .modal .modal-body {
      overflow: hidden;
    }

    .modal .right-section .order-details {
      /* use 100vh on desktop where address-bar issues don't apply */
      max-height: calc(100vh - var(--modal-header-height, 56px) - var(--billing-height, 88px) - 48px);
    }
  }

  /* Right-section when inside modal becomes a column with an internal
     scrollable order-details area and a sticky billing section at the bottom. */
  .modal .right-section {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    max-width: none;
    margin: 0;
    padding: 0.75rem;
    box-sizing: border-box;
    overflow: hidden;
  }

  /* Ensure the order list inside the modal scrolls independently. We use a
     dynamic max-height so the products area always leaves room for the
     billing bar across device heights. */
  .modal .right-section .order-details {
    overflow-y: auto;
    flex: 1 1 auto;
    min-height: 0;
    /* allow flex child to shrink correctly */
    /* max-height: viewport height minus modal header and billing bar heights */
    max-height: calc((var(--vh, 1vh) * 100) - var(--modal-header-height, 56px) - var(--billing-height, 88px) - 48px);
  }

  /* Reserve space at the bottom of the right-section so the order list ends
     a little above the billing bar on all devices. We keep this padding so the
     absolute-positioned billing doesn't overlap content. */
  .modal .right-section {
    padding-bottom: calc(var(--billing-height, 88px) + 24px);
  }

  /* Position the billing bar inside the modal viewport using absolute
     positioning. This keeps it visually anchored at the bottom of the modal
     while allowing the products list to scroll independently. */
  .modal .billing-section {
    width: 93%;
    position: absolute;
    left: 12px;
    right: 12px;
    bottom: 12px;
    z-index: 1225;
    background: #fff;
    margin-bottom: 10px;
    /* billing should not scroll; products list is the scroller */
    max-height: none;
    overflow: visible;
    box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.12);
    margin: 0;
    border-radius: 8px;
    padding: 0.9rem;
    /* slightly larger so border is visible */
    border: 1px solid rgba(0, 0, 0, 0.06);
  }

  /* Ensure fullscreen modal overlays sidebar and footer which have higher z-index values */
  .modal {
    z-index: 12050;
    /* above footer (1120) and other UI layers */
  }

  .modal-backdrop {
    z-index: 12040;
    /* just under the modal itself */
  }

  /* Tablet layout fixes (600px - 991.98px): improve right-section responsiveness */

  .modal-fullscreen .modal-content {
    border-radius: 4px;
  }

  @media (min-width: 600px) and (max-width: 991.98px) {

    /* Give the right column more room but keep it constrained */
    .col-lg-custom {
      flex: 0 0 34% !important;
      max-width: 34% !important;
      padding-left: 0.8rem;
      padding-right: 0.8rem;
    }

    /* Reduce right-section internal padding and ensure content wraps cleanly */
    .right-section {
      padding-left: 1rem;
      padding-right: 1rem;
    }

    /* Order options (toggles) — allow wrapping and two-up buttons for tablets */
    .right-section .order-options {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
      justify-content: flex-start;
    }

    .right-section .order-options .btn {
      flex: 1 1 48%;
      /* two buttons per row when space is tight */
      min-width: 110px;
      padding: 8px 10px;
      font-size: 0.92rem;
    }

    /* Force the right-section container to use a white border across all views
   (overrides other rules). This ensures the whole right column has a white
   border whether shown in-page or inside the modal. */
    .right-section,
    .modal .right-section,
    #cartModal.modal.modal-fullscreen .right-section {
      /* use a visible neutral border on all viewports (overrides other rules) */
      border: 1px solid #e9ecef !important;
      /* add vertical spacing inside and outside the right column so it breathes
     on all viewports (top and bottom padding + small vertical margin). */
      padding-top: 1rem;
      padding-bottom: 1rem;
      margin-top: 0.5rem;
      margin-bottom: 0.5rem;
    }

    /* Order list: allow internal scrolling but with a slightly smaller max-height on tablets */
    .col-lg-custom .order-details {
      max-height: calc(100vh - var(--navbar-height) - var(--footer-height) - 180px);
      overflow-y: auto;
    }

    /* Order items: allow wrapping so long names don't break layout */
    .order-item {
      flex-wrap: wrap;
      gap: 6px;
      padding: 0.45rem 0.5rem;
    }

    .order-item .item-info {
      flex: 1 1 60%;
      min-width: 0;
      margin-right: 8px;
    }

    .order-item .qty-controls {
      flex: 0 0 110px;
      justify-content: flex-end;
    }

    /* Billing: keep compact and visible */
    .col-lg-custom .billing-section {
      padding: 0.6rem;
      font-size: 0.9rem;
    }

    /* Hide the floating mobile cart on tablets to avoid overlap */
    .mobile-cart-btn {
      display: none !important;
    }

    /* Stack billing buttons vertically on tablets (like mobile) to avoid stretched tall buttons */
    .billing-btns {
      flex-direction: column;
    }

    .billing-btns button {
      width: 100%;
    }

    .billing-btns {
      flex-direction: row;
    }
  }

  /* floating close button inside modal (mobile) */
  .modal-close-float {
    position: fixed;
    /* keep visible above modal content */
    top: calc(var(--navbar-height) + 2px);
    right: 5px;
    z-index: 1220;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: none;
    /* shown when modal opens (see .modal.show selector) */
    align-items: center;
    justify-content: center;
    background: var(--primary-color);
    color: #fff;
    border: none;
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.18);
    padding: 0;
    font-weight: 700;
    opacity: 1;
    transition: transform 160ms ease, opacity 160ms ease;
  }

  @media (min-width: 768px) {
    .modal-close-float {
      display: none;
    }
  }

  /* ensure the floating close is visible when the modal is shown on small screens */
  .modal.show .modal-close-float {
    display: inline-flex;
    transform: translateY(0);
  }

  .container-fluid {
    padding-left: 0 !important;
    padding-right: 0 !important;
  }

  /* Mobile: sticky billing bar (page view) - when the modal is not open
     Keeps billing visible just above the fixed footer for easier checkout.
     JS will add/remove the `mobile-sticky` class depending on whether the modal
     is open and on resize. */
  @media (max-width: 600px) {
    .billing-section.mobile-sticky {
      position: fixed !important;
      left: 0.5rem;
      right: 0.5rem;
      bottom: calc(var(--footer-height) + 0.5rem);
      z-index: 1225;
      width: auto;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
      background: #fff;
      padding: 0.6rem;
      margin: 0;
    }

    hr {
      margin: 1rem 0;
      color: rgba(0, 0, 0, .1);
      background-color: currentColor;
      border: 0;
      opacity: 1;
      opacity: 1;
    }

    /* small tweak so product list doesn't hide under the sticky billing */
    .products-container.mobile-has-sticky {
      padding-bottom: calc(var(--footer-height) + 4.25rem);
    }
  }

  /* Target the title in the product card */
  .product-card .card-body h6.card-title {
    display: flex;
    flex-direction: column;
    height: 100%;
    margin-bottom: 5px;

    margin-top: 0;
  }

  /* LIST VIEW: 2 items per row on all screens */
  .products-container[data-view="list-view"] .col-6,
  .products-container[data-view="list-view"] .col-md-3,
  .products-container[data-view="list-view"] .col-lg-2 {
    flex: 0 0 50%;
    max-width: 50%;
  }




  /* LIST VIEW: make each product row horizontal */
  .products-container[data-view="list-view"] .product-card {
    display: flex !important;
    flex-direction: row !important;
    align-items: center;
    justify-content: flex-start;
    padding: 0.4rem 0.75rem;
    text-align: left !important;
  }




  /* hide big top image in list view */
  .products-container[data-view="list-view"] .card-img-top {
    display: none !important;
  }

  /* middle: name + price */
  .products-container[data-view="list-view"] .card-body {
    flex: 1 1 auto;
    flex-direction: row;
    gap: 1.5rem;
    padding: 0;
    margin: 0;
    text-align: left !important;
  }

  .products-container[data-view="list-view"] .card-title {
    margin: 0;
  }

  .products-container[data-view="list-view"] .card-body .small {
    margin: 0;
    color: #d9534f;
    font-weight: 600;
  }

  /* right: Add button */
  .products-container[data-view="list-view"] .add-btn {
    flex: 0 0 auto;
    margin-left: auto;
    margin-top: 0;
    width: auto;
    padding: 3px 8px;
    font-size: 0.75rem;
  }

  /* ============ RESPONSIVE - MOBILE & TABLET ============ */

  /* Tablet View (768px - 991px) */
  @media (min-width: 768px) and (max-width: 991px) {

    /* Hide cart sidebar and show floating button like mobile */
    .right-section,
    .col-lg-custom {
      display: none !important;
    }

    .mobile-cart-btn {
      display: flex !important;
    }

    /* Make left section full width */
    .left-section,
    .col-md-7.left-section {
      flex: 0 0 100% !important;
      max-width: 100% !important;
    }

    /* Hide vertical divider on tablet */
    .vertical-line,
    .col-lg-divider {
      display: none !important;
    }

    /* 4 items per row in tablet card view */
    .products-container[data-view="card-view"] .col-6,
    .products-container[data-view="card-view"] .col-md-3,
    .products-container[data-view="card-view"] .col-lg-2 {
      flex: 0 0 25%;
      max-width: 25%;
    }

    /* Increase card size for tablet */
    .product-card {
      padding: 0.6rem;
    }

    .card-img-top {
      height: 120px;
    }

    .card-title {
      font-size: 0.95rem;
      margin: 0.25rem 0 0.1rem 0;
    }

    .card-body .small,
    .card-body>p {
      font-size: 0.95rem;
      margin: 0.1rem 0;
    }

    .add-btn {
      margin-top: 0.3rem;
      padding: 8px;
      font-size: 0.9rem;
    }

    /* Category styling for tablet */
    .category-item {
      padding: 8px 16px;
      font-size: 0.9rem;
    }

    /* Modal adjustments for tablet - FULL WIDTH */
    #cartModal .modal-dialog {
      margin: 0 !important;
      max-width: 100% !important;
    }

    #cartModal .modal-content {
      border-radius: 0 !important;
    }

    #cartModal .modal-body {
      padding: 1rem !important;
      width: 100% !important;
    }

    #cartModal .modal-body .right-section {
      display: flex !important;
      height: auto;
      min-height: calc(100vh - 60px);
      border: 1px solid #e9ecef !important;
      border-radius: 8px;
      overflow: visible;
      width: 100% !important;
      max-width: 100% !important;
      margin: 0 !important;
      padding: 1rem !important;
    }

    #cartModal .modal-body .order-details {
      max-height: none;
      min-height: 100px;
      flex: 0 1 auto;
      overflow-y: auto;
      margin-bottom: 1rem;
    }

    #cartModal .modal-body .billing-section {
      flex-shrink: 0;
      position: relative;
      bottom: 0;
      width: 100%;
    }
  }

  /* Mobile View (below 768px) */
  @media (max-width: 767px) {

    .right-section,
    .col-lg-custom {
      display: none !important;
    }

    .mobile-cart-btn {
      display: flex !important;
    }

    /* Make left section full width */
    .left-section {
      flex: 0 0 100% !important;
      max-width: 100% !important;
      padding: 0.5rem;
    }

    /* Hide vertical divider on mobile */
    .vertical-line,
    .col-lg-divider {
      display: none !important;
    }

    .products-container[data-view="card-view"] .row {
      margin-left: 0;
      margin-right: 0;
    }

    .billing-btns {
      flex-direction: column;
    }

    .billing-btns button {
      width: 100%;
    }

    /* Modal adjustments for mobile - FULL WIDTH */
    #cartModal .modal-dialog {
      margin: 0 !important;
      max-width: 100% !important;
    }

    #cartModal .modal-content {
      border-radius: 0 !important;
    }

    #cartModal .modal-body {
      padding: 1rem !important;
      width: 100% !important;
    }

    #cartModal .modal-body .right-section {
      display: flex !important;
      height: auto;
      min-height: calc(100vh - 60px);
      border: 1px solid #e9ecef !important;
      border-radius: 8px;
      overflow: visible;
      width: 100% !important;
      max-width: 100% !important;
      margin: 0 !important;
      padding: 1rem !important;
    }

    #cartModal .modal-body .order-details {
      max-height: none;
      min-height: 100px;
      flex: 0 1 auto;
      overflow-y: auto;
      margin-bottom: 1rem;
    }

    #cartModal .modal-body .billing-section {
      flex-shrink: 0;
      position: relative;
      bottom: 0;
      width: 100%;
    }
  }

  /* Desktop View (992px+) - Keep sidebar visible */
  @media (min-width: 992px) {
    .mobile-cart-btn {
      display: none !important;
    }

    .right-section,
    .col-lg-custom {
      display: flex !important;
    }
  }
</style>
<div class="container-fluid">
  <div class="row" style="min-height: calc(100vh - 120px);">
    <!-- Left Section (70%) -->
    <div class="left-section col-lg-8 col-md-7 col-sm-12 mb-4">
      <!-- Category Section -->
      <section class="category-container mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">Choose Category</h5>
          <!-- <a href="#" class="text-decoration-underline text-primary small">View All</a> -->
          <span class="category-count">76 categories</span>
        </div>

        <div class="category-scroll-wrapper">
          <button class="category-nav left" aria-label="Scroll categories left">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="1em" height="1em" fill="currentColor">
              <path
                d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
            </svg>
          </button>
          <div class="category-scroll-container" tabindex="0" role="listbox" aria-label="Categories">
            <div class="category-body d-flex flex-nowrap gap-2">
              <div class="category-item border rounded active">
                All Menu
              </div>
              <div class="category-item border rounded">Vanilla</div>
              <div class="category-item border rounded">Butterscotch</div>
              <div class="category-item border rounded">Chocolate</div>
              <div class="category-item border rounded">Strawberry</div>
              <div class="category-item border rounded">Vanilla</div>
              <div class="category-item border rounded">Pineapple</div>
              <div class="category-item border rounded">Kulfi</div>
              <div class="category-item border rounded">Cones</div>
              <div class="category-item border rounded">Coffee</div>
              <div class="category-item border rounded">Rocky Road</div>
            </div>
          </div>
          <button class="category-nav right" aria-label="Scroll categories right">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="1em" height="1em" fill="currentColor">
              <path
                d="M278.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-160 160c-12.5 12.5-32.8-12.5-45.3 0s-12.5-32.8 0-45.3L210.7 256 73.4 118.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l160 160z" />
            </svg>
          </button>
        </div>
      </section>

      <!-- Products Section -->
      <section class="products-container" data-view="card-view">
        <div class="products-header d-flex justify-content-between align-items-center mb-3">
          <div class="d-flex align-items-center">
            <h5 class="fw-bold mb-0 me-3">Products</h5>

            <div class="view-toggles btn-group btn-group-sm" role="group">
              <button class="btn btn-sm btn-primary active" id="cardViewBtn" aria-label="Card View">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em"
                  fill="currentColor">
                  <path
                    d="M0 80C0 53.5 21.5 32 48 32H192c26.5 0 48 21.5 48 48V224c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V80zm256 48v96c0 26.5 21.5 48 48 48H400c26.5 0 48-21.5 48-48V128c0-26.5-21.5-48-48-48H304c-26.5 0-48 21.5-48 48zm0 240v96c0 26.5 21.5 48 48 48H400c26.5 0 48-21.5 48-48V368c0-26.5-21.5-48-48-48H304c-26.5 0-48 21.5-48 48zM0 368c0-26.5 21.5-48 48-48H192c26.5 0 48 21.5 48 48V464c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V368z" />
                </svg>
              </button>
              <button class="btn btn-sm btn-outline-primary" id="listViewBtn" aria-label="List View">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em"
                  fill="currentColor">
                  <path
                    d="M40 32C17.9 32 0 49.9 0 72v64c0 22.1 17.9 40 40 40H224c22.1 0 40-17.9 40-40V72c0-22.1-17.9-40-40-40H40zm272 0c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H312zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H312zM40 288c-17.7 0-32 14.3-32 32v64c0 22.1 17.9 40 40 40H224c22.1 0 40-17.9 40-40V320c0-22.1-17.9-40-40-40H40zm272 0c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H312zM32 440c0 17.7 14.3 32 32 32H224c17.7 0 32-14.3 32-32s-14.3-32-32-32H64c-17.7 0-32 14.3-32 32zm280 0c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H312z" />
                </svg>
              </button>
            </div>
          </div>
          <span class="category-count text-muted">445 items</span>
        </div>
        <div class="row g-1">

          <!-- Example Product Card -->
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img src="https://images.pexels.com/photos/1362534/pexels-photo-1362534.jpeg" class="card-img-top"
                alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Strawberry</h6>
                <p class="small">₹100</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img src="https://images.pexels.com/photos/3631/summer-dessert-sweet-ice-cream.jpg" class="card-img-top"
                alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Vanilla</h6>
                <p class="small">₹120</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>

          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/1780466980/photo/close-up-of-fruit-in-plate-on-table.jpg?s=612x612&w=0&k=20&c=UvMyY4BDMoTGmfbixbaJF0IZ4lDdnyedqwgWWGJhI9o="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Mango</h6>
                <p class="small">₹85</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/1271786311/photo/summer-dessert-with-ice-cream-blueberries-raspberries-and-bilberries.jpg?s=612x612&w=0&k=20&c=Ock5C-i8TxNyd2ke3pEGbwrC5kzZ0o05gm-O5m8ioUc="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Black Currant</h6>
                <p class="small">₹110</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/165206308/photo/ice-cream.jpg?s=612x612&w=0&k=20&c=T34LOeNXw11AX8r_bKf4hstIv9T85HXUtM9_VocZldg="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Tender Coconut</h6>
                <p class="small">₹95</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/936933510/photo/pistachio-ice-cream-in-a-green-bowl.jpg?s=612x612&w=0&k=20&c=qBeDztCoEcAlUYPF4-yZx7Ied9S7l-ay9ijoM1YNyLE="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Pistachio</h6>
                <p class="small">₹120</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/690594312/photo/homemade-blueberry-ice-cream.jpg?s=612x612&w=0&k=20&c=HGrwPfdsFPqBO94zzREoS7Y-garXK2bqab6ZpEZAhjo="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Blueberry</h6>
                <p class="small">₹130</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/980042330/photo/ice-cream-cookie-sandwich.jpg?s=612x612&w=0&k=20&c=HXLfk_XgGvXa7kgUivQndfm7nIIEXHbCS7kjctpVOtA="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Cookies & Cream</h6>
                <p class="small">₹120</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/185234374/photo/caramel-sundae.jpg?s=612x612&w=0&k=20&c=-EMocSH_pFt3uxON39MR_hkMepLI_yRHZAQsCSCKBl0="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Caramel</h6>
                <p class="small">₹110</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/85642364/photo/ice-cream-and-chocolate-sandwich-cookies.jpg?s=612x612&w=0&k=20&c=RuzVKG5GBw3_M6u8DtKI0A6ATH3eAcg0mucI56FofdQ="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Oreo</h6>
                <p class="small">₹140</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/984488918/photo/portland-me-maines-soda-staple-moxie-is-an-increasingly-popular-ingredient-at-fine-dining.jpg?s=612x612&w=0&k=20&c=OyPmRkKKGBfqKu2UtLwao4LgtSS_0Nd6HvYa33-wTEA="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Coffee</h6>
                <p class="small">₹115</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/1455796721/photo/ice-cream-with-choco-and-mint-leaves-arad-romania.jpg?s=612x612&w=0&k=20&c=Y6cMXz45PCQ_z_9Vhj0OKZa7JOyEXR0JmuM5ExxzcW4="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Mint Choco</h6>
                <p class="small">₹125</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <div class="card product-card">
              <img
                src="https://media.gettyimages.com/id/2228048689/photo/red-velvet-waffles-with-ice-cream-and-rose-petal-garnish.jpg?s=612x612&w=0&k=20&c=ZY4cfnqHhriTS6B3LE4Lq_wCXW1pPl6MPh-GZPRMV0g="
                class="card-img-top" alt="Product" />
              <div class="card-body">
                <h6 class="card-title">Red Velvet</h6>
                <p class="small">₹150</p>
              </div>
              <button class="add-btn">Add</button>
            </div>
          </div>

        </div>
      </section>
    </div>
    <!-- Right Section (30%) -->
    <div class="right-section col-lg-4 col-md-4 col-sm-12 col-lg-custom">
      <!-- Dine-in / Pickup Options -->
      <section class="order-options mb-4">
        <div class="d-flex justify-content-between align-items-center" role="tablist" aria-label="Order type">
          <button class="btn btn-primary flex-grow-1 me-2" data-order="dine-in" data-outline="btn-outline-primary"
            aria-pressed="true">
            Dine In
          </button>

          <div class="d-flex flex-grow-1">
            <button class="btn btn-outline-primary w-100" data-order="takeaway" data-outline="btn-outline-primary"
              aria-pressed="false">
              Take away
            </button>
            <button class="btn btn-outline-secondary ms-2" aria-label="Fullscreen">
              <svg class="icon-expand" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="4 9 4 4 9 4"></polyline>
                <polyline points="15 4 20 4 20 9"></polyline>
                <polyline points="20 15 20 20 15 20"></polyline>
                <polyline points="9 20 4 20 4 15"></polyline>
              </svg>
            </button>
          </div>
        </div>

      </section>

      <!-- Selected Product / Order Details -->
      <section class="order-details mb-4 p-3 border rounded">
        <h6 class="fw-bold mb-3">Selected Items</h6>
        <ul class="list-unstyled mb-0">
          <li class="order-item d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-start item-info gap-3">
              <div class="item-content">
                <div class="d-flex align-items-start justify-content-between">
                  <span class="item-name">Strawberry</span>
                </div>
                <div class="d-flex align-items-center gap-2 mt-1">
                  <span class="item-price">₹100</span>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center">
              <button class="btn p-0 remove-btn me-2" aria-label="remove item">
                <svg class="trash-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em"
                  height="1em" fill="currentColor">
                  <path
                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                </svg>
              </button>
              <div class="qty-controls d-flex align-items-center">
                <button class="qty-btn" aria-label="decrease">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em"
                    fill="currentColor">
                    <path
                      d="M432 256c0 17.7-14.3 32-32 32L48 288c-17.7 0-32-14.3-32-32s14.3-32 32-32l352 0c17.7 0 32 14.3 32 32z" />
                  </svg>
                </button>
                <div class="qty-display">1</div>
                <button class="qty-btn" aria-label="increase">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em"
                    fill="currentColor">
                    <path
                      d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                  </svg>
                </button>
              </div>
            </div>
          </li>

          <li class="order-item d-flex justify-content-between align-items-center mb-3">
            <div class="d-flex align-items-start item-info gap-3">
              <div class="item-content">
                <div class="d-flex align-items-start justify-content-between">
                  <span class="item-name">Vanilla</span>
                </div>
                <div class="d-flex align-items-center gap-2 mt-1">
                  <span class="item-price">₹120</span>
                </div>
              </div>
            </div>

            <div class="d-flex align-items-center">
              <button class="btn p-0 remove-btn me-2" aria-label="remove item">
                <svg class="trash-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em"
                  height="1em" fill="currentColor">
                  <path
                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                </svg>
              </button>
              <div class="qty-controls d-flex align-items-center">
                <button class="qty-btn" aria-label="decrease">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em"
                    fill="currentColor">
                    <path
                      d="M432 256c0 17.7-14.3 32-32 32L48 288c-17.7 0-32-14.3-32-32s14.3-32 32-32l352 0c17.7 0 32 14.3 32 32z" />
                  </svg>
                </button>
                <div class="qty-display">1</div>
                <button class="qty-btn" aria-label="increase">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em"
                    fill="currentColor">
                    <path
                      d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                  </svg>
                </button>
              </div>
            </div>
          </li>
        </ul>
      </section>

      <!-- Billing Section -->
      <section class="billing-section p-3 border rounded">
        <!-- contact inputs at top: label left, input right, stacked rows -->
        <form class="billing-contacts mb-2" novalidate>
          <div class="billing-row d-flex align-items-center">
            <label for="billingEmail" class="billing-label mb-0">Email</label>
            <input id="billingEmail" name="billingEmail" type="email" class="form-control form-control-sm billing-input"
              placeholder="email@example.com" />
          </div>
          <div class="billing-row d-flex align-items-center">
            <label for="billingMobile" class="billing-label mb-0">Mobile</label>
            <input id="billingMobile" name="billingMobile" type="tel" class="form-control form-control-sm billing-input"
              placeholder="+91 98765 43210" />
          </div>
        </form>

        <div class="d-flex justify-content-between mb-2">
          <span>Subtotal</span>
          <span id="subtotalAmount">₹240</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span>Tax</span>
          <span id="taxAmount">₹24</span>
        </div>
        <hr />
        <div class="d-flex justify-content-between fw-bold mb-3">
          <span>Total</span>
          <span id="totalAmount">₹264</span>
        </div>

        <div class="billing-btns d-flex gap-2">
          <button type="button" class="btn btn-outline-primary w-100">
            Print
          </button>
          <button type="button" class="btn btn-outline-secondary w-100">
            Save as draft
          </button>
          <button type="button" class="btn btn-outline-success w-100">
            Save & New
          </button>
        </div>
      </section>
    </div>
  </div>
</div>





<!-- Mobile floating cart button (visible on small screens) -->
<button id="mobileCartBtn" class="mobile-cart-btn d-inline-flex d-md-none" aria-label="Open cart">
  <svg class="fs-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="1em" height="1em"
    fill="currentColor" aria-hidden="true">
    <path
      d="M0 24C0 10.7 10.7 0 24 0H69.5c22 0 41.5 12.8 50.6 32h411c26.3 0 45.5 25 38.6 50.4l-41 152.3c-8.5 31.4-37 53.3-69.5 53.3H170.7l5.4 28.5c2.2 11.3 12.1 19.5 23.6 19.5H488c13.3 0 24 10.7 24 24s-10.7 24-24 24H199.7c-34.6 0-64.3-24.6-70.7-58.5L77.4 54.5c-.7-3.8-4-6.5-7.9-6.5H24C10.7 48 0 37.3 0 24zM128 464a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm336-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z" />
  </svg>
  <span class="cart-badge badge bg-danger">0</span>
</button>

<!-- Cart Modal (uses existing right-section content when opened) -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
  <!-- make modal fullscreen on all viewport sizes so it covers navbar/sidebar/footer -->
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Your Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0 position-relative">
        <!-- right-section will be moved here on mobile -->
      </div>
    </div>
  </div>
</div>


<!-- ✅ Custom Script -->
<script>

  // --- Helper Functions for Price and Currency Formatting ---
  function parsePrice(text) {
    // Extract number from strings like '₹120'
    const n = String(text).replace(/[^0-9\.]/g, '');
    return parseFloat(n) || 0;
  }

  function formatCurrency(n) {
    // Show as integer rupee with symbol (uses toLocaleString for grouping thousands)
    return '₹' + Math.round(n).toLocaleString();
  }

  // --- Dynamic Billing Calculation ---
  // ★ REVISED calculateTotals() FUNCTION (Targets the new IDs) ★
  // --- Dynamic Billing Calculation (Vanilla JS) ---
  function calculateTotals() {
    let subtotal = 0;
    // 1. Use native selector for all order items
    const orderItems = document.querySelectorAll('.order-item');

    orderItems.forEach(item => { // Use native forEach loop
      // 2. Use native selectors and properties to get price and quantity
      const price = parsePrice(item.querySelector('.item-price').textContent);
      const qty = parseInt(item.querySelector('.qty-display').textContent, 10) || 0;
      subtotal += price * qty;
    });

    // 2. Calculate tax and total
    const tax = Math.round(subtotal * 0.1);
    const total = Math.round(subtotal + tax);

    const formattedSubtotal = formatCurrency(subtotal);
    const formattedTax = formatCurrency(tax);
    const formattedTotal = formatCurrency(total);

    // 3. Use native getElementById and textContent to update display
    document.getElementById('subtotalAmount').textContent = formattedSubtotal;
    document.getElementById('taxAmount').textContent = formattedTax;
    document.getElementById('totalAmount').textContent = formattedTotal;

    // Add custom logic hooks if needed
  }

  // --- Quantity Controls Handler (Fixes increment-by-two bug) ---
  // Remove any conflicting handlers first to ensure single execution
  $(document).off('click', '.qty-btn[aria-label="increase"]');
  $(document).off('click', '.qty-btn[aria-label="decrease"]');

  $(document).on('click', '.qty-btn', function (e) {
    e.preventDefault();
    e.stopPropagation(); // Prevents event from bubbling up and triggering duplicates

    const $btn = $(this);
    const $item = $btn.closest('.order-item');
    const $display = $item.find('.qty-display').first();
    let qty = parseInt($display.text(), 10) || 0;

    // Determine if increasing or decreasing (Checks class, content, and aria-label)
    if (($btn.attr('aria-label') || '').toLowerCase().includes('increase')) {
      qty += 1;
    } else if (($btn.attr('aria-label') || '').toLowerCase().includes('decrease')) {
      // Use Math.max(1, ...) to ensure quantity never goes below 1
      qty = Math.max(1, qty - 1);
    }

    $display.text(qty);
    calculateTotals(); // Update billing immediately
  });

  // --- Order Type Toggle (Dine In / Take away) ---
  $(document).on('click', '.order-options .btn', function (e) {
    e.preventDefault();
    const $btn = $(this);
    const type = $btn.data('order');
    if (!type) return;

    const $group = $btn.closest('.order-options').find('.btn');
    $group.each(function () {
      const $b = $(this);
      const outline = ($b.data('outline') || 'btn-outline-secondary').toString();
      const filled = outline.replace('btn-outline-', 'btn-');
      if ($b.is($btn)) {
        $b.removeClass(outline).addClass(filled).attr('aria-pressed', 'true');
      } else {
        $b.removeClass(filled).addClass(outline).attr('aria-pressed', 'false');
      }
    });

    $('.right-section').attr('data-order-type', type);
  });

  // --- Handle Remove Item ---
  $(document).on('click', '.remove-btn', function (e) {
    e.preventDefault();
    const $li = $(this).closest('.order-item');
    $li.fadeOut(180, function () {
      $(this).remove();
      calculateTotals();
    });
  });

  // --- Handle Add Item from Product Cards ---
  $(document).on('click', '.add-btn', function (e) {
    e.preventDefault();
    const $btn = $(this);
    const $card = $btn.closest('.card');
    const name = $card.find('.card-title').text().trim();
    const priceText = $card.find('.small').first().text().trim();
    const imgSrc = $card.find('img').attr('src') || '';

    // Check if item exists
    const $existing = $('.order-item').filter(function () {
      return $(this).find('.item-name').text().trim() === name;
    });

    if ($existing.length) {
      // Increment quantity if exists
      const $disp = $existing.first().find('.qty-display');
      let qty = parseInt($disp.text(), 10) || 0;
      qty += 1;
      $disp.text(qty);
      // Highlight animation
      $existing.first().css('background-color', '#f1fff1');
      setTimeout(() => $existing.first().css('background-color', ''), 220);
    } else {
      // Build and append new item HTML
      const $li = $(`
            <li class="order-item d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-start item-info gap-3">

                    <div class="item-content">
                        <div class="d-flex align-items-start justify-content-between">
                            <span class="item-name">${name}</span>
                        </div>

                        <div class="d-flex align-items-center gap-2 mt-1">
                            <span class="item-price">${priceText}</span>
                        </div>
                    </div>

                </div>

                <div class="d-flex align-items-center">
                    <button class="btn p-0 remove-btn me-2" aria-label="remove item">
                        <svg class="trash-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em" fill="currentColor"><path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/></svg>
                    </button>
                    <div class="qty-controls d-flex align-items-center">
                        <button class="qty-btn" aria-label="decrease">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" 
                                width="1em" height="1em" fill="currentColor">
                                <path d="M432 256c0 17.7-14.3 32-32 32L48 288c-17.7 
                                    0-32-14.3-32-32s14.3-32 32-32l352 0c17.7 0 32 14.3 32 32z"/>
                            </svg>
                        </button>

                        <div class="qty-display">1</div>

                        <button class="qty-btn" aria-label="increase">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" 
                                width="1em" height="1em" fill="currentColor">
                                <path d="M256 80c0-17.7-14.3-32-32-32s-32 
                                    14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </li>
        `);

      $('.order-details ul').append($li.hide());
      $li.fadeIn(200);
    }
    calculateTotals();
  });

  // --- Build Order Payload (Required for print/logging) ---
  function buildOrderPayload() {
    const orderType = $('.right-section').attr('data-order-type') || 'dine-in';
    const items = [];
    $('.order-item').each(function (i) {
      const $it = $(this);
      const name = $it.find('.item-name').first().text().trim();
      const qty = parseInt($it.find('.qty-display').first().text(), 10) || 0;
      const priceText = $it.find('.item-price').first().text().trim();
      const unitPrice = parsePrice(priceText);
      let pid = $it.data('product-id');
      if (!pid) {
        const $card = $('.product-card').filter(function () { return $(this).find('.card-title').text().trim() === name; }).first();
        if ($card.length) pid = $card.data('product-id') || $card.attr('id') || null;
      }
      if (!pid) pid = name.toLowerCase().replace(/[^a-z0-9]+/g, '-') + '-' + (i + 1);
      items.push({ productId: pid, name: name, quantity: qty, unitPrice: unitPrice, lineTotal: Math.round(unitPrice * qty) });
    });

    const subtotal = items.reduce((s, it) => s + it.lineTotal, 0);
    const tax = Math.round(subtotal * 0.1);
    const discount = 0;
    const total = subtotal + tax - discount;

    return {
      orderType: orderType,
      items: items,
      subtotal: subtotal,
      tax: tax,
      discount: discount,
      total: total,
      customerEmail: (document.getElementById('billingEmail') && document.getElementById('billingEmail').value) ? document.getElementById('billingEmail').value.trim() : '',
      customerMobile: (document.getElementById('billingMobile') && document.getElementById('billingMobile').value) ? document.getElementById('billingMobile').value.trim() : '',
      timestamp: new Date().toISOString()
    };
  }

  // --- Logging and Printing ---
  function logOrderToConsole(payload) {
    const p = payload || buildOrderPayload();
    console.groupCollapsed('Order payload —', p.orderType, p.timestamp);
    if (p.items && p.items.length) {
      console.table(p.items.map(i => ({ productId: i.productId, name: i.name, quantity: i.quantity, unitPrice: i.unitPrice, lineTotal: i.lineTotal })));
    } else {
      console.log('No items in order');
    }
    console.log('Subtotal:', p.subtotal);
    console.log('Tax:', p.tax);
    console.log('Discount:', p.discount);
    console.log('Total:', p.total);
    try {
      console.log('Customer Email:', p.customerEmail || '(none)');
      console.log('Customer Mobile:', p.customerMobile || '(none)');
    } catch (e) { /* ignore */ }
    console.log('Full payload JSON:', JSON.stringify(p));
    console.groupEnd();
    return p;
  }

  (function wirePrintLogger() {
    const $print = $('.billing-btns button').filter(function () { return $(this).text().trim().toLowerCase() === 'print'; }).first();
    if (!$print.length) return;
    $print.on('click', function (e) {
      logOrderToConsole();
      setTimeout(() => { try { window.print(); } catch (err) { console.error(err); } }, 150);
    });
  })();

  // --- Initialization ---
  // Run the calculation once the script loads to set the initial totals
  calculateTotals();

  // ⭐ END OF UNIFIED AND CORRECTED JAVASCRIPT CODE ⭐

  /* Mobile cart: move the existing right-section into a fullscreen modal on mobile
     and show a floating cart button on small screens. This preserves the single
     source of truth (we move the actual DOM node) so interactions inside the
     modal affect the real order. */
  (function setupMobileCart() {
    const $btn = $('#mobileCartBtn');
    const $modal = $('#cartModal');
    const $right = $('.right-section');
    const $modalBody = $('#cartModal .modal-body');

    function updateCartBadge() {
      const count = $('.order-item').length;
      const $badge = $('.cart-badge');
      $badge.text(count);
      if (count > 0) $badge.removeClass('d-none'); else $badge.addClass('d-none');
    }

    // Ensure badge is correct on load
    updateCartBadge();

    // Keep badge updated whenever totals are recalculated (qty/add/remove call calculateTotals())
    const _origCalculateTotals = calculateTotals;
    calculateTotals = function () {
      _origCalculateTotals();
      updateCartBadge();
      // totals change may change billing height (discounts/summary lines). Refresh vars.
      if (typeof window.updateModalVars === 'function') setTimeout(window.updateModalVars, 40);
    };

    // When the mobile cart button is clicked, move the right-section into the modal
    $btn.on('click', function (e) {
      e.preventDefault();
      if (!$('#right-placeholder').length) {
        $right.after('<div id="right-placeholder" style="display:none"></div>');
      }
      // blur any focused element so it's not inside an aria-hidden ancestor when modal opens
      try { if (document.activeElement && typeof document.activeElement.blur === 'function') document.activeElement.blur(); } catch (err) { /* ignore */ }

      // move node into modal body
      // (we previously injected a floating close button here; that UI was removed)
      // move node into modal body
      $modalBody.append($right);

      // show bootstrap modal
      const modal = new bootstrap.Modal(document.getElementById('cartModal'));
      modal.show();

      // ensure our dynamic --vh is updated when modal opens so modal sizing is correct
      if (typeof window.updateVh === 'function') window.updateVh();
      // measure modal/header/billing heights and publish CSS vars
      if (typeof window.updateModalVars === 'function') setTimeout(window.updateModalVars, 60);
      if (typeof window.ensureModalBillingVisible === 'function') setTimeout(window.ensureModalBillingVisible, 80);

      // after shown, focus modal content for accessibility
      $('#cartModal').one('shown.bs.modal', function () {
        const mc = document.getElementById('cartModal').querySelector('.modal-content');
        if (mc) {
          mc.setAttribute('tabindex', '-1');
          try { mc.focus(); } catch (e) { /* ignore */ }
        }
        // also update vars again after the modal is fully visible and laid out
        if (typeof window.updateModalVars === 'function') setTimeout(window.updateModalVars, 40);
      });
    });

    // When modal closes, move right-section back into its placeholder
    $('#cartModal').on('hidden.bs.modal', function () {
      const $ph = $('#right-placeholder');
      if ($ph.length) {
        $ph.replaceWith($right);
      }
      // floating close removed in markup/JS; nothing to clean up here
      // recalc totals and badge after moving back
      calculateTotals();
      if (typeof window.updateModalVars === 'function') setTimeout(window.updateModalVars, 60);
    });

    // update badge on document events that change cart
    $(document).on('click', '.add-btn, .remove-btn, .qty-btn', function () {
      // slight delay so DOM updates are applied
      setTimeout(updateCartBadge, 60);
    });
  })();

  // Mobile billing sticky logic ------------------------------------------
  (function mobileBillingSticky() {
    // Re-select elements inside the update function so references remain correct
    // even if the DOM node is moved between modal/body.
    const $cartModal = $('#cartModal');

    function updateSticky() {
      const $billing = $('.billing-section');
      const $products = $('.products-container');
      const w = window.innerWidth || document.documentElement.clientWidth;
      const modalOpen = $cartModal.hasClass('show');

      // Debug helper (can be removed later) to show when this runs
      if (window.console && window.console.debug) {
        console.debug('updateMobileBillingSticky', { w, modalOpen, hasClass: $billing.hasClass('mobile-sticky') });
      }

      if (w <= 600 && !modalOpen) {
        $billing.addClass('mobile-sticky');
        $products.addClass('mobile-has-sticky');
      } else {
        $billing.removeClass('mobile-sticky');
        $products.removeClass('mobile-has-sticky');
      }
    }

    // Run on load, resize, orientation change and when window regains focus
    $(window).on('resize orientationchange load focus', updateSticky);
    $(document).ready(updateSticky);

    // When modal opens/closes we should re-evaluate (modal show/hide via bootstrap)
    $('#cartModal').on('shown.bs.modal hidden.bs.modal', function () { setTimeout(updateSticky, 60); });

    // Also run after we move the right-section into/out of the modal (in setupMobileCart)
    // (setupMobileCart already triggers calculateTotals; we'll call updateSticky after modal handlers)
    // expose for manual calls if needed
    window.updateMobileBillingSticky = updateSticky;
    // initial
    setTimeout(updateSticky, 60);
  })();

  // "New Bill" button functionality to clear the order without a page reload
  $('#newBillBtn').on('click', function (e) {
    e.preventDefault(); // Prevent the link from navigating
    // Clear all items from the order list
    $('.order-details ul').empty();
    // Recalculate totals (which will set them to 0)
    if (typeof calculateTotals === 'function') calculateTotals();
  });

  // --- Fullscreen Toggle ---
  (function fullscreenToggle() {
    const fullscreenButton = document.querySelector('.btn[aria-label="Fullscreen"]');

    if (fullscreenButton) {
      fullscreenButton.addEventListener('click', function () {
        if (!document.fullscreenElement) {
          document.documentElement.requestFullscreen().catch(err => {
            console.error(`Error attempting to enable fullscreen mode: ${err.message}`);
          });
        } else {
          document.exitFullscreen();
        }
      });
    }
  })();


</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    // --- Utility Functions (Essential for calculations) ---
    function parsePrice(text) {
      const n = String(text).replace(/[^0-9\.]/g, '');
      return parseFloat(n) || 0;
    }
  });

</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    // --- Utility Functions (Essential for calculations) ---
    function parsePrice(text) {
      const n = String(text).replace(/[^0-9\.]/g, '');
      return parseFloat(n) || 0;
    }

    function formatCurrency(n) {
      return '₹' + Math.round(n).toLocaleString();
    }

    // --- Core Logic: Calculate Totals (Simplified for context) ---
    function calculateTotals() {
      let subtotal = 0;
      const orderItems = document.querySelectorAll('.order-item');

      orderItems.forEach(item => {
        const priceText = item.querySelector('.item-price').textContent;
        const qty = parseInt(item.querySelector('.qty-display').textContent, 10) || 0;
        const price = parsePrice(priceText);
        subtotal += price * qty;
      });

      const tax = Math.round(subtotal * 0.1);
      const total = Math.round(subtotal + tax);

      const subtotalElement = document.getElementById('subtotalAmount');
      const taxElement = document.getElementById('taxAmount');
      const totalElement = document.getElementById('totalAmount');

      if (subtotalElement) subtotalElement.textContent = formatCurrency(subtotal);
      if (taxElement) taxElement.textContent = formatCurrency(tax);
      if (totalElement) totalElement.textContent = formatCurrency(total);

      updateCartBadge(orderItems.length);
    }
    window.calculateTotals = calculateTotals;

    // --- Cart Badge Update ---
    function updateCartBadge(count) {
      const badge = document.querySelector('.cart-badge');
      if (badge) {
        badge.textContent = count;
        badge.classList.toggle('d-none', count === 0);
      }
    }

    // --- View Toggle Logic ---
    const productsContainer = document.querySelector('.products-container');
    const cardViewBtn = document.getElementById('cardViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');

    function handleViewToggle(isCardView) {
      if (!productsContainer || !cardViewBtn || !listViewBtn) return;

      productsContainer.setAttribute('data-view', isCardView ? 'card-view' : 'list-view');

      // Update active button state
      cardViewBtn.classList.toggle('btn-primary', isCardView);
      cardViewBtn.classList.toggle('btn-outline-primary', !isCardView);
      listViewBtn.classList.toggle('btn-primary', !isCardView);
      listViewBtn.classList.toggle('btn-outline-primary', isCardView);
      cardViewBtn.classList.toggle('active', isCardView);
      listViewBtn.classList.toggle('active', !isCardView);
    }

    if (cardViewBtn) cardViewBtn.addEventListener('click', () => handleViewToggle(true));
    if (listViewBtn) listViewBtn.addEventListener('click', () => handleViewToggle(false));

    // --- Category Toggle Logic ---
    const categoryItems = document.querySelectorAll('.category-item');
    categoryItems.forEach(item => {
      item.addEventListener('click', () => {
        categoryItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        // NOTE: In a real app, this is where you'd filter the products list
      });
    });

    // --- Category Scroll Logic ---
    const categoryScrollContainer = document.querySelector('.category-scroll-container');
    const navLeft = document.querySelector('.category-nav.left');
    const navRight = document.querySelector('.category-nav.right');

    function updateNavVisibility() {
      if (!categoryScrollContainer || !navLeft || !navRight) return;
      const el = categoryScrollContainer;
      const maxScroll = el.scrollWidth - el.clientWidth;

      if (maxScroll <= 2) {
        navLeft.style.display = 'none';
        navRight.style.display = 'none';
      } else {
        // Check if scrollbar is visible
        navLeft.style.display = el.scrollLeft > 5 ? 'inline-flex' : 'none';
        navRight.style.display = el.scrollLeft < maxScroll - 5 ? 'inline-flex' : 'none';
      }
    }

    function scrollByStep(direction) {
      if (!categoryScrollContainer) return;
      const el = categoryScrollContainer;
      // Scrolls by 60% of the visible container width
      const step = Math.round(el.clientWidth * 0.6);
      el.scrollBy({ left: direction === 'left' ? -step : step, behavior: 'smooth' });
    }

    // Attach click events to the buttons
    if (navLeft) navLeft.addEventListener('click', (e) => { e.preventDefault(); scrollByStep('left'); });
    if (navRight) navRight.addEventListener('click', (e) => { e.preventDefault(); scrollByStep('right'); });

    // Monitor scrolling and resizing to update arrow visibility
    if (categoryScrollContainer) {
      categoryScrollContainer.addEventListener('scroll', updateNavVisibility);
      categoryScrollContainer.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') { e.preventDefault(); scrollByStep('left'); }
        if (e.key === 'ArrowRight') { e.preventDefault(); scrollByStep('right'); }
      });
    }

    window.addEventListener('resize', updateNavVisibility);
    setTimeout(updateNavVisibility, 100); // Initial check

    // ---------------------------------------------------------------------
    // --- Delegation for Product/Order Interactions (Qty, Add, Remove) ---
    // ---------------------------------------------------------------------

    // This handles Add Item, Quantity adjustment, and Remove Item clicks efficiently
    document.addEventListener('click', function (e) {
      // --- 1. Add Item ---
      const addBtn = e.target.closest('.add-btn');
      if (addBtn) {
        e.preventDefault();
        // Since this function requires many helper functions (parsePrice, build HTML string, etc.)
        // we'll assume the full, detailed logic from the previous massive script is present here.
        // For example: handleAddItem(e);
        return;
      }

      // --- 2. Quantity Controls / Remove ---
      const orderItem = e.target.closest('.order-item');
      if (orderItem) {
        const removeBtn = e.target.closest('.remove-btn');

        if (removeBtn) {
          e.preventDefault();
          // Simple removal effect
          orderItem.style.transition = 'opacity 0.2s';
          orderItem.style.opacity = 0;
          setTimeout(() => {
            orderItem.remove();
            calculateTotals();
          }, 200);
          return;
        }
      }

      // --- 3. Order Type Toggle (Dine In / Take Away) ---
      const optionBtn = e.target.closest('.order-options .btn');
      if (optionBtn) {
        const group = optionBtn.closest('.order-options').querySelectorAll('.btn');
        group.forEach(btn => {
          const outline = btn.getAttribute('data-outline') || 'btn-outline-secondary';
          const filled = outline.replace('btn-outline-', 'btn-');

          if (btn === optionBtn) {
            btn.classList.remove(outline);
            btn.classList.add(filled);
            btn.setAttribute('aria-pressed', 'true');
          } else {
            btn.classList.remove(filled);
            btn.classList.add(outline);
            btn.setAttribute('aria-pressed', 'false');
          }
        });
        return;
      }

    });

    // --- Initial calculation on load ---
    calculateTotals();
  });
</script>