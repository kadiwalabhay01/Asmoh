<?php include("components/header.php") ?>

<?php
$bgImage = $bgImage ?? "images/banner.png";
$title = $title ?? "About Us";
$pageSlug = $pageSlug ?? "About Us";
$pageParent = $pageParent ?? null;

include("components/banner.php");
?>



<section class="relative bg-white paddingy">
    <div class="contain">

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_35%] lg:gap-10 xl:gap-14 2xl:gap-24 items-center">

            <div class="">
                <h2 class="text-50 font-bold leading-tight text-black text-center lg:text-left">Company Overview</h2>

                <div class="lg:hidden mt-6">
                    <div class="overflow-hidden rounded-[15px]">
                        <img
                            src="images/pageImages/about1.png"
                            alt="Asmoh about"
                            class="w-full h-full object-cover" />
                    </div>
                </div>


                <p class="mt-4 leading-[1.85] font-light text-20">
                    We produce quality medicines which are the result of innovation and quality manufacturing by our team of highly qualified and quality conscious professionals.
                </p>
                <p class="mt-2 leading-[1.85] font-light text-20">
                    We aim to offer new products by combining the time-honored wisdom of traditional knowledge with sound clinical experience and the rigor of scientific research. We also employ the most advanced technologies in our product research, development and manufacturing in accordance with the pharmaceutical code of Good Manufacturing Practices.
                </p>
                <p class="mt-2 leading-[1.85] font-light text-20">
                    Our commitment to quality and continuous improvement is visible in every aspect of our business – be it sourcing, product development, manufacturing, packaging or logistics. With its manufacturing plant and offices spread out in India. Asmoh Laboratories Limited is poised to provide prime-quality pharmaceuticals in our quest for optimal health for consumers worldwide.
                </p>
            </div>

            <div class="hidden lg:block" data-aos="fade-left"
                    data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">
                <div class="h-full overflow-hidden rounded-[15px]">
                    <img
                        src="images/pageImages/about1.png"
                        alt="Scientist working in a laboratory"
                        class="w-full h-full object-cover" />
                </div>
            </div>

        </div>
    </div>
</section>





<?php include("components/aboutComp/mission-vision.php") ?>

<?php include("components/aboutComp/social-responsibility.php") ?>

<?php include("components/footer.php") ?>