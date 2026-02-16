<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle login and process guest cart / intentions.
     */
    public function store(LoginRequest $request, CartService $cartService): RedirectResponse
    {
        $guestSessionId = Session::getId();

        $request->authenticate();

        $request->session()->regenerate();

        // 1. Merge standard guest cart items (from DB carts table)
        $cartService->mergeGuestCart($guestSessionId, Auth::id());

        // 2. Fulfill the specific "Add to Basket" intention that triggered this login session
        if (session()->has('intended_cart_item')) {
            $intended = session()->get('intended_cart_item');
            
            try {
                // Ensure we add the specific item they were looking at
                $cartService->addItem($intended['id'], $intended['qty'] ?? 1);
                
                // Clear the intention so it doesn't double-add on next login
                session()->forget('intended_cart_item');
                
                // Success message that the notification component will pick up
                session()->flash('success', 'Perfect! We added that dish to your basket.');
            } catch (\Exception $e) {
                // Log failure but let the user proceed to the app
                \Illuminate\Support\Facades\Log::warning("Post-login auto-add failed for User #" . Auth::id() . ": " . $e->getMessage());
                session()->flash('error', 'We couldn\'t add the item (it may have gone out of stock).');
            }
        }

        // Redirect intended handles the "back to previous page" logic automatically
        return redirect()->intended(route('home', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
