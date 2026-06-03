<!-- values -->
<section class="relative paddingy bg-[url('images/homeImages/about-bg.png')] bg-center bg-cover bg-no-repeat">
    <div class="contain">

        <div class="flex flex-col items-center text-center" data-aos="zoom-in"
            data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true">
            <h2 class="text-50 font-bold leading-tight text-black" >
                Infrastructure That Powers Innovation
            </h2>
            <p class="mt-1 light-font max-w-[1375px]">
                We are engaged into the manufacturing of the formulations in Tablets, Capsules, Injections, Ointments and Oral liquids at present. Manufacturing plants are run by the professional team of skilled chemists, technical staff and quality control people.
            </p>
        </div>

        <div id="infrastructure-grid" class="grid grid-cols-1 md:grid-cols-3 gap-8 xl:gap-16 mt-10" data-aos="fade-up"
            data-aos-duration="500" data-aos-easing="ease-in-out" data-aos-once="true"></div>

    </div>
</section>

<script>
    const infrastructureCards = [{
            image: "images/homeImages/Manufacturing Facility1.png",
            heading: "Manufacturing Facility",
            text: "We specialize in manufacturing high-quality pharmaceutical formulations including tablets, capsules, injections, ointments, and oral liquids using GMP-certified facilities.",
            link: "manufacturing.php",
        },
        {
            image: "images/homeImages/Quality1.png",
            heading: "Quality",
            text: "Our strong focus on research and development enables us to create innovative and effective healthcare products using advanced technology and scientific expertise.",
            link: "manufacturing.php",
        },
        {
            image: "images/homeImages/Regulatory1.png",
            heading: "Regulatory",
            text: "We maintain strict quality standards through well-equipped laboratories and GLP-based testing processes to ensure safety, efficacy, and reliability of every product.",
            link: "manufacturing.php",
        },
    ];



    function createCard(card) {
        return `
    
    <div class="flex flex-col group ${card.bg} rounded-[10px] border-t-4 border-[#5a52a8] group items-center justify-start overflow-hidden">

     <div class="flex justify-center items-center w-full overflow-hidden">
            <img src="${card.image}" alt="${card.heading}" class="w-full object-cover group-hover:scale-[1.06] transition-transform duration-500 ease-in-out"/>
        </div>


     <div class="flex flex-col justify-center px-8 py-4 rounded-b-[10px] items-center border-l border-r border-b border-[#5a52a8] -mt-[1px] bg-white"> 
        <h2 class="text-24 font-medium leading-tight text-center group-hover:text-[#393185] transition-color duration-300">
            ${card.heading} 
            </h2>            
            <p class="font-light text-center mt-2 leading-tight">
             ${card.text}
            </p>  

                        <a href="${card.link}"
                            class="relative inline-block overflow-hidden group bg-primary hover:bg-[#26205f] pl-[10px] lg:pl-4 rounded-full mt-4">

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
    
    `;
    }


    document.getElementById("infrastructure-grid").innerHTML =
        infrastructureCards.map(card => createCard(card)).join("");
</script>