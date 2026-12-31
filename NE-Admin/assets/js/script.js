'use script'

// Add backdrop element
$('body').append('<div class="main-backdrop"></div>');

// Enable tooltips everywhere
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl)
});

// Show sidebar in mobile
$('#menuLink').on('click', function(e){
  e.preventDefault();

  $('body').toggleClass('sidebar-show');
});

// Hide sidebar in mobile
$('body').on('click', '.main-backdrop', function(){
  $('body').removeClass('sidebar-show sideright-show');
})

// Sidebar Interaction
const psSidebar = new PerfectScrollbar('#sidebarMenu', {
  suppressScrollX: true
});

$('.sidebar .nav-label').on('click', function(e){
  e.preventDefault();

  var target = $(this).next('.nav-sidebar');
  $(target).slideToggle(function(){
    psSidebar.update();
  });

});

$('.sidebar .has-sub').on('click', function(e){
  e.preventDefault();

  var target = $(this).next('.nav-sub');
  $(target).slideToggle(function(){
    psSidebar.update();
  });

  var siblings = $(this).closest('.nav-item').siblings();
  siblings.each(function(){
    var nav = $(this).find('.nav-sub');
    if(nav.is(':visible')) {
      nav.slideUp();
    }
  });
});

$('#sidebarFooterMenu').on('click', function(e){
  e.preventDefault();
  $(this).closest('.sidebar').toggleClass('footer-menu-show');
});

// Header mobile effect on scroll
function animateHead() {
  if($(document).scrollTop() > 20) {
    $('.main-mobile-header').addClass('scroll');
  } else {
    $('.main-mobile-header').removeClass('scroll');
  }
}

$(window).scroll(function() {
  animateHead();
});

// Click interaction anywhere in the page
$(document).on('click touchstart', function(e){
  e.stopPropagation();

  // closing sidebar footer menu
  if(!$(e.target).closest('.sidebar-footer').length) {
    $('.sidebar').removeClass('footer-menu-show');
  }
});

// Form search
$('.form-search .form-control').on('focusin focusout', function(e){
  $(this).parent().toggleClass('onfocus');
});

// Show/hide sidebar

// Load saved sidebar state
var sidebarState = localStorage.getItem('sidebar-state');

if (sidebarState === 'closed') {
    if (window.matchMedia('(min-width: 992px)').matches) {
        $('body').addClass('sidebar-hide');
    } else {
        $('body').removeClass('sidebar-show');
    }
} else if (sidebarState === 'open') {
    if (window.matchMedia('(min-width: 992px)').matches) {
        $('body').removeClass('sidebar-hide');
    } else {
        $('body').addClass('sidebar-show');
    }
}

// Toggle sidebar

function toggleSidebar() {
    var isDesktop = window.matchMedia('(min-width: 992px)').matches;

    if (isDesktop) {
        $('body').toggleClass('sidebar-hide');

        localStorage.setItem(
            'sidebar-state',
            $('body').hasClass('sidebar-hide') ? 'closed' : 'open'
        );
    } else {
        $('body').toggleClass('sidebar-show');

        localStorage.setItem(
            'sidebar-state',
            $('body').hasClass('sidebar-show') ? 'open' : 'closed'
        );
    }
}

// Toggle sidebar using buttons
$('#menuSidebar, #menuSidebarOffset').on('click', function(e) {
    e.preventDefault();
    toggleSidebar();
});

// Toggle sidebar using Escape key
$(document).on('keyup', function(e) {
    if (e.key === 'Escape') {
        toggleSidebar();
    }
    if (e.key === 'F11') {
        e.preventDefault();
        $(document).find("#toggleFullscreen").trigger("click");
    }
});


// Load skin mode
// =====================================
// DARK / LIGHT MODE
// =====================================

function applySkinMode(mode) {

    const updateTheme = function () {

        if (mode === 'dark') {
            $('html').attr('data-skin', 'dark');
            localStorage.setItem('skin-mode', 'dark');
        } else {
            $('html').removeAttr('data-skin');
            localStorage.removeItem('skin-mode');
        }

        // Update switch
        $('#toggleDark').prop('checked', mode === 'dark');

        // Update theme menu active state
        $('#skinMode .nav-link').removeClass('active');

        $('#skinMode .nav-link').filter(function () {
            return $(this).text().trim().toLowerCase() === mode;
        }).addClass('active');
    };

    // Animate theme change when supported
    if (document.startViewTransition) {
        document.startViewTransition(function () {
            updateTheme();
        });
    } else {
        updateTheme();
    }
}

