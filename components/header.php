<?php
$page = basename($_SERVER['PHP_SELF']);
include 'components/meta.php';
?>

<?php
function navLinks($page, $isMobile = false)
{
  $links = [
    [
      "label" => "Home",
      "url" => "./",
      "active_file" => "index.php"
    ],
    [
      "label" => "About Us",
      "url" => "about-us.php",
      "active_file" => "about-us.php"
    ],
    // [
    //   "label" => "Global Presence",
    //   "url" => "#",
    //   "active_file" => "#"
    // ],
    [
      "label" => "Our Products",
      "url" => "products.php",
      "active_file" => "products.php"
    ],
    // [
    //   "label" => "About Us",
    //   "url" => null,
    //   "active_file" => null,
    //   "children" => [
    //     [
    //       "label" => "",
    //       "url" => ""
    //     ],
    //     [
    //       "label" => "S",
    //       "url" => ""
    //     ],
    //   ]
    // ],

    [
      "label" => "Manufacturing",
      "url" => "manufacturing.php",
      "active_file" => "manufacturing.php"
    ],
    [
      "label" => "Career",
      "url" => "career.php",
      "active_file" => "career.php"
    ],
     [
      "label" => "Contact Us",
      "url" => "contact-us.php",
      "active_file" => "contact-us.php"
    ],

  ];

  foreach ($links as $link) {

    /* ---------- detect active child ---------- */
    $isChildActive = false;
    if (!empty($link['children'])) {
      foreach ($link['children'] as $child) {
        if ($page === basename($child['url'])) {
          $isChildActive = true;
        }
      }
    }

    $active = ($page === $link['active_file'] || $isChildActive) ? 'text-primary' : '';
    $activeM = ($page === $link['active_file'] || $isChildActive) ? 'text-primary bg-gray-100' : '';

    /* ================= MOBILE ================= */
    if ($isMobile) {

      if (!empty($link['children'])) {

        echo '<div class="border-b border-[#D6D6D6]">';

        echo '<div class="mobile-parent flex justify-between items-center px-4 py-[14px] cursor-pointer ' . $activeM . '">';
        echo '<span>' . $link['label'] . '</span>';
        echo '<i class="fa-solid fa-chevron-down transition-transform"></i>';
        echo '</div>';

        echo '<div class="mobile-children ' . ($isChildActive ? '' : 'hidden') . '">';

        foreach ($link['children'] as $child) {
          $childActive = ($page === basename($child['url'])) ? 'text-primary bg-gray-100' : ' ';

          echo '<a href="' . $child['url'] . '" class="block py-[10px] pl-8 pr-4 text-[14px] border-b border-[#eee] ' . $childActive . '">';
          echo $child['label'];
          echo '</a>';
        }

        echo '</div>';
        echo '</div>';
      } else {
        echo '<a href="' . $link['url'] . '" class="block py-[14px] px-4 border-b border-[#D6D6D6] ' . $activeM . '">';
        echo $link['label'];
        echo '</a>';
      }
    }

    /* ================= DESKTOP ================= */ else {

      if (!empty($link['children'])) {

        echo '<div class="relative group">';

        // NOT clickable
        echo '<span class="relative flex items-center text-white gap-1 cursor-default ' . $active . '">';
        echo $link['label'] . ' <i class="fa-solid fa-chevron-down text-[12px]"></i>';
        echo '</span>';

        echo '<div class="absolute left-0 top-full mt-0 pt-2 hidden group-hover:block bg-white shadow-md rounded-md min-w-[220px] overflow-hidden z-50">';

        foreach ($link['children'] as $child) {
          $childActive = ($page === basename($child['url'])) ? '' : '';

          echo '<a href="' . $child['url'] . '" class="block px-4 py-2 text-[16px] text-secondary hover:bg-gray-100 ' . $childActive . '">';
          echo $child['label'];
          echo '</a>';
        }

        echo '</div>';
        echo '</div>';
      } else {
        echo '<a href="' . $link['url'] . '" class="relative hover:text-[#393185] text-15 uppercase ' . $active . '">';
        echo $link['label'];
        echo '</a>';
      }
    }
  }
}

?>





