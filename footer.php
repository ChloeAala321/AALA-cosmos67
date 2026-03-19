<footer class="w-full mt-auto bg-black/30 backdrop-blur-md border-t border-white/5 pt-12 pb-8 px-6 lg:px-12 z-20 relative">
  <div class="w-full max-w-[1400px] mx-auto">
    
    <div class="grid grid-cols-1 lg:grid-cols-3 items-center gap-8 border-b border-white/5 pb-10 mb-8">
      
      <div class="flex items-center justify-center lg:justify-start gap-3 cursor-pointer">
        <span class="text-2xl">🚀</span>
        <span class="font-['Space_Grotesk'] font-bold text-xl tracking-wider text-white">COSMOS</span>
      </div>

      <div class="flex flex-wrap justify-center gap-6 lg:gap-8 text-sm font-medium text-[#a0a0a0]">
        <a href="<?php echo home_url(); ?>" class="hover:text-[#eaeaea] transition-colors">Home</a>
        <a href="<?php echo home_url('/missions'); ?>" class="hover:text-[#eaeaea] transition-colors">Missions</a>
        <a href="<?php echo home_url('/spacecraft'); ?>" class="hover:text-[#eaeaea] transition-colors text-white relative after:content-[''] after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-[#e94560]">Spacecraft</a>
        <a href="<?php echo home_url('/gallery'); ?>" class="hover:text-[#eaeaea] transition-colors">Gallery</a>
        <a href="<?php echo home_url('/contact'); ?>" class="hover:text-[#eaeaea] transition-colors">Contact</a>
      </div>

      <div class="flex justify-center lg:justify-end gap-3.5">
        <div class="w-[36px] h-[36px] rounded-full bg-[#121215] border border-white/5 flex items-center justify-center text-xs text-[#a0a0a0] hover:text-white hover:border-[#e94560] cursor-pointer transition-all">𝕏</div>
        <div class="w-[36px] h-[36px] rounded-full bg-[#121215] border border-white/5 flex items-center justify-center text-xs text-[#a0a0a0] hover:text-white hover:border-[#e94560] cursor-pointer transition-all">in</div>
        <div class="w-[36px] h-[36px] rounded-full bg-[#121215] border border-white/5 flex items-center justify-center text-[10px] text-[#a0a0a0] hover:text-white hover:border-[#e94560] cursor-pointer transition-all">✉</div>
        <div class="w-[36px] h-[36px] rounded-full bg-[#2563eb] flex items-center justify-center text-[10px] text-white hover:bg-blue-500 cursor-pointer transition-all shadow-[0_0_15px_rgba(37,99,235,0.4)]">▶</div>
      </div>

    </div>

    <div class="flex flex-col items-center justify-center text-center text-[11px] md:text-xs text-[#6b7280]">
      <p>© <?php echo date('Y'); ?> Cosmos Space Exploration. All rights reserved.</p>
      <p class="mt-1.5 italic font-light">Designed by Vince</p>
    </div>

  </div>
</footer>
      
</div> <?php wp_footer(); ?>
</body>
</html>