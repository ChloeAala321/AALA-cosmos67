<?php
/**
 * Template Name: Missions Page
 */
get_header(); /
?>

<main class="w-full flex-grow flex flex-col items-center py-8 md:py-12 px-4 md:px-6 relative z-10">
    <div class="max-w-6xl w-full mx-auto">
        <div class="text-center mb-16">
            <h1 class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] font-['Space_Grotesk'] text-4xl md:text-[44px] font-bold mb-4 tracking-tight">
                Active Missions
            </h1>
            <p class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:100ms] text-[#a0a0a0] max-w-xl mx-auto text-[14px] md:text-[15px] leading-relaxed">
                Current space exploration initiatives pushing the boundaries of human knowledge and technological capability.
            </p>
        </div>

        <div class="opacity-0 animate-[fadeInUp_0.8s_ease-out_forwards] [animation-delay:200ms] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">

            <?php

            $missions_query = new WP_Query(array(
                'post_type'      => 'space_mission',
                'posts_per_page' => -1,
            ));
            if ($missions_query->have_posts()) :
                while ($missions_query->have_posts()) : $missions_query->the_post();

                    $status = get_field('mission_status') ? get_field('mission_status') : 'Active';
                    $launch_date = get_field('launch_date');
                    $location = get_field('mission_location');
                    $metric = get_field('mission_metric');

                   
                    if (strtolower($status) === 'upcoming') {
                        $status_classes = 'bg-[#3d131b]/80 border-[#6b1e2e] text-[#ff4d6d]';
                    } else {
                        $status_classes = 'bg-[#0d2a1a]/80 border-[#1b5e3a] text-[#4ade80]';
                    }
            ?>
            
                    <a href="<?php the_permalink(); ?>" class="bg-[#141622] rounded-[20px] flex flex-col overflow-hidden shadow-lg border border-white/5 hover:-translate-y-1.5 hover:shadow-[0_15px_40px_rgba(0,0,0,0.6)] hover:border-white/10 transition-all duration-300 block cursor-pointer">
                        <div class="relative h-48 md:h-[220px] w-full">
                            <?php if (has_post_thumbnail()) : ?>
                                <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover" />
                            <?php else : ?>
                                <div class="w-full h-full bg-[#1a1c29]"></div>
                            <?php endif; ?>
                            
                            <div class="absolute top-4 right-4 border text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-md <?php echo $status_classes; ?>">
                                <?php echo esc_html($status); ?>
                            </div>
                        </div>
                        
                        <div class="p-6 md:p-7 flex flex-col flex-grow">
                            <div class="text-[#ff6b81] text-xs font-semibold mb-3 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-[#60a5fa]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <?php echo esc_html($launch_date); ?>
                            </div>
                            
                            <h3 class="font-['Space_Grotesk'] text-[22px] font-bold text-[#eaeaea] mb-3 leading-tight">
                                <?php the_title(); ?>
                            </h3>
                            
                            <p class="text-[#8e93a4] text-sm leading-relaxed mb-6 flex-grow">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                            
                            <div class="flex items-center gap-4 text-xs font-medium text-[#7a7f92]">
                                <span class="flex items-center gap-1.5"><?php echo esc_html($location); ?></span>
                                <span class="flex items-center gap-1.5"><?php echo esc_html($metric); ?></span>
                            </div>
                        </div>
                    </a>

            <?php
                endwhile;
                wp_reset_postdata(); 
            else :
                echo '<p class="text-white">No missions found. Time to launch some from the WordPress dashboard!</p>';
            endif;
            ?>

        </div>
    </div>
</main>

<?php get_footer(); ?>