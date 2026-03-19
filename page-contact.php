<?php 
/**
 * Template Name: Cosmic Contact
 */
get_header(); 
?>

<style>
  html, body {
      background-color: transparent !important;
      margin: 0 !important;
      padding: 0 !important;
      min-height: 100% !important;
      height: auto !important;
  }

  #page, #content, #primary, #main, .site, .site-content, 
  .ast-container, .container,
  article, section, .entry-content {
      background-color: transparent !important;
      background: transparent !important;
      border: none !important;
      box-shadow: none !important;
  }

  .cf7-custom-form {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
  }
  .cf7-custom-form .input-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
  }
  .cf7-custom-form label {
      font-size: 0.75rem;
      color: #8e93a4;
      font-weight: 500;
  }
  .cf7-custom-form input[type="text"],
  .cf7-custom-form input[type="email"],
  .cf7-custom-form textarea {
      background-color: #0c0d12 !important; 
      border: 1px solid rgba(255, 255, 255, 0.05) !important;
      border-radius: 0.75rem !important;
      padding: 0.75rem 1rem !important;
      color: white !important;
      width: 100% !important;
      outline: none !important;
  }

  .cf7-custom-form input[type="submit"] {
      background-color: #ff4d6d !important;
      color: white !important;
      padding: 0.875rem !important;
      border-radius: 9999px !important;
      font-weight: 600 !important;
      width: 100% !important;
      cursor: pointer !important;
      border: none !important;
      box-shadow: 0 0 25px rgba(255, 77, 109, 0.35) !important;
      margin-top: 0.5rem !important;
  }

  .wpcf7-spinner { display: none !important; }
</style>

<div class="min-h-screen flex flex-col items-center py-16 px-6">
    
    <header class="text-center mb-16 max-w-2xl">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">Get in Touch</h1>
        <p class="text-[#8e93a4] text-base leading-relaxed">
            Connect with our team for mission updates, educational resources, or partnership opportunities.
        </p>
    </header>

    <main class="max-w-5xl w-full flex flex-col md:flex-row gap-16 md:gap-24 items-start">
        
        <div class="w-full md:w-1/2">
            <h2 class="text-2xl font-bold text-white mb-4">Let's Explore Together</h2>
            <p class="text-[#8e93a4] text-[15px] mb-10 max-w-sm leading-relaxed">
                Whether you're a student, educator, or space enthusiast, we'd love to hear from you.
            </p>

            <div class="space-y-8">
                <div class="flex items-start gap-5">
                    <div class="w-10 h-10 rounded-xl bg-[#141622] border border-white/5 flex items-center justify-center text-[#ff4d6d]">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-[15px] mb-1">Mission Control</h3>
                        <p class="text-[#8e93a4] text-sm">Johnson Space Center<br>Houston, Texas 77058</p>
                    </div>
                </div>

                <div class="flex items-start gap-5">
                    <div class="w-10 h-10 rounded-xl bg-[#141622] border border-white/5 flex items-center justify-center text-[#ff4d6d]">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M1.5 8.67v8.58a3 3 0 003 3h15a3 3 0 003-3V8.67l-8.928 5.493a3 3 0 01-3.144 0L1.5 8.67z"/><path d="M22.5 6.908V6.75a3 3 0 00-3-3h-15a3 3 0 00-3 3v.158l9.714 5.978a1.5 1.5 0 001.572 0L22.5 6.908z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-[15px] mb-1">Email</h3>
                        <p class="text-[#8e93a4] text-sm">missions@cosmos.space</p>
                    </div>
                </div>

                <div class="flex items-start gap-5">
                    <div class="w-10 h-10 rounded-xl bg-[#141622] border border-white/5 flex items-center justify-center text-[#ff4d6d]">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M1.5 4.5a3 3 0 013-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 01-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 006.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 011.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 01-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold text-[15px] mb-1">Social</h3>
                        <p class="text-[#8e93a4] text-sm">@CosmosSpace on all platforms</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2">
            <div class="bg-[#141622]/90 backdrop-blur-md rounded-[24px] p-8 border border-white/5 shadow-2xl">
                <?php 
                    echo do_shortcode('[contact-form-7 id="18016c9" title="Cosmic Contact Form"]'); 
                ?>
            </div>
        </div>

    </main>
</div>

<?php get_footer(); ?>