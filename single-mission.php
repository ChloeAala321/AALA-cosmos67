<?php get_header(); 

// Include the Google Fonts for this specific template if they aren't already in your theme
?>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />

<style>
  @keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
  }
  @keyframes moveStars {
    from { transform: translateY(0); }
    to { transform: translateY(-100px); }
  }
  .stars-bg {
    animation: moveStars 20s linear infinite;
    background-image:
      radial-gradient(1px 1px at 15% 20%, #ffffff, transparent),
      radial-gradient(1px 1px at 30% 65%, #ffffff, transparent),
      radial-gradient(2px 2px at 50% 35%, #ffffff, transparent),
      radial-gradient(1px 1px at 65% 80%, #ffffff, transparent),
      radial-gradient(1px 1px at 85% 15%, #ffffff, transparent),
      radial-gradient(2px 2px at 90% 60%, #ffffff, transparent),
      radial-gradient(1px 1px at 10% 85%, #ffffff, transparent);
    background-size: 250px 250px;
    opacity: 0.3;
  }
</style>

<?php
if ( have_posts() ) : 
    while ( have_posts() ) : the_post();

        $distance = get_field('mission_distance') ?: '28.5 km';
        $samples  = get_field('mission_samples') ?: '23 / 30';
        $sol      = get_field('mission_sol') ?: '1,089';
        $temp     = get_field('mission_temperature') ?: '-63°C';
        $wind     = get_field('mission_wind') ?: '22 km/h';

        $launch_vehicle = get_field('launch_vehicle') ?: 'Atlas V 541';
        $launch_site    = get_field('launch_site') ?: 'Cape Canaveral Air Force Station, Florida';
        $landing_site   = get_field('landing_site') ?: 'Jezero Crater, Mars';
        $duration       = get_field('mission_duration') ?: 'At least 1 Mars year (about 687 Earth days)';
        $mass           = get_field('mission_mass') ?: '1,025 kg (2,260 lbs)';
        $power_source   = get_field('power_source') ?: 'Multi-Mission Radioisotope Thermoelectric Generator (MMRTG)';
        $launch_date    = get_field('launch_date') ?: 'July 30, 2020';

        $img1 = get_field('achievement_img_1') ?: home_url('/mission1.png');
        $img2 = get_field('achievement_img_2') ?: home_url('/achievement2.png');
        $img3 = get_field('achievement_img_3') ?: home_url('/achievement3.png');
        $img4 = get_field('achievement_img_4') ?: home_url('/achievement4.png');
        $hero_img = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : ''; 
?>

<div class="text-[#eaeaea] font-['Inter'] bg-[#050505] min-h-screen relative overflow-x-hidden flex flex-col">
    
    <div class="fixed inset-0 z-0 pointer-events-none">
      <div class="stars-bg absolute inset-0"></div>
    </div>

    <header class="relative z-10 w-full h-[60vh] min-h-[500px] pt-[100px] flex items-center">
      <div class="absolute inset-0 z-0 flex justify-center items-start overflow-hidden pointer-events-none">
        <?php if($hero_img): ?>
            <img src="<?php echo esc_url($hero_img); ?>" alt="<?php the_title_attribute(); ?>" class="w-[1200px] max-w-none h-auto object-contain -mt-[2%] opacity-[0.55]" />
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-[#050505]/70 to-[#050505]"></div>
      </div>

      <div class="max-w-7xl mx-auto px-6 md:px-8 w-full relative z-10 animate-[fadeInUp_0.8s_ease-out_forwards]">
        <div class="flex items-center gap-2 text-[#8e93a4] text-xs font-medium mb-6 uppercase tracking-wider">
          <a href="<?php echo home_url(); ?>" class="hover:text-white transition-colors">Home</a>
          <span>→</span>
          <a href="<?php echo home_url('/space-mission'); ?>" class="hover:text-white transition-colors">Missions</a>
          <span>→</span>
          <span class="text-[#eaeaea]"><?php echo strtoupper(get_the_title()); ?></span>
        </div>

        <div class="flex flex-wrap items-center gap-4 mb-6">
          <div class="bg-[#0d2a1a]/80 border border-[#1b5e3a] text-[#4ade80] text-[11px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider backdrop-blur-md flex items-center gap-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#4ade80] animate-pulse"></span>
            Active Mission
          </div>
          <div class="bg-blue-900/30 border border-blue-800/50 text-[#93c5fd] text-[11px] font-medium px-3 py-1.5 rounded-full backdrop-blur-md flex items-center gap-1.5">
            📅 Launched: <?php echo esc_html($launch_date); ?>
          </div>
        </div>

        <h1 class="font-['Space_Grotesk'] text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-6 tracking-tight drop-shadow-lg">
          <?php the_title(); ?>
        </h1>
        <p class="text-[#8e93a4] text-lg md:text-xl max-w-2xl leading-relaxed drop-shadow-md">
          <?php echo get_the_excerpt(); ?>
        </p>
      </div>
    </header>

    <main class="relative z-10 max-w-7xl mx-auto px-6 md:px-8 py-12 w-full flex flex-col lg:flex-row gap-12">
      
      <article class="lg:w-2/3 flex flex-col opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:200ms]">
        
        <div class="text-[#8e93a4] leading-relaxed text-[15px] space-y-6">
          
          <p>
            The Mars 2020 Perseverance rover mission is part of NASA's Mars Exploration Program, a long-term effort of robotic exploration of the Red Planet. The mission addresses high-priority science goals for Mars exploration, including key questions about the potential for life on Mars.
          </p>
          <p>
            Perseverance is designed to better understand the geology of Mars and seek signs of ancient life. The mission will collect and store a set of rock and soil samples that could be returned to Earth in the future. It will also test new technology to benefit future robotic and human exploration of Mars.
          </p>

          <h2 class="font-['Space_Grotesk'] text-2xl font-bold text-white mt-12 mb-6 pb-4 border-b border-white/5">Mission Objectives</h2>
          <ul class="list-disc marker:text-[#e94560] pl-5 space-y-4">
            <li>Explore geologically diverse landing site</li>
            <li>Assess ancient habitability</li>
            <li>Seek signs of ancient life, particularly in special rocks known to preserve signs of life over time</li>
            <li>Gather rock and soil samples that could be returned to Earth by a future NASA mission</li>
            <li>Demonstrate technology for future robotic and human exploration</li>
          </ul>

          <h2 class="font-['Space_Grotesk'] text-2xl font-bold text-white mt-12 mb-6 pb-4 border-b border-white/5">Key Achievements</h2>
          <p>
            Since landing in Jezero Crater on February 18, 2021, Perseverance has traveled over 15 kilometers and collected 23 rock and soil samples. The rover successfully completed the first powered flight on another planet by deploying the Ingenuity helicopter, which exceeded expectations by completing 72 flights over nearly three years.
          </p>

          <div class="grid grid-cols-2 gap-4 mt-8">
             <img src="<?php echo esc_url($img1); ?>" alt="Mars" class="w-full h-48 md:h-64 object-cover rounded-[16px] border border-white/5 opacity-80 hover:opacity-100 transition-opacity" />
             <img src="<?php echo esc_url($img2); ?>" alt="Mars surface" class="w-full h-48 md:h-64 object-cover rounded-[16px] border border-white/5 opacity-80 hover:opacity-100 transition-opacity" />
             <img src="<?php echo esc_url($img3); ?>" alt="Space" class="w-full h-48 md:h-64 object-cover rounded-[16px] border border-white/5 opacity-80 hover:opacity-100 transition-opacity" />
             <img src="<?php echo esc_url($img4); ?>" alt="Station window" class="w-full h-48 md:h-64 object-cover rounded-[16px] border border-white/5 opacity-80 hover:opacity-100 transition-opacity" />
          </div>

          <h2 class="font-['Space_Grotesk'] text-2xl font-bold text-white mt-16 mb-6 pb-4 border-b border-white/5">Technical Specifications</h2>
          <div class="bg-[#141622] rounded-[16px] border border-white/5 overflow-hidden flex flex-col">
            
            <div class="flex flex-col sm:flex-row py-4 px-6 border-b border-white/5">
              <span class="sm:w-1/3 text-[#8e93a4] text-[15px] mb-1 sm:mb-0">Launch Vehicle</span>
              <span class="sm:w-2/3 text-white font-medium text-[15px]"><?php echo esc_html($launch_vehicle); ?></span>
            </div>
            
            <div class="flex flex-col sm:flex-row py-4 px-6 border-b border-white/5">
              <span class="sm:w-1/3 text-[#8e93a4] text-[15px] mb-1 sm:mb-0">Launch Site</span>
              <span class="sm:w-2/3 text-white font-medium text-[15px]"><?php echo esc_html($launch_site); ?></span>
            </div>
            
            <div class="flex flex-col sm:flex-row py-4 px-6 border-b border-white/5">
              <span class="sm:w-1/3 text-[#8e93a4] text-[15px] mb-1 sm:mb-0">Landing Site</span>
              <span class="sm:w-2/3 text-white font-medium text-[15px]"><?php echo esc_html($landing_site); ?></span>
            </div>
            
            <div class="flex flex-col sm:flex-row py-4 px-6 border-b border-white/5">
              <span class="sm:w-1/3 text-[#8e93a4] text-[15px] mb-1 sm:mb-0">Mission Duration</span>
              <span class="sm:w-2/3 text-white font-medium text-[15px]"><?php echo esc_html($duration); ?></span>
            </div>
            
            <div class="flex flex-col sm:flex-row py-4 px-6 border-b border-white/5">
              <span class="sm:w-1/3 text-[#8e93a4] text-[15px] mb-1 sm:mb-0">Mass</span>
              <span class="sm:w-2/3 text-white font-medium text-[15px]"><?php echo esc_html($mass); ?></span>
            </div>
            
            <div class="flex flex-col sm:flex-row py-4 px-6">
              <span class="sm:w-1/3 text-[#8e93a4] text-[15px] mb-1 sm:mb-0">Power Source</span>
              <span class="sm:w-2/3 text-white font-medium text-[15px]"><?php echo esc_html($power_source); ?></span>
            </div>

          </div>

          <?php 
          $quote = get_field('mission_quote') ?: 'This landing is one of those pivotal moments for NASA, the United States, and space exploration globally – when we know we are on the cusp of discovery and sharpening our pencils, so to speak, to rewrite the textbooks.';
          $quote_author = get_field('mission_quote_author') ?: 'Steve Jurczyk, former NASA Acting Administrator';
          ?>
          <blockquote class="my-12 pl-6 border-l-[3px] border-[#e94560]">
            <p class="text-[#a0a0b0] text-[17px] italic mb-4 leading-relaxed font-['Inter']">"<?php echo esc_html($quote); ?>"</p>
            <footer class="text-sm text-[#8e93a4] font-medium">— <?php echo esc_html($quote_author); ?></footer>
          </blockquote>

          <h2 class="font-['Space_Grotesk'] text-2xl font-bold text-white mt-12 mb-6 pb-4 border-b border-white/5">Current Status</h2>
          <p>
            As of March 2024, Perseverance continues its exploration of Jezero Crater, having completed its primary mission and now in extended operations. The rover is currently climbing the crater rim, analyzing rock formations that predate the crater itself, providing insights into Mars' early history.
          </p>

          <div class="flex flex-wrap gap-3 mt-12 pt-4 pb-8 border-b border-white/5">
            <span class="px-5 py-1.5 rounded-full border border-white/10 text-xs text-[#8e93a4] hover:text-white hover:border-white/30 transition-all cursor-pointer">Mars</span>
            <span class="px-5 py-1.5 rounded-full border border-white/10 text-xs text-[#8e93a4] hover:text-white hover:border-white/30 transition-all cursor-pointer">Rover</span>
            <span class="px-5 py-1.5 rounded-full border border-white/10 text-xs text-[#8e93a4] hover:text-white hover:border-white/30 transition-all cursor-pointer">NASA</span>
            <span class="px-5 py-1.5 rounded-full border border-white/10 text-xs text-[#8e93a4] hover:text-white hover:border-white/30 transition-all cursor-pointer">Astrobiology</span>
            <span class="px-5 py-1.5 rounded-full border border-white/10 text-xs text-[#8e93a4] hover:text-white hover:border-white/30 transition-all cursor-pointer">Sample Return</span>
            <span class="px-5 py-1.5 rounded-full border border-white/10 text-xs text-[#8e93a4] hover:text-white hover:border-white/30 transition-all cursor-pointer">Ingenuity</span>
          </div>

        </div>

      </article>

      <aside class="lg:w-1/3 space-y-6 opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:400ms]">
        
        <section class="bg-[#141622] rounded-[20px] p-6 md:p-8 border border-white/5 shadow-xl">
          <h3 class="font-['Space_Grotesk'] text-[16px] font-bold text-white mb-6 flex items-center gap-2">
            📊 Mission Data
          </h3>

          <div class="space-y-6">
            <div>
              <div class="flex justify-between text-sm mb-2">
                <span class="text-[#8e93a4]">Distance Traveled</span>
                <span class="text-white font-bold text-[13px]"><?php echo esc_html($distance); ?></span>
              </div>
              <div class="w-full bg-[#1e2030] rounded-full h-1.5">
                <div class="bg-gradient-to-r from-[#e94560] to-[#9333ea] h-1.5 rounded-full" style="width: 60%"></div>
              </div>
            </div>

            <div>
              <div class="flex justify-between text-sm mb-2">
                <span class="text-[#8e93a4]">Samples Collected</span>
                <span class="text-white font-bold text-[13px]"><?php echo esc_html($samples); ?></span>
              </div>
              <div class="w-full bg-[#1e2030] rounded-full h-1.5">
                <div class="bg-gradient-to-r from-[#e94560] to-[#9333ea] h-1.5 rounded-full" style="width: 76%"></div>
              </div>
            </div>

            <hr class="border-white/5 my-4" />

            <div class="flex justify-between items-center py-2 border-b border-white/5">
              <span class="text-[#8e93a4] text-sm">Sol (Mars Day)</span>
              <span class="text-white font-medium text-sm"><?php echo esc_html($sol); ?></span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-white/5">
              <span class="text-[#8e93a4] text-sm">Temperature</span>
              <span class="text-white font-medium text-sm"><?php echo esc_html($temp); ?></span>
            </div>
            <div class="flex justify-between items-center py-2">
              <span class="text-[#8e93a4] text-sm">Wind Speed</span>
              <span class="text-white font-medium text-sm"><?php echo esc_html($wind); ?></span>
            </div>
          </div>
        </section>

        <section class="bg-[#141622] rounded-[20px] p-6 md:p-8 border border-white/5 shadow-xl">
          <h3 class="font-['Space_Grotesk'] text-[16px] font-bold text-white mb-6 flex items-center gap-2">
            🔗 Quick Links
          </h3>
          <ul class="space-y-5">
            <li><a href="#" class="flex items-center gap-3 text-[13px] text-[#8e93a4] hover:text-[#eaeaea] transition-colors group">📡 Live Mission Control</a></li>
            <li><a href="#" class="flex items-center gap-3 text-[13px] text-[#8e93a4] hover:text-[#eaeaea] transition-colors group">📷 Raw Image Gallery</a></li>
            <li><a href="#" class="flex items-center gap-3 text-[13px] text-[#8e93a4] hover:text-[#eaeaea] transition-colors group">📍 Interactive Map</a></li>
            <li><a href="#" class="flex items-center gap-3 text-[13px] text-[#8e93a4] hover:text-[#eaeaea] transition-colors group">📺 Mission Videos</a></li>
            <li><a href="#" class="flex items-center gap-3 text-[13px] text-[#8e93a4] hover:text-[#eaeaea] transition-colors group">📑 Scientific Papers</a></li>
          </ul>
        </section>

        <section class="bg-[#141622] rounded-[20px] p-6 md:p-8 border border-white/5 shadow-xl">
          <h3 class="font-['Space_Grotesk'] text-[16px] font-bold text-white mb-6 flex items-center gap-2">
            📬 Share Mission
          </h3>
          <div class="flex gap-3">
             <a href="#" class="w-10 h-10 rounded-full bg-[#1e2030] border border-white/5 flex items-center justify-center text-[#8e93a4] text-xs hover:text-white hover:bg-white/10 transition-colors">𝕏</a>
             <a href="#" class="w-10 h-10 rounded-full bg-[#1e2030] border border-white/5 flex items-center justify-center text-[#8e93a4] text-xs hover:text-white hover:bg-white/10 transition-colors">f</a>
             <a href="#" class="w-10 h-10 rounded-full bg-[#1e2030] border border-white/5 flex items-center justify-center text-[#8e93a4] text-xs hover:text-white hover:bg-white/10 transition-colors">in</a>
             <a href="#" class="w-10 h-10 rounded-full bg-[#1e2030] border border-white/5 flex items-center justify-center text-[#8e93a4] text-xs hover:text-white hover:bg-white/10 transition-colors">✉</a>
          </div>
        </section>

      </aside>
    </main>

    <section class="relative z-10 max-w-7xl mx-auto px-6 py-16 w-full mt-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-2 font-['Space_Grotesk']">Related Missions</h2>
            <p class="text-[#8e93a4] text-[15px]">Explore other active missions in our solar system</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php
            $related = new WP_Query(array('post_type' => 'space_mission', 'posts_per_page' => 3, 'post__not_in' => array(get_the_ID()), 'orderby' => 'rand'));
            if ($related->have_posts()) :
                while ($related->have_posts()) : $related->the_post();
            ?>
                <a href="<?php the_permalink(); ?>" class="bg-[#141622] rounded-[16px] overflow-hidden border border-white/5 block group hover:border-white/20 transition-all shadow-lg">
                    <div class="h-52 w-full overflow-hidden">
                        <?php if (has_post_thumbnail()) : ?>
                            <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                        <?php else: ?>
                            <div class="w-full h-full bg-[#202230]"></div>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-white mb-2 text-lg font-['Space_Grotesk']"><?php the_title(); ?></h3>
                        <p class="text-[#8e93a4] text-[14px] leading-relaxed">
                            <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                        </p>
                    </div>
                </a>
            <?php
                endwhile; wp_reset_postdata();
            endif;
            ?>
        </div>
    </section>
</div>

<?php 
    endwhile;
endif;
get_footer(); 
?>