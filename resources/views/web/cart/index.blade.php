@extends('web.app')

@section('title', __('ui.cart.title') . ' | Foodify')

@section('content')
    <div class="page-container cart-page">
        <header class="cart-intro">
            <div class="cart-intro__copy">
                <p class="eyebrow">{{ __('ui.cart.eyebrow') }}</p>
                <h1>{{ __('ui.cart.headline') }}</h1>
                <p>{{ __('ui.cart.description') }}</p>
            </div>
            <div class="cart-intro__art" aria-hidden="true">
                <span class="cart-intro__spark cart-intro__spark--one">✳</span>
                <span class="cart-intro__plate"><span>F.</span></span>
                <span class="cart-intro__spark cart-intro__spark--two">✦</span>
                <small>{{ __('ui.cart.empty_bag') }}</small>
            </div>
        </header>

        @if($cart->isEmpty())
            <section class="cart-empty" aria-labelledby="cart-empty-heading">
                <div class="cart-empty__art" aria-hidden="true">
                    <span class="cart-empty__plate">♡</span>
                    <span class="cart-empty__spark cart-empty__spark--one">✳</span>
                    <span class="cart-empty__spark cart-empty__spark--two">✦</span>
                </div>
                <div class="cart-empty__copy">
                    <p class="eyebrow">{{ __('ui.cart.eyebrow') }}</p>
                    <h2 id="cart-empty-heading">{{ __('ui.cart.empty_title') }}</h2>
                    <p>{{ __('ui.cart.empty_copy') }}</p>
                    <a href="{{ route('category.index') }}" class="button button--primary">{{ __('ui.cart.explore') }} <span aria-hidden="true">↗</span></a>
                </div>
            </section>
        @else
            <div class="cart-layout">
                <section class="cart-items-panel" aria-labelledby="cart-items-heading">
                    <div class="cart-items-panel__heading">
                        <div>
                            <p class="eyebrow">{{ __('ui.cart.shortlist') }}</p>
                            <h2 id="cart-items-heading">{{ __('ui.cart.in_bag') }} <span><span data-cart-items-count>{{ $cart->sum('quantity') }}</span> items</span></h2>
                        </div>
                        <a href="{{ route('category.index') }}" class="cart-continue-link">{{ __('ui.cart.add_more') }}</a>
                    </div>

                    <div class="cart-items-list">
                        @foreach($cart as $item)
                            <article class="cart-line" data-cart-item="{{ $item->product->id }}">
                                <a href="{{ route('product.show', $item->product) }}" class="cart-line__image">
                                    <img src="{{ $item->product->image_url }}" srcset="{{ $item->product->image_srcset }}" sizes="104px" alt="{{ $item->product->display_name }}" loading="lazy" decoding="async" width="104" height="104">
                                    @if($item->product->category)
                                        <span>{{ $item->product->category->display_name }}</span>
                                    @endif
                                </a>

                                <div class="cart-line__details">
                                    <div class="cart-line__title-row">
                                        <div>
                                            <p class="cart-line__eyebrow">{{ __('ui.cart.picked') }}</p>
                                            <a href="{{ route('product.show', $item->product) }}" class="cart-line__title">{{ $item->product->display_name }}</a>
                                        </div>
                                        <form action="{{ route('cart.remove', $item->product->id) }}" method="POST" data-async-form="cart-remove" data-confirm="{{ __('ui.cart.remove_confirm') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cart-remove-button" aria-label="Remove {{ $item->product->display_name }} from cart" title="{{ __('ui.common.remove') }}">×</button>
                                        </form>
                                    </div>
                                    <p class="cart-line__unit-price">{{ number_format((float) $item->product->price, 2) }} EGP <span>{{ __('ui.common.per_item') }}</span></p>
                                    <div class="cart-line__bottom">
                                        <div class="cart-quantity" aria-label="{{ __('ui.cart.quantity_controls') }}">
                                            <form action="{{ route('cart.decrease', $item->product->id) }}" method="POST" data-async-form="cart-adjust">
                                                @csrf
                                                <button type="submit" aria-label="Decrease {{ $item->product->display_name }} quantity" class="cart-quantity__button">−</button>
                                            </form>
                                            <span class="cart-quantity__value" aria-label="{{ __('ui.common.quantity') }}" data-cart-quantity>{{ $item->quantity }}</span>
                                            <form action="{{ route('cart.increase', $item->product->id) }}" method="POST" data-async-form="cart-adjust">
                                                @csrf
                                                <button type="submit" aria-label="Increase {{ $item->product->display_name }} quantity" class="cart-quantity__button">+</button>
                                            </form>
                                        </div>
                                        <strong class="cart-line__total" data-item-total>{{ number_format((float) ($item->product->price * $item->quantity), 2) }} EGP</strong>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="cart-items-panel__footer">
                        <span class="cart-footer-mark" aria-hidden="true">✳</span>
                        <p>{{ __('ui.cart.good_choice') }}</p>
                    </div>
                </section>

                <aside class="cart-summary" aria-labelledby="order-summary">
                    <div class="cart-summary__top">
                        <p class="eyebrow">{{ __('ui.cart.almost') }}</p>
                        <h2 id="order-summary">{{ __('ui.cart.summary') }}</h2>
                        <span class="cart-summary__count"><span data-cart-summary-count>{{ $cart->sum('quantity') }}</span> items in your bag</span>
                    </div>

                    <div class="cart-summary__rows">
                        <div><span>{{ __('ui.cart.subtotal') }}</span><strong data-cart-subtotal>{{ number_format((float) $total, 2) }} EGP</strong></div>
                        @if($discount)
                            <div class="cart-summary__discount" data-cart-discount-row><span>Discount ({{ $discount->code }})</span><strong data-cart-discount>−{{ number_format((float) $discountAmount, 2) }} EGP</strong></div>
                        @endif
                        <div><span>{{ __('ui.cart.delivery') }}</span><strong>{{ number_format((float) $deliveryFee, 2) }} EGP</strong></div>
                    </div>

                    <div class="cart-summary__total">
                        <span>{{ __('ui.cart.total') }}</span>
                        <strong data-cart-total>{{ number_format((float) $orderTotal, 2) }} <small>EGP</small></strong>
                    </div>

                    @if($discount)
                        <form action="{{ route('discount.remove') }}" method="POST" class="cart-discount-remove" data-cart-discount-remove>
                            @csrf
                            @method('DELETE')
                            <span>Discount code <b>{{ $discount->code }}</b> applied</span>
                            <button type="submit">{{ __('ui.common.remove') }}</button>
                        </form>
                    @endif

                    <form action="{{ route('discount.apply') }}" method="POST" class="cart-discount-form" data-cart-discount-form @if($discount) hidden @endif>
                        @csrf
                        <label for="discount_code">{{ __('ui.cart.treat') }}</label>
                        <div class="cart-discount-form__field">
                            <input id="discount_code" name="discount_code" type="text" maxlength="64" value="{{ old('discount_code', request()->query('discount_code')) }}" autocomplete="off" placeholder="{{ __('ui.cart.promo_placeholder') }}">
                            <button type="submit" class="btn-secondary">{{ __('ui.common.apply') }}</button>
                        </div>
                        @error('discount_code')
                            <p class="cart-discount-form__error" role="alert">{{ $message }}</p>
                        @enderror
                    </form>

                    <form action="{{ route('paypal.createPayment') }}" method="POST" class="cart-checkout" data-async-form="checkout">
                        @csrf
                        <button type="submit" class="button button--primary cart-checkout__button">
                            {{ __('ui.cart.continue_paypal') }} <span aria-hidden="true">↗</span>
                        </button>
                    </form>
                    <p class="cart-summary__secure"><span aria-hidden="true">▣</span> {{ __('ui.cart.secure_paypal') }}</p>
                    <a href="{{ route('category.index') }}" class="cart-summary__continue">{{ __('ui.cart.continue_browsing') }} <span aria-hidden="true">→</span></a>
                </aside>
            </div>
        @endif
    </div>
@endsection
