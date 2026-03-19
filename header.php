<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php wp_title('|', true, 'right'); bloginfo('name'); ?></title>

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
    
    <?php wp_head(); ?>
  </head>

  <body <?php body_class("text-[#eaeaea] font-['Inter'] bg-transparent min-h-screen relative overflow-x-hidden flex flex-col"); ?>>
    
    <div class="fixed top-0 left-0 w-full h-screen bg-[#0a0e17] z-0">
      <div class="stars-bg absolute inset-0 pointer-events-none"></div>
    </div>

    <div class="relative z-50 w-full flex flex-col flex-grow">
      
      <?php
        $is_home       = is_front_page() || is_home();
        $is_missions   = is_page('missions') || is_post_type_archive('mission') || is_singular('mission');
        $is_spacecraft = is_page('spacecraft') || is_post_type_archive('spacecraft') || is_singular('spacecraft');
        $is_gallery    = is_page('gallery');
        $is_contact    = is_page('contact');

        $active_class   = "text-white pb-1 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-[#ff4d6d] after:shadow-[0_2px_8px_rgba(255,77,109,0.8)]";
        $inactive_class = "text-[#a0a0a0] hover:text-[#eaeaea] transition-colors pb-1 relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-transparent hover:after:bg-white/20";
      ?>

      <header class="w-full bg-black/30 backdrop-blur-md border-b border-white/5 sticky top-0 z-50">
        <nav class="flex justify-between items-center px-6 md:px-8 py-5 max-w-7xl mx-auto w-full">
          
          <a href="<?php echo home_url(); ?>" class="flex items-center gap-2 cursor-pointer hover:scale-105 transition-transform">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo" class="w-8 h-8 rounded-full" onerror="this.style.display='none'">
            <span class="text-2xl" onerror="this.style.display='inline'">🚀</span>
            <span class="font-['Space_Grotesk'] font-bold text-xl tracking-wide text-white">COSMOS</span>
          </a>

          <div id="mobile-menu-btn" class="md:hidden text-white hover:text-[#ff4d6d] cursor-pointer transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
          </div>

          <div class="hidden md:flex gap-8 text-[13px] md:text-sm font-medium">
            <a href="<?php echo home_url(); ?>" class="<?php echo $is_home ? $active_class : $inactive_class; ?>">Home</a>
            <a href="<?php echo home_url('/missions'); ?>" class="<?php echo $is_missions ? $active_class : $inactive_class; ?>">Missions</a>
            <a href="<?php echo home_url('/spacecraft'); ?>" class="<?php echo $is_spacecraft ? $active_class : $inactive_class; ?>">Spacecraft</a>
            <a href="<?php echo home_url('/gallery'); ?>" class="<?php echo $is_gallery ? $active_class : $inactive_class; ?>">Gallery</a>
            <a href="<?php echo home_url('/contact'); ?>" class="<?php echo $is_contact ? $active_class : $inactive_class; ?>">Contact</a>
          </div>

        </nav>
      </header>