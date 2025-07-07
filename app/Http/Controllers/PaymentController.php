<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Payment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    public function paymentPage()
    {
        $accounts = Payment::orderBy("created_at", "desc")->paginate(3);
        return view('admin.paymentMethod.payment', compact('accounts'));
    }


    public function createPayment(Request $request)
    {
        $this->paymentValidation($request);
        $data = $this->getPayment($request);
        Payment::create($data);
        Alert::success('Payment Method', 'Payment Method Created Successfully!');
        return to_route('paymentPage');
    }
    public function editPaymentPage($id)
    {
        $data = Payment::find($id);
        return view('admin.paymentMethod.editPayment', compact('data'));
    }
    public function deletePayment($id)
    {
        Payment::where("id", $id)->delete();
        Alert::success("Payment Delete", "Payment Deleted Successfully!");
        return back();
    }

    public function editPayment(Request $request, $id)
    {
        $this->paymentValidation($request);
        Payment::where("id", $id)->update([
            'account_number' => $request->accountNumber,
            'account_name' => $request->accountName,
            'account_type' => $request->accountType,
            'updated_at' => Carbon::now(),
        ]);
        return to_route('paymentPage');
    }
    private function getPayment($request)
    {
        return [
            'account_number' => $request->accountNumber,
            'account_name' => $request->accountName,
            'account_type' => $request->accountType,
        ];
    }

    private function paymentValidation($request)
    {
        $request->validate([
            'accountNumber' => 'required|numeric',
            'accountName' => 'required',
            'accountType' => 'required',
        ]);
    }
}
