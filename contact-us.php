<?php include("components/header.php") ?>

<?php
$bgImage = $bgImage ?? "images/banner.png";
$title = $title ?? "Get in Touch";
$pageSlug = $pageSlug ?? "Contact Us";
$pageParent = $pageParent ?? null;

include("components/banner.php");
?>



<section class="relative paddingy">
    <div class="contain">


        <div class="grid grid-cols-1 lg:grid-cols-[0.82fr_1.18fr] gap-8 xl:gap-16 items-start">

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-1 gap-7 md:gap-12 lg:gap-7 justify-between h-full divide-y md:divide-y-0 lg:divide-y">

                <article class="">
                    <h2 class="text-28 font-medium leading-tight">
                        Registered Office
                    </h2>

                    <div class="mt-6 flex items-start gap-4 ">
                        <i class="fa-solid fa-location-dot text-primary text-[18px] mt-1"></i>
                        <span class=" xl:w-[50%]">
                            A-19, 1st Floor, Gazipur Village, Delhi- 110096 (India)
                        </span>
                    </div>
                </article>

                <article class="pt-6 md:pt-0 lg:pt-12">
                    <h2 class="text-28 font-medium leading-tight">
                        Corporate Office
                    </h2>

                    <div class="mt-6 flex items-start gap-4 ">
                        <i class="fa-solid fa-location-dot text-primary text-[18px] mt-1"></i>
                        <span class=" xl:w-[50%]">
                            D-320, 1ST Floor, Sector 63, Noida- 201307(Uttar Pradesh) (DELHI NCR ) India
                        </span>
                    </div>
                </article>

                <article class="pt-6 md:pt-0 lg:pt-12">

                    <h2 class="text-28 font-medium leading-tight">
                        Connect Us
                    </h2>

                    <div class="mt-6 flex items-center gap-4">
                        <i class="fa-solid fa-phone text-primary"></i>
                        <a class=" hover:text-primary/80" href="tel:+91-120-4516710"> +91-120-4516710
                        </a>
                    </div>

                    <div class="mt-3 flex items-center gap-4">
                        <i class="fa-regular fa-envelope text-primary"></i>
                        <a class=" hover:text-primary/80" href="mailto:info@asmohlab.com"> info@asmohlab.com
                        </a>
                    </div>

                    <div class="mt-3 flex items-center gap-4">
                        <i class="fa-solid fa-globe text-primary text-[18px] mt-1"></i>
                        <a class=" hover:text-primary/80" href="https://www.asmohlab.com/home.html" target="_blank"> www.asmohlab.com
                        </a>
                    </div>
                </article>

            </div>


            <div class="rounded-[10px] bg-white  border shadow-sm p-7 xl:p-10">
                <h2 class="text-28 font-medium leading-tight">
                    Send a Message
                </h2>

                <form class="mt-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-6">
                        <div>
                            <label for="full-name" class="block font-medium mb-2">
                                Full Name
                            </label>
                            <input
                                id="full-name"
                                type="text"
                                placeholder="Your Name"
                                class="w-full rounded-[5px] border bg-gray-50 px-4 py-[10px] text-black placeholder:text-gray-400 focus:outline-none focus:border-primary" />
                        </div>

                        <div>
                            <label for="email-address" class="block font-medium mb-2">
                                Email Address
                            </label>
                            <input
                                id="email-address"
                                type="email"
                                placeholder="your.email@example.com"
                                class="w-full rounded-[5px] border bg-gray-50 px-4 py-[10px] text-black placeholder:text-gray-400 focus:outline-none focus:border-primary" />
                        </div>

                        <div>
                            <label for="phone-number" class="block font-medium mb-2">
                                Phone Number
                            </label>
                            <input
                                id="phone-number"
                                type="text"
                                placeholder="9876543210"
                                class="w-full rounded-[5px] border bg-gray-50 px-4 py-[10px] text-black placeholder:text-gray-400 focus:outline-none focus:border-primary" />
                        </div>

                        <div>
                            <label for="subject" class="block font-medium mb-2">
                                Subject
                            </label>
                            <input
                                id="subject"
                                type="text"
                                placeholder="Inquiry about lab tests"
                                class="w-full rounded-[5px] border bg-gray-50 px-4 py-[10px] text-black placeholder:text-gray-400 focus:outline-none focus:border-primary" />
                        </div>

                        <div class="md:col-span-2">
                            <label for="message" class="block font-medium mb-2">
                                Message
                            </label>
                            <textarea
                                id="message"
                                rows="4w"
                                placeholder="How can we help you?"
                                class="w-full rounded-[5px] border bg-gray-50 px-4 py-[10px] text-black placeholder:text-gray-400 focus:outline-none focus:border-primary resize-none"></textarea>
                        </div>
                    </div>

                    <!-- <label class="mt-6 flex items-start gap-3 text-18 text-[#6c7f8f]">
                        <input type="checkbox" class="mt-1 h-[18px] w-[18px] rounded border-[#d6dbe0] text-primary focus:ring-primary" />
                        <span>
                            I agree to the <a href="#" class="text-primary hover:underline">Privacy Policy</a> and terms of service.
                        </span>
                    </label> -->

                    <!-- BUTTON -->
                    <button type="submit"
                        class="relative inline-block overflow-hidden group bg-primary hover:bg-[#26205f] pl-[10px] lg:pl-4 rounded-full mt-6">

                        <div class="relative z-10 flex items-center gap-3 p-2">
                            <span class="text-white font-bold"> Submit</span>
                            <div class="flex rounded-full aspect-square w-6 h-6 lg:w-9 lg:h-9 items-center justify-center bg-white p-2">
                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" class="pulse-hover"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M14.6679 1.01621C14.6679 0.455017 14.2128 7.89857e-05 13.6518 7.43405e-05L4.50658 0C3.94538 -5.8064e-06 3.49045 0.454925 3.49045 1.01613C3.49044 1.57731 3.94537 2.03226 4.50656 2.03226L12.6356 2.03233V10.1613C12.6356 10.7226 13.0904 11.1775 13.6517 11.1775C14.2128 11.1775 14.6678 10.7226 14.6678 10.1613L14.6679 1.01621ZM1.43701 14.6677L14.3703 1.73472L12.9333 0.297686L0 13.2306L1.43701 14.6677Z"
                                        fill="currentColor" />
                                </svg>
                            </div>
                        </div>
                    </button>

                </form>
            </div>
        </div>
    </div>
</section>



<section class="relative paddingy bg-bglight">
    <div class="contain">
        <div class="w-full aspect-[16/5] min-h-[350px] overflow-hidden rounded-[20px]">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14008.891948097413!2d77.37160785245729!3d28.623078260714756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ceff5d2a061a9%3A0x51f760ceacea8fe2!2sASMOH%20LABORATORIES%20LTD.!5e0!3m2!1sen!2sin!4v1775106536809!5m2!1sen!2sin"
                class="w-full h-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>




<?php include("components/footer.php") ?>