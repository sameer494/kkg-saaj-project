/**
 * KKG Saaj Translation Engine
 * Supports: English (en), Urdu (ur), Hindi (hi)
 * Usage: Add data-i18n="key" to any element to auto-translate
 *        Add data-i18n-placeholder="key" for input placeholders
 *        Add data-i18n-html="key" for HTML content
 */
(function() {
    'use strict';

    var translations = {
        en: {
            // Nav
            'nav.home': 'Home',
            'nav.services': 'Services',
            'nav.inputs': 'Inputs',
            'nav.schemes': 'Schemes',
            'nav.news': 'News',
            'nav.more': 'More',
            'nav.about': 'About',
            'nav.contact': 'Contact',
            'nav.register': 'Register',
            'nav.search': 'Search…',
            'nav.cropCalendar': 'Crop Calendar',
            'nav.weather': 'Weather',
            'nav.csc': 'CSC Services',
            'nav.gallery': 'Gallery',
            'nav.faq': 'FAQ',
            // Address
            'address.full': 'Saaj B, Thanamandi, Rajouri',
            'address.menu': 'Saaj B, Thanamandi, Rajouri',
            // Hero
            'hero.hadp_short': 'HADP Programme',
            'hero.hadp_full': 'HADP — Holistic Agriculture Development Programme',
            'hero.btn1': 'Register Now',
            'hero.btn2': 'Our Services',
            'hero.scroll': 'Scroll to explore',
            'hero.title': 'Kisan Khidmat Ghar, Saaj',
            'hero.subtitle': 'A one-stop agricultural service centre at the Panchayat level — providing farmers with quality seeds, fertilizers, government schemes, expert advice, and market access under one roof.',
            // Stats
            'stat.core_services': 'Core Services',
            'stat.govt_schemes': 'Govt. Schemes',
            'stat.subsidy': 'Subsidy on Inputs',
            'stat.one_stop': 'One-Stop',
            'stat.one_stop_label': 'For All Farmer Needs',
            // Section titles
            'section.our_services': 'Our Core Services',
            'section.our_services_sub': 'Everything a farmer needs, under one roof',
            'section.view_all_services': 'View All Services',
            'section.vision_mission': 'Our Vision & Mission',
            'section.vision_desc': 'The Kisan Khidmat Ghar project aims to empower farmers by providing comprehensive agricultural services at the grassroots level.',
            'section.learn_more': 'Learn More About Us',
            'section.govt_schemes': 'Government Schemes',
            'section.govt_schemes_sub': 'Register for government schemes and avail benefits',
            'section.view_all_schemes': 'View All Schemes',
            'section.eligibility': 'Scheme Eligibility Checker',
            'section.eligibility_sub': 'Answer 4 quick questions to find which schemes you qualify for',
            'section.latest_news': 'Latest News',
            'section.view_all_news': 'View All →',
            'section.read_more': 'Read More →',
            'section.testimonials': 'Farmer Testimonials',
            'section.testimonials_sub': 'What farmers say about us',
            'section.contact_us': 'Ready to Get Started?',
            'section.contact_us_text': 'Visit our centre or register online to access all services and government schemes.',
            // Vision cards
            'vision.farmer_first': 'Farmer First',
            'vision.farmer_first_desc': 'Every service designed around farmer needs',
            'vision.trusted_quality': 'Trusted Quality',
            'vision.trusted_quality_desc': 'Genuine products from authorized sources',
            'vision.grassroots': 'Grassroots Reach',
            'vision.grassroots_desc': 'Services available at your Panchayat level',
            'vision.expert': 'Expert Guidance',
            'vision.expert_desc': 'Technical advice from agricultural experts',
            // Objectives
            'obj.1': 'One-stop service centre for all agriculture-related services at the Panchayat level',
            'obj.2': 'Easy access to government schemes and registration assistance',
            'obj.3': 'Quality agricultural inputs — seeds, fertilizers, and pesticides locally',
            'obj.4': 'Technical advice on crop management, disease prevention & weather forecasts',
            // Eligibility
            'elig.q1': 'Q1: How much land do you own?',
            'elig.q1a': 'Less than 2 hectares (5 acres)',
            'elig.q1b': '2 to 5 hectares',
            'elig.q1c': 'More than 5 hectares',
            'elig.q2': 'Q2: What do you primarily grow?',
            'elig.q2a': 'Wheat, Maize, Paddy (Food grains)',
            'elig.q2b': 'Apple, Walnut (Horticulture)',
            'elig.q2c': 'Mixed farming / Vegetables',
            'elig.q3': 'Q3: Do you have a Kisan Credit Card?',
            'elig.q3a': 'Yes, I have one',
            'elig.q3b': "No, I don't have one",
            'elig.q4': "Q4: What's your annual income from farming?",
            'elig.q4a': 'Less than ₹1 lakh',
            'elig.q4b': '₹1–3 lakh',
            'elig.q4c': 'More than ₹3 lakh',
            'elig.recommended': 'Recommended Schemes',
            'elig.check_again': 'Check Again',
            'elig.visit_call': 'Visit our centre or call',
            'elig.to_register': 'to register for any of these schemes.',
            // Marquee
            'marquee.weather': 'Saaj Weather',
            'ticker.loading': 'Loading weather…',
            'ticker.rates': '📈 Mandi rates change daily — tap for today\'s rate on WhatsApp',
            // CTA
            'cta.register': 'Register Now',
            // Footer
            'footer.brand': 'Kisan Khidmat Ghar Saaj',
            'footer.about': 'A one-stop agricultural service center empowering farmers with quality inputs, government schemes, technical advice, and market information — all under one roof.',
            'footer.quickLinks': 'Quick Links',
            'footer.aboutUs': 'About Us',
            'footer.ourServices': 'Our Services',
            'footer.agriInputs': 'Agricultural Inputs',
            'footer.govtSchemes': 'Government Schemes',
            'footer.techAdvice': 'Technical Advice',
            'footer.weatherMarket': 'Weather & Market Info',
            'footer.contactUs': 'Contact Us',
            'footer.kkg': 'Kisan Khidmat Ghar',
            'footer.addrLine2': 'Saaj B, Near Elite Public Higher Secondary School',
            'footer.addrLine3': 'Thanamandi, Rajouri, Jammu & Kashmir – 185212',
            'footer.getDirections': 'Get directions →',
            'footer.hours': 'Mon-Sat: 9 AM - 5 PM',
            'footer.copyright_line': 'All rights reserved.',
            'footer.tagline_quote': '"Aapka Vishwas, Hamari Pehchaan"',
            // Weather
            'weather.title': 'Weather & Advisory',
            'weather.subtitle': 'Live weather for Saaj, Rajouri',
            'weather.loading': 'Loading weather data…',
            'weather.live_badge': '● Live weather view',
            'weather.advisory': 'Farmer Advisory',
            'weather.advisory_default': 'Check the weather before spraying pesticides or applying fertilizers. Avoid irrigation if heavy rain is forecast in the next 48 hours.',
            'weather.forecast': '3-Day Forecast',
            'weather.location': 'Saaj',
            // Chatbot
            'chat.title': 'KKG Saaj Assistant',
            'chat.online': 'Online — Ask me anything',
            'chat.placeholder': 'Type your message…',
            'chat.welcome': '🌾 Namaskar! I\'m your KKG Saaj Assistant. I can help you with:',
            'chat.welcome_1': 'Government schemes (PM-KISAN, KCC, insurance)',
            'chat.welcome_2': 'Seeds, fertilizers & pesticides at 50% subsidy',
            'chat.welcome_3': 'Farming advice & technical guidance',
            'chat.welcome_4': 'Weather and mandi rates',
            'chat.quick_weather': "🌦️ Today's Weather",
            'chat.quick_forecast': '📅 3-Day Forecast',
            'chat.quick_spray': '🚜 Spray Advisory',
            'chat.quick_pmkisan': 'PM-KISAN',
            'chat.quick_seeds': 'Seeds & Fertilizers',
            'chat.voice_on': 'Read answers aloud',
            'chat.connection_error': 'Connection error. Please try again or call our centre.',
            'chat.misunderstand': 'Sorry, I could not understand. Please try again.',
            // Buttons / general
            'btn.register_now': 'Register Now',
            'btn.get_in_touch': 'Get in Touch',
            'btn.view_all': 'View All',
            'btn.read_more': 'Read More →',
            'btn.send': 'Send',
            'btn.submit': 'Submit',
            // Weather conditions
            'wcond.0': 'Clear sky',
            'wcond.1': 'Mainly clear',
            'wcond.2': 'Partly cloudy',
            'wcond.3': 'Overcast',
            'wcond.45': 'Fog',
            'wcond.48': 'Fog',
            'wcond.51': 'Light drizzle',
            'wcond.53': 'Drizzle',
            'wcond.55': 'Heavy drizzle',
            'wcond.61': 'Light rain',
            'wcond.63': 'Rain',
            'wcond.65': 'Heavy rain',
            'wcond.71': 'Light snow',
            'wcond.73': 'Snow',
            'wcond.75': 'Heavy snow',
            'wcond.80': 'Rain showers',
            'wcond.81': 'Rain showers',
            'wcond.82': 'Violent showers',
            'wcond.95': 'Thunderstorm',
            'wcond.96': 'Thunderstorm',
            'wcond.99': 'Thunderstorm',
            // Weather badge
            'wx.live': 'Live',
            // Services (DB content match)
            'svc.agri_inputs': 'Agricultural Inputs',
            'svc.agri_inputs_desc': 'All kinds of seeds, fertilizers, pesticides, insecticides & agricultural tools available on 50% subsidy.',
            'svc.govt_schemes': 'Government Schemes & Online Services',
            'svc.govt_schemes_desc': 'Registration & assistance for PM-KISAN, subsidy schemes, KCC loans, and all online services under one roof.',
            'svc.tech_advice': 'Technical Advice',
            'svc.tech_advice_desc': 'Expert guidance on crop selection, disease prevention, pest management, and modern farming techniques.',
            'svc.weather_market': 'Weather & Market Info',
            'svc.weather_market_desc': 'Real-time weather forecasts, market prices, and agricultural advisories to help farmers plan better.',
            'svc.additional': 'Additional Services',
            'svc.additional_desc': 'Photostat & lamination, mobile recharge, ATM services, and other daily-use facilities for farmers.',
            // Schemes (DB content match)
            'scheme.pmkisan': 'PM-KISAN (Pradhan Mantri Kisan Samman Nidhi)',
            'scheme.pmkisan_desc': 'A central sector scheme providing income support of ₹6,000 per year to all landholding farmer families in three equal installments.',
            'scheme.kcc': 'Kisan Credit Card (KCC)',
            'scheme.kcc_desc': 'A scheme to provide adequate and timely credit support to farmers for their cultivation needs, post-harvest expenses, and agricultural-related requirements.',
            'scheme.pmfby': 'Pradhan Mantri Fasal Bima Yojana (PMFBY)',
            'scheme.pmfby_desc': 'A crop insurance scheme that provides financial support to farmers suffering crop loss or damage due to natural calamities, pests, and diseases.',
            'scheme.soil_card': 'Soil Health Card Scheme',
            'scheme.soil_card_desc': 'A scheme to provide farmers with information on the nutrient status of their soil along with recommendations on appropriate dosage of nutrients for improved soil health and fertility.',
            'scheme.smam': 'Sub-Mission on Agricultural Mechanization (SMAM)',
            'scheme.smam_desc': 'A scheme to promote agricultural mechanization among farmers for increasing productivity and reducing drudgery in farming operations.',
            'scheme.micro_irrigation': 'Micro Irrigation Fund',
            'scheme.micro_irrigation_desc': 'A scheme to facilitate the installation of micro-irrigation systems (drip and sprinkler) to enhance water use efficiency and increase crop productivity.',
            // Generic labels
            'label.govt_scheme': 'Government Scheme',
            'label.learn_register': 'Learn More & Register',
            'label.call_us': 'Call Us',
            'label.whatsapp': 'WhatsApp',
            'label.ask_assistant': 'Ask Assistant',
            'label.copyright': '© Kisan Khidmat Ghar Saaj — Run by Mehtab Bhatti. All rights reserved.',
            'label.tagline': 'Aapka Vishwas, Hamari Pehchaan',
            // Pages
            'page.services.title': 'Our Services',
            'page.services.sub': 'Comprehensive agricultural services under one roof',
            'page.products.title': 'Agricultural Inputs',
            'page.products.rate_notice': 'Latest rates available at the shop or on WhatsApp',
            'page.products.not_listed_title': 'Item not listed?',
            'page.products.not_listed_desc': 'Contact us on WhatsApp for any product you need.',
            'page.products.ask_whatsapp': 'Ask price on WhatsApp',
            'page.schemes.title': 'Government Schemes',
            'page.schemes.sub': 'Register for schemes and avail benefits',
            'page.news.title': 'News & Announcements',
            'page.news.sub': 'Latest updates from KKG Saaj',
            'page.about.title': 'About Us',
            'page.about.sub': 'Kisan Khidmat Ghar, Saaj',
            'page.contact.title': 'Contact Us',
            'page.contact.sub': 'Get in touch with us',
            'page.gallery.title': 'Photo Gallery',
            'page.gallery.sub': 'Glimpses of our activities',
            'page.csc.title': 'CSC Services',
            'page.csc.sub': 'Common Service Centre — Digital services at your doorstep',
            'page.faq.title': 'Frequently Asked Questions',
            'page.faq.sub': 'Answers to common questions',
            'page.calendar.title': 'Crop Calendar',
            'page.calendar.sub': 'Monthly guide for crop activities in Rajouri',
        },

        ur: {
            // Nav
            'nav.home': 'صفحہ اول',
            'nav.services': 'خدمات',
            'nav.inputs': 'زرعی سامان',
            'nav.schemes': 'سرکاری اسکیمات',
            'nav.news': 'خبرات',
            'nav.more': 'مزید',
            'nav.about': 'تعارف',
            'nav.contact': 'رابطہ',
            'nav.register': 'رجسٹریشن',
            'nav.search': 'تلاش کریں…',
            'nav.cropCalendar': 'فصل کیلنڈر',
            'nav.weather': 'موسم',
            'nav.csc': 'سی ایس سی خدمات',
            'nav.gallery': 'تصویریں',
            'nav.faq': 'اکثر پوچھے جانے والے سوالات',
            // Address
            'address.full': 'ساج بی، تھانمنڈی، راجوری',
            'address.menu': 'ساج بی، تھانمنڈی، راجوری',
            // Hero
            'hero.hadp_short': 'ایچ اے ڈی پی پروگرام',
            'hero.hadp_full': 'HADP — ہولسٹک ایگریکلچر ڈیولپمنٹ پروگرام',
            'hero.btn1': 'ابھی رجسٹر کریں',
            'hero.btn2': 'ہماری خدمات',
            'hero.scroll': 'مزید دیکھنے کے لیے اسکرول کریں',
            'hero.title': 'کسان خدمت گھر، ساج',
            'hero.subtitle': 'پنچایت سطح پر ایک ہی زرعی خدمت کا مرکز — کسانوں کو معیاری بیج، کھاد، سرکاری اسکیمات، ماہرانہ مشورہ، اور مارکیٹ تک رسائی ایک ہی چھت کے نیچے۔',
            // Stats
            'stat.core_services': 'بنیادی خدمات',
            'stat.govt_schemes': 'سرکاری اسکیمات',
            'stat.subsidy': 'زرعی سامان پر سبسڈی',
            'stat.one_stop': 'ون اسٹاپ',
            'stat.one_stop_label': 'تمام کسانوں کے لیے',
            // Section titles
            'section.our_services': 'ہماری بنیادی خدمات',
            'section.our_services_sub': 'ہر کسان کی ضرورت، ایک چھت کے نیچے',
            'section.view_all_services': 'تمام خدمات دیکھیں',
            'section.vision_mission': 'ہمارا وژن اور مشن',
            'section.vision_desc': 'کسان خدمت گھر منصوبہ کسانوں کو بااختیار بنانے کے لیے بنیادی سطح پر جامع زرعی خدمات فراہم کرنے کا ہدف رکھتا ہے۔',
            'section.learn_more': 'ہمارے بارے میں مزید جانیں',
            'section.govt_schemes': 'سرکاری اسکیمات',
            'section.govt_schemes_sub': 'سرکاری اسکیمات کے لیے رجسٹر کریں اور فائدہ حاصل کریں',
            'section.view_all_schemes': 'تمام اسکیمات دیکھیں',
            'section.eligibility': 'اسکیم اہلیت چیکر',
            'section.eligibility_sub': 'جانیں کہ آپ کون سی اسکیمات کے حقدار ہیں — 4 سوالات کا جواب دیں',
            'section.latest_news': 'تازہ خبرات',
            'section.view_all_news': 'سب دیکھیں →',
            'section.read_more': 'مزید پڑھیں →',
            'section.testimonials': 'کسانوں کی رائے',
            'section.testimonials_sub': 'کسان ہمارے بارے میں کیا کہتے ہیں',
            'section.contact_us': 'شروع کرنے کے لیے تیار ہیں؟',
            'section.contact_us_text': 'تمام خدمات اور سرکاری اسکیمات سے فائدہ اٹھانے کے لیے ہمارے مرکز میں آئیں یا آن لائن رجسٹر کریں۔',
            // Vision cards
            'vision.farmer_first': 'کسان سب سے پہلے',
            'vision.farmer_first_desc': 'ہر خدمت کسان کی ضرورت کے مطابق',
            'vision.trusted_quality': 'قابلِ اعتماد معیار',
            'vision.trusted_quality_desc': 'اجازت یافتہ ذرائع سے اصلی مصنوعات',
            'vision.grassroots': 'بنیادی سطح تک رسائی',
            'vision.grassroots_desc': 'خدمات آپ کی پنچایت سطح پر دستیاب',
            'vision.expert': 'ماہرانہ رہنمائی',
            'vision.expert_desc': 'زرعی ماہرین سے تکنیکی مشورہ',
            // Objectives
            'obj.1': 'پنچایت سطح پر تمام زرعی خدمات کا ایک ہی مرکز',
            'obj.2': 'سرکاری اسکیمات میں آسان رسائی اور رجسٹریشن میں مدد',
            'obj.3': 'معیاری زرعی سامان — بیج، کھاد، اور کیڑے مار دوائیں مقامی سطح پر',
            'obj.4': 'فصل کی دیکھ بھال، بیماریوں کی روک تھام اور موسمی پیش گوئی پر تکنیکی مشورہ',
            // Eligibility
            'elig.q1': 'سوال ۱: آپ کے پاس کتنی زمین ہے؟',
            'elig.q1a': '2 ہیکٹر سے کم (5 ایکڑ)',
            'elig.q1b': '2 سے 5 ہیکٹر',
            'elig.q1c': '5 ہیکٹر سے زیادہ',
            'elig.q2': 'سوال ۲: آپ بنیادی طور پر کیا اگاتے ہیں؟',
            'elig.q2a': 'گندم، مکئی، دھان (غذائی اجناس)',
            'elig.q2b': 'سیب، اخروٹ (باغبانی)',
            'elig.q2c': 'مخلوط کھیتی / سبزیاں',
            'elig.q3': 'سوال ۳: کیا آپ کے پاس کسان کریڈٹ کارڈ ہے؟',
            'elig.q3a': 'جی ہاں، میرے پاس ہے',
            'elig.q3b': 'نہیں، میرے پاس نہیں ہے',
            'elig.q4': 'سوال ۴: آپ کی کھیتی سے سالانہ آمدنی کتنی ہے؟',
            'elig.q4a': '1 لاکھ روپے سے کم',
            'elig.q4b': '1 سے 3 لاکھ روپے',
            'elig.q4c': '3 لاکھ روپے سے زیادہ',
            'elig.recommended': 'تجویز کردہ اسکیمات',
            'elig.check_again': 'دوبارہ چیک کریں',
            'elig.visit_call': 'ان اسکیمات میں رجسٹریشن کے لیے ہمارے مرکز میں آئیں یا کال کریں',
            'elig.to_register': '۔',
            // CTA
            'cta.register': 'ابھی رجسٹر کریں',
            'ticker.loading': 'موسم لوڈ ہو رہا ہے…',
            'ticker.rates': '📈 روزانہ مینڈی ریٹیں بدلتی ہیں — آج کی ریٹ کے لیے واٹس ایپ پر ٹیپ کریں',
            // Footer
            'footer.brand': 'کسان خدمت گھر ساج',
            'footer.about': 'ایک جامع زرعی خدمت کا مرکز جو کسانوں کو معیاری سامان، سرکاری اسکیمات، تکنیکی مشورہ اور مارکیٹ معلومات فراہم کرتا ہے — سب کچھ ایک چھت کے نیچے۔',
            'footer.quickLinks': 'فوری روابط',
            'footer.aboutUs': 'ہمارا تعارف',
            'footer.ourServices': 'ہماری خدمات',
            'footer.agriInputs': 'زرعی سامان',
            'footer.govtSchemes': 'سرکاری اسکیمات',
            'footer.techAdvice': 'تکنیکی مشورہ',
            'footer.weatherMarket': 'موسم اور مارکیٹ معلومات',
            'footer.contactUs': 'ہم سے رابطہ',
            'footer.kkg': 'کسان خدمت گھر',
            'footer.addrLine2': 'ساج بی، نزد ایلیٹ پبلک ہائیر سیکنڈری اسکول',
            'footer.addrLine3': 'تھانمنڈی، راجوری، جموں و کشمیر – 185212',
            'footer.getDirections': 'راستہ دیکھیں →',
            'footer.hours': 'پیر تا ہفتہ: صبح 9 - شام 5',
            'footer.copyright_line': 'جملہ حقوق محفوظ ہیں۔',
            'footer.tagline_quote': '"آپ کا بھروسہ، ہماری پہچان"',
            // Weather
            'weather.title': 'موسم اور مشورہ',
            'weather.subtitle': 'ساج، راجوری کے لیے براہِ راست موسم',
            'weather.loading': 'موسم کا ڈیٹا لوڈ ہو رہا ہے…',
            'weather.live_badge': '● براہِ راست موسم',
            'weather.advisory': 'کسان مشورہ',
            'weather.advisory_default': 'کیڑے مار دوائیں یا کھاد ڈالنے سے پہلے موسم چیک کریں۔ اگر اگلے 48 گھنٹوں میں شدید بارش کی توقع ہو تو سنچائی نہ کریں۔',
            'weather.forecast': '3 دن کی پیش گوئی',
            'weather.location': 'ساج',
            // Chatbot
            'chat.title': 'کے کے جی ساج اسسٹنٹ',
            'chat.online': 'آن لائن — پوچھیں',
            'chat.placeholder': 'اپنا پیغام لکھیں…',
            'chat.welcome': '🌾 نامسکار! میں آپ کا کسان خدمت گھر ساج اسسٹنٹ ہوں۔ میں آپ کی مدد کر سکتا ہوں:',
            'chat.welcome_1': 'سرکاری اسکیمات (PM-KISAN، KCC، انشورنس)',
            'chat.welcome_2': '50% سبسڈی پر بیج، کھاد اور کیڑے مار دوائیں',
            'chat.welcome_3': 'کسائی کا مشورہ اور تکنیکی رہنمائی',
            'chat.welcome_4': 'موسم اور منڈی کے ریٹ',
            'chat.quick_weather': '🌦️ آج کا موسم',
            'chat.quick_forecast': '📅 3 دن کی پیش گوئی',
            'chat.quick_spray': '🚜 سپرے مشورہ',
            'chat.quick_pmkisan': 'PM-KISAN',
            'chat.quick_seeds': 'بیج اور کھاد',
            'chat.voice_on': 'جوابات کو بلند پڑھیں',
            'chat.connection_error': 'کنکشن میں خرابی۔ دوبارہ کوشش کریں یا ہمارے مرکز میں کال کریں۔',
            'chat.misunderstand': 'معافی، سمجھ نہیں آیا۔ دوبارہ کوشش کریں۔',
            // Buttons / general
            'btn.register_now': 'ابھی رجسٹر کریں',
            'btn.get_in_touch': 'رابطہ کریں',
            'btn.view_all': 'سب دیکھیں',
            'btn.read_more': 'مزید پڑھیں →',
            'btn.send': 'بھیجیں',
            'btn.submit': 'جمع کریں',
            // Weather conditions (Urdu)
            'wcond.0': 'صاف آسمان',
            'wcond.1': 'زیادہ تر صاف',
            'wcond.2': 'جزوی بادل',
            'wcond.3': 'بادل چھائے ہوئے',
            'wcond.45': 'دھند',
            'wcond.48': 'دھند',
            'wcond.51': 'ہلکی بوندا باندی',
            'wcond.53': 'بوندا باندی',
            'wcond.55': 'تیز بوندا باندی',
            'wcond.61': 'ہلکی بارش',
            'wcond.63': 'بارش',
            'wcond.65': 'تیز بارش',
            'wcond.71': 'ہلکی برفباری',
            'wcond.73': 'برفباری',
            'wcond.75': 'تیز برفباری',
            'wcond.80': 'بارش کے جھونکے',
            'wcond.81': 'بارش کے جھونکے',
            'wcond.82': 'تیز جھونکے',
            'wcond.95': 'گرج چمک',
            'wcond.96': 'گرج چمک',
            'wcond.99': 'گرج چمک',
            // Weather badge
            'wx.live': 'براہِ راست',
            // Services (DB content match)
            'svc.agri_inputs': 'زرعی سامان',
            'svc.agri_inputs_desc': 'تمام قسم کے بیج، کھاد، کیڑے مار دوائیں اور زرعی آلات 50% سبسڈی پر دستیاب۔',
            'svc.govt_schemes': 'سرکاری اسکیمات اور آن لائن خدمات',
            'svc.govt_schemes_desc': 'PM-KISAN، سبسڈی اسکیمات، KCC قرضوں، اور تمام آن لائن خدمات کے لیے رجسٹریشن اور مدد۔',
            'svc.tech_advice': 'تکنیکی مشورہ',
            'svc.tech_advice_desc': 'فصل کے انتخاب، بیماری کی روک تھام، کیڑوں کے انتظام، اور جدید کھیتی تکنیکوں پر ماہرانہ رہنمائی۔',
            'svc.weather_market': 'موسم اور مارکیٹ معلومات',
            'svc.weather_market_desc': 'کسانوں کی بہتر منصوبہ بندی کے لیے براہِ راست موسمی پیش گوئی، مارکیٹ قیمت، اور زرعی مشورے۔',
            'svc.additional': 'اضافی خدمات',
            'svc.additional_desc': 'فوٹو کاپی اور لیمینیشن، موبائل ریچارج، اے ٹی ایم خدمات، اور کسانوں کے لیے دیگر سہولیات۔',
            // Schemes (DB content match)
            'scheme.pmkisan': 'PM-KISAN (پردھان منتری کسان سمن نیدھی)',
            'scheme.pmkisan_desc': 'تین مساوی قسطوں میں تمام زمیندار کسان خاندانوں کو سالانہ 6,000 روپے کی آمدنی کی مدد فراہم کرنے والی مرکزی شعبہ اسکیم۔',
            'scheme.kcc': 'کسان کریڈٹ کارڈ (KCC)',
            'scheme.kcc_desc': 'کسانوں کو ان کی کاشتکاری کی ضروریات، فصل کے بعد کے اخراجات، اور زرعی ضروریات کے لیے مناسب اور بروقت قرض کی مدد فراہم کرنے والی اسکیم۔',
            'scheme.pmfby': 'پردھان منتری فصل بِما یوجنا (PMFBY)',
            'scheme.pmfby_desc': 'قدرتی آفات، کیڑوں، اور بیماریوں سے فصل کے نقصان یا نقصان سے دوچار کسانوں کو مالی مدد فراہم کرنے والی فصل انشورنس اسکیم۔',
            'scheme.soil_card': 'مٹی صحت کارڈ اسکیم',
            'scheme.soil_card_desc': 'کسانوں کو ان کی مٹی کے غذائی اجزاء کی حیثیت کی معلومات کے ساتھ بہتر مٹی کی صحت اور زرخیزی کے لیے مناسب مقدار میں غذائی اجزاء کی سفارشات فراہم کرنے والی اسکیم۔',
            'scheme.smam': 'زرعی میکانائزیشن سب مشن (SMAM)',
            'scheme.smam_desc': 'پیداواریت بڑھانے اور کھیتی کے کاموں میں مشقت کم کرنے کے لیے کسانوں میں زرعی میکانائزیشن کو فروغ دینے والی اسکیم۔',
            'scheme.micro_irrigation': 'مائیکرو ایریگیشن فنڈ',
            'scheme.micro_irrigation_desc': 'پانی کے استعمال کی کارکردگی بڑھانے اور فصل کی پیداواریت میں اضافہ کے لیے مائیکرو سنچائی سسٹم (ڈرپ اور اسپرنکلر) کی تنصیب کی سہولت کے لیے اسکیم۔',
            // Generic labels
            'label.govt_scheme': 'سرکاری اسکیم',
            'label.learn_register': 'مزید جانیں اور رجسٹر کریں',
            'label.call_us': 'کال کریں',
            'label.whatsapp': 'واٹس ایپ',
            'label.ask_assistant': 'اسسٹنٹ سے پوچھیں',
            'label.copyright': '© 2025 کسان خدمت گھر ساج — مہتاب بھٹی کے زیرِ انتظام۔ جملہ حقوق محفوظ ہیں۔',
            'label.tagline': 'آپ کا بھروسہ، ہماری پہچان',
            // Pages
            'page.services.title': 'ہماری خدمات',
            'page.services.sub': 'ایک چھت کے نیچے جامع زرعی خدمات',
            'page.products.title': 'زرعی سامان',
            'page.products.rate_notice': 'تازہ ریٹ دکان پر یا واٹس ایپ پر دستیاب',
            'page.products.not_listed_title': 'چیز فہرست میں نہیں؟',
            'page.products.not_listed_desc': 'کسی بھی چیز کے لیے ہم سے واٹس ایپ پر رابطہ کریں۔',
            'page.products.ask_whatsapp': 'قیمت واٹس ایپ پر پوچھیں',
            'page.schemes.title': 'سرکاری اسکیمات',
            'page.schemes.sub': 'اسکیمات کے لیے رجسٹر کریں اور فائدہ حاصل کریں',
            'page.news.title': 'خبرات اور اعلانات',
            'page.news.sub': 'کے کے جی ساج سے تازہ خبرات',
            'page.about.title': 'ہمارا تعارف',
            'page.about.sub': 'کسان خدمت گھر، ساج',
            'page.contact.title': 'ہم سے رابطہ',
            'page.contact.sub': 'ہم سے رابطہ کریں',
            'page.gallery.title': 'تصویری گیلری',
            'page.gallery.sub': 'ہماری سرگرمیوں کی جھلکیاں',
            'page.csc.title': 'سی ایس سی خدمات',
            'page.csc.sub': 'کامن سروس سینٹر — ڈیجیٹل خدمات آپ کے دروازے پر',
            'page.faq.title': 'اکثر پوچھے جانے والے سوالات',
            'page.faq.sub': 'عام سوالات کے جوابات',
            'page.calendar.title': 'فصل کیلنڈر',
            'page.calendar.sub': 'راجوری میں فصل کی سرگرمیوں کے لیے ماہانہ رہنمائی',
        },

        hi: {
            // Nav
            'nav.home': 'होम',
            'nav.services': 'सेवाएं',
            'nav.inputs': 'कृषि सामग्री',
            'nav.schemes': 'सरकारी योजनाएं',
            'nav.news': 'समाचार',
            'nav.more': 'अधिक',
            'nav.about': 'परिचय',
            'nav.contact': 'संपर्क',
            'nav.register': 'रजिस्ट्रेशन',
            'nav.search': 'खोजें…',
            'nav.cropCalendar': 'फसल कैलेंडर',
            'nav.weather': 'मौसम',
            'nav.csc': 'सीएससी सेवाएं',
            'nav.gallery': 'गैलरी',
            'nav.faq': 'अक्सर पूछे जाने वाले प्रश्न',
            // Address
            'address.full': 'साज बी, थनमंडी, राजौरी',
            'address.menu': 'साज बी, थनमंडी, राजौरी',
            // Hero
            'hero.hadp_short': 'एचएडीपी कार्यक्रम',
            'hero.hadp_full': 'HADP — समग्र कृषि विकास कार्यक्रम',
            'hero.btn1': 'अभी रजिस्टर करें',
            'hero.btn2': 'हमारी सेवाएं',
            'hero.scroll': 'और देखने के लिए स्क्रॉल करें',
            'hero.title': 'किसान खिदमत घर, साज',
            'hero.subtitle': 'पंचायत स्तर पर एक केंद्र — किसानों को गुणवत्तापूर्ण बीज, उर्वरक, सरकारी योजनाएं, विशेषज्ञ सलाह, और बाज़ार तक पहुंच एक ही छत के नीचे।',
            // Stats
            'stat.core_services': 'मुख्य सेवाएं',
            'stat.govt_schemes': 'सरकारी योजनाएं',
            'stat.subsidy': 'सब्सिडी पर सामग्री',
            'stat.one_stop': 'वन-स्टॉप',
            'stat.one_stop_label': 'सभी किसानों के लिए',
            // Section titles
            'section.our_services': 'हमारी मुख्य सेवाएं',
            'section.our_services_sub': 'हर किसान की ज़रूरत, एक छत के नीचे',
            'section.view_all_services': 'सभी सेवाएं देखें',
            'section.vision_mission': 'हमारा विज़न और मिशन',
            'section.vision_desc': 'किसान खिदमत घर परियोजना किसानों को सशक्त बनाने के लिए ग्रासरूट स्तर पर व्यापक कृषि सेवाएं प्रदान करने का लक्ष्य रखती है।',
            'section.learn_more': 'हमारे बारे में और जानें',
            'section.govt_schemes': 'सरकारी योजनाएं',
            'section.govt_schemes_sub': 'सरकारी योजनाओं के लिए रजिस्टर करें और लाभ पाएं',
            'section.view_all_schemes': 'सभी योजनाएं देखें',
            'section.eligibility': 'योजना पात्रता चेकर',
            'section.eligibility_sub': 'जानें कि आप किन योजनाओं के पात्र हैं — 4 प्रश्नों के उत्तर दें',
            'section.latest_news': 'ताज़ा समाचार',
            'section.view_all_news': 'सभी देखें →',
            'section.read_more': 'और पढ़ें →',
            'section.testimonials': 'किसानों की राय',
            'section.testimonials_sub': 'किसान हमारे बारे में क्या कहते हैं',
            'section.contact_us': 'शुरू करने के लिए तैयार हैं?',
            'section.contact_us_text': 'सभी सेवाओं और सरकारी योजनाओं का लाभ उठाने के लिए हमारे केंद्र में आएं या ऑनलाइन रजिस्टर करें।',
            // Vision cards
            'vision.farmer_first': 'किसान सर्वप्रथम',
            'vision.farmer_first_desc': 'हर सेवा किसान की ज़रूरत के अनुसार',
            'vision.trusted_quality': 'विश्वसनीय गुणवत्ता',
            'vision.trusted_quality_desc': 'अधिकृत स्रोतों से असली उत्पाद',
            'vision.grassroots': 'ग्रासरूट पहुंच',
            'vision.grassroots_desc': 'सेवाएं आपके पंचायत स्तर पर उपलब्ध',
            'vision.expert': 'विशेषज्ञ मार्गदर्शन',
            'vision.expert_desc': 'कृषि विशेषज्ञों से तकनीकी सलाह',
            // Objectives
            'obj.1': 'पंचायत स्तर पर सभी कृषि-संबंधित सेवाओं के लिए एक केंद्र',
            'obj.2': 'सरकारी योजनाओं में आसान पहुंच और रजिस्ट्रेशन सहायता',
            'obj.3': 'गुणवत्तापूर्ण कृषि सामग्री — बीज, उर्वरक और कीटनाशक स्थानीय स्तर पर',
            'obj.4': 'फसल प्रबंधन, रोग निवारण और मौसम पूर्वानुमान पर तकनीकी सलाह',
            // Eligibility
            'elig.q1': 'प्रश्न 1: आपके पास कितनी भूमि है?',
            'elig.q1a': '2 हेक्टेयर से कम (5 एकड़)',
            'elig.q1b': '2 से 5 हेक्टेयर',
            'elig.q1c': '5 हेक्टेयर से अधिक',
            'elig.q2': 'प्रश्न 2: आप मुख्य रूप से क्या उगाते हैं?',
            'elig.q2a': 'गेहूं, मक्का, धान (अनाज)',
            'elig.q2b': 'सेब, अखरोट (बागवानी)',
            'elig.q2c': 'मिश्रित खेती / सब्जियां',
            'elig.q3': 'प्रश्न 3: क्या आपके पास किसान क्रेडिट कार्ड है?',
            'elig.q3a': 'हां, मेरे पास है',
            'elig.q3b': 'नहीं, मेरे पास नहीं है',
            'elig.q4': 'प्रश्न 4: खेती से आपकी वार्षिक आय कितनी है?',
            'elig.q4a': '1 लाख रुपये से कम',
            'elig.q4b': '1–3 लाख रुपये',
            'elig.q4c': '3 लाख रुपये से अधिक',
            'elig.recommended': 'अनुशंसित योजनाएं',
            'elig.check_again': 'फिर से जांचें',
            'elig.visit_call': 'इन योजनाओं में रजिस्ट्रेशन के लिए हमारे केंद्र में आएं या कॉल करें',
            'elig.to_register': '।',
            // CTA
            'cta.register': 'अभी रजिस्टर करें',
            'ticker.loading': 'मौसम लोड हो रहा है…',
            'ticker.rates': '📈 मंडी दरें रोज़ बदलती हैं — आज की दर के लिए व्हाट्सएप पर टैप करें',
            // Footer
            'footer.brand': 'किसान खिदमत घर साज',
            'footer.about': 'एक व्यापक कृषि सेवा केंद्र जो किसानों को गुणवत्तापूर्ण सामग्री, सरकारी योजनाएं, तकनीकी सलाह और बाज़ार जानकारी प्रदान करता है — सब कुछ एक छत के नीचे।',
            'footer.quickLinks': 'त्वरित लिंक',
            'footer.aboutUs': 'हमारे बारे में',
            'footer.ourServices': 'हमारी सेवाएं',
            'footer.agriInputs': 'कृषि सामग्री',
            'footer.govtSchemes': 'सरकारी योजनाएं',
            'footer.techAdvice': 'तकनीकी सलाह',
            'footer.weatherMarket': 'मौसम और बाज़ार जानकारी',
            'footer.contactUs': 'संपर्क करें',
            'footer.kkg': 'किसान खिदमत घर',
            'footer.addrLine2': 'साज बी, एलीट पब्लिक हायर सेकेंडरी स्कूल के पास',
            'footer.addrLine3': 'थनमंडी, राजौरी, जम्मू और कश्मीर – 185212',
            'footer.getDirections': 'रास्ता देखें →',
            'footer.hours': 'सोम-शनि: सुबह 9 - शाम 5',
            'footer.copyright_line': 'सर्वाधिकार सुरक्षित।',
            'footer.tagline_quote': '"आपका विश्वास, हमारी पहचान"',
            // Weather
            'weather.title': 'मौसम और सलाह',
            'weather.subtitle': 'साज, राजौरी के लिए लाइव मौसम',
            'weather.loading': 'मौसम डेटा लोड हो रहा है…',
            'weather.live_badge': '● लाइव मौसम',
            'weather.advisory': 'किसान सलाह',
            'weather.advisory_default': 'कीटनाशक छिड़काव या उर्वरक डालने से पहले मौसम जांचें। यदि अगले 48 घंटों में भारी बारिश की संभावना हो तो सिंचाई न करें।',
            'weather.forecast': '3 दिन का पूर्वानुमान',
            'weather.location': 'साज',
            // Chatbot
            'chat.title': 'केकेजी साज सहायक',
            'chat.online': 'ऑनलाइन — पूछें',
            'chat.placeholder': 'अपना संदेश लिखें…',
            'chat.welcome': '🌾 नमस्कार! मैं आपका किसान खिदमत घर साज सहायक हूं। मैं आपकी मदद कर सकता हूं:',
            'chat.welcome_1': 'सरकारी योजनाएं (PM-KISAN, KCC, बीमा)',
            'chat.welcome_2': '50% सब्सिडी पर बीज, उर्वरक और कीटनाशक',
            'chat.welcome_3': 'खेती की सलाह और तकनीकी मार्गदर्शन',
            'chat.welcome_4': 'मौसम और मंडी भाव',
            'chat.quick_weather': '🌦️ आज का मौसम',
            'chat.quick_forecast': '📅 3 दिन पूर्वानुमान',
            'chat.quick_spray': '🚜 स्प्रे सलाह',
            'chat.quick_pmkisan': 'PM-KISAN',
            'chat.quick_seeds': 'बीज और उर्वरक',
            'chat.voice_on': 'उत्तर पढ़कर सुनाएं',
            'chat.connection_error': 'कनेक्शन त्रुटि। पुनः प्रयास करें या हमारे केंद्र पर कॉल करें।',
            'chat.misunderstand': 'क्षमा करें, समझ नहीं आया। पुनः प्रयास करें।',
            // Buttons / general
            'btn.register_now': 'अभी रजिस्टर करें',
            'btn.get_in_touch': 'संपर्क करें',
            'btn.view_all': 'सभी देखें',
            'btn.read_more': 'और पढ़ें →',
            'btn.send': 'भेजें',
            'btn.submit': 'जमा करें',
            // Weather conditions (Hindi)
            'wcond.0': 'साफ़ आसमान',
            'wcond.1': 'अधिकतर साफ़',
            'wcond.2': 'आंशिक बादल',
            'wcond.3': 'बादल छाए हुए',
            'wcond.45': 'कोहरा',
            'wcond.48': 'कोहरा',
            'wcond.51': 'हल्की बूंदाबांदी',
            'wcond.53': 'बूंदाबांदी',
            'wcond.55': 'भारी बूंदाबांदी',
            'wcond.61': 'हल्की बारिश',
            'wcond.63': 'बारिश',
            'wcond.65': 'भारी बारिश',
            'wcond.71': 'हल्की बर्फबारी',
            'wcond.73': 'बर्फबारी',
            'wcond.75': 'भारी बर्फबारी',
            'wcond.80': 'बारिश की झड़ी',
            'wcond.81': 'बारिश की झड़ी',
            'wcond.82': 'तीव्र झड़ी',
            'wcond.95': 'गरज के साथ बारिश',
            'wcond.96': 'गरज के साथ बारिश',
            'wcond.99': 'गरज के साथ बारिश',
            // Weather badge
            'wx.live': 'लाइव',
            // Services (DB content match)
            'svc.agri_inputs': 'कृषि सामग्री',
            'svc.agri_inputs_desc': 'सभी प्रकार के बीज, उर्वरक, कीटनाशक और कृषि उपकरण 50% सब्सिडी पर उपलब्ध।',
            'svc.govt_schemes': 'सरकारी योजनाएं और ऑनलाइन सेवाएं',
            'svc.govt_schemes_desc': 'PM-KISAN, सब्सिडी योजनाओं, KCC ऋण, और सभी ऑनलाइन सेवाओं के लिए रजिस्ट्रेशन और सहायता।',
            'svc.tech_advice': 'तकनीकी सलाह',
            'svc.tech_advice_desc': 'फसल चयन, रोग निवारण, कीट प्रबंधन और आधुनिक कृषि तकनीकों पर विशेषज्ञ मार्गदर्शन।',
            'svc.weather_market': 'मौसम और बाज़ार जानकारी',
            'svc.weather_market_desc': 'किसानों की बेहतर योजना के लिए रियल-टाइम मौसम पूर्वानुमान, बाज़ार भाव, और कृषि सलाह।',
            'svc.additional': 'अतिरिक्त सेवाएं',
            'svc.additional_desc': 'फोटोकॉपी और लेमिनेशन, मोबाइल रिचार्ज, एटीएम सेवाएं, और किसानों के लिए अन्य सुविधाएं।',
            // Schemes (DB content match)
            'scheme.pmkisan': 'PM-KISAN (प्रधानमंत्री किसान सम्मान निधि)',
            'scheme.pmkisan_desc': 'तीन समान किस्तों में सभी भूमिधारक किसान परिवारों को सालाना 6,000 रुपये की आय सहायता प्रदान करने वाली केंद्रीय क्षेत्र योजना।',
            'scheme.kcc': 'किसान क्रेडिट कार्ड (KCC)',
            'scheme.kcc_desc': 'किसानों को उनकी खेती की ज़रूरतों, फसल के बाद के खर्च, और कृषि-संबंधित आवश्यकताओं के लिए पर्याप्त और समय पर ऋण सहायता प्रदान करने वाली योजना।',
            'scheme.pmfby': 'प्रधानमंत्री फसल बीमा योजना (PMFBY)',
            'scheme.pmfby_desc': 'प्राकृतिक आपदाओं, कीटों और बीमारियों के कारण फसल हानि से पीड़ित किसानों को वित्तीय सहायता प्रदान करने वाली फसल बीमा योजना।',
            'scheme.soil_card': 'मिट्टी स्वास्थ्य कार्ड योजना',
            'scheme.soil_card_desc': 'किसानों को उनकी मिट्टी के पोषक तत्वों की स्थिति की जानकारी के साथ बेहतर मिट्टी स्वास्थ्य और उर्वरता के लिए उपयुक्त खुराक की सिफारिशें प्रदान करने वाली योजना।',
            'scheme.smam': 'कृषि मशीनरी सब-मिशन (SMAM)',
            'scheme.smam_desc': 'उत्पादकता बढ़ाने और खेती के कामों में कठिनाई कम करने के लिए किसानों में कृषि मशीनरी को बढ़ावा देने वाली योजना।',
            'scheme.micro_irrigation': 'माइक्रो इरिगेशन फंड',
            'scheme.micro_irrigation_desc': 'जल उपयोग दक्षता बढ़ाने और फसल उत्पादकता में वृद्धि के लिए माइक्रो सिंचाई प्रणाली (ड्रिप और स्प्रिंकलर) की स्थापना की सुविधा के लिए योजना।',
            // Generic labels
            'label.govt_scheme': 'सरकारी योजना',
            'label.learn_register': 'और जानें और रजिस्टर करें',
            'label.call_us': 'कॉल करें',
            'label.whatsapp': 'व्हाट्सएप',
            'label.ask_assistant': 'सहायक से पूछें',
            'label.copyright': '© 2025 किसान खिदमत घर साज — मेहताब भट्टी द्वारा संचालित। सर्वाधिकार सुरक्षित।',
            'label.tagline': 'आपका विश्वास, हमारी पहचान',
            // Pages
            'page.services.title': 'हमारी सेवाएं',
            'page.services.sub': 'एक छत के नीचे व्यापक कृषि सेवाएं',
            'page.products.title': 'कृषि सामग्री',
            'page.products.rate_notice': 'नवीनतम दरें दुकान पर या व्हाट्सएप पर उपलब्ध',
            'page.products.not_listed_title': 'वस्तु सूची में नहीं है?',
            'page.products.not_listed_desc': 'किसी भी वस्तु के लिए हमसे व्हाट्सएप पर संपर्क करें।',
            'page.products.ask_whatsapp': 'मूल्य व्हाट्सएप पर पूछें',
            'page.schemes.title': 'सरकारी योजनाएं',
            'page.schemes.sub': 'योजनाओं के लिए रजिस्टर करें और लाभ पाएं',
            'page.news.title': 'समाचार और घोषणाएं',
            'page.news.sub': 'केकेजी साज से ताज़ा समाचार',
            'page.about.title': 'हमारे बारे में',
            'page.about.sub': 'किसान खिदमत घर, साज',
            'page.contact.title': 'संपर्क करें',
            'page.contact.sub': 'हमसे संपर्क करें',
            'page.gallery.title': 'फोटो गैलरी',
            'page.gallery.sub': 'हमारी गतिविधियों की झलकियां',
            'page.csc.title': 'सीएससी सेवाएं',
            'page.csc.sub': 'कॉमन सर्विस सेंटर — डिजिटल सेवाएं आपके दरवाजे पर',
            'page.faq.title': 'अक्सर पूछे जाने वाले प्रश्न',
            'page.faq.sub': 'सामान्य प्रश्नों के उत्तर',
            'page.calendar.title': 'फसल कैलेंडर',
            'page.calendar.sub': 'राजौरी में फसल गतिविधियों के लिए मासिक मार्गदर्शन',
        }
    };

    function getCurrentLang() {
        try { return localStorage.getItem('kkg-lang') || 'en'; }
        catch(_) { return 'en'; }
    }

    function applyTranslations(lang) {
        if (!translations[lang]) lang = 'en';
        var dict = translations[lang];

        // Set dir attribute
        var isRTL = (lang === 'ur');
        document.documentElement.setAttribute('dir', isRTL ? 'rtl' : 'ltr');
        document.documentElement.setAttribute('lang', lang === 'ur' ? 'ur' : lang === 'hi' ? 'hi' : 'en');
        document.body.classList.toggle('lang-urdu', lang === 'ur');
        document.body.classList.toggle('lang-hindi', lang === 'hi');

        // Translate elements with data-i18n
        document.querySelectorAll('[data-i18n]').forEach(function(el) {
            var key = el.getAttribute('data-i18n');
            if (dict[key]) {
                el.textContent = dict[key];
            }
        });

        // Translate elements with data-i18n-html
        document.querySelectorAll('[data-i18n-html]').forEach(function(el) {
            var key = el.getAttribute('data-i18n-html');
            if (dict[key]) {
                el.innerHTML = dict[key];
            }
        });

        // Translate placeholders
        document.querySelectorAll('[data-i18n-placeholder]').forEach(function(el) {
            var key = el.getAttribute('data-i18n-placeholder');
            if (dict[key]) {
                el.setAttribute('placeholder', dict[key]);
            }
        });

        // Dispatch event so other scripts (weather badge, chatbot) can update
        window.dispatchEvent(new CustomEvent('kkg-lang-change', { detail: { lang: lang } }));

        // Content-match: translate DB-driven text by matching English text
        if (lang !== 'en') {
            var reverseMap = translations.en;
            document.querySelectorAll('[data-i18n-match]').forEach(function(el) {
                // Store original text on first encounter
                if (!el.getAttribute('data-i18n-saved-text')) {
                    el.setAttribute('data-i18n-saved-text', el.textContent.trim());
                }
                var text = el.getAttribute('data-i18n-saved-text');
                // Try exact match first
                for (var key in reverseMap) {
                    if (reverseMap[key] === text && dict[key]) {
                        el.textContent = dict[key];
                        return;
                    }
                }
                // Try prefix/contains match for descriptions that might be truncated
                for (var key in reverseMap) {
                    if (text.length > 10 && reverseMap[key].length > 10 &&
                        (text.indexOf(reverseMap[key]) === 0 || reverseMap[key].indexOf(text) === 0) &&
                        dict[key]) {
                        el.textContent = dict[key];
                        return;
                    }
                }
            });
        } else {
            // English: restore original text from saved attribute
            document.querySelectorAll('[data-i18n-match]').forEach(function(el) {
                var saved = el.getAttribute('data-i18n-saved-text');
                if (saved) {
                    el.textContent = saved;
                }
            });
        }
    }

    function t(key, lang) {
        lang = lang || getCurrentLang();
        if (translations[lang] && translations[lang][key]) return translations[lang][key];
        if (translations.en && translations.en[key]) return translations.en[key];
        return key;
    }

    // Expose globally
    window.kkgI18n = {
        apply: applyTranslations,
        t: t,
        getLang: getCurrentLang,
        dict: translations
    };

    // Auto-apply on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { applyTranslations(getCurrentLang()); });
    } else {
        applyTranslations(getCurrentLang());
    }

    // Re-apply after Blade content loads (for dynamic content like carousel)
    setTimeout(function() { applyTranslations(getCurrentLang()); }, 500);
})();
