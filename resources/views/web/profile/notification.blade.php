@extends('web.app')

@section('title', __('ui.notifications.title') . ' | Foodify')

@section('content')
    <div class="page-container max-w-4xl">

        {{-- Page Header --}}
        <div class="mb-8">
            <p class="eyebrow">{{ __('ui.notifications.eyebrow') }}</p>
            <h1 class="section-heading mt-2">{{ __('ui.notifications.title') }}</h1>
            <p class="section-copy">
                {{ __('ui.notifications.description') }}
            </p>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div
                role="status"
                class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
            >
                {{ session('success') }}
            </div>
        @endif

        {{-- Empty State --}}
        @if ($notifications->isEmpty())
            <div class="surface px-6 py-12 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        class="h-7 w-7"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0v1a3 3 0 0 1-6 0v-1"
                        />
                    </svg>
                </div>

                <h2 class="font-semibold text-slate-900">
                    {{ __('ui.notifications.caught_up') }}
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    {{ __('ui.notifications.empty') }}
                </p>
            </div>

        @else

            {{-- Top Actions --}}
            <div class="mb-5 flex flex-wrap items-center justify-end gap-3">

                {{-- Mark All as Read --}}
                <form
                    action="{{ route('notifications.read-all') }}"
                    method="POST"
                >
                    @csrf

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#245a38] px-4 py-3 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-[#19452b] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#245a38] focus:ring-offset-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m5 12 4 4L19 6"
                            />
                        </svg>

                        {{ __('ui.common.mark_all') }}
                    </button>
                </form>

                {{-- Delete All --}}
                <form
                    action="{{ route('notifications.delete-all') }}"
                    method="POST"
                    onsubmit="return confirm('{{ __('ui.notifications.delete_all_confirm') }}');"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-semibold text-red-600 shadow-sm transition duration-200 hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="h-4 w-4"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"
                            />
                        </svg>

                        {{ __('ui.common.delete_all') }}
                    </button>
                </form>

            </div>

            {{-- Notifications List --}}
            <div class="space-y-3">

                @foreach ($notifications as $notification)

                    @php
                        $isRead = in_array(
                            (string) $notification->getKey(),
                            $readIds,
                            true
                        );
                        $notificationBody = (string) ($notification->body ?? __('ui.notifications.empty'));
                        $orderNumber = preg_match('/#([A-Za-z0-9_-]+)/', $notificationBody, $matches) ? $matches[1] : null;
                        $notificationTitle = match ($notification->type ?? 'general') {
                            'order' => __('ui.notifications.order_placed'),
                            'order_status' => __('ui.notifications.order_status'),
                            default => $notification->title ?? __('ui.notifications.notification'),
                        };
                        $notificationTypeValue = $notification->type ?? 'general';
                        if ($notificationTypeValue === 'order' && $orderNumber !== null) {
                            $notificationBody = __('ui.notifications.order_placed_body', ['order' => $orderNumber]);
                        } elseif ($notificationTypeValue === 'order_status' && $orderNumber !== null) {
                            $notificationBody = __('ui.notifications.order_status_body', ['order' => $orderNumber]);
                        }
                        $notificationTypeKey = 'ui.notifications.types.' . ($notification->type ?: 'general');
                        $notificationType = __($notificationTypeKey);
                        if ($notificationType === $notificationTypeKey) {
                            $notificationType = str_replace('_', ' ', (string) $notification->type);
                        }
                    @endphp

                    <article
                        class="surface flex gap-4 rounded-2xl p-4 transition duration-200 hover:shadow-sm sm:p-5"
                    >
                        {{-- Notification Image --}}
                        <img
                            src="{{ $notification->image
                                ? asset('storage/' . $notification->image)
                                : asset('images/image1.jpg') }}"
                            alt=""
                            class="h-14 w-14 shrink-0 rounded-xl object-cover"
                            loading="lazy"
                        >

                        {{-- Notification Content --}}
                        <div class="min-w-0 flex-1">

                            {{-- Title, Status and Date --}}
                            <div class="flex flex-wrap items-start justify-between gap-3">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span class="font-semibold text-slate-900">
                                        {{ $notificationTitle }}
                                    </span>

                                    @if ($isRead)
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-500">
                                            {{ __('ui.common.read') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-[#245a38]">
                                            <span class="h-1.5 w-1.5 rounded-full bg-[#245a38]"></span>
                                            {{ __('ui.common.new') }}
                                        </span>
                                    @endif

                                </div>

                                <time
                                    datetime="{{ $notification->created_at->toIso8601String() }}"
                                    class="shrink-0 text-xs text-slate-500"
                                >
                                    {{ $notification->created_at->format('M j, Y · g:i A') }}
                                </time>

                            </div>

                            {{-- Body --}}
                            <p class="mt-2 text-sm leading-6 text-slate-800">
                                {{ $notificationBody }}
                            </p>

                            {{-- Description --}}
                            @if ($notification->description)
                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    {{ $notification->description }}
                                </p>
                            @endif

                            {{-- Product Link --}}
                            @if ($notification->product_id)
                                <a
                                    href="{{ route('product.show', $notification->product_id) }}"
                                    class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-[#245a38] hover:underline"
                                >
                                    {{ __('ui.common.view_item') }}

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        class="h-4 w-4"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M7 17 17 7M7 7h10v10"
                                        />
                                    </svg>
                                </a>
                            @endif

                            {{-- Discount Links --}}
                            @if ($notification->discount_id)
                                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2">

                                    <a
                                        href="{{ route('profile.profilePage') }}#my-coupons"
                                        class="text-sm font-semibold text-[#245a38] hover:underline"
                                    >
                                        {{ __('ui.common.view_coupons') }}
                                    </a>

                                    <a
                                        href="{{ route('get-cart.index') }}"
                                        class="text-sm font-semibold text-[#245a38] hover:underline"
                                    >
                                        {{ __('ui.common.go_cart') }}
                                    </a>

                                </div>
                            @endif

                            {{-- Action Buttons --}}
                            <div class="mt-4 flex flex-wrap items-center gap-2">

                                {{-- Mark as Read --}}
                                @unless ($isRead)
                                    <form
                                        action="{{ route('notifications.read', $notification->getKey()) }}"
                                        method="POST"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-2 rounded-lg border border-[#245a38]/20 bg-[#245a38]/5 px-3.5 py-2 text-xs font-semibold text-[#245a38] transition duration-200 hover:border-[#245a38] hover:bg-[#245a38] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#245a38] focus:ring-offset-2"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                class="h-4 w-4"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="m5 12 4 4L19 6"
                                                />
                                            </svg>

                                            {{ __('ui.common.mark_read') }}
                                        </button>
                                    </form>
                                @endunless

                                {{-- Delete Notification --}}
                                <form
                                    action="{{ route('notifications.delete', $notification->getKey()) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this notification?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-xs font-semibold text-red-600 transition duration-200 hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            class="h-4 w-4"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 10v6m4-6v6"
                                            />
                                        </svg>

                                        {{ __('ui.common.delete') }}
                                    </button>
                                </form>

                            </div>

                        </div>
                    </article>

                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>

        @endif

    </div>
@endsection