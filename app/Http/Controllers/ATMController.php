<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ATMController extends Controller
{
    public function index() {
        return view('pages/index');
    }

    public function withdraw_submit(Request $request) {
        $amount = (int) $request->input('amount');

        $bills = [1000, 500, 200, 100];
        $result = [];

        if ($amount <= 0 || $amount % 100 != 0) {
            return response()->json([
                'status' => "error",
                'message' => "You must enter a valid amount divisible by 100 and greater than 0."
            ]);
        }

        foreach ($bills as $bill) {
            $money = intdiv($amount, $bill);
            if ($money > 0) {
                $result[] = $money . " x ₱ $bill" . " bill";
                $amount -= $money * $bill;
            }
        }

        return response()->json([
            'status' => 'success',
            'bills' => $result,
        ]);
    }
}