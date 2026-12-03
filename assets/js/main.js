/**
 * SmartStep Platform - Enhanced Main JavaScript File
 * تم تحسين الملف ليكون أكثر تنظيماً وشمولية
 * @version 2.0
 * @author SmartStep Team
 */

'use strict';

// ===== GLOBAL VARIABLES =====
const SmartStep = {
    currentUser: null,
    notifications: [],
    darkMode: localStorage.getItem('darkMode') === 'true',
    isRTL: document.documentElement.dir === 'rtl',
    animations: {
        duration: 300,
        easing: 'cubic-bezier(0.4, 0, 0.2, 1)'
    },
    breakpoints: {
        xs: 475,
        sm: 640,
        md: 768,
        lg: 1024,
        xl: 1280,
        xxl: 1536
    }
};

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

/**
 * Initialize the SmartStep application
 * تهيئة وبدء تشغيل منصة SmartStep
 */
function initializeApp() {
    try {
        // Initialize core features
        initializeNavigation();
        initializeScrollEffects();
        initializeAnimations();
        initializeTheme();
        initializeUserSession();
        initializeInteractiveElements();
        initializeFormValidation();
        initializeProgressTracking();
        initializeSearchFunctionality();
        
        // Initialize page-specific features
        const currentPage = getCurrentPage();
        initializePageSpecificFeatures(currentPage);
        
        // Initialize performance monitoring
        initializePerformanceMonitoring();
        
        console.log('✅ SmartStep Platform initialized successfully');
        
        // Show welcome animation
        showWelcomeAnimation();
        
    } catch (error) {
        console.error('❌ Error initializing SmartStep Platform:', error);
        showErrorNotification('حدث خطأ في تحميل المنصة. يرجى إعادة تحميل الصفحة.');
    }
}

/**
 * Initialize page-specific features based on current page
 * تهيئة الميزات الخاصة بكل صفحة
 */
function initializePageSpecificFeatures(currentPage) {
    const pageInitializers = {
        'index': initializeHomePage,
        'dashboard': initializeDashboard,
        'courses': initializeCourses,
        'assessments': initializeAssessments,
        'auth': initializeAuth,
        'profile': initializeProfile,
        'admin': initializeAdmin
    };
    
    const initializer = pageInitializers[currentPage];
    if (initializer && typeof initializer === 'function') {
        initializer();
    }
}

// ===== NAVIGATION FUNCTIONALITY =====
/**
 * Initialize navigation features
 * تهيئة ميزات التنقل والقوائم
 */
function initializeNavigation() {
    const header = document.querySelector('.modern-header');
    const mobileMenuToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu-modern');
    const navLinks = document.querySelectorAll('.nav-link-modern');
    
    // Header scroll effect
    initializeHeaderScrollEffect(header);
    
    // Mobile menu toggle
    if (mobileMenuToggle && navMenu) {
        initializeMobileMenu(mobileMenuToggle, navMenu);
    }
    
    // Active link highlighting
    initializeActiveLinks(navLinks);
    
    // Smooth scrolling for anchor links
    initializeSmoothScrolling();
}

/**
 * Initialize header scroll effects
 * تأثيرات التمرير للرأس
 */
function initializeHeaderScrollEffect(header) {
    if (!header) return;
    
    let lastScrollY = window.scrollY;
    let ticking = false;
    
    function updateHeader() {
        const scrollY = window.scrollY;
        
        if (scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        // Hide/show header on scroll
        if (scrollY > lastScrollY && scrollY > 200) {
            header.style.transform = 'translateY(-100%)';
        } else {
            header.style.transform = 'translateY(0)';
        }
        
        lastScrollY = scrollY;
        ticking = false;
    }
    
    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(updateHeader);
            ticking = true;
        }
    }
    
    window.addEventListener('scroll', requestTick, { passive: true });
}

/**
 * Initialize mobile menu functionality
 * تهيئة القائمة المحمولة
 */
