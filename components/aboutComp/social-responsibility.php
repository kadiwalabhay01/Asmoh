<section class="relative bg-[url('images/homeImages/about-bg.png')] bg-center bg-cover bg-no-repeat paddingy">
    <div class="contain">
        <div class=" text-center">

            <h2 class="text-50 font-bold leading-tight text-black">
                Social Responsibility at Asmoh
            </h2>

            <p class="mt-1 light-font max-w-[1375px] mx-auto">
                Our mission is to improve the quality of human life by enabling people to do more, feel better, and live longer through innovative and sustainable support.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-6 lg:gap-12 xl:gap-28 2xl:gap-36 text-center" data-aos="fade-up"
                    data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">

            <div class="flex flex-col items-center group">
                <div class="flex h-[64px] w-[64px] xl:h-[84px] xl:w-[84px] items-center justify-center rounded-full bg-[#dedbf0] text-primary">
                    <i class="fa-solid fa-heart-circle-plus text-[24px] xl:text-[30px] pulse-zoom"></i>
                </div>

                <h3 class="mt-3 text-24 font-medium leading-tight group-hover:text-[#393185] transition-colors duration-300">
                    Do More
                </h3>

                <p class="mt-1 max-w-[230px] text-16 leading-[1.7] font-light">
                    Expanding capabilities through accessible healthcare technology.
                </p>
            </div>

            <div class="flex flex-col items-center group">
                <div class="flex h-[64px] w-[64px] xl:h-[84px] xl:w-[84px] items-center justify-center rounded-full bg-[#dedbf0] text-primary">
                    <i class="fa-regular fa-sun text-[24px] xl:text-[30px] pulse-zoom"></i>
                </div>

                <h3 class="mt-3 text-24 font-medium leading-tight group-hover:text-[#393185] transition-colors duration-300">
                    Feel Better
                </h3>

                <p class="mt-1 max-w-[230px] text-16 leading-[1.7] font-light">
                    Holistic approaches to patient recovery and daily wellness.
                </p>
            </div>

            <div class="flex flex-col items-center group">
                <div class="flex h-[64px] w-[64px] xl:h-[84px] xl:w-[84px] items-center justify-center rounded-full bg-[#dedbf0] text-primary">
                    <i class="fa-solid fa-infinity text-[24px] xl:text-[30px] pulse-zoom"></i>
                </div>

                <h3 class="mt-3 text-24 font-medium leading-tight group-hover:text-[#393185] transition-colors duration-300">
                    Live Longer
                </h3>

                <p class="mt-1 max-w-[230px] text-16 leading-[1.7] font-light">
                    Sustainable innovation focusing on longevity and prevention.
                </p>
            </div>
        </div>
    </div>
</section>



<style>
    @keyframes pulse-scale {

        0%,
        100% {
            transform: scale(0.9);
        }

        50% {
            transform: scale(1.1);
        }
    }

    .group:hover .pulse-zoom {
        animation: pulse-scale 1.2s ease-in-out infinite;
    }
</style>