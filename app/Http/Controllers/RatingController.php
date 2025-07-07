<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RatingController extends Controller
{
    public function rating(Request $request)
    {
        Rating::updateOrCreate([
            'user_id' => Auth::user()->id,
            "product_id" => $request->productID,
        ], [
            "count" => $request->productRating
        ]);

        $this->actionLog($request->productID, "rating");
        return back();
    }

    public function actionLog($product_id, $action)
    {
        ActionLog::create([
            'user_id' => Auth::user()->id,
            'product_id' => $product_id,
            'action' => $action,
        ]);
    }
}
