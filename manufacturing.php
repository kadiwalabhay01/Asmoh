<?php include("components/header.php") ?>

<?php
$bgImage = $bgImage ?? "images/banner.png";
$title = $title ?? "Manufacturing";
$pageSlug = $pageSlug ?? "Manufacturing";
$pageParent = $pageParent ?? null;

include("components/banner.php");
?>

<?php
$tabs = [
    [
        "id" => "manufacturing",
        "icon" => "fa-solid fa-industry",
        "label" => "Manufacturing Facility",
        "file" => "manufacturing.php",
    ],
    [
        "id" => "quality",
        "icon" => "fa-solid fa-microscope",
        "label" => "Quality Control",
        "file" => "quality.php",
    ],
    [
        "id" => "regulatory",
        "icon" => "fa-solid fa-gavel",
        "label" => "Regulatory Affairs",
        "file" => "regulatory.php",
    ],
];
?>

<?php
function renderComplianceCard($title, $description, $icon = "o")
{
    echo '
    <div class="border border-[#d9dee7] border-r-0 last:border-r p-5 md:p-6 min-h-[140px] 2xl:px-10 group">
        <div class="text-[#12a150] text-lg font-semibold mb-4 ">
        <i class="' . htmlspecialchars($icon) . ' text-primary text-[20px] group-hover:scale-[1.3] transition-transform duration-500"></i>
        </div>
        <h4 class="text-24 font-medium group-hover:text-[#393185] transition-colors duration-300">
            ' . htmlspecialchars($title) . '
        </h4>
        <p class="font-light leading-[1.6]">
            ' . htmlspecialchars($description) . '
        </p>
    </div>';
}

function renderUnitRow($unit, $title, $description, $isLast = false)
{
    $borderClass = $isLast ? '' : 'border-b border-[#d9dee7]';
    echo '
    <div class="grid grid-cols-[90px_1fr] md:grid-cols-[120px_1fr] gap-4 md:gap-6 px-5 md:px-8 py-6 ' . $borderClass . '">
        <div class="text-primary font-semibold text-28 leading-none">
            ' . htmlspecialchars($unit) . '
        </div>
        <div>
            <h4 class="text-24 font-semibold">
                ' . htmlspecialchars($title) . '
            </h4>
            <p class="font-light leading-[1.7]">
                ' . htmlspecialchars($description) . '
            </p>
        </div>
    </div>';
}
?>

<section class="relative paddingy">
    <div class="contain">
        <div class="">
            <h2 class="text-50 font-bold leading-tight text-black">
                Manufacturing Overview
            </h2>
            <p class=" leading-[1.8] mt-6">
                Asmoh Laboratories operates four dedicated manufacturing units, each designed for specific product categories. Our facilities are equipped with modern machinery, automated production lines, and robust quality assurance systems.
            </p>
            <p class=" leading-[1.8] ">
                Every facility undergoes regular audits and inspections to ensure compliance with national and international regulatory requirements. Our commitment to process excellence ensures consistent quality across every batch.
            </p>
        </div>
    </div>

</section>


<section class="relative paddingy bg-bglight">
    <div class="contain">

        <h2 class="text-50 font-bold leading-tight text-black">
            Quality Assurance &amp; Compliance
        </h2>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 border border-[#d9dee7] mt-8">
            <?php
            renderComplianceCard("GMP Certified", "All manufacturing units comply with Good Manufacturing Practice standards.", "fa-solid fa-shield");
            renderComplianceCard("ISO Certified", "International Organization for Standardization quality management systems.", "fa-solid fa-flask");
            renderComplianceCard("WHO Guidelines", "Adherence to WHO health organization pharmaceutical production guidelines.", "fa-solid fa-user-md");
            renderComplianceCard("Quality Control Labs", "In-house analytical and microbiological testing at every production stage.", "fa-solid fa-vial");
            ?>
        </div>
    </div>

</section>

<section class="relative paddingy">
    <div class="contain">

        <div class="">

            <h2 class="text-50 font-bold leading-tight text-black">
                Our Manufacturing Units
            </h2>
        </div>

        <div class="border border-[#d9dee7] bg-white mt-8">
            <?php
            renderUnitRow("Unit I", "Oral Solid Dosage Forms", "K. No. 705, Vill. Malku Majra, Nalagarh Road, Baddi Dist.-Solan (H.P.) India");
            renderUnitRow("Unit II", "Liquid & Semi-Solid Formulations", "Vill. Sandoli, Nalagarh Road, Baddi, Distt. Solan (H.P.) India");
            renderUnitRow("Unit III", "Injectable & Sterile Products", "14th Mile Stone, Rudrapur-Kashipur Road, Village – Alakhdevi, PO – Premnagar, Gadarpur, Udhamsingh Nagar Uttarakhand – India");
            renderUnitRow("Unit IV", "Nutraceuticals & Specialty Products", "Plot No.115 & 116, Khasra No. 270 & 271, Vill. Lakeshwari, Bhagwanpur, Roorkee-247667, Distt. (Haridwar), Uttarakhand - (India)", true);
            ?>
        </div>

    </div>
</section>



<?php include("components/footer.php") ?>