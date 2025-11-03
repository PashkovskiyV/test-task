jQuery(function ($) {
    function collectData() {
        let dataAttr = {
            action: 'load_more',
            page_number: $('#blog_wrap').data('page'),
            post_type: $('#blog_wrap').data('post'),
            post_cat :$('.button-item.active').data('cat')
        }
        return dataAttr;
    }

    function ajaxLoadMore(attr) {
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: attr,

            success: function (response) {
                console.log(attr);
                if (response.data.found_posts > 0) {
                    if (response.data.max_num_pages > response.data.page_num) {
                        $('#blog_wrap').data('page', response.data.page_num + 1);
                        $('.load-more').show();
                    } else {
                        $('#blog_wrap').data('page', response.data.page_num + 1);
                        $('.load-more').hide();
                    }
                    $('#blog_wrap').data('max-pages', response.data.max_num_pages);

                    if (response.data.page_num > 1) {
                        $('#blog-result').append(response.data.posts);
                    } else {
                        $('#blog-result').html(response.data.posts);
                    }

                }
            }
        });
    }


    $('.button-item').on('click', function () {
        const slug = $(this).data('cat') || '';

        $('.button-item').removeClass('active');
        $(this).addClass('active');


        const url = new URL(window.location.href);
        if (slug) {
            url.searchParams.set('category', slug);
        } else {
            url.searchParams.delete('category');
        }
        window.history.pushState({}, '', url);

        $('#blog_wrap').data('page', 1);


        ajaxLoadMore(collectData());
    });

    if ($('.all-blogs').length > 0) {
        console.log('test123451');
        ajaxLoadMore(collectData());

        $('.link-btn').on('click', function (e) {
            e.preventDefault();
            ajaxLoadMore(collectData());
        });
    }
}); 