function initializeMobileMenu(toggle, menu) {
    toggle.addEventListener('click', function() {
        const isActive = menu.classList.contains('active');
        
        if (isActive) {
            menu.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
        } else {
            menu.classList.add('active');
            toggle.setAttribute('aria-expanded', 'true');
        }
        
        // Animate toggle button
        toggle.classList.toggle('active');
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!toggle.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove('active');
            toggle.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
}

/**
 * Initialize active link highlighting
 * تفعيل تمييز الروابط النشطة
 */
function initializeActiveLinks(links) {
    const currentPath = window.location.pathname;
    
    links.forEach(link => {
        const href = link.getAttribute('href');
        if (href && (currentPath.includes(href) || (href === '/' && currentPath === '/index.html'))) {
            link.classList.add('active');
        }
    });
}

/**
 * Initialize smooth scrolling for anchor links
 * تفعيل التمرير السلس للروابط المرساة
 */
function initializeSmoothScrolling() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                e.preventDefault();
                
                const headerHeight = document.querySelector('.modern-header')?.offsetHeight || 0;
                const targetPosition = targetElement.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// ===== SCROLL EFFECTS =====
/**
 * Initialize scroll-based animations and effects
 * تهيئة الرسوم المتحركة والتأثيرات المبنية على التمرير
 */
function initializeScrollEffects() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all elements with scroll-reveal class
    document.querySelectorAll('.scroll-reveal, .card-modern, .feature-card').forEach(el => {
        observer.observe(el);
    });
}

// ===== ANIMATIONS =====
/**
 * Initialize general animations
 * تهيئة الرسوم المتحركة العامة
 */
function initializeAnimations() {
    // Add staggered animation delays
    document.querySelectorAll('.cards-grid .card-modern').forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Initialize hover effects
    initializeHoverEffects();
}

/**
 * Initialize hover effects for interactive elements
 * تهيئة تأثيرات التمرير للعناصر التفاعلية
 */
function initializeHoverEffects() {
    const hoverElements = document.querySelectorAll('.btn-modern, .card-modern, .nav-link-modern');
    
    hoverElements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

// ===== THEME MANAGEMENT =====
/**
 * Initialize theme management (light/dark mode)
 * إدارة الموضوع (الوضع الليلي/النهاري)
 */
function initializeTheme() {
    const themeToggle = document.querySelector('.theme-toggle');
    const body = document.body;
    
    // Apply saved theme
    if (SmartStep.darkMode) {
        body.classList.add('dark-mode');
    }
    
    // Theme toggle functionality
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            SmartStep.darkMode = !SmartStep.darkMode;
            body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', SmartStep.darkMode);
            
            // Update theme toggle icon
            const icon = this.querySelector('i');
            if (icon) {
                icon.className = SmartStep.darkMode ? 'fas fa-sun' : 'fas fa-moon';
            }
        });
    }
}

// ===== INTERACTIVE ELEMENTS =====
/**
 * Initialize interactive elements and their behaviors
 * تهيئة العناصر التفاعلية وسلوكياتها
 */
function initializeInteractiveElements() {
    initializeTooltips();
    initializeModals();
    initializeDropdowns();
    initializeTabs();
    initializeAccordions();
}

/**
 * Initialize tooltips
 * تهيئة التلميحات
 */
function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const text = e.target.getAttribute('data-tooltip');
    if (!text) return;
    
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = text;
    tooltip.id = 'active-tooltip';
    
    document.body.appendChild(tooltip);
    
    const rect = e.target.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
}

function hideTooltip() {
    const tooltip = document.getElementById('active-tooltip');
    if (tooltip) {
        tooltip.remove();
    }
}

/**
 * Initialize modals
 * تهيئة النوافذ المنبثقة
 */
function initializeModals() {
    const modalTriggers = document.querySelectorAll('[data-modal]');
    const modalCloses = document.querySelectorAll('.modal-close');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-modal');
            const modal = document.getElementById(modalId);
            if (modal) {
                openModal(modal);
            }
        });
    });
    
    modalCloses.forEach(close => {
        close.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                closeModal(modal);
            }
        });
    });
    
    // Close modal on outside click
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            closeModal(e.target);
        }
    });
}

