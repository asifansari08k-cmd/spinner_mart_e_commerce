<!-- start of wpo-site-footer-section -->
@php
use App\Models\Page;
use App\Models\Category;

$footerPages = Page::where('is_active', 1)
->where('show_in_footer', 1)
->select('title', 'slug')
->get();

$categories = Category::get()->take(5);

@endphp
<footer class="wpo-site-footer">
    <div class="wpo-upper-footer">
        <div class="container">
            <div class="row">
                <div class="col col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="widget about-widget">
                        <div class="logo widget-title">
                            <span class="footer-brand-mark"><img src="{{ get_setting('footer_logo') }}" alt="{{ get_setting('store_name') }}"></span>
                        </div>
                        <p>{{ get_setting('footer_about_text') }}</p>
                        <ul>
                            @if(get_setting('facebook_url'))
                            <li><a href="{{ get_setting('facebook_url') }}"><i class="ti-facebook"></i></a></li>
                            @endif

                            @if(get_setting('instagram_url'))
                            <li><a href="{{ get_setting('instagram_url') }}"><i class="ti-instagram"></i></a></li>
                            @endif

                            <li>
                                <a href="https://wa.me/919876500000" target="_blank" rel="noopener noreferrer" aria-label="Chat with Ashrittoys on WhatsApp">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M20.52 3.48A11.8 11.8 0 0 0 12.08 0C5.54 0 .22 5.32.22 11.86c0 2.09.55 4.13 1.6 5.92L.12 24l6.37-1.67a11.8 11.8 0 0 0 5.59 1.42h.01c6.54 0 11.86-5.32 11.86-11.86a11.8 11.8 0 0 0-3.43-8.41ZM12.09 21.73a9.86 9.86 0 0 1-5.03-1.38l-.36-.21-3.78.99 1.01-3.68-.23-.38a9.85 9.85 0 1 1 8.39 4.66Zm5.41-7.38c-.3-.15-1.78-.88-2.06-.98-.28-.1-.48-.15-.69.15-.2.31-.79.99-.97 1.19-.18.2-.36.23-.66.08-.3-.15-1.27-.47-2.42-1.49-.9-.8-1.5-1.78-1.68-2.08-.18-.3-.02-.46.13-.61.13-.13.3-.36.45-.54.15-.18.2-.3.3-.51.1-.2.05-.38-.02-.54-.08-.15-.69-1.66-.94-2.27-.25-.59-.5-.51-.69-.52h-.58c-.2 0-.53.08-.81.38-.28.3-1.07 1.04-1.07 2.55s1.1 2.96 1.25 3.16c.15.2 2.16 3.3 5.23 4.63.73.31 1.3.5 1.75.64.74.23 1.41.2 1.94.12.59-.09 1.78-.73 2.03-1.43.25-.71.25-1.32.18-1.44-.08-.13-.28-.2-.58-.36Z"/>
                                    </svg>
                                </a>
                            </li>

                            @if(get_setting('youtube_url'))
                            <li><a href="{{ get_setting('youtube_url') }}"><i class="ti-youtube"></i></a></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col col-lg-3 col-md-6 col-sm-12 col-12">
                    <div class="widget link-widget">
                        <div class="widget-title">
                            <h3>Contact Us</h3>
                        </div>
                        <div class="contact-ft">
                            <ul class="d-flex flex-column gap-3">
                                <li class="d-flex align-items-center"><i class="fi flaticon-mail"></i><a class="m-0 p-0" href="mailto:{{ get_setting('email')}}">{{ get_setting('email') }}</a></li>

                                <li class="d-flex align-items-center">
                                    <i class="fi flaticon-phone"></i>
                                    <p class="m-0 p-0">
                                        <a class="d-block" href="tel:{{ get_setting('phone') }}">{{ get_setting('phone') }}</a>
                                        <a class="d-block" href="tel:{{ get_setting('secondary_phone') }}">{{ get_setting('secondary_phone') }}</a>
                                    </p>
                                </li>

                                <li class="d-flex align-items-center"><i class="fi flaticon-pin"></i>{{ get_setting('address') }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col col-xl-3 col-lg-2 col-md-6 col-sm-12 col-12">
                    <div class="widget link-widget">
                        <div class="widget-title">
                            <h3>Popular</h3>
                        </div>
                        <ul class="d-flex flex-column gap-3">
                            @foreach ($categories as $category)
                            <li><a href="{{ route('shop', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col col-xl-3 col-lg-2 col-md-6 col-sm-12 col-12">
                    <div class="widget link-widget">
                        <div class="widget-title">
                            <h3>Quick Links</h3>
                        </div>
                        <ul class="d-flex flex-column gap-3">
                            @foreach ($footerPages as $page)
                            <li><a href="{{ route('dynamic.page', $page->slug) }}">{{ $page->title }}</a></li>
                            @endforeach
                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                            <li><a href="{{ route('contact.index') }}">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div> <!-- end container -->
    </div>
    
    <div class="wpo-lower-footer">
        <div class="container">
            <div class="row">
                <div class="col col-xs-12">
                    <p class="copyright">Copyright &copy; 2026 Ashrittoys. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- end of wpo-site-footer-section -->
