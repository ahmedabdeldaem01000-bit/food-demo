<?php

namespace App\Http\Controllers\web\Profile;

use App\Http\Controllers\Controller;
use App\Services\Cart\CartService;
use App\Services\DiscountService;
use App\Services\Orders\OrderHistoryService;
use App\Services\Profile\ProfileService;
use App\Services\Media\PublicImageStorage;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use Throwable;

class UserController extends Controller
{

    public function __construct(
        private readonly ProfileService $profileService,
        private readonly OrderHistoryService $orderHistoryService,
        private readonly CartService $cartService,
    ) {}

    public function profilePage(Request $request, DiscountService $discountService): View
    {
        $data = $request->user();
        $coupons = $discountService->availableCoupons();
        $cartCount = $this->cartService->countFor((int) $data->getKey());

        return view('web.profile.index', compact('data', 'coupons', 'cartCount'));
    }


    public function personalEditShow():View
    {
        return view('web.profile.update');
    }
    public function showOrders(Request $request): View
    {
        $orders = $this->orderHistoryService->paginateForUser($request->user());


        return view('web.orders.index', compact('orders'));
    }
    public function personalEdit(Request $request, PublicImageStorage $imageStorage): RedirectResponse
    {
        $avatar = config('media.images.avatar');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->getKey())],
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'address' => ['required', 'string', 'max:500'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:'.(int) $avatar['max_upload_kilobytes'],
                Rule::dimensions()
                    ->maxWidth((int) $avatar['max_upload_width'])
                    ->maxHeight((int) $avatar['max_upload_height']),
            ],
        ]);

        $photo = $request->file('photo');
        unset($data['photo']);

        $previousPhoto = $request->user()->photo;
        $newPhotoPath = $photo instanceof UploadedFile
            ? $imageStorage->store(
                $photo,
                'images/users',
                (int) $avatar['max_dimension'],
            )
            : null;

        if ($newPhotoPath !== null) {
            $data['photo'] = 'storage/'.$newPhotoPath;
        }

        try {
            $this->profileService->update($request->user(), $data);
        } catch (Throwable $exception) {
            $imageStorage->delete($newPhotoPath);
            throw $exception;
        }

        if ($newPhotoPath !== null && is_string($previousPhoto)
            && str_starts_with($previousPhoto, 'storage/images/users/')) {
            $imageStorage->delete(substr($previousPhoto, strlen('storage/')));
        }

        return redirect()->back()->with('success', __('ui.flash.profile_updated'));
    }

    public function userOrder(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderHistoryService->forUser($request->user()),
        ]);
    }

    public function notificationShow():View
    {
        return view('web.profile.notification');
    }
}
// 