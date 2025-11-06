/* ---------------------------------------------------
    Template Name: codelean (ĐÃ NÂNG CẤP GIỎ HÀNG)
---------------------------------------------------------  */

'use strict';

(function ($) {

    /*------------------
        Preloader, Background, Navigation, Sliders...
    --------------------*/
    // (Toàn bộ code theme gốc của bạn: slicknav, owlCarousel, countdown...)
    // (Mình rút gọn phần này cho dễ nhìn, code của bạn vẫn giữ nguyên)

    $(window).on('load', function () {
        $(".loader").fadeOut();
        $("#preloder").delay(200).fadeOut("slow");
    });

    $('.set-bg').each(function () {
        var bg = $(this).data('setbg');
        $(this).css('background-image', 'url(' + bg + ')');
    });

    $(".mobile-menu").slicknav({
        prependTo: '#mobile-menu-wrap',
        allowParentLinks: true
    });

    // (Tất cả các code .owlCarousel, .countdown, .slider... của bạn ở đây)
    // ...
    // ...
    // ... (Giữ nguyên code theme của bạn) ...
    // ...

    var rangeSlider = $(".price-range");
    if (rangeSlider.length) { // Kiểm tra xem thanh trượt có tồn tại không
        var minamount = $("#minamount"),
            maxamount = $("#maxamount"),
            minPrice = rangeSlider.data('min'),
            maxPrice = rangeSlider.data('max');
        rangeSlider.slider({
            range: true,
            min: minPrice,
            max: maxPrice,
            values: [minPrice, maxPrice],
            slide: function (event, ui) {
                minamount.val('$' + ui.values[0]);
                maxamount.val('$' + ui.values[1]);
            }
        });
        minamount.val('$' + rangeSlider.slider("values", 0));
        maxamount.val('$' + rangeSlider.slider("values", 1));
    }

    $(".fw-size-choose .sc-item label, .pd-size-choose .sc-item label").on('click', function () {
        $(".fw-size-choose .sc-item label, .pd-size-choose .sc-item label").removeClass('active');
        $(this).addClass('active');
    });

    if ($('.sorting, .p-show').length) {
        $('.sorting, .p-show').niceSelect();
    }

    $('.product-thumbs-track .pt').on('click', function(){
        $('.product-thumbs-track .pt').removeClass('active');
        $(this).addClass('active');
        var imgurl = $(this).data('imgbigurl');
        var bigImg = $('.product-big-img').attr('src');
        if(imgurl != bigImg) {
            $('.product-big-img').attr({src: imgurl});
            $('.zoomImg').attr({src: imgurl});
        }
    });

    if ($('.product-pic-zoom').length) {
        $('.product-pic-zoom').zoom();
    }

    var proQty = $('.pro-qty');
    proQty.prepend('<span class="dec qtybtn">-</span>');
    proQty.append('<span class="inc qtybtn">+</span>');
    proQty.on('click', '.qtybtn', function () {
        var $button = $(this);
        var oldValue = $button.parent().find('input').val();
        if ($button.hasClass('inc')) {
            var newVal = parseFloat(oldValue) + 1;
        } else {
            if (oldValue > 0) {
                var newVal = parseFloat(oldValue) - 1;
            } else {
                newVal = 0;
            }
        }
        $button.parent().find('input').val(newVal);
    });


    // =================================================================
    // =========== LOGIC GIỎ HÀNG (AJAX) BẮT ĐẦU TỪ ĐÂY ===============
    // (Dùng jQuery cho đồng bộ với theme)
    // =================================================================

    /*----------------------------------------------------
     1. Thiết lập CSRF Token cho tất cả request (bảo mật)
    ----------------------------------------------------*/
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    /*----------------------------------------------------
     2. Hàm chung: Cập nhật "bong bóng" số lượng giỏ hàng
    ----------------------------------------------------*/
    function updateCartCount(newQuantity) {
        var cartCountElement = $('#cart-item-count');
        cartCountElement.text(newQuantity);

        if (newQuantity > 0) {
            cartCountElement.addClass('show');
            // Sửa lại class 'show' nếu nó không hoạt động, ví dụ:
            // cartCountElement.css('display', 'flex');
        } else {
            cartCountElement.removeClass('show');
            // cartCountElement.css('display', 'none');
        }
    }

    /*----------------------------------------------------
     3. Xử lý sự kiện click nút "Thêm vào giỏ hàng"
    ----------------------------------------------------*/
    $(document).on('click', '.btn-add-to-cart', function(event) {
        event.preventDefault();
        var productId = $(this).data('product-id');
        var url = '/cart/add/' + productId;

        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json',
            success: function(data) {
                updateCartCount(data.totalQuantity);
                alert('Đã thêm sản phẩm vào giỏ hàng!');
            },
            error: function(xhr, status, error) {
                console.error('Lỗi khi thêm vào giỏ:', error);
                alert('Có lỗi xảy ra, không thể thêm sản phẩm.');
            }
        });
    });

    /*----------------------------------------------------
     4. Xử lý sự kiện click nút "Mua ngay"
    ----------------------------------------------------*/
    $(document).on('click', '.btn-buy-now', function(event) {
        event.preventDefault();
        var productId = $(this).data('product-id');
        var url = '/cart/add/' + productId;

        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json',
            success: function(data) {
                updateCartCount(data.totalQuantity);
                window.location.href = '/checkout'; // Chuyển đến trang thanh toán
            },
            error: function(xhr, status, error) {
                console.error('Lỗi khi thêm vào giỏ:', error);
                alert('Có lỗi xảy ra, không thể thêm sản phẩm.');
            }
        });
    });

    /*----------------------------------------------------
     5. (MỚI) Xử lý sự kiện click nút "Xóa" (trang giỏ hàng)
    ----------------------------------------------------*/
    $(document).on('click', '.btn-remove-cart', function(event) {
        event.preventDefault();

        if (!confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
            return;
        }

        var productId = $(this).data('product-id');
        var url = '/cart/remove/' + productId;
        var row = $('#product-row-' + productId); // Lấy dòng (tr) của sản phẩm

        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json',
            success: function(data) {
                // 1. Cập nhật icon "bong bóng"
                updateCartCount(data.totalQuantity);

                // 2. Xóa dòng khỏi bảng
                row.css('opacity', '0');
                setTimeout(function() {
                    row.remove();

                    // 3. Cập nhật tổng tiền hoặc hiển thị giỏ hàng rỗng
                    if (data.cartEmpty) {
                        $('#cart-container').html(
                            '<div style="text-align: center;">' +
                            '<p>Chưa có sản phẩm nào trong giỏ hàng.</p>' +
                            '<a href="/" class="btn btn-primary" style="background: var(--primary-color); color: white; text-decoration: none;">Tiếp tục mua sắm</a>' +
                            '</div>'
                        );
                    } else {
                        $('#cart-total-price').text(data.totalPriceFormatted);
                    }
                }, 300); // Xóa sau 0.3 giây
            },
            error: function(xhr, status, error) {
                console.error('Lỗi khi xóa sản phẩm:', error);
                alert('Có lỗi xảy ra, không thể xóa sản phẩm.');
            }
        });
    });

    /*----------------------------------------------------
     6. (MỚI) Xử lý sự kiện "Cập nhật số lượng" (trang giỏ hàng)
    ----------------------------------------------------*/
    $(document).on('change', '.cart-quantity-input', function(event) { // 'change' xảy ra khi đổi số
        var input = $(this);
        var productId = input.data('product-id');
        var quantity = input.val();
        var url = '/cart/update/' + productId;

        if (quantity < 1) { // Ngăn số lượng < 1
            input.val(1);
            quantity = 1;
        }

        $.ajax({
            type: 'POST',
            url: url,
            dataType: 'json',
            data: {
                quantity: quantity // Gửi số lượng mới lên
            },
            success: function(data) {
                // 1. Cập nhật icon "bong bóng"
                updateCartCount(data.totalQuantity);

                // 2. Cập nhật tổng tiền của riêng món hàng này
                $('#item-total-' + productId).text(data.itemTotalPriceFormatted);

                // 3. Cập nhật tổng tiền của toàn giỏ hàng
                $('#cart-total-price').text(data.totalPriceFormatted);
            },
            error: function(xhr, status, error) {
                console.error('Lỗi khi cập nhật số lượng:', error);
                alert('Có lỗi xảy ra, không thể cập nhật.');
            }
        });
    });


    /*----------------------------------------------------
     7. Cập nhật số lượng ban đầu khi tải trang
    ----------------------------------------------------*/
    var initialCount = parseInt($('#cart-item-count').text());
    if (isNaN(initialCount) || initialCount < 0) {
        initialCount = 0;
    }
    updateCartCount(initialCount);

})(jQuery);
