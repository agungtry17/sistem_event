        <footer class="footer-bg footer-p " style="background-image:url({{ asset('landing/img/footer_bg_img.jpg') }});background-size: cover;">
          
            <div class="footer-top">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-xl-12 col-lg-12 col-sm-12 text-center">
                            <div class="footer-widget pt-120 mb-30">
                                <div class="logo mb-35">
                                    <a href="#"><img src="{{ asset('landing/img/footer_logo.png') }}" alt="logo"></a>
                                </div>
                                <div class="footer-text mb-20">
                                    <p>The issue with any content strategy is time. Time to sit down and think about what kind of content should be created, time to stop and write, or record, edit and publish, and time to engage with your audience to promote the content you created.</p>
                                </div>
                                <div class="footer-social">                                    
                                    <a href="https://www.facebook.com/" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://x.com/" target="_blank" rel="noopener"><i class="fab fa-x-twitter"></i></a>
                                    <a href="https://www.instagram.com/" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                                    <a href="https://www.tiktok.com/" target="_blank" rel="noopener"><i class="fab fa-tiktok"></i></a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="copyright-wrap pb-50">
                <div class="container">
                    <div class="row">
                        <div class="col-12">						
                            <div class="copyright-text text-center">
								<div class="footer-link">
                                    <ul>
                                        <li><a href="{{ url('/') }}">Beranda</a></li>
                                        <li><a href="{{ route('Event') }}">Event</a></li>
                                        <li><a href="{{ url('/berita') }}">Berita</a></li>
                                        <li><a href="{{ url('/kontak') }}">Kontak</a></li>
                                    </ul>
                                </div>                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>