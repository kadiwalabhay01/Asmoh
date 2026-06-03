<!-- mission -->

<?php
$items = [
    [
        "image" => "images/pageImages/Quality & Innovation.svg",
        "title" => "Quality & Innovation",
        "text" => "We maintain an uncompromising stance on quality. Our R&D department is dedicated to discovering novel drug delivery systems that improve patient compliance and therapeutic efficacy."
    ],
    [
        "image" => "images/pageImages/Technology.svg",
        "title" => "Technology",
        "text" => "Leveraging state-of-the-art infrastructure and automated production lines, we ensure precision at every stage of the manufacturing lifecycle, from raw material to final packaging."
    ],
    [
        "image" => "images/pageImages/Synergy & Service.svg",
        "title" => "Synergy & Service",
        "text" => "Our strength lies in our collaborative ecosystem. We work in synergy with global partners to deliver exceptional service and reliable pharmaceutical supplies across international borders."
    ],
];

renderThreeGridSection($items);
?>


<?php
function renderThreeGridSection($items = [])
{
    if (empty($items)) {
        return;
    }
?>


<section class="relative paddingy bg-bglight" id="vision">
    <div class="contain">

        <div class="flex flex-col items-center text-center">
            <h2 class="text-50 font-bold leading-tight text-black">
                Our Vision
            </h2>
            <p class="mt-1 light-font max-w-[1375px] mx-auto">
                To be a globally recognized pharmaceutical enterprise, trusted for innovation, quality, and accessible healthcare solutions that improve lives across communities and continents.
            </p>
        </div>


            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mt-6 xl:mt-12" data-aos="fade-up" data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">
                
                <?php foreach ($items as $item): ?>
                    <div class="rounded-[15px] overflow-hidden bg-white shadow-[0_18px_45px_rgba(15,23,42,0.08)] p-6 xl:p-10 group">

                        <div class="bg-[#dedbf0] p-3 xl:p-4 rounded-[15px] aspect-square flex items-center justify-center w-14 xl:w-16">
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($item['title'] ?? 'Section image', ENT_QUOTES, 'UTF-8'); ?>"
                                    class="w-full object-contain group-hover:animate-[spin-once_0.6s_ease-in-out] transition-transform duration-500" />
                            <?php endif; ?>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-24 font-medium leading-tight group-hover:text-[#393185] transition-colors duration-300">
                                <?php echo htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                            </h3>

                            <?php if (!empty($item['text'])): ?>
                                <p class="mt-3 font-light leading-[1.7]">
                                    <?php echo htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8'); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php
}
?>



<style>
@keyframes spin-once {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>

