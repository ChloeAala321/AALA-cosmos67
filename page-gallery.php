<?php 
/**
 * Template Name: Cosmic Gallery
 */
get_header(); 
?>

<header class="relative z-10 w-full pt-16 pb-16 flex flex-col items-center text-center px-6 animate-[fadeInUp_0.8s_ease-out_forwards]">
  <h1 class="font-['Inter'] text-4xl md:text-5xl lg:text-[56px] font-bold text-white mb-6 tracking-tight">
    Cosmic Gallery
  </h1>
  <p class="text-[#8e93a4] text-[15px] md:text-base max-w-2xl leading-relaxed">
    Breathtaking images from across the universe captured by our missions and observatories.
  </p>
</header>

<main class="relative z-10 max-w-6xl mx-auto px-6 md:px-8 pb-24 w-full flex flex-col gap-6">
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-5 auto-rows-[200px] md:auto-rows-[240px]">
    
    <?php 
      $img1 = get_field('image_1') ?: 'https://via.placeholder.com/800x800/141622/ffffff?text=Upload+Image+1';
      $img2 = get_field('image_2') ?: 'https://via.placeholder.com/400x400/141622/ffffff?text=Upload+Image+2';
      $img3 = get_field('image_3') ?: 'https://via.placeholder.com/400x400/141622/ffffff?text=Upload+Image+3';
      $img4 = get_field('image_4') ?: 'https://via.placeholder.com/800x400/141622/ffffff?text=Upload+Image+4';
      $img5 = get_field('image_5') ?: 'https://via.placeholder.com/400x800/141622/ffffff?text=Upload+Image+5';
      $img6 = get_field('image_6') ?: 'https://via.placeholder.com/400x400/141622/ffffff?text=Upload+Image+6';
    ?>

    <div class="md:col-span-2 md:row-span-2 rounded-[20px] overflow-hidden group relative animate-[fadeInUp_0.8s_ease-out_100ms_forwards] shadow-[0_4px_30px_rgba(0,0,0,0.5)] opacity-0">
      <img src="<?php echo esc_url($img1); ?>" alt="Gallery Image 1" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
      <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors duration-500"></div>
    </div>

    <div class="md:col-span-1 md:row-span-1 rounded-[20px] overflow-hidden group relative animate-[fadeInUp_0.8s_ease-out_200ms_forwards] shadow-[0_4px_30px_rgba(0,0,0,0.5)] opacity-0">
      <img src="<?php echo esc_url($img2); ?>" alt="Gallery Image 2" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
      <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors duration-500"></div>
    </div>

    <div class="md:col-span-1 md:row-span-1 rounded-[20px] overflow-hidden group relative animate-[fadeInUp_0.8s_ease-out_300ms_forwards] shadow-[0_4px_30px_rgba(0,0,0,0.5)] opacity-0">
      <img src="<?php echo esc_url($img3); ?>" alt="Gallery Image 3" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
      <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors duration-500"></div>
    </div>

    <div class="md:col-span-2 md:row-span-1 rounded-[20px] overflow-hidden group relative animate-[fadeInUp_0.8s_ease-out_400ms_forwards] shadow-[0_4px_30px_rgba(0,0,0,0.5)] opacity-0">
      <img src="<?php echo esc_url($img4); ?>" alt="Gallery Image 4" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
      <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors duration-500"></div>
    </div>

    <div class="md:col-span-1 md:row-span-2 rounded-[20px] overflow-hidden group relative animate-[fadeInUp_0.8s_ease-out_500ms_forwards] shadow-[0_4px_30px_rgba(0,0,0,0.5)] opacity-0">
      <img src="<?php echo esc_url($img5); ?>" alt="Gallery Image 5" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
      <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors duration-500"></div>
    </div>

    <div class="md:col-span-1 md:row-span-1 rounded-[20px] bg-[#0c0d14]/80 backdrop-blur-sm border border-white/5 overflow-hidden group relative animate-[fadeInUp_0.8s_ease-out_500ms_forwards] hidden md:flex items-center justify-center opacity-0">
      <img src="<?php echo esc_url($img6); ?>" alt="Gallery Image 6" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
    </div>

  </div>
</main>

<?php get_footer(); ?>