<section class="relative paddingy">
    <div class="contain">

        <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-[40%_1fr] lg:grid-cols-[33%_1fr] 2xl:grid-cols-[35%_1fr] xl:gap-12">

            <div class="relative mx-auto w-full h-full hidden md:block" data-aos="fade-right"
                data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">
                <div class="overflow-hidden h-full">
                    <img src="images/homeImages/about.jpeg" alt="Asmoh Laboratories"
                        class="w-full object-cover h-full rounded-[10px]" />
                </div>
            </div>

            <div class="">
                <!-- <h5 class="text-25 font-bold leading-tight mt-6">
                    Welcome To
                </h5> -->

                <h2 class="text-48 font-bold tracking-tighter sm:tracking-normal leading-tight text-black">
                    About Asmoh Laboratories
                </h2>

                <div class="relative mx-auto w-full md:hidden my-6 ">
                    <div class="overflow-hidden">
                        <img src="images/homeImages/about.jpeg" alt="Asmoh Laboratories"
                            class="w-full object-cover rounded-[10px]" />
                    </div>
                </div>

                <div class="mt-2 lg:mt-4 2xl:mt-6 space-y-3 lg:space-y-4 2xl:space-y-6 " data-aos="fade-up"
                    data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">

                    <p class="font-light">
                        At Asmoh Laboratories, we believe good healthcare should be effective, reliable, and within reach. As part of the Asmoh Group, we bring together science, innovation, and a deep understanding of wellness to create products people can trust.
                    </p>

                    <p class="font-light">
                        With a growing global footprint across 25+ countries, we deliver pharmaceuticals, herbal supplements, and personal care solutions that combine quality, research, and consistency—improving everyday health, worldwide.
                    </p>

                    <p class="font-light">
                        We are committed to offer the best healthcare products through high level of Research & Development and make them available at affordable prices.
                        We are driven by the vision to provide the best possible range of international quality products at competitive prices through integration, research, innovation, technology & development.
                    </p>

                    <div class="">
                        <h2 class="text-primary text-40 font-bold leading-none">
                            25+
                        </h2>
                        <p class="font-light">
                            Countries Reached
                        </p>
                    </div>

                    <div class="">
                        <h2 class="text-primary text-40 font-bold leading-none">
                            ISO Certified

                        </h2>
                        <p class="font-light">
                            Maintaining the highest global standards in manufacturing excellence.
                        </p>
                    </div>

                    <div class="">
                        <a href="about-us.php"
                            class="relative inline-block overflow-hidden group bg-primary hover:bg-[#26205f] pl-[10px] lg:pl-4 rounded-full">

                            <div class="relative z-10 flex items-center gap-3 p-2">
                                <span class="text-white font-bold"> Read More</span>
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


            </div>

        </div>


    </div>
</section>









<!-- values -->
<section class="relative paddingy bg-bglight">
    <div class="contain">

        <div class="flex flex-col items-center text-center" data-aos="zoom-in"
            data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">

            <h2 class="text-50 font-bold leading-tight text-black">
                Our Values
            </h2>
            <p class="mt-1 light-font max-w-[1375px]">
                Quality, integrity, and innovation drive us. We are committed to excellence, continuous improvement, and scientific rigor, delivering reliable pharmaceuticals while upholding trust, compliance, and global standards in everything we do.
            </p>
        </div>

        <div id="values-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-6 md:gap-1 lg:gap-6 xl:gap-8 mt-8 2xl:w-[91%] mx-auto 2xl:mt-12" data-aos="fade-up"
            data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true"></div>

    </div>
</section>

<script>
    const valueCards = [{
            image: "images/homeImages/Quality.svg",
            heading: "Quality",
            text: "Excellence through standards",
        },
        {
            image: "images/homeImages/Safety.svg",
            heading: "Safety",
            text: "Safety comes first",
        },
        {
            image: "images/homeImages/Integrity.svg",
            heading: "Integrity",
            text: "Ethics and <br>transparency",
        },
        {
            image: "images/homeImages/Dignity.svg",
            heading: "Dignity",
            text: "Respect every <br>individual",
        },
        {
            image: "images/homeImages/Responsibility.svg",
            heading: "Responsibility",
            text: "Accountable, sustainable actions",
        },
    ];



    function createCard(card) {
        return `
    
    <div class="flex flex-col group ${card.bg} rounded-[20px] lg:px-4 border border-transparent hover:border-[#5a52a8] group ease-in-out items-center justify-start shadow-md md:shadow-none transition-all duration-300 ease-in py-3 px-2" >
    
        <div class="flex justify-center items-center border-[2px] border-[#c1b8ff] transition duration-300 aspect-square rounded-full lg:p-9 p-6 w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] xl:w-[150px] xl:h-[150px] 2xl:w-[160px] 2xl:h-[160px]">

            <img src="${card.image}" alt="${card.heading}" class="w-full object-contain group-hover:scale-[1.06] transition-transform duration-500 ease-in-out text-primary"/>
        </div>
        
        <div class="flex flex-col justify-center items-center mt-3"> 
        <h2 class="text-24 group-hover:text-[#393185] font-mediumd leading-none text-center">
            ${card.heading} 
            </h2>            
            <p class="text-20 text-center mt-1 font-light">
             ${card.text}
            </p>  
        </div>
    
    </div>
    
    `;
    }


    document.getElementById("values-grid").innerHTML =
        valueCards.map(card => createCard(card)).join("");
</script>











<!-- <div class="flex flex-col group ${card.bg} rounded-[20px] lg:px-4 border border-transparent hover:border-[#aae2c9] group ease-in-out items-center justify-start shadow-md md:shadow-none transition-all duration-300 ease-in py-3 px-2">

    <div class="flex justify-center items-center border-[2px] border-[#3D3D3D] group-hover:border-[#393185] transition duration-300 aspect-square rounded-full lg:p-9 p-6 w-[100px] h-[100px] lg:w-[120px] lg:h-[120px] xl:w-[150px] xl:h-[150px] 2xl:w-[160px] 2xl:h-[160px]">

        <img src="${card.image}" alt="${card.heading}" class="w-full object-contain group-hover:scale-[1.06] transition-transform duration-500 ease-in-out grayscale contrast-200 brightness-0 group-hover:grayscale-0 group-hover:contrast-100 group-hover:brightness-100 transition duration-300" />
    </div>

    <div class="flex flex-col justify-center items-center mt-3">
        <h2 class="text-24 group-hover:text-[#393185] font-mediumd leading-none text-center">
            ${card.heading}
        </h2>
        <p class="text-20 text-center mt-1 font-light">
            ${card.text}
        </p>
    </div>

</div> -->