<nav id="site-header" class="contain2 absolute left-1/2 -translate-x-1/2 z-50 transition-all duration-300 ease-in-out">
  <div id="header-inner" class="contain py-3 lg:py-5">

    <div class="flex justify-between items-center text-16 ">

      <!-- LOGO -->
      <div class="flex justify-center items-center pl-2 lg:pl-0">
        <a href="./" class="">
          <img src="images/Asmoh-logo.png" alt="ASMOH Logo" class="w-[150px] xl:w-[210px] object-contain" />
        </a>
      </div>

      <!-- HAMBURGER -->
      <button id="menu-btn" class="lg:hidden flex flex-col gap-[6px] pr-6">
        <span class="w-8 h-[2px] bg-black"></span>
        <span class="w-6 h-[2px] bg-black"></span>
        <span class="w-4 h-[2px] bg-black"></span>
      </button>


      <!-- DESKTOP MENU -->
      <div class="hidden lg:flex items-center gap-[20px] 2xl:gap-[30px]">
        <?php navLinks($page); ?>

        <!-- <a href="contact-us.php"
          class="relative inline-block overflow-hidden group bg-primary hover:bg-[#26205f] pl-[10px] lg:pl-4 rounded-full">

          <div class="relative z-10 flex items-center gap-3 p-2">
            <span class="text-white font-bold">Connect With Us</span>
            <div class="flex rounded-full aspect-square w-6 h-6 lg:w-9 lg:h-9 items-center justify-center bg-white p-2">
              <svg width="15" height="15" viewBox="0 0 15 15" fill="none" class="pulse-hover"
                xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M14.6679 1.01621C14.6679 0.455017 14.2128 7.89857e-05 13.6518 7.43405e-05L4.50658 0C3.94538 -5.8064e-06 3.49045 0.454925 3.49045 1.01613C3.49044 1.57731 3.94537 2.03226 4.50656 2.03226L12.6356 2.03233V10.1613C12.6356 10.7226 13.0904 11.1775 13.6517 11.1775C14.2128 11.1775 14.6678 10.7226 14.6678 10.1613L14.6679 1.01621ZM1.43701 14.6677L14.3703 1.73472L12.9333 0.297686L0 13.2306L1.43701 14.6677Z"
                  fill="currentColor" />
              </svg>
            </div>
          </div>

        </a> -->

      </div>

    </div>
  </div>

  <!-- MOBILE MENU -->
  <div id="mobile-menu"
    class="fixed top-0 left-0 w-[60px] h-[100dvh] bg-white -translate-x-full transition-transform duration-300 z-50 lg:hidden flex flex-col">


    <div class="flex justify-between items-center px-4 py-[14px] border-b ">

      <div class="flex justify-center items-center">
        <a href="./" class="">
          <img src="images/Asmoh-logo.png" alt="ASMOH Logo" class="w-[140px] object-contain" />
        </a>
      </div>


      <button id="mobile-menu-close" class="text-[50px] font-medium leading-none pr-1">×</button>
    </div>

    <div class="flex-1 overflow-y-auto pb-4 text-20">
      <?php navLinks($page, true); ?>

    </div>

    <!-- <div class="flex items-center justify-between mt-4 py-[14px] bg-primary text-white px-8 w-full">
      <div class="flex items-center gap-2">
        <a href="" target="_blank">
          <i class="fa-brands fa-x-twitter text-[20px]"></i>
        </a>
      </div>

      <div class="flex items-center gap-2">
        <a href="" target="_blank">
          <i class="fa-brands fa-linkedin-in text-[21px]"></i>
        </a>
      </div>

      <div class="flex items-center gap-2">
        <a href="" target="_blank">
          <i class="fa-brands fa-facebook text-[21px]"></i>
        </a>
      </div>

      <div class="flex items-center gap-2">
        <a href="" target="_blank">
          <i class="fa-brands fa-instagram text-[22px]"></i>
        </a>
      </div>

    </div> -->



  </div>
</nav>





<script>
  const menu = document.getElementById("mobile-menu");
  const menuBtn = document.getElementById("menu-btn");
  const closeBtn = document.getElementById("mobile-menu-close");

  let scrollY = 0; // we'll store it in a variable instead of reading style.top later

  function openMenu() {
    scrollY = window.scrollY; // remember position

    menu.classList.remove("-translate-x-full");

    // Lock body
    document.body.style.position = "fixed";
    document.body.style.top = `-${scrollY}px`;
    document.body.style.width = "100%";
    document.body.style.overflowY = "hidden";
  }

  function closeMenu() {
    menu.classList.add("-translate-x-full");

    // Unlock body — do NOT force scrollTo
    document.body.style.position = "";
    document.body.style.top = "";
    document.body.style.width = "";
    document.body.style.overflowY = "";

    // Most modern browsers will keep the scroll position automatically now
    // But on iOS Safari we help it a tiny bit (without animation/jump)
    window.scrollTo({
      top: scrollY,
      behavior: "instant"
    });
  }

  menuBtn.addEventListener("click", () => {
    if (menu.classList.contains("-translate-x-full")) {
      openMenu();
    } else {
      closeMenu();
    }
  });

  closeBtn.addEventListener("click", closeMenu);

  // Close on Escape
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && !menu.classList.contains("-translate-x-full")) {
      closeMenu();
    }
  });
</script>


<style>
  #mobile-menu {
    width: 100%;
  }

  #menu-backdrop {
    transition: opacity 0.3s ease;
  }
</style>




<script>
  document.querySelectorAll(".mobile-parent").forEach(row => {
    row.addEventListener("click", () => {
      const children = row.nextElementSibling;
      const icon = row.querySelector("i");

      children.classList.toggle("hidden");
      icon.classList.toggle("rotate-180");
    });
  });
</script>