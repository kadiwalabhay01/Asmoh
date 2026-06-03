<section class="bg-[url('images/footer.png')] bg-cover bg-no-repeat text-white " id="contact-us">
    <div class="contain">


        <section class="w-full py-12">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_.8fr_0.8fr_1fr] gap-8 text-16">

                <!-- Column 1 -->
                <div class="flex flex-col items-start mt-4 md:mt-0">

                    <div class="flex">
                        <a href="./" class="">
                            <img src="images/footer-logo.png" alt="ASMOH" class="w-[164px] object-contain" />
                        </a>
                    </div>

                    <p class="font-light leading-tight mt-7 pr-8">
                        A GMP & ISO Certified pharmaceutical company delivering quality healthcare solutions across 25+ countries worldwide.
                    </p>

                    

                </div>


                <!-- Column 2 -->
                <div class="flex flex-col items-start lg:ml-12  mt-4 md:mt-0 xl:pl-8 ">

                    <h2 class=" font-semibold text-22">
                        Quick Links
                    </h2>

                    <ul id="quick-list" class="space-y-2 mt-4"></ul>

                    <script>
                        function createQuickItem(text2, link) {
                            return `
                                    <li>
                                            <a href="${link}"
                                                class="relative link-funderline font-light">
                                                        ${text2}
                                            </a>
                                        </li>
                                `;
                        }

                        const quick = [
                            // {
                            //     text2: "Home",
                            //     link1: "./"
                            // },
                            {
                                text2: "About Us",
                                link1: "about-us.php"
                            },
                            // {
                            //     text2: "Our Products",
                            //     link1: "#"
                            // },

                            {
                                text2: "Manufacturing",
                                link1: "manufacturing.php"
                            },
                            {
                                text2: "Career",
                                link1: "career.php"
                            },
                            {
                                text2: "Contact Us ",
                                link1: "contact-us.php"
                            },
                        ];

                        document.getElementById("quick-list").innerHTML =
                            quick.map(item => createQuickItem(item.text2, item.link1)).join("");
                    </script>
                </div>


                <!-- Column 3 -->
                <div class="flex flex-col items-start mt-4 md:mt-0 ">

                    <h2 class=" font-semibold text-22">
                        Useful Links
                    </h2>

                    <ul id="support-list" class="space-y-2 mt-4"></ul>

                    <script>
                        function createSupportItem(text2, link) {
                            return `
                                    <li>
                                            <a href="${link}"
                                                class="relative link-funderline font-light">
                                                        ${text2}
                                            </a>
                                        </li>
                                `;
                        }

                        const support = [{
                                text2: "Allopathic",
                                link1: "products.php#allopathic"
                            },
                            {
                                text2: "Nutraceuticals",
                                link1: "products.php#nutraceutical"
                            },
                            {
                                text2: "Veterinary",
                                link1: "products.php#veterinary"
                            },
                            {
                                text2: "Asmoh Protech",
                                link1: "products.php#asmohprotech"
                            },
                        ];

                        document.getElementById("support-list").innerHTML =
                            support.map(item => createSupportItem(item.text2, item.link1)).join("");
                    </script>
                </div>


                <!-- Column 4 -->
                <div class="flex flex-col items-start mt-4 md:mt-0">

                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-2">
                            <img src="images/mail.svg" class=" w-4" />
                            <a href="mailto:info@asmohlab.com" class="hover:underline">
                                info@asmohlab.com
                            </a>
                        </div>

                        <div class="flex items-center gap-2">
                            <img src="images/call.svg" class=" w-4" />
                            <a href="tel:+91 1204516710 " class="hover:underline">
                                +91 120-4516710
                            </a>
                        </div>
                    </div>

                    <!-- Social Icons  -->
                    <div class="flex items-center gap-5 mt-6">
                        <!-- <div class="flex items-center gap-2">
                            <a href="" target="_blank">
                                <i class="fa-brands fa-x-twitter text-[21px]"></i>
                            </a>
                        </div> -->

                        <!-- <div class="flex items-center gap-2">
                            <a href="" target="_blank">
                                <i class="fa-brands fa-linkedin-in text-[23px]"></i>
                            </a>
                        </div> -->

                        <div class="flex items-center gap-2">
                            <a href="https://www.facebook.com/asmohlaboratoriesltd" target="_blank">
                                <i class="fa-brands fa-facebook text-[22px]"></i>
                            </a>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="https://www.youtube.com/channel/UCkxZ7Zo00qbOYyAIUFAL6ZQ" target="_blank">
                                <i class="fa-brands fa-youtube text-[22px]"></i>
                            </a>
                        </div>

                        <!-- <div class="flex items-center gap-2">
                            <a href="" target="_blank">
                                <i class="fa-brands fa-instagram text-[24px]"></i>
                            </a>
                        </div> -->

                    </div>

                    <!-- <h2 class="text-20 font-medium flex gap-2">
                        <img src="images/location.svg" class="w-3" />
                        Address:
                    </h2>
                    <p class=" tracking-tight mt-2">
                        D-320, 1ST Floor, Sector 63, Noida- 201307, Uttar Pradesh (DELHI NCR) India
                    </p> -->

                    <!-- <div class="w-full h-full mt-4 overflow-hidden rounded-md">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14008.891948097413!2d77.37160785245729!3d28.623078260714756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ceff5d2a061a9%3A0x51f760ceacea8fe2!2sASMOH%20LABORATORIES%20LTD.!5e0!3m2!1sen!2sin!4v1775106536809!5m2!1sen!2sin"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div> -->

                </div>


            </div>
        </section>


        <section class="w-full border-t">
            <div class="text-18 flex flex-col lg:flex-row justify-between py-4 xl:py-6 text-white font-light">

                <div class="flex order-2 mt-4 lg:mt-0 lg:order-1">
                    <p class="">
                        <span class="text-secondary font-medium">ASMOH</span> &nbsp; Copyright @ 2026 All rights reserved.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 sm:gap-5 lg:gap-16 order-1 lg:order-2">
                    <div class="flex items-center">
                        <a href="" class="hover:underline">
                           Privacy Policy
                        </a>
                    </div>

                    <div class="flex items-center">
                        <a href="" class="hover:underline">
                            Terms of Use
                        </a>
                    </div>
                </div>


                <!-- <div class="flex flex-col sm:flex-row gap-3 sm:gap-5 lg:gap-16 order-1 lg:order-2">
                    <div class="flex items-center gap-2">
                        <img src="images/mail.svg" class=" w-4" />
                        <a href="mailto:info@asmohlab.com" class="hover:underline">
                            info@asmohlab.com
                        </a>
                    </div>

                    <div class="flex items-center gap-2">
                        <img src="images/call.svg" class=" w-4" />
                        <a href="tel:+91 1204516710 " class="hover:underline">
                            +91 120-4516710
                        </a>
                    </div>
                </div> -->

            </div>
        </section>

    </div>
</section>