<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance</title>

    <!-- Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    
    <!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '990338453326611');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=990338453326611&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

    
</head>

<body class="min-h-screen bg-gray-50 text-gray-800">

    <div class="min-h-screen flex flex-col">

        <!-- Header -->
        <header class="w-full border-b border-gray-200 bg-white">
            <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-center">
                <a href="/" class="flex items-center">
                    <img
                        src="{{ tenant_asset('logo.png')}}"
                        alt="Shanthiniketan School"
                        class="h-36 w-auto object-contain"
                    >
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center px-6 py-16">

            <div class="max-w-3xl w-full text-center">

                <!-- Maintenance Icon -->
                <div class="mx-auto mb-8 flex items-center justify-center
                            h-24 w-24 rounded-full bg-gray-100">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-11 w-11 text-gray-600"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M11.42 15.17l-5.1 5.1a2.1 2.1 0 01-2.97-2.97l5.1-5.1m2.97 2.97
                              a5.5 5.5 0 007.78-7.78l-3.18 3.18-2.12-2.12
                              3.18-3.18a5.5 5.5 0 00-7.78 7.78"/>
                    </svg>
                </div>

                <!-- Message -->
                <p class="text-sm font-semibold tracking-widest uppercase text-gray-500 mb-4">
                    We'll be back shortly
                </p>

                <h1 class="text-4xl md:text-5xl font-semibold
                           tracking-tight text-gray-900 mb-6">
                    We're Under Maintenance
                </h1>

                <p class="text-lg leading-relaxed text-gray-500 max-w-2xl mx-auto">
                    We're currently making some improvements to our website
                    to serve you better. We apologise for the inconvenience
                    and appreciate your patience.
                </p>

                <p class="mt-4 text-base text-gray-600">
                    Please check back with us shortly.
                </p>

                <!-- Divider -->
                <div class="w-16 h-1 bg-gray-300 rounded-full mx-auto my-12"></div>

                <!-- Contact Information -->
                <div class="text-left">

                    <h2 class="text-xl font-semibold text-gray-900 text-center mb-3">
                        We're still here for you.
                    </h2>

                    <p class="text-gray-500 text-center mb-8">
                        In the meantime, don't worry. You can still reach us
                        through the following contact details.
                    </p>

                    <div class="grid md:grid-cols-2 gap-8">

                        <!-- Contact Details -->
                        <div class="space-y-7">

                            <!-- Address -->
                            <div class="flex gap-4">
                                <div class="shrink-0 h-11 w-11 rounded-lg
                                            bg-white border border-gray-200
                                            flex items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-600"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.5"
                                              d="M17.657 16.657L13.414 20.9
                                              a2 2 0 01-2.828 0l-4.243-4.243
                                              a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.5"
                                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">
                                        Our Address
                                    </h3>
                                    <p class="text-sm leading-6 text-gray-500">
                                        
                                        Shanthiniketan School,<br>
                                        Kunnumpuram, Vilappil P. O. </br>
                                        Thiruvananthapuram </br>
                                        India - 695 573
                                    </p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex gap-4">
                                <div class="shrink-0 h-11 w-11 rounded-lg
                                            bg-white border border-gray-200
                                            flex items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-600"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.5"
                                              d="M3 5a2 2 0 012-2h3.28
                                              a1 1 0 01.95.68l1.5 4.49
                                              a1 1 0 01-.5 1.21l-2.1 1.05
                                              a11 11 0 005.5 5.5l1.05-2.1
                                              a1 1 0 011.21-.5l4.49 1.5
                                              a1 1 0 01.68.95V19a2 2 0
                                              01-2 2h-1C9.16 21 3 14.84 3 7V5z"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-1">
                                        Call Us
                                    </h3>
                                    <a href="tel:+919876543210"
                                       class="text-sm text-gray-500 hover:text-gray-900">
                                        +91 9061 5595 72
                                    </a>
                                    <a href="tel:+919876543210"
                                       class="text-sm text-gray-500 hover:text-gray-900">
                                        +91 471 - 22 70 299
                                    </a>
                                </div>
                            </div>


                        </div>

                        <!-- Google Map -->
                        <div>
                            <div class="rounded-xl overflow-hidden border
                                        border-gray-200 bg-gray-100 h-64 md:h-full
                                        min-h-64">

                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31567.08623526685!2d76.97711133664544!3d8.51047000800934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b05b0c84c8a0235%3A0x8e4ba065d3e86382!2sShanthinikethan%20School%2C%20Kunnumpuram!5e0!3m2!1sen!2sin!4v1794282163759!5m2!1sen!2sin"
                                    width="100%"
                                    height="100%"
                                    style="border:0; min-height:256px;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    title="Our Location">
                                </iframe>
                                
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 bg-white">
            <div class="max-w-6xl mx-auto px-6 py-6 text-center">
                <p class="text-sm text-gray-500">
                    &copy; 2026 Shanthiniketan. All rights reserved.
                </p>
            </div>
        </footer>

    </div>

</body>
<script>'undefined'=== typeof _trfq || (window._trfq = []);'undefined'=== typeof _trfd && (window._trfd=[]),_trfd.push({'tccl.baseHost':'secureserver.net'},{'ap':'cpsh-oh'},{'server':'sg2plzcpnl506041'},{'dcenter':'sg2'},{'cp_id':'10888961'},{'cp_cl':'8'}) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.</script><script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script></html>