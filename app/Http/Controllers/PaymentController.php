<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PaymentController extends Controller
{
    public function paymentPage()
    {
        $accounts = Payment::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.paymentMethod.payment', compact('accounts'));
    }

    public function createPayment(Request $request)
    {
        $this->paymentValidation($request);
        Payment::create($this->getPayment($request));
        Alert::success('Payment Method Added', 'Payment method created successfully.');

        return to_route('paymentPage');
    }

    public function editPaymentPage($id)
    {
        $data = Payment::findOrFail($id);

        return view('admin.paymentMethod.editPayment', compact('data'));
    }

    public function deletePayment($id)
    {
        Payment::where('id', $id)->delete();
        Alert::success('Payment Deleted', 'Payment method deleted successfully.');

        return back();
    }

    public function editPayment(Request $request, $id)
    {
        $this->paymentValidation($request);
        Payment::where('id', $id)->update($this->getPayment($request));
        Alert::success('Payment Updated', 'Payment method updated successfully.');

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
            'accountNumber' => 'required|string|max:50',
            'accountName' => 'required|string|max:100',
            'accountType' => 'required|string|max:50',
        ]);
    }
}
