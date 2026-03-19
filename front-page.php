<?php get_header(); ?>

      <main class="relative w-full flex-grow flex items-center justify-center min-h-[65vh] py-16 md:py-20">
        <div class="absolute right-[-300px] top-1/2 -translate-y-1/2 w-[1100px] h-[1100px] hidden lg:block pointer-events-none opacity-90 z-0">
          <div class="absolute inset-[27%] border border-white/7 rounded-full"></div>
          <div class="absolute inset-[30%] border border-white/7 rounded-full"></div>
          <div class="absolute inset-[33%] border border-white/7 rounded-full">
            <div class="absolute inset-0 animate-[spin_30s_linear_infinite]">
              <div class="absolute top-[-10px] left-1/2 -translate-x-1/2 w-5 h-5 bg-[#e94560] rounded-full shadow-[0_0_20px_rgba(233,69,96,1)]"></div>
            </div>
          </div>
          <div class="absolute inset-[36%] bg-gradient-to-r from-[#1c2135] to-[#0a0e17] rounded-full shadow-[inset_-40px_-40px_80px_rgba(0,0,0,0.8),0_0_50px_rgba(255,255,255,0.05)]"></div>
        </div>

        <div class="relative z-10 flex flex-col items-center text-center w-full max-w-5xl mx-auto px-4">
          <div class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-[#e94560]/60 bg-[#0a0e17]/50 text-[#e94560] text-[11px] md:text-xs font-medium mb-6 backdrop-blur-sm">
            <svg class="w-3.5 h-3.5 text-[#4facfe]" fill="currentColor" viewBox="0 0 24 24">
              <path d="M21.928 2.072a1 1 0 00-1.065-.213l-13.5 6a1 1 0 00-.067 1.776l4.244 1.819 1.819 4.244a1 1 0 001.776-.067l6-13.5a1 1 0 00-.207-1.059z"></path>
              <path d="M6.086 13.914l-2.5 2.5a2 2 0 002.828 2.828l2.5-2.5a2 2 0 00-2.828-2.828z"></path>
            </svg>
            <?php echo get_field("hero_badge") ? get_field("hero_badge") : 'Exploring the Unknown'; ?>
          </div>

          <h1 class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:100ms] font-['Space_Grotesk'] text-5xl sm:text-6xl md:text-7xl font-bold max-w-4xl leading-[1.1] mb-6 tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-[#ffffff] via-[#ff8a98] to-[#e94560]">
            <?php echo get_field("hero_title") ? get_field("hero_title") : 'Journey Beyond <br /> the Stars'; ?>
          </h1>

          <p class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:200ms] text-[#a0a0a0] max-w-xl mx-auto mb-10 text-[14px] md:text-base leading-relaxed px-2">
            <?php echo get_field("hero_description") ? get_field("hero_description") : 'Discover the next generation of space exploration. From Mars missions to deep space telescopes, we\'re pushing the boundaries of human knowledge.'; ?>
          </p>

          <div class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:300ms] flex flex-row gap-3 sm:gap-5 justify-center w-full px-4">
            <a href="<?php echo site_url('/missions'); ?>" class="bg-[#e94560] text-white px-6 sm:px-8 py-3 rounded-full font-medium shadow-[0_0_25px_rgba(233,69,96,0.4)] hover:bg-[#d83d56] transition-all hover:-translate-y-1 text-xs sm:text-sm tracking-wide">
              View Missions →
            </a>
            <a href="<?php echo site_url('/spacecraft'); ?>" class="border border-white/10 bg-[#12121a]/50 text-white px-6 sm:px-8 py-3 rounded-full font-medium hover:bg-white/5 transition-all hover:-translate-y-1 text-xs sm:text-sm tracking-wide backdrop-blur-sm">
              Our Fleet
            </a>
          </div>
        </div>
      </main>
    </div>

    <div class="relative bg-[#050505] w-full flex flex-col items-center flex-grow z-10">
      <div class="w-full py-12 md:py-16">
        <div class="max-w-5xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6">
          
          <div class="bg-[#121215] rounded-2xl p-8 text-center transition-colors group cursor-default">
            <div class="text-[#e94560] font-['Space_Grotesk'] text-4xl font-bold mb-2 group-hover:scale-110 transition-transform">
              <?php echo get_field("stat_1_number") ? get_field("stat_1_number") : '150+'; ?>
            </div>
            <div class="text-[#a0a0a0] text-sm"><?php echo get_field("stat_1_label") ? get_field("stat_1_label") : 'Missions Completed'; ?></div>
          </div>

          <div class="bg-[#121215] rounded-2xl p-8 text-center transition-colors group cursor-default">
            <div class="text-[#e94560] font-['Space_Grotesk'] text-4xl font-bold mb-2 group-hover:scale-110 transition-transform">
              <?php echo get_field("stat_2_number") ? get_field("stat_2_number") : '12'; ?>
            </div>
            <div class="text-[#a0a0a0] text-sm"><?php echo get_field("stat_2_label") ? get_field("stat_2_label") : 'Active Spacecraft'; ?></div>
          </div>

          <div class="bg-[#121215] rounded-2xl p-8 text-center transition-colors group cursor-default">
            <div class="text-[#e94560] font-['Space_Grotesk'] text-4xl font-bold mb-2 group-hover:scale-110 transition-transform">
               <?php echo get_field("stat_3_number") ? get_field("stat_3_number") : '4.2B'; ?>
            </div>
            <div class="text-[#a0a0a0] text-sm"><?php echo get_field("stat_3_label") ? get_field("stat_3_label") : 'Km Traveled'; ?></div>
          </div>

          <div class="bg-[#121215] rounded-2xl p-8 text-center transition-colors group cursor-default">
            <div class="text-[#e94560] font-['Space_Grotesk'] text-4xl font-bold mb-2 group-hover:scale-110 transition-transform">
               <?php echo get_field("stat_4_number") ? get_field("stat_4_number") : '28'; ?>
            </div>
            <div class="text-[#a0a0a0] text-sm"><?php echo get_field("stat_4_label") ? get_field("stat_4_label") : 'Countries'; ?></div>
          </div>

        </div>
      </div>

<?php get_footer(); ?>