@extends('web.app')

@section('title', 'Your cart | Foodify')

@section('content')
    <div class="page-container cart-page">
        <header class="cart-intro">
            <div class="cart-intro__copy">
                <p class="eyebrow">One step closer to delicious</p>
                <h1>Your bag, <em>your favourites.</em></h1>
                <p>Everything you picked, gathered in one happy place. Double-check your dishes and make them yours.</p>
            </div>
            <div class="cart-intro__art" aria-hidden="true">
                <span class="cart-intro__spark cart-intro__spark--one">✳</span>
                <span class="cart-intro__plate"><span>F.</span></span>
                <span class="cart-intro__spark cart-intro__spark--two">✦</span>
                <small>GOOD THINGS<br>ARE ON THE WAY</small>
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
                    <p class="eyebrow">A little space for something delicious</p>
                    <h2 id="cart-empty-heading">Your bag is waiting<br><em>for the good stuff.</em></h2>
                    <p>There are plenty of favourites to discover. Find a dish that makes your day and it will show up here.</p>
                    <a href="{{ route('category.index') }}" class="button button--primary">Explore the menu <span aria-hidden="true">↗</span></a>
                </div>
            </section>
        @else
            <div class="cart-layout">
                <section class="cart-items-panel" aria-labelledby="cart-items-heading">
                    <div class="cart-items-panel__heading">
                        <div>
                            <p class="eyebrow">Your delicious shortlist</p>
                            <h2 id="cart-items-heading">In your bag <span>{{ $cart->sum('quantity') }} items</span></h2>
                        </div>
                        <a href="{{ route('category.index') }}" class="cart-continue-link">+ Add something else</a>
                    </div>

                    <div class="cart-items-list">
                        @foreach($cart as $item)
                            <article class="cart-line" data-cart-item="{{ $item->product->id }}">
                                <a href="{{ route('product.show', $item->product) }}" class="cart-line__image">
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" loading="lazy" decoding="async">
                                    @if($item->product->category)
                                        <span>{{ $item->product->category->name }}</span>
                                    @endif
                                </a>

                                <div class="cart-line__details">
                                    <div class="cart-line__title-row">
                                        <div>
                                            <p class="cart-line__eyebrow">Freshly picked for you</p>
                                            <a href="{{ route('product.show', $item->product) }}" class="cart-line__title">{{ $item->product->name }}</a>
                                        </div>
                                        <form action="{{ route('cart.remove', $item->product->id) }}" method="POST" data-async-form="cart-remove" data-confirm="Remove this item from your cart?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cart-remove-button" aria-label="Remove {{ $item->product->name }} from cart" title="Remove item">×</button>
                                        </form>
                                    </div>
                                    <p class="cart-line__unit-price">{{ number_format((float) $item->product->price, 2) }} EGP <span>per item</span></p>
                                    <div class="cart-line__bottom">
                                        <div class="cart-quantity" aria-label="Quantity controls">
                                            <form action="{{ route('cart.decrease', $item->product->id) }}" method="POST" data-async-form="cart-adjust">
                                                @csrf
                                                <button type="submit" aria-label="Decrease {{ $item->product->name }} quantity" class="cart-quantity__button">−</button>
                                            </form>
                                            <span class="cart-quantity__value" aria-label="Quantity" data-cart-quantity>{{ $item->quantity }}</span>
                                            <form action="{{ route('cart.increase', $item->product->id) }}" method="POST" data-async-form="cart-adjust">
                                                @csrf
                                                <button type="submit" aria-label="Increase {{ $item->product->name }} quantity" class="cart-quantity__button">+</button>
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
                        <p>Good choice. Your food is prepared fresh when your order is confirmed.</p>
                    </div>
                </section>

                <aside class="cart-summary" aria-labelledby="order-summary">
                    <div class="cart-summary__top">
                        <p class="eyebrow">Almost time to eat</p>
                        <h2 id="order-summary">Order summary</h2>
                        <span class="cart-summary__count">{{ $cart->sum('quantity') }} items in your bag</span>
                    </div>

                    <div class="cart-summary__rows">
                        <div><span>Subtotal</span><strong data-cart-subtotal>{{ number_format((float) $total, 2) }} EGP</strong></div>
                        @if($discount)
                            <div class="cart-summary__discount"><span>Discount ({{ $discount->code }})</span><strong data-cart-discount>−{{ number_format((float) $discountAmount, 2) }} EGP</strong></div>
                        @endif
                        <div><span>Delivery</span><strong>{{ number_format((float) $deliveryFee, 2) }} EGP</strong></div>
                    </div>

                    <div class="cart-summary__total">
                        <span>Total to pay</span>
                        <strong data-cart-total>{{ number_format((float) $orderTotal, 2) }} <small>EGP</small></strong>
                    </div>

                    @if($discount)
                        <form action="{{ route('discount.remove') }}" method="POST" class="cart-discount-remove">
                            @csrf
                            @method('DELETE')
                            <span>Discount code <b>{{ $discount->code }}</b> applied</span>
                            <button type="submit">Remove</button>
                        </form>
                    @else
                        <form action="{{ route('discount.apply') }}" method="POST" class="cart-discount-form">
                            @csrf
                            <label for="discount_code">Have a little treat for later?</label>
                            <div class="cart-discount-form__field">
                                <input id="discount_code" name="discount_code" type="text" maxlength="64" value="{{ old('discount_code', request()->query('discount_code')) }}" autocomplete="off" placeholder="Enter promo code">
                                <button type="submit" class="btn-secondary">Apply</button>
                            </div>
                            @error('discount_code')
                                <p class="cart-discount-form__error" role="alert">{{ $message }}</p>
                            @enderror
                        </form>
                    @endif

                    <form action="{{ route('paypal.createPayment') }}" method="POST" class="cart-checkout" data-async-form="checkout">
                        @csrf
                        <button type="submit" class="button button--primary cart-checkout__button">
                            Continue to PayPal <span aria-hidden="true">↗</span>
                        </button>
                    </form>
                    <p class="cart-summary__secure"><span aria-hidden="true">▣</span> Secure payment handled by PayPal</p>
                    <a href="{{ route('category.index') }}" class="cart-summary__continue">Continue browsing <span aria-hidden="true">→</span></a>
                </aside>
            </div>
        @endif
    </div>
@endsection
