jQuery(document).ready(function () {



    if (jQuery("#back-to-top").length) {
        var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#back-to-top").addClass("show");
                } else {
                    jQuery("#back-to-top").removeClass("show");
                }
            };
        backToTop();
        jQuery(window).on("scroll", function () {
            backToTop();
        });
        jQuery("#back-to-top").on("click", function (e) {
            e.preventDefault();
            jQuery("html,body").animate({
                scrollTop: 0,
            },
                700
            );
        });
    }


    if (jQuery("#ht-ctc-chat").length) {
        var scrollTrigger = 100, // px
            whatsapp = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#ht-ctc-chat").addClass("show");
                } else {
                    jQuery("#ht-ctc-chat").removeClass("show");
                }
            };
        whatsapp();
        jQuery(window).on("scroll", function () {
            whatsapp();
        });
    }













    if (jQuery("header").length) {
        var scrollTrigger = 100, // px
            activeTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("header").addClass("active");
                } else {
                    jQuery("header").removeClass("active");
                }
            };
        activeTop();
        jQuery(window).on("scroll", function () {
            activeTop();
        });
    }

    // slider with image and content
    var nav = jQuery('.tm-slider-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        asNavFor: '.tm-slider-nav',
        draggable: true,
        fade: true,
        speed: 500,
        infinite: false,
        autoplay: false,
        dots: false,


    });

    // slider navigation
    var nav2 = jQuery('.tm-slider-nav').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        asNavFor: '.tm-slider-for',
        fade: true,
        speed: 500,
        infinite: false,
        autoplay: false,
        // prevArrow: '<div class="slick-nav next-arrow ">right<svg><use xlink:href="#circle"></svg></div>',

    });



    // slider with image and content
    // var nav = jQuery('.tm-slider-for').slick({

    //     slidesToShow: 1,
    //     slidesToScroll: 1,
    //     arrows: false,
    //     fade: false,
    //     asNavFor: '.tm-slider-nav',
    //     draggable: true,
    //     fade: true,
    //     speed: 500,
    //     infinite: false,
    //     autoplay: false,
    // });
    //slfor.slick('slickGoTo',2);

    // var nav2 = jQuery('.tm-slider-nav').slick({
    //     slidesToShow: 1,
    //     slidesToScroll: 1,
    //     arrows: true,
    //     dots: true,
    //     asNavFor: '.tm-slider-for',
    //     fade: true,
    //     speed: 500,
    //     infinite: false,
    //     autoplay: false,
    // });



    jQuery('.our-tool-slider').slick({
        adaptiveHeight: true,
        arrows: false,
        dots: false,
        speed: 500,
        cssEase: 'linear',
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 7000,
        infinite: true,
        speed: 500,
        fade: true,
        cssEase: 'linear',
        lazyLoad: 'ondemand',
        lazyLoadBuffer: 0,
        pauseOnHover: false,

    });

    jQuery('.gallery-image-slider').slick({
        arrows: false,
        dots: false,
        speed: 500,
        slidesToShow: 6,
        slidesToScroll: 1,
        autoplay: true,
        infinite: true,
        speed: 500,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 576,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            }
        ]
    });


    jQuery('.about-section-1-right-slider').slick({
        arrows: false,
        dots: false,
        speed: 500,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        infinite: true,
        speed: 500,
    });

});


// jQuery(document).ready(function ($) {
//     let currentAudio = null;
//     let currentButton = null;

//     function formatTime(seconds) {
//         const minutes = Math.floor(seconds / 60);
//         const secs = Math.floor(seconds % 60);
//         return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
//     }

//     $('.play-button').on('click', function () {
//         const id = $(this).data('id');
//         const audio = document.getElementById('track' + id);
//         const button = $(this);
//         const timeDisplay = $('#time-track' + id);
//         const durationDisplay = $('#duration-track' + id);

//         if (currentAudio && currentAudio !== audio) {
//             currentAudio.pause();
//             currentButton.html('<i class="fas fa-play play-icon"></i>'); // Reset previous button to play icon
//         }

//         if (audio.paused) {
//             audio.play();
//             button.html('<i class="fas fa-pause pause-icon"></i>'); // Change button to pause icon when playing
//         } else {
//             audio.pause();
//             button.html('<i class="fas fa-play play-icon"></i>'); // Change button to play icon when paused
//         }

//         currentAudio = audio;
//         currentButton = button;

//         audio.ontimeupdate = function () {
//             timeDisplay.text(formatTime(audio.currentTime));
//         };

//         // Update the total duration when metadata is loaded
//         if (audio.readyState >= 1) {
//             durationDisplay.text(formatTime(audio.duration));
//         } else {
//             audio.onloadedmetadata = function () {
//                 durationDisplay.text(formatTime(audio.duration));
//             };
//         }
//     });

//     $('.volume-slider').on('input', function () {
//         const id = $(this).data('id');
//         const audio = document.getElementById('track' + id);
//         audio.volume = $(this).val();
//     });

//     $('.mute-button').on('click', function () {
//         const id = $(this).data('id');
//         const audio = document.getElementById('track' + id);
//         const volumeControl = $(this).siblings('.volume-slider');

