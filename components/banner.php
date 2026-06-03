<?php

$bgImage = $bgImage ?? "images/banner.png";
$title = $title ?? "Page Title";
$pageSlug = $pageSlug ?? "";
$pageParent = $pageParent ?? null;

?>

<section class="relative bg-cover bg-center bg-no-repeat pt-20 xl:pt-32"
    style="background-image:url('<?= $bgImage ?>')">

    <div class="absolute inset-0 bg-white/60"></div>

    <div class="contain relative z-10 py-16 xl:py-20">

        <!-- Heading -->
        <h1 class="text-50 font-semibold text-black">
            <?= $title ?>
        </h1>

        <!-- Breadcrumbs -->
        <div class="flex items-center gap-2 border-l-4 border-[#393185] pl-3">

            <a href="/" class="">
                Home
            </a>

            <?php if ($pageParent): ?>

                <span>/</span>

                <a href="<?= $pageParent['url'] ?>" class="">
                    <?= $pageParent['label'] ?>
                </a>

            <?php endif; ?>

            <?php if ($pageSlug): ?>

                <span class="">/</span>

                <span class="">
                    <?= $pageSlug ?>
                </span>

            <?php endif; ?>

        </div>




    </div>

</section>