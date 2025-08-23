<?php
session_start();

// Include the translation system
require_once 'includes/translation_helper.php';

$translator = new TranslationManager();
$language = $translator->getCurrentLanguage();
$direction = $translator->getLanguageDirection();

// Get translations using the new system
$t = [
    // Basic
    'title' => $translator->translate('title'),
    'welcome' => $translator->translate('welcome'),
    'subtitle' => $translator->translate('subtitle'),
    'admin_access' => $translator->translate('admin_access'),
    'collector_access' => $translator->translate('collector_access'),
    'lang_toggle' => $translator->translate('lang_toggle'),
    'copyright' => $translator->translate('copyright'),
    'select_language' => $translator->translate('select_language'),
    'powered_by' => $translator->translate('powered_by'),
    
    // Company & Navigation
    'company_name' => $translator->translate('company_name'),
    'company_tagline' => $translator->translate('company_tagline'),
    'home' => $translator->translate('home'),
    'about_us' => $translator->translate('about_us'),
    'services' => $translator->translate('services'),
    '5s_values' => $translator->translate('5s_values'),
    'contact_us' => $translator->translate('contact_us'),
    'system_access' => $translator->translate('system_access'),
    'get_quote' => $translator->translate('get_quote'),
    
    // Mission & Vision
    'our_mission' => $translator->translate('our_mission'),
    'mission_statement_1' => $translator->translate('mission_statement_1'),
    'mission_statement_2' => $translator->translate('mission_statement_2'),
    'mission_statement_3' => $translator->translate('mission_statement_3'),
    'our_services' => $translator->translate('our_services'),
    'our_vision' => $translator->translate('our_vision'),
    'vision_statement' => $translator->translate('vision_statement'),
    
    // Team & Quality
    'professional_team' => $translator->translate('professional_team'),
    'specialized_equipment' => $translator->translate('specialized_equipment'),
    'quality_standards' => $translator->translate('quality_standards'),
    'happy_clients' => $translator->translate('happy_clients'),
    'years_experience' => $translator->translate('years_experience'),
    'support_247' => $translator->translate('support_247'),
    
    // 5S Values
    'sort' => $translator->translate('sort'),
    'set_order' => $translator->translate('set_order'),
    'shine' => $translator->translate('shine'),
    'standardize' => $translator->translate('standardize'),
    'sustain' => $translator->translate('sustain'),
    'the_5s_values' => $translator->translate('the_5s_values'),
    '5s_quote' => $translator->translate('5s_quote'),
    'sort_desc' => $translator->translate('sort_desc'),
    'set_order_desc' => $translator->translate('set_order_desc'),
    'shine_desc' => $translator->translate('shine_desc'),
    'standardize_desc' => $translator->translate('standardize_desc'),
    'sustain_desc' => $translator->translate('sustain_desc'),
    
    // Services
    'professional_cleaning' => $translator->translate('professional_cleaning'),
    'professional_cleaning_desc' => $translator->translate('professional_cleaning_desc'),
    'office_cleaning' => $translator->translate('office_cleaning'),
    'residential_cleaning' => $translator->translate('residential_cleaning'),
    'deep_cleaning_services' => $translator->translate('deep_cleaning_services'),
    'post_construction_cleanup' => $translator->translate('post_construction_cleanup'),
    
    'landscaping' => $translator->translate('landscaping'),
    'landscaping_desc' => $translator->translate('landscaping_desc'),
    'garden_design' => $translator->translate('garden_design'),
    'lawn_maintenance' => $translator->translate('lawn_maintenance'),
    'tree_trimming' => $translator->translate('tree_trimming'),
    'irrigation_systems' => $translator->translate('irrigation_systems'),
    
    'garden_maintenance' => $translator->translate('garden_maintenance'),
    'garden_maintenance_desc' => $translator->translate('garden_maintenance_desc'),
    'plant_care' => $translator->translate('plant_care'),
    'fertilization' => $translator->translate('fertilization'),
    'pest_control' => $translator->translate('pest_control'),
    'seasonal_maintenance' => $translator->translate('seasonal_maintenance'),
    
    'waste_management' => $translator->translate('waste_management'),
    'waste_management_desc' => $translator->translate('waste_management_desc'),
    'regular_collection' => $translator->translate('regular_collection'),
    'recycling_services' => $translator->translate('recycling_services'),
    'bulk_waste_removal' => $translator->translate('bulk_waste_removal'),
    'hazardous_waste_disposal' => $translator->translate('hazardous_waste_disposal'),
    
    'cargo_transportation' => $translator->translate('cargo_transportation'),
    'cargo_transportation_desc' => $translator->translate('cargo_transportation_desc'),
    'equipment_transport' => $translator->translate('equipment_transport'),
    'material_delivery' => $translator->translate('material_delivery'),
    'local_regional' => $translator->translate('local_regional'),
    'scheduled_pickups' => $translator->translate('scheduled_pickups'),
    
    'emergency_services' => $translator->translate('emergency_services'),
    'emergency_services_desc' => $translator->translate('emergency_services_desc'),
    '24_7_availability' => $translator->translate('24_7_availability'),
    'rapid_response' => $translator->translate('rapid_response'),
    'disaster_cleanup' => $translator->translate('disaster_cleanup'),
    'emergency_waste_removal' => $translator->translate('emergency_waste_removal'),
    
    // Contact
    'contact_form' => $translator->translate('contact_form'),
    'get_in_touch' => $translator->translate('get_in_touch'),
    'contact_form_desc' => $translator->translate('contact_form_desc'),
    'full_name' => $translator->translate('full_name'),
    'email_address' => $translator->translate('email_address'),
    'phone_number' => $translator->translate('phone_number'),
    'subject' => $translator->translate('subject'),
    'message' => $translator->translate('message'),
    'send_message' => $translator->translate('send_message'),
    'sending' => $translator->translate('sending'),
    
    'contact_information' => $translator->translate('contact_information'),
    'visit_us' => $translator->translate('visit_us'),
    'call_us' => $translator->translate('call_us'),
    'email_us' => $translator->translate('email_us'),
    'our_office' => $translator->translate('our_office'),
    'phone_support' => $translator->translate('phone_support'),
    'email_support' => $translator->translate('email_support'),
    
    // Additional Content
    'services_description' => $translator->translate('services_description'),
    'guides_quote' => $translator->translate('guides_quote'),
    'company_limited' => $translator->translate('company_limited'),
    'support' => $translator->translate('support'),
    'tailored_solutions' => $translator->translate('tailored_solutions'),
    'read_more' => $translator->translate('read_more'),
    'learn_more' => $translator->translate('learn_more'),
    'view_all_services' => $translator->translate('view_all_services'),
    
    // 5S Section
    'the_5s_values' => $translator->translate('the_5s_values'),
    '5s_description' => $translator->translate('5s_description'),
    
    // Contact Section
    'contact_intro' => $translator->translate('contact_intro'),
    'main_office' => $translator->translate('main_office'),
    'address' => $translator->translate('address'),
    'phone' => $translator->translate('phone'),
    'business_hours' => $translator->translate('business_hours'),
    'mon_fri' => $translator->translate('mon_fri'),
    'saturday' => $translator->translate('saturday'),
    'sunday_closed' => $translator->translate('sunday_closed'),
    'send_message_contact' => $translator->translate('send_message_contact'),
    'quick_contact' => $translator->translate('quick_contact'),
    'njombe_branch' => $translator->translate('njombe_branch'),
    'email' => $translator->translate('email'),
    'manager' => $translator->translate('manager'),
    'contact_manager' => $translator->translate('contact_manager'),
    'dodoma_branch' => $translator->translate('dodoma_branch'),
    'hours' => $translator->translate('hours'),
    'mon_fri_short' => $translator->translate('mon_fri_short'),
    'sat_short' => $translator->translate('sat_short'),
    'sun_closed' => $translator->translate('sun_closed'),
    
    // Footer
    'footer_description' => $translator->translate('footer_description'),
    'quick_links' => $translator->translate('quick_links'),
    'cleaning' => $translator->translate('cleaning'),
    'landscaping' => $translator->translate('landscaping'),
    'all_rights_reserved' => $translator->translate('all_rights_reserved'),
    
    // About Section
    'about_k5s_company' => $translator->translate('about_k5s_company'),
    'leading_eco_friendly' => $translator->translate('leading_eco_friendly'),
    'about_description_1' => $translator->translate('about_description_1'),
    'about_description_2' => $translator->translate('about_description_2'),
    'eco_friendly_solutions' => $translator->translate('eco_friendly_solutions'),
    'professional_team' => $translator->translate('professional_team'),
    'specialized_equipment' => $translator->translate('specialized_equipment'),
    'quality_standards' => $translator->translate('quality_standards'),
    'our_vision' => $translator->translate('our_vision'),
    
    // Contact Form
    'send_us_message' => $translator->translate('send_us_message'),
    'full_name_required' => $translator->translate('full_name_required'),
    'phone_number' => $translator->translate('phone_number'),
    'email_address_required' => $translator->translate('email_address_required'),
    'service_needed' => $translator->translate('service_needed'),
    'select_service' => $translator->translate('select_service'),
    'cleaning_services' => $translator->translate('cleaning_services'),
    'message_required' => $translator->translate('message_required'),
    'tell_us_needs' => $translator->translate('tell_us_needs'),
    'send_message' => $translator->translate('send_message'),
    'sending' => $translator->translate('sending'),
    'message_sent_success' => $translator->translate('message_sent_success'),
    'thank_you_contact' => $translator->translate('thank_you_contact'),
    'error_sending_message' => $translator->translate('error_sending_message'),
    'please_try_again' => $translator->translate('please_try_again')
];
?>

