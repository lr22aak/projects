jQuery(function($) {
    $(document).ready( function() {
       $('.testi_slider').owlCarousel({
           loop:true,
           margin:10,
           nav:false,
           items:1,
           autoplay:true,
           autoplayTimeout:3000,
           autoplayHoverPause:true
       })

       $('.banner_slider').owlCarousel({
           nav: true,
           items:3,
           dots:false,
           margin:20,
           padding:20,
           loop:true,
           responsive:{
            0:{
                   items:1
               },
               768:{
                   items:2
               },
               980:{
                   items:3
               }
           }
       })
    });

    $(window).on("scroll", function() {
        if($(window).scrollTop() > 80) {
          $(".header").addClass("stycky_header");
        } else {
           $(".header").removeClass("stycky_header");
        }
    });

    $("a").on('click', function(event) {

        if (this.hash !== "") {
          event.preventDefault();

          var hash = this.hash;

          $('html, body').animate({
            scrollTop: $(hash).offset().top - 50
          }, 800, function(){
       
            window.location.hash = "";
            // $(this).addClass()
          });
        }
    });
    

});