//         if (audio.muted) {
//             audio.muted = false;
//             volumeControl.css('opacity', '1');
//         } else {
//             audio.muted = true;
//             volumeControl.css('opacity', '0.5');
//         }
//     });

//     // Event listener for when the audio ends
//     $('audio').on('ended', function () {
//         // Find the corresponding play button and update it to show the play icon
//         const id = $(this).attr('id').replace('track', '');
//         $(`.play-button[data-id="${id}"]`).html('<i class="fas fa-play play-icon"></i>');
//     });
// });

























jQuery(document).ready(function ($) {
    let currentAudio = null;
    let currentButton = null;

    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
    }

    $('.play-button').on('click', function () {
        const id = $(this).data('id');
        const audio = document.getElementById('track' + id);
        const button = $(this).find('i');
        const timeDisplay = $('#time-track' + id);
        const durationDisplay = $('#duration-track' + id);

        if (currentAudio && currentAudio !== audio) {
            currentAudio.pause();
            currentButton.removeClass('fa-pause').addClass('fa-play'); // Reset previous button to play icon
        }

        if (audio.paused) {
            audio.play();
            button.removeClass('fa-play').addClass('fa-pause'); // Change button to pause icon when playing
        } else {
            audio.pause();
            button.removeClass('fa-pause').addClass('fa-play'); // Change button to play icon when paused
        }

        currentAudio = audio;
        currentButton = button;

        audio.ontimeupdate = function () {
            timeDisplay.text(formatTime(audio.currentTime));
        };

        // Update the total duration when metadata is loaded
        if (audio.readyState >= 1) {
            durationDisplay.text(formatTime(audio.duration));
        } else {
            audio.onloadedmetadata = function () {
                durationDisplay.text(formatTime(audio.duration));
            };
        }
    });

    $('.volume-slider').on('input', function () {
        const id = $(this).data('id');
        const audio = document.getElementById('track' + id);
        audio.volume = $(this).val();
    });

    $('.mute-button').on('click', function () {
        const id = $(this).data('id');
        const audio = document.getElementById('track' + id);
        const volumeControl = $(this).siblings('.volume-slider');

        if (audio.muted) {
            audio.muted = false;
            volumeControl.css('opacity', '1');
        } else {
            audio.muted = true;
            volumeControl.css('opacity', '0.5');
        }
    });

    // Event listener for when the audio ends
    $('audio').on('ended', function () {
        // Find the corresponding play button and update it to show the play icon
        const id = $(this).attr('id').replace('track', '');
        $(`.play-button[data-id="${id}"] i`).removeClass('fa-pause').addClass('fa-play');
    });
});






jQuery(document).ready(function ($) {
    let currentAudio1 = null;
    let currentButton1 = null;

    function formatTime(seconds) {
        const minutes = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
    }

    $('.play-button-music').on('click', function () {
        const id = $(this).data('id');
        const audio = document.getElementById('track-music' + id);
        const button = $(this).find('i');
        const timeDisplay = $('#time-track-music' + id);
        const durationDisplay = $('#duration-track-music' + id);

        if (currentAudio1 && currentAudio1 !== audio) {
            currentAudio1.pause();
            currentButton1.removeClass('fa-pause').addClass('fa-play'); // Reset previous button to play icon
        }

        if (audio.paused) {
            audio.play();
            button.removeClass('fa-play').addClass('fa-pause'); // Change button to pause icon when playing
        } else {
            audio.pause();
            button.removeClass('fa-pause').addClass('fa-play'); // Change button to play icon when paused
        }

        currentAudio1 = audio;
        currentButton1 = button;

        audio.ontimeupdate = function () {
            timeDisplay.text(formatTime(audio.currentTime));
        };

        // Update the total duration when metadata is loaded
        if (audio.readyState >= 1) {
            durationDisplay.text(formatTime(audio.duration));
        } else {
            audio.onloadedmetadata = function () {
                durationDisplay.text(formatTime(audio.duration));
            };
        }
    });

    $('audio').each(function () {
        const id = $(this).attr('id').replace('track', '');
        const durationDisplay = $('#duration-track' + id);
        const audio = this;

        // Update the total duration when metadata is loaded
        if (audio.readyState >= 1) {
            durationDisplay.text(formatTime(audio.duration));
        } else {
            audio.onloadedmetadata = function () {
                durationDisplay.text(formatTime(audio.duration));
            };
        }
    });

    $('.volume-slider-music').on('input', function () {
        const id = $(this).data('id');
        const audio = document.getElementById('track-music' + id);
        audio.volume = $(this).val();
    });

    $('.mute-button-music').on('click', function () {
        const id = $(this).data('id');
        const audio = document.getElementById('track-music' + id);
        const volumeControl = $(this).siblings('.volume-slider-music');

        if (audio.muted) {
            audio.muted = false;
            volumeControl.css('opacity', '1');
        } else {
            audio.muted = true;
            volumeControl.css('opacity', '0.5');
        }
    });

    // Event listener for when the audio ends
    $('audio').on('ended', function () {
        // Find the corresponding play button and update it to show the play icon
        const id = $(this).attr('id').replace('track-music', '');
        $(`.play-button-music[data-id="${id}"] i`).removeClass('fa-pause').addClass('fa-play');
    });
});