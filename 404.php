<?php get_header(); ?>

<main class="relative w-full flex-grow flex items-center justify-center min-h-[85vh] py-20 md:py-24 px-6 z-10 overflow-hidden">
    
    <div class="absolute inset-0 flex items-center justify-center -z-10 pointer-events-none">
        <div class="w-[600px] h-[600px] md:w-[800px] md:h-[800px] bg-radial from-purple-950/50 via-[#ff4d6d]/10 to-transparent rounded-full opacity-60 blur-3xl"></div>
    </div>
    
    <div class="flex flex-col items-center text-center w-full max-w-4xl mx-auto">
        
        <div class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] w-32 h-32 md:w-40 md:h-40 rounded-full border border-white/10 flex items-center justify-center p-4 mb-8 bg-gradient-to-b from-purple-950 to-[#0a0e17] shadow-[0_0_60px_rgba(255,77,109,0.2)]">
            <span class="text-6xl md:text-8xl">👨‍🚀</span>
        </div>

        <h1 class="opacity-0 animate-[fadeInUp_0.8s_ease-out_100ms_forwards] [animation-delay:100ms] text-9xl md:text-[160px] font-extrabold text-[#ff8a98] tracking-tighter mb-4 leading-none">
            404
        </h1>

        <h2 class="opacity-0 animate-[fadeInUp_0.8s_ease-out_200ms_forwards] [animation-delay:200ms] font-['Space_Grotesk'] text-4xl md:text-5xl font-bold text-white mb-6 tracking-tight">
            Owi, We Have a Problem
        </h2>

        <p class="opacity-0 animate-[fadeInUp_0.8s_ease-out_300ms_forwards] [animation-delay:300ms] text-[#8e93a4] text-[15px] md:text-base max-w-xl leading-relaxed mb-12">
            The page you're looking for has drifted into deep space. It might have been moved, deleted, or never existed in this universe.
        </p>

        <div class="opacity-0 animate-[fadeInUp_0.8s_ease-out_400ms_forwards] [animation-delay:400ms] flex flex-col sm:flex-row gap-5 mb-20 w-full sm:w-auto justify-center px-6 sm:px-0">
            <a href="<?php echo home_url(); ?>" class="bg-[#ff4d6d] text-white px-10 py-4 rounded-full font-semibold shadow-[0_0_30px_rgba(255,77,109,0.4)] hover:bg-[#ff3358] hover:shadow-[0_0_40px_rgba(255,77,109,0.6)] transition-all flex items-center justify-center gap-2.5 hover:-translate-y-0.5 text-[15px]">
                <span>👨‍🚀</span> Return to Earth
            </a>
            <a href="<?php echo home_url('/missions'); ?>" class="border border-white/20 bg-transparent text-white px-10 py-4 rounded-full font-semibold hover:bg-white/5 transition-all flex items-center justify-center gap-2.5 hover:-translate-y-0.5 text-[15px]">
                <span>🛰️</span> Browse Missions
            </a>
        </div>

        <div class="opacity-0 animate-[fadeInUp_0.8s_ease-out_500ms_forwards] [animation-delay:500ms] w-full max-w-3xl">
            <h3 class="text-white font-medium mb-6 text-sm">Popular Destinations</h3>
            
            <div class="bg-[#141622]/90 backdrop-blur-sm rounded-3xl p-8 border border-white/5 shadow-2xl grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                
                <?php
                // Definition of links based on your screenshot
                $destinations = array(
                    array('icon' => '🏠', 'title' => 'Home Base', 'url' => home_url()),
                    array('icon' => '🎯', 'title' => 'Missions', 'url' => home_url('/missions')),
                    array('icon' => '🛸', 'title' => 'Spacecraft', 'url' => home_url('/spacecraft')),
                    array('icon' => '🌌', 'title' => 'Gallery', 'url' => home_url('/gallery')),
                    array('icon' => '📞', 'title' => 'Contact', 'url' => home_url('/contact')),
                    array('icon' => '📰', 'title' => 'News', 'url' => home_url('/news')), // Example URL
                );

                // Loop through destinations to create the link buttons
                foreach ($destinations as $dest) :
                ?>
                    <a href="<?php echo esc_url($dest['url']); ?>" class="bg-[#0c0d12] border border-white/5 rounded-xl p-5 flex items-center gap-4 text-left hover:border-[#ff4d6d]/30 transition-colors group">
                        <div class="w-10 h-10 rounded-lg bg-[#141622] flex items-center justify-center text-lg border border-white/5">
                            <?php echo $dest['icon']; ?>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-white font-semibold text-[15px] group-hover:text-[#ff4d6d] transition-colors"><?php echo $dest['title']; ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>

            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>