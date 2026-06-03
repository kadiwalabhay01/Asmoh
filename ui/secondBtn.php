<?php
function renderSecondBtn($text = "Contact Us", $link = "#", $class = "")
{
?>
    <a href="<?php echo htmlspecialchars($link); ?>"
        class="second-btn relative inline-flex items-center justify-center px-8 py-3 rounded-full font-medium text-[#1f2937] backdrop-blur-md bg-white/40 overflow-hidden transition-all duration-300 <?php echo $class; ?>">

        <!-- Gradient edge glow -->
        <span class="btn-border"></span>

        <!-- Inner glow -->
        <span class="btn-inner-glow"></span>

        <!-- Text -->
        <span class="relative z-10">
            <?php echo htmlspecialchars($text); ?>
        </span>
    </a>

    <style>
        .second-btn {
            position: relative;
        }

        /* Gradient border glow */
        .second-btn .btn-border {
            position: absolute;
            inset: 0;
            border-radius: 999px;
            border: 1px solid transparent;
            background: linear-gradient(to top right, rgba(255, 255, 255, 0.6), transparent);
            pointer-events: none;
        }

        /* Inner soft glow */
        .second-btn .btn-inner-glow {
            position: absolute;
            inset: 0;
            border-radius: 999px;
            box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.3);
            pointer-events: none;
        }

        /* Hover effect */
        .second-btn:hover {
            background: rgba(255, 255, 255, 0.6);
            transform: translateY(-2px);
        }

        /* Slight glow increase on hover */
        .second-btn:hover .btn-inner-glow {
            box-shadow: inset 0 0 14px rgba(255, 255, 255, 0.5);
        }
    </style>

<?php
}
?>