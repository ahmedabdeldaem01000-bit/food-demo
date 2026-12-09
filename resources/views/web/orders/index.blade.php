@extends('web.app')

@section('title', __('ui.orders.title') . ' | Foodify')

@section('content')
    <div class="page-container">
        <div class="mb-8">
            <p class="eyebrow">{{ __('ui.orders.eyebrow') }}</p>
            <h1 class="section-heading mt-2">{{ __('ui.orders.title') }}</h1>
            <p class="section-copy">{{ __('ui.orders.description') }}</p>
        </div>

        @if($orders->isEmpty())
            <div class="surface flex flex-col items-center px-6 py-14 text-center">
                <span class="text-4xl text-[#245a38]" aria-hidden="true">▤</span>
                <h2 class="mt-4 text-xl font-bold text-slate-900">{{ __('ui.orders.empty_title') }}</h2>
                <p class="mt-2 max-w-sm text-sm leading-6 text-slate-500">{{ __('ui.orders.empty_copy') }}</p>
                <a href="{{ route('category.index') }}" class="btn-primary mt-6">{{ __('ui.orders.browse') }}</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($orders as $order)
                    <section class="surface overflow-hidden" aria-labelledby="order-{{ $order->id }}">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e7ebe5] bg-[#fbfcfa] px-5 py-4 sm:px-6">
                            <div>
                                <h2 id="order-{{ $order->id }}" class="font-bold text-slate-900">{{ __('ui.orders.order_number') }} #{{ $order->id }}</h2>
                                <p class="mt-1 text-sm text-slate-500">{{ __('ui.orders.placed', ['date' => $order->created_at->locale(app()->getLocale())->translatedFormat('j M Y')]) }}</p>
                            </div>
                            <span class="inline-flex rounded-full bg-[#edf4e9] px-3 py-1.5 text-xs font-bold capitalize text-[#245a38]">
                                {{ str_replace('_', ' ', $order->status) }}
                            </span>
                        </div>

                        <div class="divide-y divide-[#f0f2ee] px-5 sm:px-6">
                            @foreach($order->items as $item)
                                <div class="flex items-center gap-4 py-4">
                                    @if($item->product)
                                        <a href="{{ route('product.show', $item->product) }}" class="shrink-0">
                                            <img
                                                src="{{ $item->product->image_url }}"
                                                srcset="{{ $item->product->image_srcset }}"
                                                sizes="64px"
                                                alt="{{ $item->product->display_name }}"
                                                class="h-16 w-16 rounded-xl object-cover"
                                                loading="lazy"
                                                decoding="async"
                                                width="64"
                                                height="64"
                                            >
                                        </a>
                                    @else
                                        <div class="h-16 w-16 shrink-0 rounded-xl bg-[#f2f5f0]" aria-hidden="true"></div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-semibold text-slate-900">{{ $item->product?->display_name ?? __('ui.orders.item_unavailable') }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ __('ui.orders.quantity', ['count' => $item->quantity]) }}</p>
                                    </div>
                                    @if($item->product)
                                        <form action="{{ route('cart.add', $item->product->id) }}" method="POST" data-async-form="cart">
                                            @csrf
                                            <button type="submit" class="btn-secondary min-h-9 px-3 py-1.5 text-xs">{{ __('ui.orders.add_again') }}</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between gap-4 border-t border-[#e7ebe5] px-5 py-4 text-sm sm:px-6">
                            <span class="font-medium text-slate-500">{{ __('ui.orders.total') }}</span>
                            <span class="font-bold text-slate-900">{{ number_format((float) $order->amount, 2) }} {{ strtoupper($order->currency) }}</span>
                        </div>
                    </section>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