function openModal(modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(modal) {
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// ===== UTILITY FUNCTIONS =====
/**
 * Get current page identifier
 * الحصول على معرف الصفحة الحالية
 */
function getCurrentPage() {
    const path = window.location.pathname;
    const filename = path.split('/').pop().split('.')[0];
    return filename || 'index';
}

/**
 * Show welcome animation
 * عرض رسوم الترحيب المتحركة
 */
function showWelcomeAnimation() {
    const hero = document.querySelector('.hero-section');
    if (hero) {
        hero.classList.add('animate-fade-in-up');
    }
}

/**
 * Show error notification
 * عرض إشعار الخطأ
 */
function showErrorNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification error';
    notification.innerHTML = `
        <i class="fas fa-exclamation-circle"></i>
        <span>${message}</span>
        <button class="notification-close">&times;</button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.remove();
    }, 5000);
    
    // Manual close
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.remove();
    });
}

// ===== PAGE-SPECIFIC INITIALIZERS =====
/**
 * Initialize home page specific features
 * تهيئة ميزات الصفحة الرئيسية
 */
function initializeHomePage() {
    console.log('🏠 Initializing home page features');
    
    // Initialize hero animations
    const heroButtons = document.querySelectorAll('.hero-buttons .btn-modern');
    heroButtons.forEach((btn, index) => {
        btn.style.animationDelay = `${0.5 + (index * 0.2)}s`;
    });
}

/**
 * Initialize performance monitoring
 * تهيئة مراقبة الأداء
 */
function initializePerformanceMonitoring() {
    // Monitor page load time
    window.addEventListener('load', function() {
        const loadTime = performance.now();
        console.log(`📊 Page loaded in ${Math.round(loadTime)}ms`);
    });
}

// ===== PLACEHOLDER FUNCTIONS =====
// These functions are placeholders for future implementation
function initializeUserSession() { console.log('👤 User session initialized'); }
function initializeFormValidation() { console.log('📝 Form validation initialized'); }
function initializeProgressTracking() { console.log('📈 Progress tracking initialized'); }
function initializeSearchFunctionality() { console.log('🔍 Search functionality initialized'); }
function initializeDashboard() { console.log('📊 Dashboard initialized'); }
function initializeCourses() { console.log('📚 Courses initialized'); }
function initializeAssessments() { console.log('📋 Assessments initialized'); }
function initializeAuth() { console.log('🔐 Authentication initialized'); }
function initializeProfile() { console.log('👤 Profile initialized'); }
function initializeAdmin() { console.log('⚙️ Admin panel initialized'); }
function initializeDropdowns() { console.log('📋 Dropdowns initialized'); }
function initializeTabs() { console.log('📑 Tabs initialized'); }
function initializeAccordions() { console.log('📄 Accordions initialized'); }

// ===== LEGACY THEME FUNCTION =====
function initializeTheme_legacy() {
    const themeToggle = document.querySelector('.theme-toggle');
    
    // Apply saved theme
    if (darkMode) {
        document.body.classList.add('dark-mode');
    }
    
    // Theme toggle functionality
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            darkMode = !darkMode;
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', darkMode);
            
            // Update theme toggle icon
            const icon = this.querySelector('i');
            if (icon) {
                icon.className = darkMode ? 'fas fa-sun' : 'fas fa-moon';
            }
        });
    }
}



// User session management
function initializeUserSession() {
    // Check for saved user session
    const savedUser = localStorage.getItem('currentUser');
    if (savedUser) {
        currentUser = JSON.parse(savedUser);
        updateUserInterface();
    }
    
    // Auto-logout after inactivity
    let inactivityTimer;
    const inactivityLimit = 30 * 60 * 1000; // 30 minutes
    
    function resetInactivityTimer() {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(() => {
            if (currentUser) {
                // showNotification("تم تسجيل الخروج تلقائياً بسبب عدم النشاط", "warning");
                logout();
            }
        }, inactivityLimit);
    }
    
    // Reset timer on user activity
    ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(event => {
        document.addEventListener(event, resetInactivityTimer, true);
    });
    
    resetInactivityTimer();
}

function login(userData) {
    currentUser = userData;
    localStorage.setItem('currentUser', JSON.stringify(userData));
    updateUserInterface();
        // showNotification(`مرحباً بك، ${userData.name}!`, 'success');
}

function logout() {
    currentUser = null;
    localStorage.removeItem('currentUser');
    updateUserInterface();
    window.location.href = '/pages/auth/login.html';
}

function updateUserInterface() {
    const userMenus = document.querySelectorAll('.user-menu');
    const authButtons = document.querySelectorAll('.nav-actions');
    
    if (currentUser) {
        // Update user menus
        userMenus.forEach(menu => {
            const userName = menu.querySelector('.user-name');
            const userRole = menu.querySelector('.user-role');
            if (userName) userName.textContent = currentUser.name;
            if (userRole) userRole.textContent = currentUser.role;
        });
        
        // Hide auth buttons
        authButtons.forEach(buttons => {
            buttons.style.display = 'none';
        });
    } else {
        // Show auth buttons
        authButtons.forEach(buttons => {
            buttons.style.display = 'flex';
        });
    }
}

// Interactive elements
function initializeInteractiveElements() {
    // Tooltips
    initializeTooltips();
    
    // Modals
    initializeModals();
    
    // Dropdowns
    initializeDropdowns();
    
    // Tabs
    initializeTabs();
    
    // Accordions
    initializeAccordions();
    
    // Loading states
    initializeLoadingStates();
}

function initializeTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(event) {
    const element = event.target;
    const tooltipText = element.dataset.tooltip;
    
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = tooltipText;
    document.body.appendChild(tooltip);
    
    const rect = element.getBoundingClientRect();
    tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 8 + 'px';
    
    element._tooltip = tooltip;
}

function hideTooltip(event) {
    const element = event.target;
    if (element._tooltip) {
        element._tooltip.remove();
        delete element._tooltip;
    }
}

function initializeModals() {
    const modalTriggers = document.querySelectorAll('[data-modal]');
    const modalCloses = document.querySelectorAll('.modal-close, .close-modal');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.dataset.modal;
            const modal = document.getElementById(modalId);
            if (modal) {
                showModal(modal);
            }
        });
    });
    
    modalCloses.forEach(close => {
        close.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                hideModal(modal);
            }
        });
    });
    
    // Close modal on background click
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            hideModal(e.target);
        }
    });
}

function showModal(modal) {
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        modal.classList.add('show');
    }, 10);
}

function hideModal(modal) {
    modal.classList.remove('show');
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 300);
}

function initializeDropdowns() {
    const dropdownTriggers = document.querySelectorAll('.dropdown-trigger');
    
    dropdownTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            const dropdown = this.nextElementSibling;
            if (dropdown && dropdown.classList.contains('dropdown-menu')) {
                dropdown.classList.toggle('show');
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu.show').forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    });
}

function initializeTabs() {
    const tabButtons = document.querySelectorAll('.tab-button');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabGroup = this.closest('.tabs');
            const targetTab = this.dataset.tab;
            
            // Remove active class from all tabs and buttons
            tabGroup.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
            tabGroup.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked button and corresponding content
            this.classList.add('active');
            const targetContent = tabGroup.querySelector(`[data-tab-content="${targetTab}"]`);
            if (targetContent) {
                targetContent.classList.add('active');
            }
        });
    });
}

function initializeAccordions() {
    const accordionHeaders = document.querySelectorAll('.accordion-header');
    
    accordionHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const accordion = this.closest('.accordion-item');
            const content = accordion.querySelector('.accordion-content');
            const isActive = accordion.classList.contains('active');
            
            // Close all other accordions in the same group
            const accordionGroup = this.closest('.accordion');
            if (accordionGroup) {
                accordionGroup.querySelectorAll('.accordion-item').forEach(item => {
                    if (item !== accordion) {
                        item.classList.remove('active');
                    }
                });
            }
            
            // Toggle current accordion
            accordion.classList.toggle('active');
        });
    });
}

function initializeLoadingStates() {
    const loadingButtons = document.querySelectorAll('.btn-loading');
    
    loadingButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (!this.disabled) {
                this.classList.add('loading');
                this.disabled = true;
                
                // Simulate loading
                setTimeout(() => {
                    this.classList.remove('loading');
                    this.disabled = false;
                }, 2000);
            }
        });
    });
}

// Progress tracking
function initializeProgressTracking() {
    updateProgressBars();
    trackUserProgress();
}

function updateProgressBars() {
    const progressBars = document.querySelectorAll('.progress-bar');
    
    progressBars.forEach(bar => {
        const progress = bar.dataset.progress || 0;
        const fill = bar.querySelector('.progress-fill');
        if (fill) {
            setTimeout(() => {
                fill.style.width = progress + '%';
            }, 500);
        }
    });
}

function trackUserProgress() {
    // Track page views
    const currentPage = getCurrentPage();
    const pageViews = JSON.parse(localStorage.getItem('pageViews') || '{}');
    pageViews[currentPage] = (pageViews[currentPage] || 0) + 1;
    localStorage.setItem('pageViews', JSON.stringify(pageViews));
    
    // Track time spent on page
    const startTime = Date.now();
    window.addEventListener('beforeunload', function() {
        const timeSpent = Date.now() - startTime;
        const timeTracking = JSON.parse(localStorage.getItem('timeTracking') || '{}');
        timeTracking[currentPage] = (timeTracking[currentPage] || 0) + timeSpent;
        localStorage.setItem('timeTracking', JSON.stringify(timeTracking));
    });
}

// Search functionality
function initializeSearchFunctionality() {
    const searchInputs = document.querySelectorAll('input[type="search"], .search-input');
    
    searchInputs.forEach(input => {
        let searchTimeout;
        
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(this.value, this);
            }, 300);
        });
    });
}

function performSearch(query, inputElement) {
    if (query.length < 2) return;
    
    const searchType = inputElement.dataset.searchType || 'general';
    const searchResults = getSearchResults(query, searchType);
    displaySearchResults(searchResults, inputElement);
}

function getSearchResults(query, type) {
    // Simulate search results
    const mockResults = {
        courses: [
            { title: 'الرياضيات المتقدمة', type: 'course', url: '/courses/math-advanced' },
            { title: 'الكيمياء العضوية', type: 'course', url: '/courses/chemistry-organic' }
        ],
        assessments: [
            { title: 'اختبار الجبر', type: 'assessment', url: '/assessments/algebra-quiz' },
            { title: 'اختبار الكيمياء الشامل', type: 'assessment', url: '/assessments/chemistry-exam' }
        ]
    };
    
    const results = mockResults[type] || [];
    return results.filter(result => 
        result.title.toLowerCase().includes(query.toLowerCase())
    );
}

function displaySearchResults(results, inputElement) {
    // Remove existing results
    const existingResults = document.querySelector('.search-results');
    if (existingResults) {
        existingResults.remove();
    }
    
    if (results.length === 0) return;
    
    // Create results container
    const resultsContainer = document.createElement('div');
    resultsContainer.className = 'search-results';
    
    results.forEach(result => {
        const resultItem = document.createElement('a');
        resultItem.href = result.url;
        resultItem.className = 'search-result-item';
        resultItem.innerHTML = `
            <i class="fas ${result.type === 'course' ? 'fa-book' : 'fa-clipboard-check'}"></i>
            <span>${result.title}</span>
        `;
        resultsContainer.appendChild(resultItem);
    });
    
    // Position and show results
    const inputRect = inputElement.getBoundingClientRect();
    resultsContainer.style.position = 'absolute';
    resultsContainer.style.top = inputRect.bottom + 'px';
    resultsContainer.style.left = inputRect.left + 'px';
    resultsContainer.style.width = inputRect.width + 'px';
    
    document.body.appendChild(resultsContainer);
    
    // Hide results when clicking outside
    setTimeout(() => {
        document.addEventListener('click', function hideResults(e) {
            if (!resultsContainer.contains(e.target) && e.target !== inputElement) {
                resultsContainer.remove();
                document.removeEventListener('click', hideResults);
            }
        });
    }, 100);
}

// Form validation
function initializeFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
        });
    });
}

function validateForm(form) {
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    const type = field.type;
    let isValid = true;
    let errorMessage = '';
    
    // Required validation
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = 'هذا الحقل مطلوب';
    }
    
    // Email validation
    if (type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال بريد إلكتروني صحيح';
        }
    }
    
    // Password validation
    if (type === 'password' && value) {
        if (value.length < 8) {
            isValid = false;
            errorMessage = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';
        }
    }
    
    // Phone validation
    if (field.name === 'phone' && value) {
        const phoneRegex = /^[0-9+\-\s()]+$/;
        if (!phoneRegex.test(value)) {
            isValid = false;
            errorMessage = 'يرجى إدخال رقم هاتف صحيح';
        }
    }
    
    // Display validation result
    displayFieldValidation(field, isValid, errorMessage);
    
    return isValid;
}

function displayFieldValidation(field, isValid, errorMessage) {
    // Remove existing error
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
    
    // Update field styling
    field.classList.remove('field-valid', 'field-invalid');
    field.classList.add(isValid ? 'field-valid' : 'field-invalid');
    
    // Show error message
    if (!isValid && errorMessage) {
        const errorElement = document.createElement('div');
        errorElement.className = 'field-error';
        errorElement.textContent = errorMessage;
        field.parentNode.appendChild(errorElement);
    }
}

// Page-specific initializations
function initializeDashboard() {
    // Dashboard-specific functionality
    initializeCharts();
    initializeWidgets();
    initializeRealTimeUpdates();
}

function initializeCourses() {
    // Course-specific functionality
    initializeCourseFilters();
    initializeCourseFavorites();
    initializeCourseProgress();
}

function initializeAssessments() {
    // Assessment-specific functionality
    initializeAssessmentFilters();
    initializeAssessmentTimer();
    initializeAssessmentProgress();
}

function initializeAuth() {
    // Authentication-specific functionality
    initializePasswordToggle();
    initializeFormSwitching();
    initializeSocialLogin();
}

// Utility functions
function getCurrentPage() {
    const path = window.location.pathname;
    if (path.includes('dashboard')) return 'dashboard';
    if (path.includes('courses')) return 'courses';
    if (path.includes('assessments')) return 'assessments';
    if (path.includes('auth')) return 'auth';
    return 'home';
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

function formatDate(date, locale = 'ar-SA') {
    return new Intl.DateTimeFormat(locale, {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }).format(date);
}

function formatTime(date, locale = 'ar-SA') {
    return new Intl.DateTimeFormat(locale, {
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
}

// Simple notification function (Added to fix ReferenceError)
function showNotification(message, type = 'info') {
    console.log(`🔔 [${type.toUpperCase()}] ${message}`);
    // You can extend this to show actual UI notifications later
    // For now, it just logs to console
    return true;
}

// Export functions for global use
window.SmartStep = {
    showNotification,
    login,
    logout,
    showModal,
    hideModal,
    validateForm,
    formatDate,
    formatTime
};

// Service Worker registration for PWA support (Disabled for now)
// Uncomment when you add a service-worker.js file
/*
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/service-worker.js')
            .then(function(registration) {
                console.log('✅ ServiceWorker registration successful');
            })
            .catch(function(error) {
                console.log('❌ ServiceWorker registration failed');
            });
    });
}
*/
