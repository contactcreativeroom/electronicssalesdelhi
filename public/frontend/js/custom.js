(function ($) {
    'use strict';
    /*Product Details*/
    

})(jQuery);



$( document ).ready(function() {


    var productDetails = function () {
        $('.product-image-slider').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            fade: false,
            asNavFor: '.slider-nav-thumbnails',
        });

        $('.slider-nav-thumbnails').slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            asNavFor: '.product-image-slider',
            dots: false,
            focusOnSelect: true,
            prevArrow: '<button type="button" class="slick-prev"><i class="fi-rs-angle-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fi-rs-angle-right"></i></button>'
        });

        // Remove active class from all thumbnail slides
        $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');

        // Set active class to first thumbnail slides
        $('.slider-nav-thumbnails .slick-slide').eq(0).addClass('slick-active');

        // On before slide change match active thumbnail to current slide
        $('.product-image-slider').on('beforeChange', function (event, slick, currentSlide, nextSlide) {
            var mySlideNumber = nextSlide;
            $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');
            $('.slider-nav-thumbnails .slick-slide').eq(mySlideNumber).addClass('slick-active');
        });

        $('.product-image-slider').on('beforeChange', function (event, slick, currentSlide, nextSlide) {
            var img = $(slick.$slides[nextSlide]).find("img");
            $('.zoomWindowContainer,.zoomContainer').remove();
            $(img).elevateZoom({
                zoomType: "inner",
                cursor: "crosshair",
                zoomWindowFadeIn: 500,
                zoomWindowFadeOut: 750
            });
        });
        //Elevate Zoom
        if ( $(".product-image-slider").length ) {
            $('.product-image-slider .slick-active img').elevateZoom({
                zoomType: "inner",
                cursor: "crosshair",
                zoomWindowFadeIn: 500,
                zoomWindowFadeOut: 750
            });
        }
        //Filter color/Size
        // $('.list-filter').each(function () {
        //     $(this).find('a').on('click', function (event) {
        //         event.preventDefault();
        //         $(this).parent().siblings().removeClass('active');
        //         $(this).parent().toggleClass('active');
        //         $(this).parents('.attr-detail').find('.current-size').text($(this).text());
        //         $(this).parents('.attr-detail').find('.current-color').text($(this).attr('data-color'));
        //     });
        // });
        //Qty Up-Down
        $('.product-detail').find('.detail-qty').each(function () {
            var qtyval = parseInt($(this).find('.qty-val').text(), 10);
            // $('.qty-up').on('click', function (event) {
            //     event.preventDefault();

            //     qtyval = qtyval + 1;
            //     var stock = $(this).attr('data-stock');
            //     if(stock != null && stock != '' && qtyval > stock ){
            //         qtyval = stock;
            //     }
            //     $(this).prev().text(qtyval);
            // });
            // $('.qty-down').on('click', function (event) {
            //     event.preventDefault();
            //     qtyval = qtyval - 1;
            //     if (qtyval > 1) {
            //         $(this).next().text(qtyval);
            //     } else {
            //         qtyval = 1;
            //         $(this).next().text(qtyval);
            //     }
            // });
        });

        $('.dropdown-menu .cart_list').on('click', function (event) {
            event.stopPropagation();
        });
    };
    /* WOW active */
    new WOW().init();

    //Load functions
    //$(document).ready(function () {
        productDetails();
    //});

    cartCount();

    function cartCount(){
        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/cart-details",
            success: function (response) {
                $('.cart-count').html(response.count);
                //$('.cart-total').html(response.totalAmount);
                $('.cart-products-cont').html(response.details);
                $('.cart-total').html(response.total);
                //console.log(response)
            }
        });
    }

    wishlistCount();

    function wishlistCount(){
        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/wishlist-details",
            success: function (response) {
                $('.wishlist-count').html(response.count);
            }
        });
    }

//   $('body').on('click', '.add-to-wishlist', function () {
//     var that = $(this);
//     var key = that.attr('data-key');
//     var isPage = that.hasClass('wishlist__remove');

//     if(that.hasClass("added")){
//         $.ajax({
//             type: "POST",
//             headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
//             url: site_url + "/remove-wishlist",
//             data: {key: key},
//             success: function (response) {
//                 if(response.result){
//                     that.removeClass("added");
//                     that.find("span").html('Add to wishlist');
//                     if(isPage){
//                         location.reload();
//                     }
//                 }
//             },
//             complete: function(xhr, textStatus) {
//                 // console.log(response);
//                 if(xhr.status == 401){
//                     window.location.href = site_url + "/login";
//                 }
//             }
//         });
//     }else{
//         $.ajax({
//             type: "POST",
//             headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
//             url: site_url + "/add-wishlist",
//             data: {key: key},
//             success: function (response) {
//                 if(response.result){
//                     that.addClass("added");
//                     that.find("span").html('Added in wishlist');
//                 }
//             },
//             complete: function(xhr, textStatus) {
//                 // console.log(response);
//                 if(xhr.status == 401){
//                     window.location.href = site_url + "/login";
//                 }
//             }
//         });
//     }

//     return false;

// })


$('body').on('click', '.add-cart', function () {
    var that = $(this);
    var key = that.attr('data-key');
    var page = that.attr('data-page');
    //var isWishlist = that.hasClass('wishlist-cart');
    //var quantity = $('#quantity').find('input').val();
    var quantity = that.closest('.detail-extralink').find('.qty-val').text();
    

    if(typeof quantity === 'undefined' || quantity == '' || quantity == null){
        quantity = 1;
    }

    quantity = parseInt(quantity);

    var attribute = null;
    if($('#attribute_id').length > 0){
        attribute = $('#attribute_id').val();
    }

    if(page == 'wishlist'){
        attribute = that.attr('data-attribute');
    }
    

    $('.loader').removeClass('d-none');
    $.ajax({
        type: "POST",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        url: site_url + "/add-cart",
        data: {key: key, quantity: quantity, attribute:attribute, page:page},
        success: function (response) {
            $('.loader').addClass('d-none');
            cartCount();

            if(response.result){
                renderCartButtonsHtml('add', that, page, response.update_html, response.wishlistCount);
                toastr.success(response.message,'Success');
                return false;
            }else{
                toastr.error(response.message,'Error');
            }
            
        },
        complete: function(xhr, textStatus) {
            //$('.loader').addClass('d-none');
            // console.log(response);
            if(xhr.status == 401){
                window.location.href = site_url + "/login";
            }
        }
    });
    return false;

})