<!DOCTYPE html>
<html lang="<?php echo $language; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['title']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Google Translate API -->
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        secondary: {
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #1e40af 100%);
        }
        
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .floating-animation {
            animation: floating 6s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .parallax {
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        
        .navbar-scroll {
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        
        .navbar-scroll.scrolled {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(59, 130, 246, 0.1);
        }
        
        .navbar-scroll.hidden {
            transform: translateY(-100%);
        }
        
        .section-padding {
            padding: 5rem 0;
        }
        
        /* Modern Navigation Styles */
        .nav-link {
            position: relative;
            overflow: hidden;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #16a34a, #22c55e);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::before {
            width: 80%;
        }
        
        /* Hamburger Animation */
        .mobile-menu-button.active .line1 {
            transform: rotate(45deg) translate(5px, 5px);
        }
        
        .mobile-menu-button.active .line2 {
            opacity: 0;
        }
        
        .mobile-menu-button.active .line3 {
            transform: rotate(-45deg) translate(7px, -6px);
        }
        
        /* Mobile Menu Animation */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }
        
        .mobile-menu.show {
            max-height: 500px;
        }
        
        /* Mobile Nav Links Animation */
        .mobile-nav-link {
            opacity: 0;
            transform: translateX(-20px);
            animation: slideInLeft 0.3s ease forwards;
        }
        
        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Enhanced Language Selector Styling */
        .language-selector {
            position: relative;
        }
        
        .language-selector select {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 8px 36px 8px 12px;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            transition: all 0.3s ease;
            appearance: none;
            cursor: pointer;
            min-width: 140px;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 8px center;
            background-repeat: no-repeat;
            background-size: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .language-selector select:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            transform: translateY(-1px);
        }
        
        .language-selector select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2), 0 4px 12px rgba(59, 130, 246, 0.15);
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        }
        
        .language-selector:hover .language-tooltip {
            opacity: 1;
        }
        
        /* Language selector animation */
        .language-selector select option {
            padding: 8px 12px;
            font-weight: 500;
        }
        
        /* Mobile language selector adjustments */
        @media (max-width: 768px) {
            .language-selector select {
                min-width: 120px;
                font-size: 13px;
                padding: 6px 28px 6px 10px;
            }
        }
        
        /* Glass morphism effect for navbar */
        #navbar {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }
        
        /* Gradient text effect */
        .gradient-text {
            background: linear-gradient(135deg, #16a34a 0%, #22c55e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Logo glow effect */
        .logo-glow {
            position: relative;
        }
        
        .logo-glow::before {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 16px;
            background: linear-gradient(45deg, #16a34a, #22c55e, #16a34a);
            filter: blur(8px);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .logo-glow:hover::before {
            opacity: 0.3;
        }
        
        /* Mobile menu backdrop */
        .mobile-menu::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(2px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .mobile-menu.show::before {
            opacity: 1;
            pointer-events: auto;
        }
        
        /* Desktop navigation improvements */
        @media (min-width: 1024px) {
            .navbar-scroll .max-w-7xl {
                max-width: 1280px;
            }
            
            .navbar-scroll .nav-link {
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
                white-space: nowrap;
            }
            
            .language-selector select {
                min-width: 140px;
                font-size: 0.875rem;
            }
            
            /* Better spacing for desktop header */
            header .container {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }
        
        @media (min-width: 1280px) {
            .navbar-scroll .nav-link {
                padding: 0.75rem 1.25rem;
                font-size: 1rem;
            }
            
            .language-selector select {
                min-width: 150px;
                font-size: 0.9rem;
            }
            
            header .container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
        
        @media (min-width: 1536px) {
            .navbar-scroll .nav-link {
                padding: 0.875rem 1.5rem;
                font-size: 1.05rem;
            }
            
            .language-selector select {
                min-width: 160px;
                font-size: 1rem;
            }
            
            header .container {
                padding-left: 2.5rem;
                padding-right: 2.5rem;
            }
        }
        
        /* Tablet and smaller desktop breakpoints */
        @media (max-width: 1279px) and (min-width: 1024px) {
            .navbar-scroll .space-x-1 > * + * {
                margin-left: 0.25rem;
            }
            
            .navbar-scroll .nav-link {
                padding: 0.5rem 0.75rem;
                font-size: 0.875rem;
            }
            
            .navbar-scroll .space-x-3 > * + * {
                margin-left: 0.5rem;
            }
        }
        
        @media (max-width: 1199px) and (min-width: 1024px) {
            .navbar-scroll .text-2xl {
                font-size: 1.5rem;
            }
            
            .navbar-scroll .text-sm {
                font-size: 0.75rem;
            }
        }
        
        /* Mobile responsiveness improvements */
        @media (max-width: 1024px) {
            .navbar-scroll .flex.justify-between {
                align-items: center;
            }
            
            .language-selector select {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }
        }
        
        @media (max-width: 768px) {
            .section-padding {
                padding: 3rem 0;
            }
            
            .navbar-scroll {
                padding: 0 1rem;
            }
            
            .hero-title {
                font-size: 2.5rem !important;
                line-height: 1.2;
            }
            
            .hero-subtitle {
                font-size: 1.25rem !important;
            }
            
            .mobile-menu {
                max-height: calc(100vh - 80px);
                overflow-y: auto;
            }
            
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
        
        @media (max-width: 640px) {
            .hero-title {
                font-size: 2rem !important;
            }
            
            .section-padding {
                padding: 2rem 0;
            }
            
            .navbar-scroll .h-20 {
                height: 4rem;
            }
            
            .hero-section {
                padding-top: 5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <nav class="navbar-scroll fixed w-full top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-gray-200/50" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo and Company Name -->
                <div class="flex items-center space-x-3 lg:space-x-4 group flex-shrink-0">
                    <div class="relative">
                        <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl flex items-center justify-center overflow-hidden transform group-hover:scale-105 transition-all duration-300">
                            <img src="assets/images/k5s-logo.png" alt="K5S Logo" class="w-10 h-10 lg:w-12 lg:h-12 object-contain"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="fas fa-recycle text-blue-600 text-lg lg:text-xl hidden"></i>
                        </div>
                    </div>
                    <div class="hidden sm:block">
                        <h1 class="text-lg lg:text-2xl xl:text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent"><?php echo $t['company_name']; ?></h1>
                        <p class="text-xs lg:text-sm text-gray-600 font-medium"><?php echo $t['company_tagline']; ?></p>
                    </div>
                    <div class="sm:hidden">
                        <h1 class="text-lg font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent"><?php echo $t['company_name']; ?></h1>
                    </div>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center justify-center flex-1 max-w-2xl mx-8">
                    <div class="flex items-center space-x-1 xl:space-x-2">
                        <a href="#home" class="nav-link px-3 xl:px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 font-medium relative group">
                            <span class="relative z-10"><?php echo $t['home']; ?></span>
                            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-200"></div>
                        </a>
                        <a href="#about" class="nav-link px-3 xl:px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 font-medium relative group">
                            <span class="relative z-10"><?php echo $t['about_us']; ?></span>
                            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-200"></div>
                        </a>
                        <a href="#services" class="nav-link px-3 xl:px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 font-medium relative group">
                            <span class="relative z-10"><?php echo $t['services']; ?></span>
                            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-200"></div>
                        </a>
                        <a href="#values" class="nav-link px-3 xl:px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 font-medium relative group">
                            <span class="relative z-10"><?php echo $t['5s_values']; ?></span>
                            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-200"></div>
                        </a>
                        <a href="#contact" class="nav-link px-3 xl:px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 font-medium relative group">
                            <span class="relative z-10"><?php echo $t['contact_us']; ?></span>
                            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-200"></div>
                        </a>
                        <a href="#system" class="nav-link px-3 xl:px-4 py-2 rounded-lg text-gray-700 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200 font-medium relative group">
                            <span class="relative z-10"><?php echo $t['system_access']; ?></span>
                            <div class="absolute inset-0 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600 opacity-0 group-hover:opacity-10 transition-opacity duration-200"></div>
                        </a>
                    </div>
                </div>
                
                <!-- Right side actions -->
                <div class="flex items-center space-x-2 lg:space-x-3 flex-shrink-0">
                    <!-- Enhanced Language Selector -->
                    <div class="relative">
                        <div class="language-selector">
                            <select id="languageSelector" onchange="changeLanguage(this.value)" 
                                    class="appearance-none bg-gradient-to-r from-blue-50 to-white border border-blue-200 rounded-xl px-2 lg:px-4 py-1.5 lg:py-2 pr-6 lg:pr-8 text-xs lg:text-sm font-medium text-gray-700 hover:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 cursor-pointer shadow-sm hover:shadow-md">
                                <option value="en" <?php echo ($language === 'en') ? 'selected' : ''; ?>>🇺🇸 English</option>
                                <option value="sw" <?php echo ($language === 'sw') ? 'selected' : ''; ?>>🇹� Kiswahili</option>
                            </select>
                        </div>
                        <!-- Tooltip -->
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 bg-gray-800 text-white text-xs rounded-lg opacity-0 pointer-events-none transition-opacity duration-300 whitespace-nowrap language-tooltip">
                            <?php echo $t['select_language']; ?>
                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-800"></div>
                        </div>
                    </div>
                    
                    <!-- CTA Button (Desktop) -->
                    <div class="hidden md:block">
                        <a href="#contact" class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white px-4 lg:px-6 py-2 lg:py-2.5 rounded-full text-sm lg:text-base font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl whitespace-nowrap">
                            <i class="fas fa-phone mr-1 lg:mr-2"></i>
                            <?php echo $t['get_quote']; ?>
                        </a>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <div class="lg:hidden">
                        <button type="button" class="mobile-menu-button relative w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors duration-200 flex items-center justify-center group">
                            <div class="hamburger-lines">
                                <span class="line line1 w-5 h-0.5 bg-gray-600 block transition-all duration-300 ease-in-out"></span>
                                <span class="line line2 w-5 h-0.5 bg-gray-600 block mt-1 transition-all duration-300 ease-in-out"></span>
                                <span class="line line3 w-5 h-0.5 bg-gray-600 block mt-1 transition-all duration-300 ease-in-out"></span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div class="mobile-menu lg:hidden hidden">
                <div class="absolute top-full left-0 right-0 bg-white/95 backdrop-blur-md shadow-xl border-t border-gray-200/50">
                    <div class="px-6 py-6 space-y-4">
                        <!-- Mobile Navigation Links -->
                        <div class="space-y-2">
                            <a href="#home" class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium group">
                                <div class="flex items-center">
                                    <i class="fas fa-home w-5 text-center mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                                    <span><?php echo $t['home']; ?></span>
                                </div>
                            </a>
                            <a href="#about" class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium group">
                                <div class="flex items-center">
                                    <i class="fas fa-info-circle w-5 text-center mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                                    <span><?php echo $t['about_us']; ?></span>
                                </div>
                            </a>
                            <a href="#services" class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium group">
                                <div class="flex items-center">
                                    <i class="fas fa-cogs w-5 text-center mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                                    <span><?php echo $t['our_services']; ?></span>
                                </div>
                            </a>
                            <a href="#values" class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium group">
                                <div class="flex items-center">
                                    <i class="fas fa-star w-5 text-center mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                                    <span><?php echo $t['5s_values']; ?></span>
                                </div>
                            </a>
                            <a href="#contact" class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium group">
                                <div class="flex items-center">
                                    <i class="fas fa-envelope w-5 text-center mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                                    <span><?php echo $t['contact_us']; ?></span>
                                </div>
                            </a>
                            <a href="#system" class="mobile-nav-link block px-4 py-3 text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200 font-medium group">
                                <div class="flex items-center">
                                    <i class="fas fa-desktop w-5 text-center mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                                    <span><?php echo $t['system_access']; ?></span>
                                </div>
                            </a>
                        </div>
                        
                        <!-- Mobile Language Selector -->
                        <div class="pt-4 border-t border-gray-200">
                            <div class="flex items-center mb-3">
                                <i class="fas fa-globe w-5 text-center mr-3 text-blue-600"></i>
                                <span class="text-gray-700 font-medium"><?php echo $translator->translate('language'); ?></span>
                            </div>
                            <select id="mobileLanguageSelector" onchange="changeLanguage(this.value)" 
                                    class="w-full appearance-none bg-gradient-to-r from-blue-50 to-white border border-blue-200 rounded-lg px-4 py-3 text-sm font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 cursor-pointer">
                                <option value="en" <?php echo ($language === 'en') ? 'selected' : ''; ?>>🇺🇸 English</option>
                                <option value="sw" <?php echo ($language === 'sw') ? 'selected' : ''; ?>>🇹� Kiswahili</option>
                            </select>
                        </div>
                        
                        <!-- Mobile CTA Button -->
                        <div class="pt-4 border-t border-gray-200">
                            <a href="#contact" class="block w-full bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white text-center px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <i class="fas fa-phone mr-2"></i><?php echo $t['get_quote']; ?>
                            </a>
                        </div>
                        
                        <!-- Mobile Contact Info -->
                        <div class="pt-4 border-t border-gray-200">
                            <div class="grid grid-cols-1 gap-3 text-sm">
                                <a href="tel:+255673344552" class="flex items-center text-gray-600 hover:text-blue-600 transition-colors duration-200">
                                    <i class="fas fa-phone w-4 text-center mr-3"></i>
                                    <span>+255 673 344 552</span>
                                </a>
                                <a href="mailto:k5s.co.tz@gmail.com" class="flex items-center text-gray-600 hover:text-blue-600 transition-colors duration-200">
                                    <i class="fas fa-envelope w-4 text-center mr-3"></i>
                                    <span>k5s.co.tz@gmail.com</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section id="home" class="hero-section min-h-screen bg-gradient-to-br from-blue-600 via-blue-700 to-blue-900 flex items-center justify-center relative overflow-hidden pt-24">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-20 h-20 bg-white bg-opacity-10 rounded-full floating-animation"></div>
            <div class="absolute top-40 right-20 w-16 h-16 bg-white bg-opacity-10 rounded-full floating-animation" style="animation-delay: -2s;"></div>
            <div class="absolute bottom-20 left-20 w-24 h-24 bg-white bg-opacity-10 rounded-full floating-animation" style="animation-delay: -4s;"></div>
            <div class="absolute bottom-40 right-10 w-12 h-12 bg-white bg-opacity-10 rounded-full floating-animation" style="animation-delay: -1s;"></div>
        </div>
        
        <div class="container mx-auto px-4 text-center text-white relative z-10">
            <div class="max-w-4xl mx-auto fade-in">
                <!-- Company Logo -->
                <div class="mb-8">
                    <div class="inline-flex items-center justify-center w-40 h-40 bg-white bg-opacity-10 rounded-full mb-6 glass-effect">
                        <img src="assets/images/k5s-logo.png" alt="K5S Logo" class="w-32 h-32 object-contain" style="filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));">
                    </div>
                    <h1 class="hero-title text-3xl sm:text-5xl md:text-7xl font-bold mb-4"><?php echo $t['company_name']; ?></h1>
                    <h2 class="hero-subtitle text-xl sm:text-2xl md:text-3xl font-semibold mb-2"><?php echo $t['company_tagline']; ?></h2>
                    <p class="text-lg sm:text-xl md:text-2xl text-blue-100 mb-8"><?php echo $t['company_limited']; ?></p>
                </div>
                
                <!-- Mission Statement -->
                <div class="glass-effect rounded-2xl p-8 mb-8">
                    <h3 class="text-2xl font-bold mb-4"><?php echo $t['our_mission']; ?></h3>
                    <div class="grid md:grid-cols-3 gap-6 text-lg">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-home text-2xl text-blue-300"></i>
                            <span><?php echo $t['mission_statement_1']; ?></span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-chart-line text-2xl text-blue-300"></i>
                            <span><?php echo $t['mission_statement_2']; ?></span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-users text-2xl text-blue-300"></i>
                            <span><?php echo $t['mission_statement_3']; ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Call to Action -->
                <div class="space-y-4 sm:space-y-0 sm:flex sm:justify-center sm:space-x-6">
                    <a href="#services" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-full font-semibold transition duration-300 transform hover:scale-105 text-lg shadow-lg">
                        <i class="fas fa-leaf mr-2"></i><?php echo $t['our_services']; ?>
                    </a>
                    <a href="#contact" class="inline-block bg-transparent border-2 border-white hover:bg-white hover:text-blue-800 text-white px-8 py-4 rounded-full font-semibold transition duration-300 text-lg">
                        <i class="fas fa-phone mr-2"></i><?php echo $t['contact_us']; ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6"><?php echo $t['about_k5s_company']; ?></h2>
                    <div class="w-24 h-1 bg-primary-600 mx-auto mb-8"></div>
                </div>
                
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <h3 class="text-2xl font-bold text-gray-800"><?php echo $t['leading_eco_friendly']; ?></h3>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            <?php echo $t['about_description_1']; ?>
                        </p>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            <?php echo $t['about_description_2']; ?>
                        </p>
                        
                        <!-- Key Features -->
                        <div class="grid sm:grid-cols-2 gap-4 mt-8">
                            <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                <span class="font-semibold"><?php echo $t['eco_friendly_solutions']; ?></span>
                            </div>
                            <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm">
                                <i class="fas fa-users text-blue-600 text-xl"></i>
                                <span class="font-semibold"><?php echo $t['professional_team']; ?></span>
                            </div>
                            <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm">
                                <i class="fas fa-tools text-orange-600 text-xl"></i>
                                <span class="font-semibold"><?php echo $t['specialized_equipment']; ?></span>
                            </div>
                            <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm">
                                <i class="fas fa-award text-purple-600 text-xl"></i>
                                <span class="font-semibold"><?php echo $t['quality_standards']; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <div class="bg-white rounded-2xl shadow-2xl p-8">
                            <h4 class="text-xl font-bold text-gray-800 mb-6 text-center"><?php echo $t['our_vision']; ?></h4>
                            <div class="text-center mb-6">
                                <div class="w-20 h-20 bg-primary-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-eye text-white text-2xl"></i>
                                </div>
                                <p class="text-lg text-gray-700 italic">
                                    "<?php echo $t['guides_quote']; ?>"
                                </p>
                            </div>
                            
                            <!-- Company Stats -->
                            <div class="grid grid-cols-3 gap-4 mt-8 pt-6 border-t border-gray-200">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-primary-600">100+</div>
                                    <div class="text-sm text-gray-600"><?php echo $t['happy_clients']; ?></div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">5+</div>
                                    <div class="text-sm text-gray-600"><?php echo $t['years_experience']; ?></div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">24/7</div>
                                    <div class="text-sm text-gray-600"><?php echo $t['support']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6"><?php echo $t['our_services']; ?></h2>
                    <div class="w-24 h-1 bg-blue-600 mx-auto mb-8"></div>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        <?php echo $t['services_description']; ?>
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Cleaning Services -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 card-hover group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                            <i class="fas fa-broom text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $t['professional_cleaning']; ?></h3>
                        <p class="text-gray-600 mb-6">
                            <?php echo $t['professional_cleaning_desc']; ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['office_cleaning']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['residential_cleaning']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['deep_cleaning_services']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['post_construction_cleanup']; ?></li>
                        </ul>
                    </div>

                    <!-- Landscaping Services -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 card-hover group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                            <i class="fas fa-tree text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $t['landscaping']; ?></h3>
                        <p class="text-gray-600 mb-6">
                            <?php echo $t['landscaping_desc']; ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['garden_design']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['lawn_maintenance']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['tree_trimming']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['irrigation_systems']; ?></li>
                        </ul>
                    </div>

                    <!-- Garden Maintenance -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 card-hover group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                            <i class="fas fa-seedling text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $t['garden_maintenance']; ?></h3>
                        <p class="text-gray-600 mb-6">
                            <?php echo $t['garden_maintenance_desc']; ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['plant_care']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['fertilization']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['pest_control']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['seasonal_maintenance']; ?></li>
                        </ul>
                    </div>

                    <!-- Waste Management -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 card-hover group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                            <i class="fas fa-recycle text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $t['waste_management']; ?></h3>
                        <p class="text-gray-600 mb-6">
                            <?php echo $t['waste_management_desc']; ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['regular_collection']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['recycling_services']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['bulk_waste_removal']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['hazardous_waste_disposal']; ?></li>
                        </ul>
                    </div>

                    <!-- Cargo Transportation -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 card-hover group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                            <i class="fas fa-truck text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $t['cargo_transportation']; ?></h3>
                        <p class="text-gray-600 mb-6">
                            <?php echo $t['cargo_transportation_desc']; ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['equipment_transport']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['material_delivery']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['local_regional']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['scheduled_pickups']; ?></li>
                        </ul>
                    </div>

                    <!-- Emergency Services -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-8 card-hover group">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                            <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4"><?php echo $t['emergency_services']; ?></h3>
                        <p class="text-gray-600 mb-6">
                            <?php echo $t['emergency_services_desc']; ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['24_7_availability']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['rapid_response']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['disaster_cleanup']; ?></li>
                            <li><i class="fas fa-check text-blue-600 mr-2"></i><?php echo $t['emergency_waste_removal']; ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5S Values Section -->
    <section id="values" class="section-padding bg-gradient-primary">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto text-center text-white">
                <div class="mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6"><?php echo $t['the_5s_values']; ?></h2>
                    <div class="w-24 h-1 bg-white mx-auto mb-8"></div>
                    <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                        "<?php echo $t['5s_description']; ?>"
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6">
                    <!-- Sort -->
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="w-20 h-20 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-sort text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Sort</h3>
                        <p class="text-sm text-blue-100">
                            Eliminate clutter and clear up space by removing things that don't belong in the area.
                        </p>
                    </div>

                    <!-- Set in Order -->
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="w-20 h-20 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-list-ol text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Set in Order</h3>
                        <p class="text-sm text-blue-100">
                            Organize the work area, identify storage for efficient use and eliminate waste.
                        </p>
                    </div>

                    <!-- Shine -->
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="w-20 h-20 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-sparkles text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Shine</h3>
                        <p class="text-sm text-blue-100">
                            Focus on cleaning up the work area which means dusting, wiping down surfaces and performing regular maintenance.
                        </p>
                    </div>

                    <!-- Standardize -->
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-cog text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Standardize</h3>
                        <p class="text-sm text-blue-100">
                            Incorporate 5S into standard operating procedures for consistent implementation.
                        </p>
                    </div>

                    <!-- Sustain -->
                    <div class="glass-effect rounded-2xl p-6 card-hover">
                        <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-infinity text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Sustain</h3>
                        <p class="text-sm text-blue-100">
                            Once all standard procedures are in place, the ongoing work of maintaining and updating them is performed.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding bg-gray-800 text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6"><?php echo $t['contact_us']; ?></h2>
                    <div class="w-24 h-1 bg-primary-600 mx-auto mb-8"></div>
                    <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                        <?php echo $t['contact_intro']; ?>
                    </p>
                </div>
                
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Main Office -->
                    <div class="bg-gray-700 rounded-2xl p-8 card-hover">
                        <div class="w-16 h-16 bg-primary-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-building text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-6 text-center"><?php echo $t['main_office']; ?></h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-map-marker-alt text-primary-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['address']; ?></p>
                                    <p class="text-gray-300">P.O.Box: 45622</p>
                                    <p class="text-gray-300">Dar es Salaam, Tanzania</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-phone text-green-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['phone']; ?></p>
                                    <p class="text-gray-300">+255 673 344 552</p>
                                    <p class="text-gray-300">+255 758 344 552</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-envelope text-blue-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['email']; ?></p>
                                    <p class="text-gray-300">k5s.co.tz@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Njombe Office -->
                    <div class="bg-gray-700 rounded-2xl p-8 card-hover">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-6 text-center"><?php echo $t['njombe_branch']; ?></h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-user-tie text-primary-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['manager']; ?></p>
                                    <p class="text-gray-300">Njombe Region</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-phone text-green-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['phone']; ?></p>
                                    <p class="text-gray-300">+255 768 953 459</p>
                                    <p class="text-gray-300">+255 621 421 809</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-envelope text-blue-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['email']; ?></p>
                                    <p class="text-gray-300">esifaluchabiko@gmail.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dodoma Office -->
                    <div class="bg-gray-700 rounded-2xl p-8 card-hover">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-map-marker-alt text-2xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-6 text-center"><?php echo $t['dodoma_branch']; ?></h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-user-tie text-primary-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['manager']; ?></p>
                                    <p class="text-gray-300">Dodoma Region</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-phone text-green-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['phone']; ?></p>
                                    <p class="text-gray-300">+255 627 175 348</p>
                                    <p class="text-gray-300">+255 759 517 761</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <i class="fas fa-clock text-yellow-400 mt-1"></i>
                                <div>
                                    <p class="font-semibold"><?php echo $t['hours']; ?></p>
                                    <p class="text-gray-300"><?php echo $t['mon_fri_short']; ?></p>
                                    <p class="text-gray-300"><?php echo $t['sat_short']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Contact Form -->
                <div class="max-w-4xl mx-auto mt-16">
                    <div class="bg-white rounded-2xl p-8 text-gray-800">
                        <h3 class="text-2xl font-bold mb-6 text-center"><?php echo $t['send_us_message']; ?></h3>
                        <form id="contactForm" method="POST" action="send_contact_email.php" class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold mb-2"><?php echo $t['full_name_required']; ?></label>
                                <input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-2"><?php echo $t['phone_number']; ?></label>
                                <input type="tel" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-2"><?php echo $t['email_address_required']; ?></label>
                                <input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-2"><?php echo $t['service_needed']; ?></label>
                                <select name="service" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent">
                                    <option value=""><?php echo $t['select_service']; ?></option>
                                    <option value="Cleaning Services"><?php echo $t['cleaning_services']; ?></option>
                                    <option value="Waste Management"><?php echo $t['waste_management']; ?></option>
                                    <option value="Landscaping"><?php echo $t['landscaping']; ?></option>
                                    <option value="Garden Maintenance"><?php echo $t['garden_maintenance']; ?></option>
                                    <option value="Cargo Transportation"><?php echo $t['cargo_transportation']; ?></option>
                                    <option value="Emergency Services"><?php echo $t['emergency_services']; ?></option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold mb-2"><?php echo $t['message_required']; ?></label>
                                <textarea name="message" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-600 focus:border-transparent" placeholder="<?php echo $t['tell_us_needs']; ?>"></textarea>
                            </div>
                            <div class="md:col-span-2 text-center">
                                <button type="submit" id="submitBtn" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-300 transform hover:scale-105">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    <span class="btn-text"><?php echo $t['send_message']; ?></span>
                                </button>
                            </div>
                        </form>
                        
                        <!-- Success/Error Messages -->
                        <div id="formMessage" class="mt-4 p-4 rounded-lg hidden">
                            <p id="messageText"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- System Access Section -->
    <section id="system" class="section-padding bg-gradient-primary">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center text-white">
                <div class="mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">System Access</h2>
                    <div class="w-24 h-1 bg-white mx-auto mb-8"></div>
                    <p class="text-xl text-blue-100">
                        Access our comprehensive waste management system for administrators and collectors.
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Administrator Access -->
                    <div class="glass-effect rounded-2xl p-8 card-hover group">
                        <div class="w-20 h-20 bg-red-500 bg-opacity-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-opacity-70 transition duration-300">
                            <i class="fas fa-user-shield text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4"><?php echo $t['admin_access']; ?></h3>
                        <p class="text-blue-100 mb-6">
                            Complete system management including customer management, payment tracking, 
                            collector assignments, and comprehensive reporting.
                        </p>
                        <ul class="text-left text-blue-100 mb-8 space-y-2">
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Customer Management</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Payment Tracking</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Collector Management</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>System Reports</li>
                        </ul>
                        <a href="admin/admin_login.php" class="inline-block bg-red-500 hover:bg-red-600 text-white px-8 py-3 rounded-full font-semibold transition duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Admin Portal
                        </a>
                    </div>
                    
                    <!-- Collector Access -->
                    <div class="glass-effect rounded-2xl p-8 card-hover group">
                        <div class="w-20 h-20 bg-green-500 bg-opacity-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-opacity-70 transition duration-300">
                            <i class="fas fa-truck text-3xl text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4"><?php echo $t['collector_access']; ?></h3>
                        <p class="text-blue-100 mb-6">
                            Route management and collection tracking for waste collectors. 
                            Record collections, manage customer assignments, and track daily activities.
                        </p>
                        <ul class="text-left text-blue-100 mb-8 space-y-2">
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Collection Recording</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Route Management</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Customer Lists</li>
                            <li><i class="fas fa-check text-green-400 mr-2"></i>Collection History</li>
                        </ul>
                        <a href="collector/collector_login.php" class="inline-block bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-full font-semibold transition duration-300 transform hover:scale-105 shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Collector Portal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <!-- Company Info -->
                    <div class="md:col-span-2">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-12 h-12 bg-primary-600 rounded-full flex items-center justify-center overflow-hidden">
                                <img src="assets/images/k5s-logo.png" alt="K5S Logo" class="w-10 h-10 object-contain"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <i class="fas fa-recycle text-white text-xl hidden"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold"><?php echo $t['company_name']; ?></h3>
                                <p class="text-gray-400"><?php echo $t['company_tagline']; ?></p>
                            </div>
                        </div>
                        <p class="text-gray-400 mb-4">
                            <?php echo $t['footer_description']; ?>
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary-600 transition duration-300">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary-600 transition duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary-600 transition duration-300">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center hover:bg-primary-600 transition duration-300">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4"><?php echo $t['quick_links']; ?></h4>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['home']; ?></a></li>
                            <li><a href="#about" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['about_us']; ?></a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['our_services']; ?></a></li>
                            <li><a href="#values" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['5s_values']; ?></a></li>
                            <li><a href="#contact" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['contact_us']; ?></a></li>
                        </ul>
                    </div>
                    
                    <!-- Services -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4"><?php echo $t['services']; ?></h4>
                        <ul class="space-y-2">
                            <li><a href="#services" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['cleaning']; ?></a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['landscaping']; ?></a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['garden_maintenance']; ?></a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['waste_management']; ?></a></li>
                            <li><a href="#services" class="text-gray-400 hover:text-white transition duration-200"><?php echo $t['cargo_transportation']; ?></a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Copyright -->
                <div class="border-t border-gray-700 pt-8 text-center">
                    <p class="text-gray-400">
                        &copy; <?php echo date('Y'); ?> <?php echo $t['company_name']; ?> <?php echo $t['company_tagline']; ?> <?php echo $t['company_limited']; ?>. <?php echo $t['all_rights_reserved']; ?>. 
                        | <?php echo $t['copyright']; ?>
                    </p>
                    <span>Powered By <a href="#" style="text-decoration:none;">CodeUnion Software Tanzania.</a></span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Google Translate Integration -->
    <?php echo $translator->getGoogleTranslateScript(); ?>

    <!-- Enhanced Scripts -->
    <script>
        // Translation variables for JavaScript
        const translations = {
            sending: '<?php echo $t['sending']; ?>',
            sendMessage: '<?php echo $t['send_message']; ?>',
            messageSentSuccess: '<?php echo $t['message_sent_success']; ?>',
            thankYouContact: '<?php echo $t['thank_you_contact']; ?>',
            errorSendingMessage: '<?php echo $t['error_sending_message']; ?>',
            pleaseTryAgain: '<?php echo $t['please_try_again']; ?>'
        };
        
        // Enhanced Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            // Get navbar element once for reuse
            const navbarElement = document.getElementById('navbar');
            let lastScrollTop = 0;
            let scrollTimeout;
            
            function handleScroll() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                
                // Add scrolled class for enhanced styling
                if (scrollTop > 100) {
                    navbarElement.classList.add('scrolled');
                } else {
                    navbarElement.classList.remove('scrolled');
                }
                
                // Hide/show navbar based on scroll direction (only on larger screens)
                if (window.innerWidth >= 768) {
                    if (scrollTop > lastScrollTop && scrollTop > 200) {
                        // Scrolling down & past threshold
                        navbarElement.classList.add('hidden');
                    } else {
                        // Scrolling up
                        navbarElement.classList.remove('hidden');
                    }
                }
                
                lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // For Mobile or negative scrolling
            }
            
            // Throttled scroll event
            window.addEventListener('scroll', function() {
                if (scrollTimeout) {
                    clearTimeout(scrollTimeout);
                }
                scrollTimeout = setTimeout(handleScroll, 10);
            }, { passive: true });
            
            const mobileMenuButton = document.querySelector('.mobile-menu-button');
            const mobileMenu = document.querySelector('.mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    // Toggle menu visibility
                    mobileMenu.classList.toggle('hidden');
                    mobileMenu.classList.toggle('show');
                    
                    // Animate hamburger icon
                    this.classList.toggle('active');
                    
                    // Animate menu items with stagger effect
                    const menuItems = mobileMenu.querySelectorAll('.mobile-nav-link');
                    menuItems.forEach((item, index) => {
                        if (mobileMenu.classList.contains('show')) {
                            setTimeout(() => {
                                item.style.animationDelay = `${index * 0.1}s`;
                            }, 50);
                        }
                    });
                });
                
                // Close mobile menu when clicking on links
                const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
                mobileNavLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        mobileMenu.classList.add('hidden');
                        mobileMenu.classList.remove('show');
                        mobileMenuButton.classList.remove('active');
                    });
                });
                
                // Close mobile menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                        mobileMenu.classList.add('hidden');
                        mobileMenu.classList.remove('show');
                        mobileMenuButton.classList.remove('active');
                    }
                });
            }
            
            // Enhanced smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        // Close mobile menu if open
                        if (mobileMenu && mobileMenu.classList.contains('show')) {
                            mobileMenu.classList.add('hidden');
                            mobileMenu.classList.remove('show');
                            mobileMenuButton.classList.remove('active');
                        }
                        
                        // Smooth scroll with offset for fixed navbar
                        const navbarHeight = document.getElementById('navbar').offsetHeight;
                        const targetPosition = target.offsetTop - navbarHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                        
                        // Add active state to navigation link
                        document.querySelectorAll('.nav-link, .mobile-nav-link').forEach(link => {
                            link.classList.remove('active');
                        });
                        this.classList.add('active');
                    }
                });
            });
            
            // Active section highlighting
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
            
            window.addEventListener('scroll', function() {
                let current = '';
                const navbarHeight = navbarElement.offsetHeight;
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - navbarHeight - 50;
                    const sectionHeight = section.offsetHeight;
                    
                    if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                        current = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('text-blue-600', 'bg-blue-50');
                    if (link.getAttribute('href') === `#${current}`) {
                        link.classList.add('text-primary-600', 'bg-primary-50');
                    }
                });
            });
        });

        // Enhanced language change function
        function changeLanguage(lang) {
            const selector = document.getElementById('languageSelector');
            const originalValue = selector.value;
            
            // Add loading state
            selector.disabled = true;
            selector.style.opacity = '0.7';
            
            fetch('set_language.php', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ language: lang })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success feedback
                    showLanguageChangeSuccess(lang);
                    setTimeout(() => {
                        window.location.reload();
                    }, 800);
                } else {
                    console.error('Language switch failed:', data.message);
                    showLanguageChangeError();
                    // Restore original value
                    selector.value = originalValue;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showLanguageChangeError();
                // Fallback to URL parameter method
                window.location.href = window.location.pathname + '?lang=' + lang;
            })
            .finally(() => {
                selector.disabled = false;
                selector.style.opacity = '1';
            });
        }

        // Show success feedback for language change
        function showLanguageChangeSuccess(lang) {
            const indicator = document.createElement('div');
            indicator.className = 'fixed top-24 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full';
            indicator.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="fas fa-check"></i>
                    <span>Language changed successfully!</span>
                </div>
            `;
            document.body.appendChild(indicator);
            
            // Animate in
            setTimeout(() => {
                indicator.style.transform = 'translateX(0)';
            }, 100);
            
            // Animate out
            setTimeout(() => {
                indicator.style.transform = 'translateX(full)';
                setTimeout(() => indicator.remove(), 300);
            }, 2000);
        }

        // Show error feedback for language change
        function showLanguageChangeError() {
            const indicator = document.createElement('div');
            indicator.className = 'fixed top-24 right-4 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full';
            indicator.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Failed to change language. Please try again.</span>
                </div>
            `;
            document.body.appendChild(indicator);
            
            // Animate in
            setTimeout(() => {
                indicator.style.transform = 'translateX(0)';
            }, 100);
            
            // Animate out
            setTimeout(() => {
                indicator.style.transform = 'translateX(full)';
                setTimeout(() => indicator.remove(), 300);
            }, 3000);
        }

        // Show loading indicator
        function showLoadingIndicator() {
            const indicator = document.createElement('div');
            indicator.id = 'loading-indicator';
            indicator.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            indicator.innerHTML = `
                <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                    <span class="text-gray-700">Loading...</span>
                </div>
            `;
            document.body.appendChild(indicator);
        }

        // Language selector dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('language-toggle');
            const dropdown = document.getElementById('language-dropdown');
            
            if (toggleBtn && dropdown) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('hidden');
                });

                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        dropdown.classList.add('hidden');
                    }
                });
            }

            // Add touch-friendly hover effects for mobile
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach(card => {
                card.addEventListener('touchstart', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('touchend', function() {
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 200);
                });
            });
        });

        // Google Translate initialization function
        function googleTranslateElementInit() {
            new google.translate.TranslateElement(
                {
                    pageLanguage: 'en',
                    includedLanguages: 'en,sw',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                    autoDisplay: false,
                    gaTrack: true
                }, 
                'google-translate-element'
            );
        }

        // Enhanced language switching with AJAX
        function switchLanguage(langCode) {
            showLoadingIndicator();
            
            const dropdown = document.getElementById('language-dropdown');
            if (dropdown) {
                dropdown.classList.add('hidden');
            }
            
            fetch('set_language.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'lang=' + encodeURIComponent(langCode)
            })
            .then(response => response.json())
            .then(data => {
                hideLoadingIndicator();
                
                if (data.success) {
                    const currentLang = document.getElementById('current-language');
                    if (currentLang && data.language_name) {
                        currentLang.textContent = data.language_name;
                    }
                    
                    showSuccessMessage('Language changed successfully!');
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    console.error('Failed to switch language:', data.message);
                    showErrorMessage('Failed to switch language. Please try again.');
                }
            })
            .catch(error => {
                hideLoadingIndicator();
                console.error('Error switching language:', error);
                showErrorMessage('Error switching language. Please check your connection.');
            });
        }

        // Show success message
        function showSuccessMessage(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transition-opacity duration-300';
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 2000);
        }

        // Show error message
        function showErrorMessage(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed top-4 right-4 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transition-opacity duration-300';
            toast.textContent = message;
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            }, 3000);
        }

        // Hide loading indicator
        function hideLoadingIndicator() {
            const indicator = document.getElementById('loading-indicator');
            if (indicator) {
                document.body.removeChild(indicator);
            }
        }

        // Legacy support for old toggle function
        function toggleLanguage() {
            const currentLang = '<?php echo $language; ?>';
            const newLang = currentLang === 'en' ? 'sw' : 'en';
            switchLanguage(newLang);
        }

        // Form submission handling
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const submitBtn = document.getElementById('submitBtn');
                    const btnText = submitBtn.querySelector('.btn-text');
                    const formMessage = document.getElementById('formMessage');
                    const messageText = document.getElementById('messageText');
                    
                    // Show loading state
                    submitBtn.disabled = true;
                    btnText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>' + translations.sending;
                    
                    // Prepare form data
                    const formData = new FormData(this);
                    
                    // Send AJAX request
                    fetch('send_contact_email.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Reset button state
                        submitBtn.disabled = false;
                        btnText.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>' + translations.sendMessage;
                        
                        if (data.success) {
                            // Show success modal
                            showSuccessModal();
                            this.reset(); // Clear form on success
                        } else {
                            // Show error modal
                            showErrorModal(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        
                        // Reset button state
                        submitBtn.disabled = false;
                        btnText.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>' + translations.sendMessage;
                        
                        // Show error modal
                        showErrorModal('Something went wrong. Please try again or contact us directly.');
                    });
                });
            }
        });

        // Success Modal Function
        function showSuccessModal() {
            const modal = document.createElement('div');
            modal.id = 'successModal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 transition-opacity duration-300';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform scale-95 transition-transform duration-300">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-check text-4xl text-green-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Message Sent Successfully!</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Thank you for contacting K5S! We have received your message and will get back to you within 24 hours.
                        </p>
                        <div class="space-y-3">
                            <button onclick="closeSuccessModal()" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                                <i class="fas fa-check mr-2"></i>Great, Thank You!
                            </button>
                            <div class="text-sm text-gray-500">
                                <p>Need immediate assistance?</p>
                                <p class="font-semibold text-primary-600">Call: +255 673 344 552</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Trigger animation
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
            
            // Auto close after 5 seconds
            setTimeout(() => {
                closeSuccessModal();
            }, 5000);
        }

        // Error Modal Function
        function showErrorModal(message) {
            const modal = document.createElement('div');
            modal.id = 'errorModal';
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 opacity-0 transition-opacity duration-300';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform scale-95 transition-transform duration-300">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Oops! Something Went Wrong</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            ${message}
                        </p>
                        <div class="space-y-3">
                            <button onclick="closeErrorModal()" class="w-full bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                                <i class="fas fa-redo mr-2"></i>Try Again
                            </button>
                            <div class="text-sm text-gray-500">
                                <p>Or contact us directly:</p>
                                <p class="font-semibold text-red-600">k5s.co.tz@gmail.com</p>
                                <p class="font-semibold text-red-600">+255 673 344 552</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Trigger animation
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }

        // Close Success Modal Function
        function closeSuccessModal() {
            const modal = document.getElementById('successModal');
            if (modal) {
                modal.classList.add('opacity-0');
                modal.querySelector('div').classList.remove('scale-100');
                modal.querySelector('div').classList.add('scale-95');
                setTimeout(() => {
                    document.body.removeChild(modal);
                }, 300);
            }
        }

        // Close Error Modal Function
        function closeErrorModal() {
            const modal = document.getElementById('errorModal');
            if (modal) {
                modal.classList.add('opacity-0');
                modal.querySelector('div').classList.remove('scale-100');
                modal.querySelector('div').classList.add('scale-95');
                setTimeout(() => {
                    document.body.removeChild(modal);
                }, 300);
            }
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.id === 'successModal') {
                closeSuccessModal();
            }
            if (e.target.id === 'errorModal') {
                closeErrorModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSuccessModal();
                closeErrorModal();
            }
        });
    </script>
</body>
</html>
<?php
if (isset($conn)) {
    $conn->close();
}
?>