// Load saved theme without animation
var savedSkinMode = localStorage.getItem('skin-mode');

if (savedSkinMode === 'dark') {
    $('html').attr('data-skin', 'dark');
    $('#toggleDark').prop('checked', true);
    $('#skinMode .nav-link:last-child').addClass('active');
} else {
    $('html').removeAttr('data-skin');
    $('#toggleDark').prop('checked', false);
    $('#skinMode .nav-link:first-child').addClass('active');
}

// Switch interaction
$(document).on('change', '#toggleDark', function () {
    applySkinMode($(this).is(':checked') ? 'dark' : 'light');
});

// Theme menu interaction
$('#skinMode .nav-link').on('click', function (e) {
    e.preventDefault();

    var mode = $(this).text().trim().toLowerCase();

    applySkinMode(mode);
});
// Toggle Fullscreen

function updateFullscreenButton() {

    var icon = $('#toggleFullscreen i');
    var button = $('#toggleFullscreen');

    if (document.fullscreenElement) {

        icon.removeClass('ri-fullscreen-line')
            .addClass('ri-fullscreen-exit-line');

        button.attr('title', 'Exit Fullscreen');

    } else {

        icon.removeClass('ri-fullscreen-exit-line')
            .addClass('ri-fullscreen-line');

        button.attr('title', 'Enter Fullscreen');
    }
}
$(document).on('click', '#toggleFullscreen', function () {

    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen();
    } else {
        document.exitFullscreen();
    }

});
document.addEventListener('fullscreenchange', function () {
    updateFullscreenButton();
});
$(document).ready(function () {
    updateFullscreenButton();
});
// Load sidebar skin
var sidebarSkin = localStorage.getItem('sidebar-skin');
if(sidebarSkin) {
  $('.sidebar').attr('class', 'sidebar sidebar-' + sidebarSkin);

  if(sidebarSkin == 'prime') {
    $('#sidebarSkin .nav-link:nth-child(2)').addClass('active').siblings().removeClass('active');
  } else {
    $('#sidebarSkin .nav-link:last-child').addClass('active').siblings().removeClass('active');
  }
}

// Set sidebar skin
$('#sidebarSkin .nav-link').on('click', function(e){
  e.preventDefault();
  $(this).addClass('active').siblings().removeClass('active');

  var skin = $(this).text().toLowerCase();
  if(skin == 'default') {

    $('.sidebar').attr('class','sidebar');
    localStorage.removeItem('sidebar-skin');

  } else {

    $('.sidebar').attr('class', 'sidebar sidebar-' + skin);
    localStorage.setItem('sidebar-skin', skin);
  }
});

// Direction (LTR,RTL)
$('#layoutDirection .nav-link').on('click', function(e){
  e.preventDefault();
  var loc = window.location.href;
  var newLoc = '';

  if($(this).is(':last-child')) {
    if(loc.includes('/dashboard/')) newLoc = loc.replace('/dashboard/', '/dashboard-rtl/');
    if(loc.includes('/apps/')) newLoc = loc.replace('/apps/', '/apps-rtl/');
    if(loc.includes('/pages/')) newLoc = loc.replace('/pages/', '/pages-rtl/');

  } else {
    if(loc.includes('/dashboard-rtl/')) newLoc = loc.replace('/dashboard-rtl/', '/dashboard/');
    if(loc.includes('/apps-rtl/')) newLoc = loc.replace('/apps-rtl/', '/apps/');
    if(loc.includes('/pages-rtl/')) newLoc = loc.replace('/pages-rtl/', '/pages/');
  }

  window.location.href = newLoc;
})
// Global Logout Confirmation
$(document).on('click', '.logout-link', function (e) {
    e.preventDefault();

    var logoutUrl = $(this).attr('href');

    Swal.fire({
        title: 'Are you sure?',
        text: 'You will be logged out of your account.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: '<i class="ri-logout-box-r-line"></i> Yes, log out',
        cancelButtonText: 'Cancel',

        confirmButtonColor: '#e34b4b',
        cancelButtonColor: '#64748b',

        reverseButtons: true,
        focusCancel: true,

        customClass: {
            popup: 'logout-confirm-popup',
            confirmButton: 'logout-confirm-btn',
            cancelButton: 'logout-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = logoutUrl;
        }
    });
});