function renderCartButtonsHtml(event, that, page, update_html = null, wishlistCount = null){
    
    if(event == 'add'){
        
        if(page == 'list'){
            that.attr('aria-label', (update_html != null) ? update_html : 'Remove From Cart');
            that.addClass('delete-cart').removeClass('add-cart');
            that.find('i').addClass('fi-rs-trash').removeClass('fi-rs-shopping-bag-add');
            
        }
        if(page == 'detail'){
            that.addClass('delete-cart').removeClass('add-cart');
            that.text( (update_html != null) ? update_html : 'Remove from cart');
            $('.detail-qty').addClass('d-none');

            if($('.remove-service, .add-service').length > 0){
                $('.remove-service, .add-service').prop('disabled',false);
            }
        }
        if(page == 'wishlist'){

            if(wishlistCount > 0){
                that.closest('tr').remove();
            }else{
                that.closest('.table-responsive').after('<div class="col-12 text-center">\
                    <p class="my-3"><i class="fi-rs-heart mr-10"></i> Wishlist is Empty</p>\
                </div>');
                that.closest('.table-responsive').remove();
            }
            $('.wishlist-count').html(wishlistCount);

            // that.addClass('delete-cart').removeClass('add-cart');
            // that.text('Remove from cart');
            // $('.detail-qty').addClass('d-none');
        }
    }



    if(event == 'delete'){
        if(page == 'list'){
            that.attr('aria-label',  (update_html != null) ? update_html : 'Add to Cart');
            that.addClass('add-cart').removeClass('delete-cart');
            that.find('i').addClass('fi-rs-shopping-bag-add').removeClass('fi-rs-trash');
          }
          if(page == 'detail'){
            that.addClass('add-cart').removeClass('delete-cart');
            that.text( (update_html != null) ? update_html : 'Add to cart');
            that.closest('.product-detail').find('.detail-qty').removeClass('d-none');
            that.closest('.product-detail').find('.qty-val').text(1);

            if($('.remove-service, .add-service').length > 0){
                $('.remove-service, .add-service').prop('disabled',true);
                $('.service').text('Add Service');
                $('.service').removeClass('remove-service').addClass('add-service');

                $('.addon').text('Add Addon');
                $('.addon').removeClass('remove-addon').addClass('add-addon');

            }
          }
    }
}



$('body').on('click', '.delete-cart', function () {
    var that = $(this);
    //var ID = that.closest('.cart-item').find('input[type=hidden]').val();
    var key = that.attr('data-key');
    var page = that.attr('data-page');
        
    var attribute = null;
    if(that.closest('tr').find('[name="product_attribute"]').length > 0){
        attribute = that.closest('tr').find('[name="product_attribute"]').val();
    }

    if (that.attr('data-attribute')) {
        attribute = that.attr('data-attribute');
    }

    if($('#attribute_id').length > 0){
        attribute = $('#attribute_id').val();
    }

    // alert(attribute);
    // return false;

    $('.loader').removeClass('d-none');
    $.ajax({
        type: "POST",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        url: site_url + "/delete-cart",
        data: {key: key, attribute: attribute},
        success: function (response) {
            //$('.loader').addClass('d-none');
            //location.reload();

            $('.loader').addClass('d-none');
            cartCount();

            if(response.result){
              
                renderCartButtonsHtml('delete', that, page, response.update_html, null);

              

              if($('#checkout-section').length > 0 && $('#products-section').length > 0 ){
                    if(response.count == 0){
                        location.reload();
                    }
                    $('#checkout-section').html(response.checkoutHtml)
                    $('#products-section').html(response.productsHtml)

                }   
                
              toastr.success(response.message,'Success');
              return false;
            }else{
                toastr.error(response.message,'Error');
            }
        }
    });
    return false;

});


$('body').on('click', '.empty-cart', function () {
    // alert('a')
    // return false;
    var that = $(this);
    $('.loader').removeClass('d-none');
    $.ajax({
        type: "POST",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        url: site_url + "/empty-cart",
        success: function (response) {
            //$('.loader').addClass('d-none');
            //location.reload();

            $('.loader').addClass('d-none');
            cartCount();

            if(response.result){
                location.reload();
                //toastr.success(response.message,'Success');
            }else{
                toastr.error(response.message,'Error');
            }
            return false;
        }
    });
    return false;

});

$('body').on('click', '.change-qty', function () {
    
    var that = $(this);

    var quantity = parseInt(that.closest('.detail-qty').find('.qty-val').text(), 10);
    
    if(that.hasClass('qty-up')){
            
        var stock = that.attr('data-stock');
        if(quantity == stock){
            return false;
        }
        quantity = quantity + 1;
        if(stock != null && stock != '' && quantity > stock ){
            quantity = stock;
        }            
    }

    if(that.hasClass('qty-down')){ 
        if(quantity <= 1){
            return false;
        }
        quantity = quantity - 1;
        if(quantity < 1 ){
            quantity = 1;
        }
    }

    that.closest('.detail-qty').find('.qty-val').text(quantity)

    return false;

})


$('body').on('click', '.update-cart', function () {
        var that = $(this);

        if(that.is(":disabled")){
            console.log('disabled');
            return false;
        }

        var key = that.attr('data-key');
        var quantity = parseInt(that.closest('.detail-qty').find('.qty-val').text(), 10);

        var attribute = null;
        if(that.closest('tr').find('[name="product_attribute"]').length > 0){
            attribute = that.closest('tr').find('[name="product_attribute"]').val();
        }


        if(that.hasClass('qty-up')){
            
            var stock = that.attr('data-stock');
            if(quantity == stock){
                return false;
            }
            quantity = quantity + 1;
            if(stock != null && stock != '' && quantity > stock ){
                quantity = stock;
            }            
        }

        if(that.hasClass('qty-down')){ 
            if(quantity <= 1){
                return false;
            }
            quantity = quantity - 1;
            if(quantity < 1 ){
                quantity = 1;
            }
        }
        
        
        
        
        

        that.prop('disabled', true);
        //return false;

        $('.loader').removeClass('d-none');
        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/update-cart",
            data: {key: key, quantity: quantity, attribute: attribute},
            success: function (response) {
                //$('.loader').addClass('d-none');
                $('.loader').addClass('d-none');
                that.prop('disabled',false);
                cartCount();

                if(response.result){
                    toastr.success(response.message,'Success');
                    that.closest('.detail-qty').find('.qty-val').text(quantity);
                    if($('#checkout-section').length > 0 && $('#products-section').length > 0 ){
                        $('#checkout-section').html(response.checkoutHtml)
                        $('#products-section').html(response.productsHtml)
                    }
                }else{
                    toastr.error(response.message,'Error');
                }
                return false;
            }
        });
        return false;

});


