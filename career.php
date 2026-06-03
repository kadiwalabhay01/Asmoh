<?php include("components/header.php") ?>

<?php
$bgImage = $bgImage ?? "images/banner.png";
$title = $title ?? "Build Your Career With Purpose";
$pageSlug = $pageSlug ?? "Career";
$pageParent = $pageParent ?? null;

include("components/banner.php");
?>




<?php

$offers = [
    [
        "title" => "Collaborative Culture",
        "desc" => "Work alongside talented professionals in a supportive, team-driven environment.",
        "icon" => '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#393185]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 0 0-3-3.87" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>'
    ],
    [
        "title" => "Growth & Development",
        "desc" => "Continuous learning opportunities and clear pathways for career advancement.",
        "icon" => '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#393185]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h8v8" />
            </svg>'
    ],
    [
        "title" => "Innovation First",
        "desc" => "We encourage fresh thinking and invest in ideas that push pharmaceutical boundaries.",
        "icon" => '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#393185]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 22h4" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2a7 7 0 0 0-4 12.75c.63.44 1 1.15 1 1.91V17h6v-.34c0-.76.37-1.47 1-1.91A7 7 0 0 0 12 2z" />
            </svg>'
    ],
    [
        "title" => "Meaningful Impact",
        "desc" => "Contribute to healthcare solutions that improve lives across the globe.",
        "icon" => '<svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#393185]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12.5l2.2 2.2 4.8-4.8" />
            </svg>'
    ],
];



function renderOfferCard($offer)
{
    echo '
    <div class="p-6 lg:p-8 xl:px-16 border">
        <div class="flex flex-col items-start gap-4">
            <div>' . $offer["icon"] . '</div>
            <div>
                <h3 class="text-28 font-semibold">' . $offer["title"] . '</h3>
                <p class="text-20 font-light mt-2">' . $offer["desc"] . '</p>
            </div>
        </div>
    </div>';
}
?>

<section class="relative paddingy">
    <div class="contain">

        <h2 class="text-50 font-bold leading-tight text-black text-center">
            What We Offer
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 mt-10">

            <?php
            foreach ($offers as $offer) {
                renderOfferCard($offer);
            }
            ?>

        </div>

    </div>
</section>




<!-- <section class="relative paddingy bg-bglight">
    <div class="contain">

        <div class="flex flex-col items-center text-center">
            <h2 class="text-50 font-bold leading-none text-black">
                Ready to Make a Difference?
            </h2>
            <p class="mt-1 light-font max-w-[1375px]">
                We are always looking for talented individuals in research, manufacturing, quality assurance, regulatory affairs, and business development.
            </p>
        </div>

        <div class="flex items-center justify-center mt-10">
            <a href="#"
                class="relative inline-block overflow-hidden group bg-primary hover:bg-[#26205f] pl-[10px] lg:pl-4 rounded-full">

                <div class="relative z-10 flex items-center gap-3 p-2">
                    <span class="text-white font-bold">Apply Now</span>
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
</section> -->

<section class="relative paddingy bg-bglight">
    <div class="contain">

        <div class="flex flex-col items-center text-center">
            <h2 class="text-50 font-bold leading-none text-black">
                Join Our Team
            </h2>
            <p class="mt-2 light-font max-w-[1375px]">
                We’re always looking for passionate, talented individuals who are ready to make an impact. If you’re eager to grow, innovate, and be part of a dynamic team, we’d love to hear from you.
            </p>
            <p class="mt-1 light-font max-w-[1375px]">
                Send your resume and a brief introduction to <a href="mailto:info@asmohlab.com" class="text-primary hover:underline">info@asmohlab.com</a> and our team will get in touch with you if your profile matches our requirements.
            </p>
        </div>

    </div>
</section>



<?php include("components/footer.php") ?>