@php
    if (!defined('ABSPATH')) exit;
    global $product;
@endphp

@if($product instanceof \WC_Product && comments_open())
<div id="reviews" class="woocommerce-Reviews sp-reviews-section">
    <div id="comments">
        <h3 class="woocommerce-Reviews-title sp-reviews-title">
            @php $count = absint($product->get_review_count()); @endphp

            @if($count && wc_review_ratings_enabled())
                @php
                    $reviews_title = sprintf(
                        _n('%1$s review for %2$s', '%1$s reviews for %2$s', $count, 'woocommerce'),
                        number_format_i18n($count),
                        '<span>' . esc_html(get_the_title()) . '</span>'
                    );

                    $allowed_title_tags = ['span' => ['class' => [], 'id' => []]];
                @endphp
                {!! wp_kses(
                    apply_filters('woocommerce_reviews_title', $reviews_title, $count, $product),
                    $allowed_title_tags
                ) !!}
            @else
                {{ esc_html__('Reviews', 'woocommerce') }}
            @endif
        </h3>

        @if(have_comments())
            <ol class="commentlist sp-commentlist">
                @php
                    wp_list_comments(apply_filters('woocommerce_product_review_list_args', [
                        'callback' => 'woocommerce_comments',
                    ]));
                @endphp
            </ol>

            @if(get_comment_pages_count() > 1 && get_option('page_comments'))
                <nav class="woocommerce-pagination">
                    @php
                        paginate_comments_links(apply_filters('woocommerce_comment_pagination_args', [
                            'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
                            'next_text' => is_rtl() ? '&larr;' : '&rarr;',
                            'type'      => 'list',
                        ]));
                    @endphp
                </nav>
            @endif
        @else
            <p class="woocommerce-noreviews sp-no-reviews">
                {{ esc_html__('There are no reviews yet.', 'woocommerce') }}
            </p>
        @endif
    </div>

    @php
        $current_user_id     = absint(get_current_user_id());
        $product_id          = absint($product->get_id());
        $can_review          = is_user_logged_in();

        $user_review = null;
        $pending_user_review = null;
        if ($current_user_id) {
            $approved_user_comments = get_comments([
                'user_id' => $current_user_id,
                'post_id' => $product_id,
                'status'  => 'approve',
                'type'    => 'review',
            ]);

            if (!empty($approved_user_comments)) {
                $user_review = $approved_user_comments[0];
            } else {
                $pending_user_comments = get_comments([
                    'user_id' => $current_user_id,
                    'post_id' => $product_id,
                    'status'  => 'hold',
                    'type'    => 'review',
                ]);

                if (!empty($pending_user_comments)) {
                    $pending_user_review = $pending_user_comments[0];
                }
            }
        }
    @endphp

    @if($user_review)
        <div id="review_form_wrapper" class="sp-review-form-wrap">
            <div id="review_form">
                <span id="reply-title" class="comment-reply-title">
                    {{ esc_html__('Edit your review', 'woocommerce') }}
                </span>
                <form action="{{ esc_url(admin_url('admin-post.php')) }}" method="post" id="commentform" class="comment-form">
                    <input type="hidden" name="action" value="sp_update_review">
                    <input type="hidden" name="comment_id" value="{{ $user_review->comment_ID }}">
                    {!! wp_nonce_field('update_review_' . $user_review->comment_ID, '_wpnonce', true, false) !!}

                    @php
                        $current_rating = get_comment_meta($user_review->comment_ID, 'rating', true);
                    @endphp

                    @if(wc_review_ratings_enabled())
                        <div class="comment-form-rating">
                            <label for="rating">{{ esc_html__('Your rating', 'woocommerce') }} <span class="required" aria-hidden="true">*</span></label>
                            <select name="rating" id="rating" required aria-required="true">
                                <option value="">{{ esc_html__('Rate&hellip;', 'woocommerce') }}</option>
                                <option value="5" {{ $current_rating == 5 ? 'selected' : '' }}>{{ esc_html__('Perfect', 'woocommerce') }}</option>
                                <option value="4" {{ $current_rating == 4 ? 'selected' : '' }}>{{ esc_html__('Good', 'woocommerce') }}</option>
                                <option value="3" {{ $current_rating == 3 ? 'selected' : '' }}>{{ esc_html__('Average', 'woocommerce') }}</option>
                                <option value="2" {{ $current_rating == 2 ? 'selected' : '' }}>{{ esc_html__('Not that bad', 'woocommerce') }}</option>
                                <option value="1" {{ $current_rating == 1 ? 'selected' : '' }}>{{ esc_html__('Very poor', 'woocommerce') }}</option>
                            </select>
                        </div>
                    @endif

                    <p class="comment-form-comment">
                        <label for="comment">{{ esc_html__('Your review', 'woocommerce') }} <span class="required" aria-hidden="true">*</span></label>
                        <textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required aria-required="true">{{ $user_review->comment_content }}</textarea>
                    </p>

                    <div class="form-submit" style="display: flex; gap: 20px; align-items: center; margin-top: 16px;">
                        <input name="submit" type="submit" id="submit" class="submit" value="Update Review">
                        <a href="{{ esc_url(wp_nonce_url(admin_url('admin-post.php?action=sp_delete_review&comment_id=' . $user_review->comment_ID), 'delete_review_' . $user_review->comment_ID)) }}" 
                           onclick="return confirm('Are you sure you want to delete your review?');"
                           style="color: #c45a7a; font-size: 10px; text-transform: uppercase; font-weight: 500; letter-spacing: 0.1em; text-decoration: none;">
                            Delete Review
                        </a>
                    </div>
                </form>
            </div>
        </div>
    @elseif($pending_user_review)
        <div id="review_form_wrapper" class="sp-review-form-wrap">
            <div class="rounded-[28px] border border-[#f0d6df] bg-[#fff8f6] p-6 md:p-8">
                <span id="reply-title" class="comment-reply-title">
                    {{ esc_html__('Review pending approval', 'woocommerce') }}
                </span>
                <p class="mt-4 font-dm text-[14px] leading-7 text-[#6f5963]">
                    Your review has been submitted and is waiting for approval. It will only appear on this product page after you approve it from the dashboard.
                </p>
            </div>
        </div>
    @elseif($can_review)
        <div id="review_form_wrapper" class="sp-review-form-wrap">
            <div id="review_form">
                @php
                    $commenter           = wp_get_current_commenter();
                    $name_email_required = (bool) get_option('require_name_email', 1);

                    // Sanitize commenter values — never trust these directly
                    $author_value = sanitize_text_field($commenter['comment_author'] ?? '');
                    $email_value  = sanitize_email($commenter['comment_author_email'] ?? '');

                    $fields = [];

                    // Name field
                    $fields['author'] =
                        '<p class="comment-form-author">' .
                        '<label for="author">' . esc_html__('Name', 'woocommerce') .
                        ($name_email_required ? '&nbsp;<span class="required" aria-hidden="true">*</span>' : '') .
                        '</label>' .
                        '<input id="author" name="author" type="text"' .
                        ' value="' . esc_attr($author_value) . '"' .
                        ' maxlength="245"' .
                        ' autocomplete="name"' .
                        ($name_email_required ? ' required aria-required="true"' : '') .
                        ' />' .
                        '</p>';

                    // Email field
                    $fields['email'] =
                        '<p class="comment-form-email">' .
                        '<label for="email">' . esc_html__('Email', 'woocommerce') .
                        ($name_email_required ? '&nbsp;<span class="required" aria-hidden="true">*</span>' : '') .
                        '</label>' .
                        '<input id="email" name="email" type="email"' .
                        ' value="' . esc_attr($email_value) . '"' .
                        ' maxlength="100"' .
                        ' autocomplete="email"' .
                        ($name_email_required ? ' required aria-required="true"' : '') .
                        ' />' .
                        '</p>';

                    $comment_field = '';

                    // Star rating — only safe integer values 1–5 allowed
                    if (wc_review_ratings_enabled()) {
                        $rating_required = wc_review_ratings_required();
                        $comment_field .=
                            '<div class="comment-form-rating">' .
                            '<label for="rating">' . esc_html__('Your rating', 'woocommerce') .
                            ($rating_required ? '&nbsp;<span class="required" aria-hidden="true">*</span>' : '') .
                            '</label>' .
                            '<select name="rating" id="rating"' .
                            ($rating_required ? ' required aria-required="true"' : '') . '>' .
                            '<option value="">'  . esc_html__('Rate&hellip;', 'woocommerce')    . '</option>' .
                            '<option value="5">' . esc_html__('Perfect', 'woocommerce')         . '</option>' .
                            '<option value="4">' . esc_html__('Good', 'woocommerce')            . '</option>' .
                            '<option value="3">' . esc_html__('Average', 'woocommerce')         . '</option>' .
                            '<option value="2">' . esc_html__('Not that bad', 'woocommerce')    . '</option>' .
                            '<option value="1">' . esc_html__('Very poor', 'woocommerce')       . '</option>' .
                            '</select>' .
                            '</div>';
                    }

                    // Review textarea — no raw HTML allowed in output
                    $comment_field .=
                        '<p class="comment-form-comment">' .
                        '<label for="comment">' . esc_html__('Your review', 'woocommerce') .
                        '&nbsp;<span class="required" aria-hidden="true">*</span>' .
                        '</label>' .
                        '<textarea id="comment" name="comment" cols="45" rows="8"' .
                        ' maxlength="65525"' .
                        ' required aria-required="true"' .
                        '></textarea>' .
                        '</p>';

                    $comment_form = [
                        'title_reply'         => have_comments()
                                                    ? esc_html__('Add a review', 'woocommerce')
                                                    : sprintf(
                                                        esc_html__('Be the first to review &ldquo;%s&rdquo;', 'woocommerce'),
                                                        esc_html(get_the_title())
                                                      ),
                        'title_reply_to'      => esc_html__('Leave a Reply to %s', 'woocommerce'),
                        'title_reply_before'  => '<span id="reply-title" class="comment-reply-title">',
                        'title_reply_after'   => '</span>',
                        'comment_notes_after' => '',
                        'label_submit'        => esc_html__('Submit Review', 'woocommerce'),
                        'logged_in_as'        => '',
                        'comment_field'       => $comment_field,
                        'fields'              => $fields,
                    ];

                    comment_form(apply_filters('woocommerce_product_review_comment_form_args', $comment_form));
                @endphp
            </div>
        </div>
    @else
        <div class="sp-review-form-wrap">
            <div class="rounded-[28px] border border-[#f0d6df] bg-[#fff8f6] p-6 md:p-8">
                <span id="reply-title" class="comment-reply-title">
                    {{ esc_html__('Write a review', 'woocommerce') }}
                </span>
                <p class="mt-4 font-dm text-[14px] leading-7 text-[#6f5963]">
                    You can browse products and send enquiries without an account. To rate or review a product, please log in or sign up first.
                </p>
                <button type="button"
                        class="open-auth-modal sp-review-auth-trigger mt-6 inline-flex items-center justify-center rounded-full bg-[#e97c9d] px-6 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.2em] text-white transition-all duration-300 hover:bg-[#d86a8b] hover:shadow-[0_10px_24px_rgba(233,124,157,0.24)]">
                    Login / Sign Up for Review
                </button>
            </div>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var fallbackTimer = null;
    var loginCheckPromise = null;

    function showFallbackToast(title, message) {
        var toast = document.getElementById('sp-review-login-toast');

        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'sp-review-login-toast';
            toast.setAttribute('style', 'position:fixed;right:24px;bottom:24px;z-index:9999;max-width:320px;border-radius:18px;background:#2c1821;color:#fff;padding:16px 18px;box-shadow:0 18px 44px rgba(44,24,33,0.24);opacity:0;transform:translateY(16px);transition:opacity .3s ease, transform .3s ease;pointer-events:none;');
            document.body.appendChild(toast);
        }

        toast.innerHTML =
            '<div style="font-family:DM Sans,sans-serif;font-size:11px;font-weight:600;letter-spacing:.18em;text-transform:uppercase;color:#f6cad7;">' + title + '</div>' +
            '<div style="margin-top:6px;font-family:DM Sans,sans-serif;font-size:13px;line-height:1.7;color:#fff;">' + message + '</div>';

        clearTimeout(fallbackTimer);
        requestAnimationFrame(function () {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        });

        fallbackTimer = setTimeout(function () {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(16px)';
        }, 3200);
    }

    function showReviewLoginToast() {
        if (typeof window.spShowToast === 'function') {
            window.spShowToast('Login to give a review or rating for this product.', 'Login Required');
        } else {
            showFallbackToast('Login Required', 'Login to give a review or rating for this product.');
        }

        if (typeof window.gmsOpenAuthModal === 'function') {
            window.gmsOpenAuthModal();
        }
    }

    function showReviewValidationToast(message) {
        if (typeof window.spShowToast === 'function') {
            window.spShowToast(message);
        } else {
            showFallbackToast('Review Notice', message);
        }
    }

    function prepareReviewForms(scope) {
        (scope || document).querySelectorAll('#review_form_wrapper form').forEach(function (form) {
            form.setAttribute('novalidate', 'novalidate');
        });
    }

    function isValidEmailAddress(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function validateReviewForm(form) {
        if (!form) {
            return null;
        }

        var authorField = form.querySelector('input[name="author"]');
        if (authorField && authorField.hasAttribute('required') && !authorField.value.trim()) {
            return {
                field: authorField,
                message: 'Please enter your name before submitting the review.',
            };
        }

        var emailField = form.querySelector('input[name="email"]');
        if (emailField) {
            var emailValue = emailField.value.trim();

            if (emailField.hasAttribute('required') && !emailValue) {
                return {
                    field: emailField,
                    message: 'Please enter your email address before submitting the review.',
                };
            }

            if (emailValue && !isValidEmailAddress(emailValue)) {
                return {
                    field: emailField,
                    message: 'Please enter a valid email address.',
                };
            }
        }

        var ratingField = form.querySelector('select[name="rating"]');
        if (ratingField && ratingField.hasAttribute('required') && !ratingField.value) {
            return {
                field: ratingField,
                message: 'Please select a rating before submitting your review.',
            };
        }

        var commentField = form.querySelector('textarea[name="comment"]');
        if (commentField && commentField.hasAttribute('required') && !commentField.value.trim()) {
            return {
                field: commentField,
                message: 'Please enter your review before submitting.',
            };
        }

        return null;
    }

    function bindReviewAuthTriggers(scope) {
        (scope || document).querySelectorAll('.sp-review-auth-trigger').forEach(function (button) {
            if (button.dataset.gmsBound === '1') {
                return;
            }

            button.dataset.gmsBound = '1';
            button.addEventListener('click', function (event) {
                event.preventDefault();
                showReviewLoginToast();
            });
        });
    }

    function getReviewForm() {
        return document.querySelector('#review_form_wrapper form');
    }

    function getLoggedOutReviewMarkup() {
        return '' +
            '<div class="rounded-[28px] border border-[#f0d6df] bg-[#fff8f6] p-6 md:p-8">' +
                '<span id="reply-title" class="comment-reply-title">Write a review</span>' +
                '<p class="mt-4 font-dm text-[14px] leading-7 text-[#6f5963]">' +
                    'You can browse products and send enquiries without an account. To rate or review a product, please log in or sign up first.' +
                '</p>' +
                '<button type="button" class="open-auth-modal sp-review-auth-trigger mt-6 inline-flex items-center justify-center rounded-full bg-[#e97c9d] px-6 py-3 font-dm text-[11px] font-medium uppercase tracking-[0.2em] text-white transition-all duration-300 hover:bg-[#d86a8b] hover:shadow-[0_10px_24px_rgba(233,124,157,0.24)]">' +
                    'Login / Sign Up for Review' +
                '</button>' +
            '</div>';
    }

    function replaceReviewFormWithLoginPrompt() {
        var wrapper = document.getElementById('review_form_wrapper');
        if (!wrapper) {
            return;
        }

        wrapper.innerHTML = getLoggedOutReviewMarkup();
        bindReviewAuthTriggers(wrapper);
    }

    function checkLoginStatus() {
        if (typeof gms_auth_vars === 'undefined' || !gms_auth_vars.ajax_url || !gms_auth_vars.nonce) {
            return Promise.resolve(false);
        }

        if (loginCheckPromise) {
            return loginCheckPromise;
        }

        var payload = new FormData();
        payload.append('action', 'gms_check_login_status');
        payload.append('nonce', gms_auth_vars.nonce);

        loginCheckPromise = fetch(gms_auth_vars.ajax_url, { method: 'POST', body: payload })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                return !!(data && data.success && data.data && data.data.logged_in);
            })
            .catch(function () {
                return false;
            })
            .finally(function () {
                loginCheckPromise = null;
            });

        return loginCheckPromise;
    }

    function syncReviewState() {
        var reviewForm = getReviewForm();

        if (!reviewForm) {
            bindReviewAuthTriggers(document);
            return;
        }

        prepareReviewForms(reviewForm.parentNode || document);

        checkLoginStatus().then(function (loggedIn) {
            if (!loggedIn) {
                replaceReviewFormWithLoginPrompt();
            }
        });
    }

    document.addEventListener('submit', function (event) {
        var reviewForm = event.target.closest('#review_form_wrapper form');
        if (!reviewForm) {
            return;
        }

        var validationResult = validateReviewForm(reviewForm);
        if (validationResult) {
            event.preventDefault();

            if (validationResult.field && typeof validationResult.field.focus === 'function') {
                validationResult.field.focus();
            }

            showReviewValidationToast(validationResult.message);
            return;
        }

        if (reviewForm.dataset.gmsAuthValidated === '1' || reviewForm.dataset.gmsAuthChecking === '1') {
            return;
        }

        event.preventDefault();
        reviewForm.dataset.gmsAuthChecking = '1';

        var submitButton = reviewForm.querySelector('input[type="submit"], button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.classList.add('opacity-70');
        }

        checkLoginStatus()
            .then(function (loggedIn) {
                if (loggedIn) {
                    reviewForm.dataset.gmsAuthValidated = '1';
                    HTMLFormElement.prototype.submit.call(reviewForm);
                    return;
                }

                replaceReviewFormWithLoginPrompt();
                showReviewLoginToast();
            })
            .catch(function () {
                replaceReviewFormWithLoginPrompt();
                showReviewLoginToast();
            })
            .finally(function () {
                delete reviewForm.dataset.gmsAuthChecking;

                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.classList.remove('opacity-70');
                }
            });
    }, true);

    bindReviewAuthTriggers(document);
    prepareReviewForms(document);
    syncReviewState();

    window.addEventListener('focus', syncReviewState);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            syncReviewState();
        }
    });

    var url = new URL(window.location.href);
    if (url.searchParams.has('review_login_required')) {
        replaceReviewFormWithLoginPrompt();
        setTimeout(function () {
            showReviewLoginToast();
        }, 50);
        url.searchParams.delete('review_login_required');
        window.history.replaceState({}, document.title, url.toString());
    }
});
</script>
@endif
