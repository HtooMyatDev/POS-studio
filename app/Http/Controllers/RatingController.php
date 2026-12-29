<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RatingController extends Controller
{
    public function rating(Request $request)
    {
        $validated = $request->validate([
            'productID' => 'required|exists:products,id',
            'productRating' => 'required|integer|min:1|max:5',
        ]);

        Rating::updateOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $validated['productID'],
        ], [
            'count' => $validated['productRating'],
        ]);

        $this->actionLog($validated['productID'], 'rating');
        Alert::success('Rating Saved', 'Thank you for rating this product.');

        return back();
    }

    public function actionLog($product_id, $action)
    {
        ActionLog::create([
            'user_id' => Auth::id(),
            'product_id' => $product_id,
            'action' => $action,
        ]);
    }
}
