<?php 
/**
 * Template Name: Spacecraft Fleet
 */
get_header(); 
?>

<main class="relative z-10 w-full max-w-[1400px] mx-auto px-6 lg:px-12 py-16 flex flex-col gap-32 mb-20">
  
  <?php
  $spacecraft_query = new WP_Query(array(
      'post_type' => 'spacecraft',
      'posts_per_page' => -1,
      'order' => 'ASC'
  ));

  $count = 0;

  if ( $spacecraft_query->have_posts() ) : 
      while ( $spacecraft_query->have_posts() ) : $spacecraft_query->the_post(); 
      $count++;
      
      $s1_label = get_field('spec_1_label') ?: 'Spec 1';
      $s1_val   = get_field('spec_1_value') ?: '-';
      $s2_label = get_field('spec_2_label') ?: 'Spec 2';
      $s2_val   = get_field('spec_2_value') ?: '-';
      $s3_label = get_field('spec_3_label') ?: 'Spec 3';
      $s3_val   = get_field('spec_3_value') ?: '-';
      $s4_label = get_field('spec_4_label') ?: 'Spec 4';
      $s4_val   = get_field('spec_4_value') ?: '-';

      $layout_class = ($count % 2 === 0) ? 'flex-col lg:flex-row-reverse' : 'flex-col lg:flex-row';
  ?>

  <section class="flex <?php echo $layout_class; ?> items-center justify-between gap-12 lg:gap-20 animate-[fadeInUp_0.8s_ease-out_forwards]">
    
    <div class="w-full lg:w-[45%] flex justify-center lg:justify-end <?php echo ($count % 2 === 0) ? 'lg:justify-start' : 'lg:justify-end'; ?>">
      <?php if (has_post_thumbnail()): ?>
        <img src="<?php the_post_thumbnail_url('large'); ?>" alt="<?php the_title_attribute(); ?>" class="w-72 lg:w-[420px] h-auto object-contain transition-transform hover:scale-105 duration-500 drop-shadow-[0_0_60px_rgba(37,99,235,0.15)]" />
      <?php else: ?>
        <div class="w-72 h-72 lg:w-[400px] lg:h-[400px] bg-[#141622] rounded-[32px] border border-white/5 flex items-center justify-center shadow-[0_0_50px_rgba(0,0,0,0.5)]">
            <span class="text-white/30 text-sm font-medium">No Image</span>
        </div>
      <?php endif; ?>
    </div>

    <div class="w-full lg:w-[55%] flex flex-col items-start text-left lg:px-10">
      <h2 class="font-['Space_Grotesk'] text-4xl lg:text-[44px] font-bold text-white mb-4 tracking-tight">
        <?php the_title(); ?>
      </h2>
      <div class="text-[#8e93a4] text-[15px] leading-relaxed mb-10 max-w-xl">
        <?php the_content(); ?>
      </div>

      <div class="grid grid-cols-2 gap-4 w-full max-w-lg mb-10">
        <div class="bg-[#141622] rounded-2xl p-6 border border-white/5 shadow-xl transition-colors hover:bg-[#1a1d2d]">
          <div class="text-[#8e93a4] text-[10px] uppercase tracking-widest font-bold mb-1.5"><?php echo esc_html($s1_label); ?></div>
          <div class="text-[#ff4d6d] font-semibold text-lg"><?php echo esc_html($s1_val); ?></div>
        </div>
        <div class="bg-[#141622] rounded-2xl p-6 border border-white/5 shadow-xl transition-colors hover:bg-[#1a1d2d]">
          <div class="text-[#8e93a4] text-[10px] uppercase tracking-widest font-bold mb-1.5"><?php echo esc_html($s2_label); ?></div>
          <div class="text-[#ff4d6d] font-semibold text-lg"><?php echo esc_html($s2_val); ?></div>
        </div>
        <div class="bg-[#141622] rounded-2xl p-6 border border-white/5 shadow-xl transition-colors hover:bg-[#1a1d2d]">
          <div class="text-[#8e93a4] text-[10px] uppercase tracking-widest font-bold mb-1.5"><?php echo esc_html($s3_label); ?></div>
          <div class="text-[#ff4d6d] font-semibold text-lg"><?php echo esc_html($s3_val); ?></div>
        </div>
        <div class="bg-[#141622] rounded-2xl p-6 border border-white/5 shadow-xl transition-colors hover:bg-[#1a1d2d]">
          <div class="text-[#8e93a4] text-[10px] uppercase tracking-widest font-bold mb-1.5"><?php echo esc_html($s4_label); ?></div>
          <div class="text-[#ff4d6d] font-semibold text-lg"><?php echo esc_html($s4_val); ?></div>
        </div>
      </div>

      <a href="<?php the_permalink(); ?>" class="bg-[#ff4d6d] text-white px-8 py-3.5 rounded-full text-[15px] font-semibold hover:bg-[#ff3355] shadow-[0_0_30px_rgba(255,77,109,0.3)] transition-all inline-block text-center w-full sm:w-auto hover:-translate-y-1">
        View Specifications
      </a>
    </div>

  </section>

  <?php 
      endwhile; 
      wp_reset_postdata(); 
  endif; 
  ?>

</main>

<?php get_footer(); ?>