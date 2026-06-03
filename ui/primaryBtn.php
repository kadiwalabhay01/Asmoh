<?php
function renderPrimaryBtn($text = "Read More", $link = "#", $class = "")
{
?>
    <a href="<?php echo htmlspecialchars($link); ?>"
        class="ghost-btn inline-flex items-center gap-3 pl-5 p-[10px] text-16 text-primary border border-[#393185] rounded-full relative overflow-hidden transition-all duration-300 <?php echo $class; ?>">

        <span class="btn-text relative z-10">
            <?php echo htmlspecialchars($text); ?>
        </span>

        <div class="relative z-10 flex items-center">
            <div class="flex rounded-full aspect-square w-6 h-6 lg:w-7 lg:h-7 items-center justify-center bg-primary text-white p-2 lg:p-[10px] svg-container">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.6679 1.01621C14.6679 0.455017 14.2128 7.89857e-05 13.6518 7.43405e-05L4.50658 0C3.94538 -5.8064e-06 3.49045 0.454925 3.49045 1.01613C3.49044 1.57731 3.94537 2.03226 4.50656 2.03226L12.6356 2.03233V10.1613C12.6356 10.7226 13.0904 11.1775 13.6517 11.1775C14.2128 11.1775 14.6678 10.7226 14.6678 10.1613L14.6679 1.01621ZM1.43701 14.6677L14.3703 1.73472L12.9333 0.297686L0 13.2306L1.43701 14.6677Z"
                        fill="currentColor" />
                </svg>
            </div>
        </div>
    </a>

    <style>
        /* Base Button */
        .ghost-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            font-weight: 600;
            color: #058348;
            border: 1px solid #058348;
            border-radius: 999px;
            overflow: hidden;
            transition: all 0.4s ease;
            z-index: 10;
        }

        /* Background slide */
        .ghost-btn::before {
            content: "";
            position: absolute;
            inset: 0;
            background: #058348;
            transform: translateX(-100%);
            transition: transform 0.4s ease;
            z-index: 0;
        }

        /* Hover background */
        .ghost-btn:hover::before {
            transform: translateX(0);
        }

        /* TEXT MAGIC (left → right white fill) */
        .btn-text,
        .btn-arrow {
            position: relative;
            z-index: 10;

            background: linear-gradient(to right, #ffffff 50%, #058348 50%);
            background-size: 200% 100%;
            background-position: right;

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            transition: background-position 0.2s ease, transform 0.2s ease;
        }

        /* Hover text animation */
        .ghost-btn:hover .btn-text,
        .ghost-btn:hover .btn-arrow {
            background-position: left;
        }

        /* SVG container base */
        .svg-container {
            transition: all 0.5s ease;
        }

        /* Hover effect from button */
        .ghost-btn:hover .svg-container {
            background-color: #ffffff;
            color: #058348;
            /* subtle move */
        }
    </style>



<?php
}
?>