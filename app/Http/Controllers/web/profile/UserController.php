<?php

namespace App\Http\Controllers\web\Profile;

use App\Http\Controllers\Controller;
use App\Services\DiscountService;
use App\Services\Orders\OrderHistoryService;
use App\Services\Profile\ProfileService;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{

    public function __construct(
        private readonly ProfileService $profileService,
        private readonly OrderHistoryService $orderHistoryService,
    ) {}

    public function profilePage(Request $request, DiscountService $discountService): View
    {
        $data = $request->user();
        $coupons = $discountService->availableCoupons();

        return view('web.profile.index', compact('data', 'coupons'));
    }


    public function personalEditShow():View
    {
        return view('web.profile.update');
    }
    public function showOrders(Request $request): View
    {
        $orders = $this->orderHistoryService->forUser($request->user());


        return view('web.orders.index', compact('orders'));
    }
    public function personalEdit(Request $request):RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($request->user()->getKey())],
            'phone' => 'required|string',
            'birth_date' => 'required|date',
            'address' => 'required|string',
            'photo' => 'nullable|image'
        ]);

        if ($request->hasFile('photo')) {

            $photo = $request->file('photo');

            $photoName = time() . '.' . $photo->getClientOriginalExtension();

            $photo->move(public_path('images/user'), $photoName);

            $data['photo'] = 'images/user/' . $photoName;
        }

        $this->profileService->update($request->user(), $data);

        return redirect()->back()->with('success', 'Your profile has been updated.');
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