$('body').on('click', '.add-wishlist', function (e) {
    // alert('a')
    // return false;

    var that = $(this);
    var key = that.attr('data-key');

    if(that.hasClass('disabled')){
        return false;
    }
   
    var attribute = null;
    if($('#attribute_id').length > 0){
        attribute = $('#attribute_id').val();
    }
    

    $('.loader').removeClass('d-none');
    $.ajax({
        type: "POST",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        url: site_url + "/add-wishlist",
        data: {key: key,attribute:attribute},
        success: function (response) {
            $('.loader').addClass('d-none');
            

            if(response.result){
             
                if(that.hasClass('active')){
                    that.removeClass('active');
                    that.attr('aria-label','Add to Wishlist');
                }else{
                    that.addClass('active');
                    that.attr('aria-label','Remove from Wishlist');
                }
                
                $('.wishlist-count').html(response.count);
             
              toastr.success(response.message,'Success');
              return false;
            }else{
                toastr.error(response.message,'Error');
            }
            
        },
        complete: function(xhr, textStatus) {
            //$('.loader').addClass('d-none');
            // console.log(response);
            if(xhr.status == 401){
                window.location.href = site_url + "/login";
            }
        }
    });
    return false;
});

$('body').on('click', '.remove-wishlist', function (e) {
    // alert('a')
    // return false;

    var that = $(this);
    var key = that.attr('data-key');
    var attribute = that.attr('data-attribute');

    if(that.hasClass('disabled')){
        return false;
    }

    $('.loader').removeClass('d-none');
    $.ajax({
        type: "POST",
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        url: site_url + "/remove-wishlist",
        data: {key: key, attribute:attribute},
        success: function (response) {
            $('.loader').addClass('d-none');
            if(response.result){
                if(response.count > 0){
                    that.closest('tr').remove();
                }else{
                    that.closest('.table-responsive').after('<div class="col-12 text-center">\
                        <p class="my-3"><i class="fi-rs-heart mr-10"></i> Wishlist is Empty</p>\
                    </div>');
                    that.closest('.table-responsive').remove();
                }
                $('.wishlist-count').html(response.count);
                toastr.success(response.message,'Success');
                return false;
            }else{
                toastr.error(response.message,'Error');
            }
            
        },
        complete: function(xhr, textStatus) {
            //$('.loader').addClass('d-none');
            // console.log(response);
            if(xhr.status == 401){
                window.location.href = site_url + "/login";
            }
        }
    });
    return false;
});

    var selectedClass = 'active';

    $('body').on('click','.attribute-option', function(){
        //alert('a')
        var that = $(this);
        

        if(that.closest('li').hasClass('non-available')){
            $('.attributes').find('.attribute-select').find('.attribute-option').closest('li').removeClass('non-available')
            $('.attributes').find('.attribute-select').find('.attribute-option').closest('li').removeClass(selectedClass)
        }

        that.closest('.attribute-select').find('.attribute-option').closest('li').removeClass(selectedClass);
        that.closest('li').addClass(selectedClass);


        var selectedValues = {};
        var slug = $('#slug').val();
        that.closest('.attributes').find('.attribute-select').each(function(){
            var attributeCurrent = $(this).closest('.attribute-select').attr('data-attribute')
            var attributeCurrentValue = $(this).find('li.'+selectedClass).find('.attribute-option').attr('data-id')
            if(typeof attributeCurrentValue !== 'undefined'){
                selectedValues[attributeCurrent] = attributeCurrentValue
            }
        })
        console.log(selectedValues)
        $('.loader').removeClass('d-none');
        $.ajax({
            method: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/select-attribute",
            data: {selectedValues:selectedValues, slug:slug},
            success: function (response) {
                //$('.attributes').find('option').prop('disabled', true)
                $('.loader').addClass('d-none');

                if(Object.keys(response.attributes).length > 0){
                    $('.attributes').find('.attribute-select').find('.attribute-option').closest('li').addClass('non-available')
                
                    $.each(response.attributes, function (i) {
                        //alert(i)
                        $.each(response.attributes[i], function (key, val) {
                            //alert(val);
                            //$('.attributes').find('select[data-attribute="' + i + '"]').each(function(key, val){
                                //console.log(response.attributes[i][key])
                                //var tt = $('.attributes').find('select[data-attribute="' + i + '"]').find(response.attributes[i][key])
                               $('.attributes').find('.attribute-select[data-attribute="' + i + '"]').find('.attribute-option[data-id="'+response.attributes[i][key]+'"]').closest('li').removeClass('non-available')

                            //})
                        });
                    });
                }
                
                that.closest('.detail-info').find('.qty-val').val(1);
                

                if(response.result){
                    if(response.stock > 0){
                        $('.price').text(response.price);
                        if(response.old_price){
                            $('.old-price').text(response.old_price);
                        }

                        enableCartWishButtons();

                        if(response.already_in_wishlist){
                            $('.add-wishlist').addClass('active');
                            $('.add-wishlist').attr('aria-label','Remove from Wishlist');
                        }else{
                            $('.add-wishlist').removeClass('active');
                            $('.add-wishlist').attr('aria-label','Add to Wishlist');
                        }

                        if(response.already_in_cart){
                            renderCartButtonsHtml('add', $('.add-cart'), 'detail', null, null);
                            //$('.remove-service, .add-service').prop('disabled',false);
                        }else{
                            renderCartButtonsHtml('delete', $('.product-detail').find('.delete-cart'), 'detail', null, null);
                        }

                        // $('#add_to_cart').prop('disabled', false)
                        // $('#add_to_cart').removeClass('disabled')

                        $('li.availability').removeClass('d-none')
                        $('.availability').find('.availability-count').text(response.stock)
                        $('#current_stock').val(response.stock)
                        $('#attribute_id').val(response.attribute_id);


                        that.closest('.detail-info').find('.qty-up').attr('data-stock',response.stock);

                        if(response.sku_value != null){
                            $('.product-sku').text(response.sku_value);
                        }
                        


                        if(response.image != null){
                            $('.product-image').attr('src',response.image);
                            $('.product-image-thumb').attr('src',response.image);
                        }
                        if(response.hover_image != null){
                            $('.product-image-hover').attr('src',response.hover_image);
                            $('.product-image-thumb-hover').attr('src',response.hover_image);
                        }


                        if(response.image != null || response.hover_image != null){
                            $('.product-image-slider').slick('unslick'); /* ONLY remove the classes and handlers added on initialize */
                            $('.slider-nav-thumbnails').slick('unslick'); /* ONLY remove the classes and handlers added on initialize */
                            //$('.my-slide').remove(); /* Remove current slides elements, in case that you want to show new slides. */
                            $('.zoomContainer').remove();
                            productDetails();
                        }
                        
                        // if(response.image != null || response.hover_image != null){
                        //     $('.product-image-slider').slick('setPosition');
                        //     $('.slider-nav-thumbnails').slick('setPosition');

                        //     $('.product-image-slider .slick-active img').elevateZoom({
                        //         zoomType: "inner",
                        //         cursor: "crosshair",
                        //         zoomWindowFadeIn: 500,
                        //         zoomWindowFadeOut: 750
                        //     });
                        // }
                        
                        
                        // if(response.stock < response.threshold){
                        //     $('.stock-message').html('<p class="text-danger">Only '+response.stock+' left in stock<p>');
                        // }else{
                        //     $('.stock-message').html('');
                        // }

                        if($('.services-cont').length > 0 && response.services.length > 0){
                            $(".services-cont").find('.service').each(function () {
                                if ($.inArray($(this).attr('data-service'), response.services) != -1){
                                    //alert('a')
                                    $('.remove-service, .add-service').prop('disabled',false);
                                    $('.service').text('Remove Service');
                                    $('.service').removeClass('add-service').addClass('remove-service');
                                }else{
                                    //alert('b')
                                    $('.remove-service, .add-service').prop('disabled',true);
                                    $('.service').text('Add Service');
                                    $('.service').removeClass('remove-service').addClass('add-service');
                                }
                            })
                        }









                    }else{

                        disableCartWishButtons();

                        if($('.add-wishlist').hasClass('active')){
                            $('.add-wishlist').removeClass('active');
                            $('.add-wishlist').attr('aria-label','Add to Wishlist');
                        }

                        $('.stock-message').html('<p class="text-danger">Out of Stock<p>');
                    }
                    
                    
                }else{
                    //$('#main_price').html('$0.00');
                    renderCartButtonsHtml('delete', $('.product-detail').find('.delete-cart'), 'detail', null, null);

                    disableCartWishButtons();

                    $('.add-wishlist').removeClass('active');
                    $('.add-wishlist').attr('aria-label','Add to Wishlist');

                    $('.product-sku').text('');

                }
                // if (data.errors) {
                //     for (var error in data.errors) {
                //         dangerNotification(data.errors[error]);
                //     }
                // } else {
                //     if ($this.hasClass("subscription-form")) {
                //         $(".close-popup").click();
                //     }
                //     successNotification(data);
                //     $this.find("input[name=email]").val("");
                // }
                // submit_btn.find(".fa-spin").addClass("d-none");
                // $this.find("input[name=email]").prop("readonly", false);
                // submit_btn.prop("disabled", false);
            },
        });
        return false;
    })

    function enableCartWishButtons(){
        $('.add-cart').prop('disabled', false);
        $('.add-cart').removeClass('disabled');
        
        $('.add-wishlist').prop('disabled', false);
        $('.add-wishlist').removeClass('disabled');
    }

    function disableCartWishButtons(){
        $('.add-cart').prop('disabled', true);
        $('.add-cart').addClass('disabled');

        $('.add-wishlist').prop('disabled', true);
        $('.add-wishlist').addClass('disabled');
    }



    $('body').on('click', '.add-addon', function () {
        var that = $(this);
        alert('addon');
        return false;
    
    })

    $('body').on('click', '.add-service', function () {
        var that = $(this);
        // alert('service');
        // return false;
        
        var key = that.attr('data-key');
        var service = that.attr('data-service');

        var attribute = null;
        if($('#attribute_id').length > 0){
            attribute = $('#attribute_id').val();
        }
        
    
        // if(typeof quantity === 'undefined' || quantity == '' || quantity == null){
        //     quantity = 1;
        // }
        // quantity = parseInt(quantity);
            
    
        $('.loader').removeClass('d-none');
        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/add-service",
            data: {key: key, attribute:attribute, service: service},
            success: function (response) {
                $('.loader').addClass('d-none');
                console.log(response);
                if(response.result){
                    that.removeClass('add-service').addClass('remove-service');
                    that.text('Remove Service');
                    if($('#checkout-section').length > 0){
                        $('#checkout-section').html(response.checkoutHtml)
                    }
                    toastr.success(response.message,'Success');
                    return false;
                }else{
                    toastr.error(response.message,'Error');
                }
                
            },
            complete: function(xhr, textStatus) {
                //$('.loader').addClass('d-none');
                // console.log(response);
                if(xhr.status == 401){
                    window.location.href = site_url + "/login";
                }
            }
        });
        return false;
    
    })

    $('body').on('click', '.remove-service', function () {
        var that = $(this);
        var key = that.attr('data-key');
        var service = that.attr('data-service');

        var attribute = null;
        if($('#attribute_id').length > 0){
            attribute = $('#attribute_id').val();
        }
    
        $('.loader').removeClass('d-none');
        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/remove-service",
            data: {key: key, attribute:attribute, service: service},
            success: function (response) {
                $('.loader').addClass('d-none');
                console.log(response);
                if(response.result){
                    that.removeClass('remove-service').addClass('add-service');
                    that.text('Add Service');
                    toastr.success(response.message,'Success');
                    if($('#checkout-section').length > 0){
                        $('#checkout-section').html(response.checkoutHtml)
                    }
                    return false;
                }else{
                    toastr.error(response.message,'Error');
                }
                
            },
            complete: function(xhr, textStatus) {
                //$('.loader').addClass('d-none');
                // console.log(response);
                if(xhr.status == 401){
                    window.location.href = site_url + "/login";
                }
            }
        });
        return false;
    
    })
    

    $('body').on('click', '.change-address', function (e) {
        var that = $(this);
        var type = that.attr('data-type');
        //alert(type)
        $('#changeAddressModal').find('.address-type').css('text-transform', 'capitalize');
        $('#changeAddressModal').find('.address-type').text(type+' ');
        $('#changeAddressModal').find('.addresses').html('<p class="text-center my-4">Loading...</p>');
        $('#changeAddressModal').modal('show');

        $.ajax({
            type: "GET",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/fetch-addresses",
            data: {type:type},
            success: function (response) {
                console.log(response)
                if(response.result){
                    // var html = '<div class="row">';
                    // $.each(response.addresses, function (key, address) {
                    //     html += '<div class="col-6">\
                    //     <div class="card mb-3">\
                    //     <div class="card-header">\
                    //         <div class="d-flex justify-content-between">\
                    //             <h5 class="mb-0">'+address.first_name+' '+address.last_name+'</h5>\
                    //             <a class="btn btn-sm btn-fill-out select-address" data-type="'+type+'">Select Address</a>\
                    //         </div>\
                    //     </div>\
                    //     <div class="card-body">\
                    //         <address>';
                    //         if(address.company_name != null){
                    //         html += '<strong>Company:</strong>'+address.company_name+',<br>';
                    //         }
                    //         html += '<strong>Email:</strong> '+address.email+'<br>\
                    //         <strong>Phone:</strong> '+address.phone+' <br>\
                    //         '+address.apartment+' '+address.street+'<br>\
                    //         '+address.city+', '+address.state+' '+address.postal+'</address>\
                    //         <p>'+address.country+'</p>\
                    //     </div>\
                    // </div>\
                    // </div>';
                    // });
                    // html += '</div>';
                    $('#changeAddressModal').find('.addresses').html(response.html);
                }
                
            }
        });

        return false;        
    })

    $('body').on('click', '.select-address', function (e) {
        var that = $(this);
        var type = that.attr('data-type');
        var key = that.attr('data-key');

        // alert(type);
        // alert(key);
        // return false;

        $.ajax({
            type: "GET",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/select-address",
            data: {type:type, key:key},
            success: function (response) {
                console.log(response)
                // if(response.result){
                    $('#address-section').html(response.html);
                    
                    if($('#local-pickup').is(":checked")){
                        $('#shipping-user-address').addClass('d-none');
                    }

                    $('#changeAddressModal').modal('hide');
                    toastr.success(response.message,'Success');
                //     $('#changeAddressModal').find('.addresses').html(html);
                // }
                
            }
        });

        return false;        
    })

    
    $('body').on('click', '.set-default-address', function (e) {
        var that = $(this);
        var key = that.attr('data-key');
        var isDefault = that.attr('data-is-default');

        if(isDefault == 1){
            return false;
        }
        // alert(key);
        // return false;

        $.ajax({
            type: "GET",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/set-default-address",
            data: {key:key},
            success: function (response) {
                console.log(response)
                if(response.result){
                    $('.set-default-address').html('Set Default');
                    $('.set-default-address').attr('data-is-default',0);

                    that.html('Default');
                    that.attr('data-is-default',1);

                    toastr.success(response.message,'Success');
                //     $('#changeAddressModal').find('.addresses').html(html);
                }
                
            }
        });

        return false;        
    })

    if($('.tab-select.active').length > 0){
        tabSelectProducts($('.tab-select.active').attr('data-category'));
    }
    

    $('body').on('click', '.tab-select', function (e) {
        var that = $(this);
        var category = that.attr('data-category');
        tabSelectProducts(category);
        $('.tab-select').removeClass('active');
        that.addClass('active');
    });

    function tabSelectProducts(category){
        $.ajax({
            type: "GET",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/tab-products",
            data: {category:category},
            success: function (response) {
                console.log(response)
                if(response.result){
                    $('#tab-products').html(response.html)
                 }
            }
        });
        return false;
    }


    var searchsource = new Bloodhound({
        datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
        queryTokenizer: Bloodhound.tokenizers.whitespace,
        local: JSON.parse($('#autocomp').html())
    });

    searchsource.initialize();
    

    $('[data-smart-search]').typeahead({
        hint: false,
        highlight: true,
        minLength: 1
    }, {
        name: 'smart_search',
        limit: '5',
        display: 'name',
        source: searchsource.ttAdapter(),
        templates: {
            empty: [
                '<div class="empty-message">',
                'No Record Found !',
                '</div>'
            ].join('\n'),
            suggestion: function(data) {
                return '<a class="searchItemWrap" href="' + data.link + '" target="_blank"><div class="image-section"><img src="' + data.image + '" alt="Prduct Image" /></div><div class="description-section"><div class="fullWidth"><h1>' + data.name + '</h1><p> '+ data.price + '</p></div></div></div><div class="clearfix"></div></a>';
            },
            footer: [
                '<div class="searchItemWrap searchTrigger text-center">','<div class="empty-message"><a href="'+site_url+'/products" target="_blank">View All</a></div>','</div>'
            ]
        },
    });
    $(document).on('click', '.searchTrigger', function(e) {
        e.preventDefault();
        $('.absSearchBtn').click();
    });

    $('[data-smart-search]').bind('typeahead:select', function() {
        $('.absSearchBtn').click();
    });
    // colors
    if ($('.showAllTrigger').length>0) {
        $('.showAllTrigger').on('click', function (e) {
            e.preventDefault();
            $('.modifiedColors').toggleClass('shownAllColors');                          
        });
    }
   


    function addFiltersToUrl( ignore = null){
        
        var countFilters = 0;
        var keyword = '';
        var categories = ['aaa'];
        var colors = [];
        var brands = [];
        var minprice = '';
        var maxprice = '';

        
        if(ignore != "keyword"){
            if($('#keyword').val() != "" ||  $('#keyword').val() != null) {countFilters++;}
            keyword = $('#keyword').val();
        }

        if(ignore != "categories"){
            if($("#filters").find('.category:checked').length > 0 ) {countFilters++;}
            $("#filters").find('.category:checked').each(function () {
                categories.push($(this).val());
            });
        }

        if(ignore != "colors"){
            if($("#filters").find('.color:checked').length > 0 ) {countFilters++;}
            $("#filters").find('.color.active').each(function () {
                colors.push($(this).attr('data-color'));
            });
        }
        
        
        if(ignore != "brands"){
            if($("#filters").find('.brand:checked').length > 0 ) {countFilters++;}
            $("#filters").find('.brand:checked').each(function () {
                brands.push($(this).val());
            });
        }

        if(ignore != "price"){
            if($("#min-amount").val() != null || $("#max-amount").val() != null) {countFilters++;}
            minprice = $("#min-amount").val();
            maxprice = $("#max-amount").val();
            //prices.push({'min': $("#min-amount").val(), 'max': $("#max-amount").val()});
        }

        console.log(minprice)
        console.log(maxprice)
        //return false;

        var sort = $(".sort.active").attr('data-value');
        
        const params = new URLSearchParams({
            keyword: keyword,
            categories: categories,
            colors: colors,
            brands: brands,
            sort: sort,
            minprice: minprice,
            maxprice: maxprice,
        });

        let keysForDel = [];
        params.forEach((value, key) => {
        if (value == '') {
            keysForDel.push(key);
        }
        });
        keysForDel.forEach(key => {
            params.delete(key);
        });
        const str = params.toString();
        $('.filters-button__counter').html(countFilters)
        
        if(str.length > 0){
            //var rootPathname = window.location.pathname.split('/')[1]
            var rootPathname = window.location.pathname
            // console.log(window.location)
            // console.log(rootPathname)
            //window.location.href = window.location.pathname+"?"+str;
            window.location.href = window.location.origin + rootPathname+"?"+str;
        }else{
            window.location.href = window.location.pathname;
        }
       
    }

    // $("#filter").on('click', function(){
    //     addFiltersToUrl();
    // })

    $(".category").on('change', function(){
        addFiltersToUrl();
    })

    $(".brand").on('change', function(){
        addFiltersToUrl();
    })

    $("body").on('click', '#filters .color', function(){
        $(this).toggleClass('active');
        addFiltersToUrl();
    })

    $("body").on('click', '.sort', function(){
        setSortValue($(this))
        addFiltersToUrl();
    })

    
    $("body").on('click', '#set-price-range', function(){
        addFiltersToUrl();
    })

     /*---------------------
        Price range
    --------------------- */
    var sliderrange = $('#slider-range');
    var amountprice = $('#amount');
    $(function() {

        var minVal = parseInt(sliderrange.attr('data-min'));
        var maxVal = parseInt(sliderrange.attr('data-max'));

        var minValSelected = parseInt(sliderrange.attr('data-min-selected'));
        var maxValSelected = parseInt(sliderrange.attr('data-max-selected'));

        sliderrange.slider({
            range: true,
            min: minVal,
            max: maxVal,
            values: [minValSelected, maxValSelected],
            slide: function(event, ui) {
                amountprice.val(site_currency + ui.values[0] + " - "+site_currency + ui.values[1]);
                $('#min-amount').val(ui.values[0]);
                $('#max-amount').val(ui.values[1]);
                
            },
            // change: function( event, ui ) {
            //     addFiltersToUrl();
            // }
        });
        amountprice.val(site_currency + sliderrange.slider("values", 0) +
            " - "+site_currency + sliderrange.slider("values", 1));
    });



    var urlParams = new URLSearchParams(window.location.search);
    var keyword = urlParams.getAll('keyword').toString();
    var categoriesUrlArray = urlParams.getAll('categories').toString().split(",");
    var colorsUrlArray = urlParams.getAll('colors').toString().split(",");
    var brandUrlArray = urlParams.getAll('brands').toString().split(",");
    var sortUrl = urlParams.getAll('sort').toString();

    $("#filters").find('#keyword').val(keyword);

    $("#filters").find('.category').each(function () {
        var valueCategory = $(this).val();        
        if ($.inArray(valueCategory, categoriesUrlArray) != -1){
            $(this).prop('checked', true)
        }
    });
    $("#filters").find('.color').each(function () {
        var valueColor = $(this).attr('data-color');
        if ($.inArray(valueColor, colorsUrlArray) != -1){
            //$(this).prop('checked', true)
            $(this).addClass('active')
        }
    });

    $("#filters").find('.brand').each(function () {
        var valueBrand = $(this).val();        
        if ($.inArray(valueBrand, brandUrlArray) != -1){
            $(this).prop('checked', true)
        }
    });

    $(".sort").each(function () {
        
        var valueSort = $(this).attr('data-value');        
        if (valueSort == sortUrl){
            setSortValue($(this))
        }
    });


    function setSortValue(that){
        $('.sort').removeClass('active');
        that.addClass('active');
        $('#sort-value').text(that.text())
    }



    
    $("body").on('change', '#differentaddress', function(){
        showShippingFields();
    })

    showShippingFields();
    function showShippingFields(){
        if($('#differentaddress').is(":checked")){
            $('#collapseAddress').removeClass('d-none');
            $('#collapseAddress').find('input,select').prop('disabled', false);
        }else{
            $('#collapseAddress').addClass('d-none');
            $('#collapseAddress').find('input,select').prop('disabled', true);
        }
    }


    $("body").on('click', '#apply-coupon', function(){
        var that = $(this);
        var code = $('#coupon-code').val();
        
        if($('#coupon-code').val() == "" || $('#coupon-code').val() == null){
            $('#coupon-code').addClass('is-invalid')
            $('#coupon-message').html('<p class="text-danger">Please enter the coupon code.</p>');
            return false;
        }
        // else{
        //     $('#coupon-code').removeClass('is-invalid')
        //     $('#coupon-message').html('')
        // }

        $('#coupon-code').removeClass('is-invalid')
        $('#coupon-message').html('')

        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/apply-coupon",
            data: {code: code},
            success: function (response) {

                if(response.result){
                    //$('#coupon-message').html('<p class="text-success">'+response.message+'</p>');
                    toastr.success(response.message,'Success');

                    $('#coupon-cont').html('<div class="form-row row justify-content-center">\
                        <div class="form-group col-lg-6">\
                            <div class="bg-success py-3 px-1 border rounded text-center"><h5 class="text-white">Coupon code <span class="bg-white text-success p-1">'+code+'</span> applied</h5></div>\
                        </div>\
                        <div class="form-group col-lg-6">\
                            <button class="btn  btn-sm" id="remove-coupon" data-code="'+code+'"><i class="fi-rs-label mr-10"></i>Remove</button>\
                        </div>\
                    </div>');
                    $('#checkout-section').html(response.checkoutHtml)
                }else{
                    $('#coupon-message').html('<p class="text-danger">'+response.message+'</p>');
                }
                
                console.log(response)
            }
        });
        return false;
        
    })

    $("body").on('click', '#remove-coupon', function(){
        var that = $(this);
        
        var code = that.attr('data-code')
        
        if(code == "" || code == null){
            return false;
        }

        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/remove-coupon",
            data: {code: code},
            success: function (response) {

                if(response.result){
                    //$('#coupon-message').html('<p class="text-success">'+response.message+'</p>');
                    toastr.success(response.message,'Success');

                    $('#coupon-cont').html('<div class="form-row row justify-content-center">\
                        <div class="form-group col-lg-6">\
                            <input class="font-medium form-control" name="Coupon" id="coupon-code" placeholder="Enter Your Coupon">\
                            <div id="coupon-message"></div>\
                        </div>\
                        <div class="form-group col-lg-6">\
                            <button class="btn  btn-sm" id="apply-coupon"><i class="fi-rs-label mr-10"></i>Apply</button>\
                        </div>\
                    </div>');
                    $('#checkout-section').html(response.checkoutHtml)
                }else{
                    $('#coupon-message').html('<p class="text-danger">'+response.message+'</p>');
                }
                
                console.log(response)
            }
        });
        return false;
        
    })

    

    $("body").on('click', '#subscribe', function(){
        var that = $(this);
        
        var email = $('#subscribe-email').val();
        $('#subscribe-message').html('');
        
        if(email == "" || email == null){
            $('#subscribe-message').html('<p class="text-danger">Please enter an email address</p>');
            return false;
        }

        if(!validateEmail(email)){
            $('#subscribe-message').html('<p class="text-danger">Please enter a valid email address</p>');
            return false;
        }


        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/subscribe",
            data: {email: email},
            success: function (response) {
                if(response.result){
                    //$('#coupon-message').html('<p class="text-success">'+response.message+'</p>');
                    toastr.success(response.message,'Success');
                    $('#subscribe-email').val('');
                    $('#subscribe-message').html('<p class="text-success">'+response.message+'</p>');
                }else{
                    $('#subscribe-message').html('<p class="text-danger">'+response.message+'</p>');
                }
            },

            error: function(jqXhr, json, errorThrown){// this are default for ajax errors 
                console.log(jqXhr)
                console.log(json)
                console.log(errorThrown)
                var errors = jqXhr.responseJSON;
                var errorsHtml = '';
                $.each(errors['errors'], function (index, value) {
                    errorsHtml += value + '</br>';
                });
                $('#subscribe-message').html('<p class="text-danger">'+errorsHtml+'</p>');
            
            }
        });
        return false;
        
    })


    

    $('body').on('click', '#add-address-modal', function (e) {
        $('#changeAddressModal').modal('hide');
        setTimeout(() => {
            $('#addressModal').modal('show');    
        }, 400);
        
    })

    
    $('body').on('click', '#save-address', function (e) {
        var that = $(this)
        var modalBody = $('#addressModal').find('.modal-body');

        modalBody.find('input').removeClass('is-invalid');
        modalBody.find('.invalid-feedback').remove();

        var flag = true;
        flag = validateEmptyFields(modalBody);
        
        if(!flag){
            return false;
        }

        // var emailObj = modalBody.find('input[name="email"]');
        // //var email = emailObj.val();
        // flag = validateEmailFormat(emailObj);

        // if(!flag){
        //     return false;
        // }

        var first_name = modalBody.find('input[name="first_name"]').val();
        var last_name = modalBody.find('input[name="last_name"]').val();
        // var company_name = modalBody.find('input[name="company_name"]').val();
        // var email = modalBody.find('input[name="email"]').val();
        var phone = modalBody.find('input[name="phone"]').val();
        var apartment = modalBody.find('input[name="apartment"]').val();
        // var street = modalBody.find('input[name="street"]').val();
        var city = modalBody.find('input[name="city"]').val();
        var state = modalBody.find('input[name="state"]').val();
        // var country = modalBody.find('input[name="country"]').val();
        var postal = modalBody.find('input[name="postal"]').val();
        var id = modalBody.find('input[name="id"]').val();
        

        that.prop("disabled", true);
        that.prepend('<i class="fas fa-spinner fa-spin mr-2"></i>');

        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/address",
            // data: {first_name: first_name, last_name: last_name, company_name: company_name, phone: phone, email: email, apartment: apartment, street: street, city: city, state: state, country: country, postal: postal, id: id},
            data: {first_name: first_name, last_name: last_name, phone: phone, apartment: apartment, city: city, state: state, postal: postal, id: id},
            success: function (response) {
                console.log(response)
                if(response.result){
                    $('#address-section').html(response.html);
                    if($('#local-pickup').is(":checked")){
                        $('#shipping-user-address').addClass('d-none');
                    }
                    $('#addressModal').modal('hide');
                    if($('.place-order-cont').length > 0){
                        $('.place-order-cont').html('<input type="submit" class="btn btn-fill-out btn-block mt-30" value="Place Order" />');
                    }
                    if($('.place-enquiry-cont').length > 0){
                        // $('.place-enquiry-cont').html('<input type="submit" class="btn btn-fill-out btn-block mt-30" value="Place Enquiry" />');
                        $('.place-enquiry-cont').html('<input type="submit" class="btn btn-fill-out btn-block mt-30" value="Request Best Deal" />');
                    }
                    toastr.success(response.message,'Success');
                    modalBody.find('input').val('');
                }else{
                    toastr.error(response.message,'Error');
                }

                return false;
                
            },
            error: function(xhr, textStatus) {
                if(xhr.status == 422){
                    var responseText = $.parseJSON(xhr.responseText);
                    validateAfterCall(responseText, modalBody);
                }
                return false;
            },
            complete: function(xhr, textStatus) {
                //$('.loader').addClass('d-none');
                // console.log(response);
                
                that.prop("disabled", false);
                that.find('i').remove();
                
                if(xhr.status == 401){
                    window.location.href = site_url + "/login";
                }
            }
        });



        return false;
    })

    function printErrorMsg (msg) {
        console.log('msg=>',msg)
        // .replace(/ /g,'_')


        // $(".print-error-msg").find("ul").html('');
        // $(".print-error-msg").css('display','block');
        // $.each( msg, function( key, value ) {
        //     $(".print-error-msg").find("ul").append('<li>'+value+'</li>');
        // });
    }

    function validateEmptyFields(parentBody){
        var flag = true;
        parentBody.find('input,textarea,select').each(function(){
            //console.log($(this))
            if($(this).prop('required') && ($(this).val() == '' || $(this).val() == null)){
                $(this).addClass('is-invalid');
                var name = $(this).attr('name');
                name = name.replace(/_/g, ' ');
                $(this).after('<div class="invalid-feedback">The '+name+' field is required.    </div>');
                flag = false;
            } else {
                $(this).removeClass('is-invalid');
                $(this).find('.invalid-feedback').remove();
            }
        });
        return flag;
    }

    function validateEmailFormat(emailObj){
        var flag = true;
        var email = emailObj.val();
        if(!validateEmail(email)){
            emailObj.addClass('is-invalid');
            emailObj.after('<div class="invalid-feedback">The valid email address is required.</div>');
            flag = false;
        }else{
            emailObj.removeClass('is-invalid');
            $(this).find('.invalid-feedback').remove();
        }
        return flag;
    }

    function validateAfterCall(responseText, form){
        if(!$.isEmptyObject(responseText.errors)){
            //printErrorMsg(responseText.errors);
            form.find('input,textarea,select').each(function(){
                var key = $(this).attr('name');
                if(key in responseText.errors){
                    form.find('textarea[name="'+key+'"],input[name="'+key+'"],select[name="'+key+'"]').addClass('is-invalid');
                    form.find('textarea[name="'+key+'"],input[name="'+key+'"],select[name="'+key+'"]').after('<div class="invalid-feedback">'+ responseText.errors[key] +'</div>');
                } else {

                }
            });
        }
    }

    $('body').on('click', '.edit-address-modal', function (e) {
        var that = $(this);
        $('#changeAddressModal').modal('hide');
        setTimeout(() => {

            var key = that.attr('data-key');
            $.ajax({
                type: "GET",
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url: site_url + "/address/"+ key,
                success: function (response) {
                    console.log(response)

                    if(response.result){

                        var modalBody = $('#addressModal').find('.modal-body');

                        modalBody.find('input[name="first_name"]').val(response.address.first_name);
                        modalBody.find('input[name="last_name"]').val(response.address.last_name);
                        modalBody.find('input[name="company_name"]').val(response.address.company_name);
                        modalBody.find('input[name="email"]').val(response.address.email);
                        modalBody.find('input[name="phone"]').val(response.address.phone);
                        modalBody.find('input[name="apartment"]').val(response.address.apartment);
                        modalBody.find('input[name="street"]').val(response.address.street);
                        modalBody.find('input[name="city"]').val(response.address.city);
                        modalBody.find('input[name="state"]').val(response.address.state);
                        modalBody.find('input[name="country"]').val(response.address.country);
                        modalBody.find('input[name="postal"]').val(response.address.postal);
                        modalBody.find('input[name="id"]').val(key);

                        $('#addressModal').modal('show');
                    }
    
                    return false;
                    
                },
                complete: function(xhr, textStatus) {
                    //$('.loader').addClass('d-none');
                    // console.log(response);
                    if(xhr.status == 401){
                        window.location.href = site_url + "/login";
                    }
                }
            });


                
        }, 100);
        
    })

    $(document).on('hidden.bs.modal','#addressModal', function () {
        $('#addressModal').find('.modal-body').find('input').val('');
            //alert('a');
    });
  

    
    $('body').on('click', '#submit-review', function (e) {
        var that = $(this)
        var form = $('#commentForm');

        form.find('input,textarea').removeClass('is-invalid');
        form.find('.invalid-feedback').remove();

        var flag = true;
        flag = validateEmptyFields(form);
        

        var emailObj = form.find('input[name="email"]');
        //var email = emailObj.val();
        flag = validateEmailFormat(emailObj);


        if(!flag){
            return false;
        }

        var rating = 5;
        var key = that.attr('data-key');
        var review = form.find('textarea[name="review"]').val();
        var name = form.find('input[name="name"]').val();
        var email = form.find('input[name="email"]').val();

        // alert(rating)
        // alert(key)
        // alert(review)
        // alert(name)
        // alert(email)

        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/review",
            data: {rating: rating, review: review, name: name, email: email, key:key},
            success: function (response) {
                console.log(response)
                if(response.result){
                    $('#reviews').html(response.html);
                    toastr.success(response.message,'Success');
                    form.find('input,textarea').val('');
                }else{
                    toastr.error(response.message,'Error');
                }

                return false;
                
            },
            error: function(xhr, textStatus) {
                if(xhr.status == 422){
                    var responseText = $.parseJSON(xhr.responseText);
                    validateAfterCall(responseText, form);
                }
                return false;
            },
            complete: function(xhr, textStatus) {
                //$('.loader').addClass('d-none');
                // console.log(response);
                
                that.prop("disabled", false);
                that.find('i').remove();
                
                if(xhr.status == 401){
                    window.location.href = site_url + "/login";
                }
            }
        });


        return false;
    })


    $('body').on('click', '#verify-email', function (e) {
        var that = $(this);
        $('.loader').removeClass('d-none');
        $.ajax({
            type: "POST",
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: site_url + "/email/verification-notification",
            success: function (response) {
                $('.loader').addClass('d-none');
                console.log(response);
                if(response.result){
                    if(response.html_message){
                        that.closest('.alert').html(response.html_message)
                    }
                    toastr.success(response.message,'Success');
                }else{
                    toastr.error(response.message,'Error');
                }

                return false;
                
            },
            error: function(xhr, textStatus) {
               return false;
            },
            complete: function(xhr, textStatus) {
                if(xhr.status == 401){
                    window.location.href = site_url + "/login";
                }
            }
        });


        return false;
    });

    

    $('body').on('change', '#order-type', function (e) {
        customerGST();
    })

    customerGST();
    function customerGST(){
        var orderType = $('#order-type').find(":selected").val();
        if(orderType == 'Salon' || orderType == 'Distributor'){
            $('input[name="customer_gst"]').closest('.form-group').removeClass('d-none');
            $('input[name="customer_gst"]').prop('disabled', false);
        }else{
            $('input[name="customer_gst"]').closest('.form-group').addClass('d-none');
            $('input[name="customer_gst"]').prop('disabled', true);
        }
    }


    
    $('body').on('change', '#local-pickup', function (e) {
        localPickup();
    })

    localPickup();
    function localPickup(){
        if($('#local-pickup').length > 0){
            var total = $('#total').attr('data-value');
            var shipping = $('#shipping').attr('data-value');
            total = parseFloat(total);
            shipping = parseFloat(shipping);
            // alert(total)
            // alert(site_currency)
            // alert(shipping)
            if($('#local-pickup').is(":checked")){
                //alert('checked');
                $('#total').text(site_currency+''+ priceFormat(total - shipping));
                $('#shipping').closest('tr').addClass('d-none');

                if($('#differentaddress').is(":checked")){
                    $('#differentaddress').prop('checked', false);
                    showShippingFields();
                }
                $('#differentaddress').closest('.form-group').addClass('d-none');
                
                $('#shipping-user-address').addClass('d-none');

            }else{
                //alert('Not checked');
                $('#total').text(site_currency+''+ priceFormat(total));
                $('#shipping').closest('tr').removeClass('d-none');

                $('#differentaddress').closest('.form-group').removeClass('d-none');

                $('#shipping-user-address').removeClass('d-none');
            }
        }
    }

    function numberFormat(price) {
        return parseFloat(price).toFixed(2)
    }

    function priceFormat(price) {
        price = numberFormat(price);
        return price.toString().replace(/\B(?=(?:(\d\d)+(\d)(?!\d))+(?!\d))/g, ',');
    }

    $('[data-toggle="tooltip"]').tooltip()


    $('body').on('keydown', '.only-numbers', function (e) {
        allow_numbers_only(e)
    })
  
      function allow_numbers_only(e) {
          if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190]) !== -1 ||
              // Allow: Ctrl+A
              (e.keyCode == 65 && e.ctrlKey === true) ||
              // Allow: Ctrl+C
              (e.keyCode == 67 && e.ctrlKey === true) ||
              // Allow: Ctrl+X
              (e.keyCode == 88 && e.ctrlKey === true) ||
              // Allow: home, end, left, right
              (e.keyCode >= 35 && e.keyCode <= 39)) {
              // let it happen, don't do anything
              return;
          }
          if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
              e.preventDefault();
          }
      }
  
      function validateEmail(email) {
          var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
          return re.test(String(email).toLowerCase());
      }

})