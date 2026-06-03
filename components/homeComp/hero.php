<section id="hero" class="contain2 relative  min-[1600px]:aspect-[1920/999]">

    <video class="absolute inset-0 w-full h-full object-cover"
        autoplay muted loop playsinline>
        <source src="images/homeImages/home-bg.mp4" type="video/mp4">
    </video>

    <div class="absolute inset-0 bg-white/70"></div>

    <div class="absolute inset-0 bg-[linear-gradient(to_bottom,rgba(255,255,255,0.9)_0%,rgba(255,255,255,0.8)_25%,rgba(255,255,255,0.50)_45%,rgba(255,255,255,0.30)_100%),linear-gradient(to_right,rgba(255,255,255,0.40)_0%,rgba(255,255,255,0.18)_40%,rgba(255,255,255,0.10)_70%)]"></div>


    <div class="relative contain h-full flex items-center pt-20 lg:pt-28 xl:pt-32 min-[1600px]:pyt-0"  >

        <div class="flex items-center py-16 xl:py-24 min-[1600px]:py-0">

            <!-- LEFT CONTENT -->
            <div class="w-full max-w-[550px] lg:max-w-[690px] xl:max-w-none">

                <div class="">

                    <h2 class="font-bold text-manually-hero leading-none">
                        Where Innovation<br /> Meets Quality Healthcare
                    </h2>

                    <!-- <h3 class="font-semibold text-manually-hero2 leading-none mt-2 lg:tracking-tight">
                        Solutions for Better Health
                    </h3> -->
                </div>

                <p class="mt-4 leading-tight font-light text-[18px] md:text-[20px] 2xl:text-[25px]">
                    Driven by research, powered by technology, and committed to excellence — <br class="hidden xl:block">bringing effective and affordable medicines to the world.
                </p>

                <!-- BUTTON -->
                <div class="mt-6">
                    <a href="about-us.php#vision"
                        class="relative inline-block overflow-hidden group bg-primary hover:bg-[#26205f] pl-[10px] lg:pl-4 rounded-full">

                        <div class="relative z-10 flex items-center gap-3 p-2">
                            <span class="text-white font-bold"> Read More</span>
                            <div class="flex rounded-full aspect-square w-6 h-6 lg:w-9 lg:h-9 items-center justify-center bg-white p-2">
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" class="pulse-hover"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.6679 1.01621C14.6679 0.455017 14.2128 7.89857e-05 13.6518 7.43405e-05L4.50658 0C3.94538 -5.8064e-06 3.49045 0.454925 3.49045 1.01613C3.49044 1.57731 3.94537 2.03226 4.50656 2.03226L12.6356 2.03233V10.1613C12.6356 10.7226 13.0904 11.1775 13.6517 11.1775C14.2128 11.1775 14.6678 10.7226 14.6678 10.1613L14.6679 1.01621ZM1.43701 14.6677L14.3703 1.73472L12.9333 0.297686L0 13.2306L1.43701 14.6677Z"
                                        fill="currentColor" />
                                </svg>
                            </div>
                        </div>

                    </a>
                </div>

            </div>

        </div>


        <!-- SLIDER DOTS -->
        <!-- <div class="absolute bottom-2 right-6 flex gap-3">
            <div class="hero-dot w-[50px] lg:w-[73px] h-[7px] rounded-full cursor-pointer bg-secondary transition-all duration-300"
                data-index="0"></div>

            <div class="hero-dot w-[50px] lg:w-[73px] h-[7px] rounded-full cursor-pointer bg-secondary transition-all duration-300"
                data-index="1"></div>

            <div class="hero-dot w-[50px] lg:w-[73px] h-[7px] rounded-full cursor-pointer bg-secondary transition-all duration-300"
                data-index="2"></div>
        </div> -->

    </div>

</section>






<style>
    .hero-dot.active {
        background: #393185;
        width: 116px;
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.6s ease;
    }

    .hero-slide.active {
        opacity: 1;
    }
</style>



<script>
    const slides = document.querySelectorAll(".hero-slide"); // optional if you add slides
    const dots = document.querySelectorAll(".hero-dot");

    let current = 0;

    function showSlide(index) {

        dots.forEach((dot, i) => {

            if (i === index) {
                dot.classList.add(
                    "bg-primary",
                    "w-[70px]", // mobile active
                    "lg:w-[116px]" // desktop active
                );

                dot.classList.remove(
                    "bg-secondary",
                    "w-[50px]",
                    "lg:w-[73px]"
                );

            } else {
                dot.classList.add(
                    "bg-secondary",
                    "w-[50px]",
                    "lg:w-[73px]"
                );

                dot.classList.remove(
                    "bg-primary",
                    "w-[70px]",
                    "lg:w-[116px]"
                );
            }

        });

        current = index;
    }

    // AUTO SLIDE (safe)
    if (dots.length > 0) {
        setInterval(() => {
            const next = (current + 1) % dots.length;
            showSlide(next);
        }, 3000);
    }

    // CLICK EVENTS
    dots.forEach(dot => {
        dot.addEventListener("click", () => {
            showSlide(Number(dot.dataset.index));
        });
    });

    // INIT
    showSlide(0);
</script>