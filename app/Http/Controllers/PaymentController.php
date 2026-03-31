<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Http\Traits\GeneralTrait;
use App\Services\Payment\DTO\PaymentState;
use App\Services\Payment\Pipes\{GenerateOtp, ExecutePayment, SendSmsNotification};
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;
use App\Events\PaymentCreated;
class PaymentController extends Controller
{
    use GeneralTrait; 

    


    public function createPayment(Request $request) {
        $request->validate([
            'method' => 'required', 
            'amount' => 'required|numeric', 
            'phone'  => 'required'
        ]);
    
        try {
            // 1. تنفيذ الـ Pipeline وتخزين النتيجة في $state
            $state = DB::transaction(function () use ($request) {
                return app(Pipeline::class)
                    ->send(new PaymentState($request->all(), auth()->id()))
                    ->through([
                        GenerateOtp::class,
                        ExecutePayment::class,
                        // أزلنا SendSmsNotification من هنا لأننا سنحوله لـ Listener في الخلفية
                    ])
                    ->thenReturn();
            });
    
            // 2. إطلاق الحدث وتمرير $state (تأكد من الاسم هنا)
            event(new PaymentCreated($state));
    
            // 3. الرد على المستخدم فوراً
            return response()->json([
                'status' => 'success', 
                'tx_id'  => $state->transactionId,
                'message' => 'Payment initiated. You will receive an OTP shortly.'
            ]);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
  public function createPayment1(Request $request)
{
    $request->validate([
        'method' => 'required|in:syriatel_cash,mtn_cash',
        'amount' => 'required|numeric|min:100',
        'phone'  => 'required|integer|min:10',
        
    ]);

    $otp = rand(100000, 999999);
    $transactionId = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT)  
                . '|' 
                . Str::upper(Str::random(2));

    $payment = Payment::create([
        'uuid'            => Str::uuid(),
        'method'          => $request->method,
        'amount'          => $request->amount,
        'phone'           => $request->phone,
        'transaction_id'  => $transactionId,
        'otp'             => $otp,
        'user_id'         => auth()->id(),
        
    ]);

   
    Mail::raw("Your payment OTP is: {$otp}", function ($message) {
        $message->to("test@example.com")->subject("Payment OTP");
    });

    return $this->apiResponse([
        'transaction_id' => $transactionId,
        'message' => 'OTP sent to your email.'
    ], true);
}


    
public function confirmPayment(Request $request, $uuid)
{
    $request->validate([
        'otp' => 'required|digits:6',
    ]);

    $payment = Payment::where('transaction_id', $uuid)
        ->where('user_id', auth()->id())
        ->first();

    if (! $payment) {
        return $this->apiResponse(null, false, 'Invalid Transaction ID', 404);
    }

    if ($payment->otp !== $request->otp) {
        return $this->apiResponse(null, false, 'Invalid OTP', 400);
    }

    
    $subscription = Subscription::create([
        'user_id'    => $payment->user_id,
        'start_date' => now(),
        'end_date'   => now()->addDays(30),
        'is_active'  => true,
    ]);

    
    $payment->user->update(['is_subscribed' => true]);

  
 if ($payment->user) {
    $payment->user->ads()->where('is_paid', false)->update(['is_paid' => true]);
}

    return $this->apiResponse([
        'payment'      => $payment,
        'subscription' => $subscription,
    ], true, 'Payment confirmed successfully.');
}

public function subscriptionDetails()
{
    $subscription = Subscription::where('user_id', auth()->id())
                                ->where('is_active', true)
                                ->with('Payment')
                                ->latest()
                                ->first();

    if (! $subscription) {
        return $this->apiResponse(null, false, 'No active subscription found', 404);
    }
  $payment = Payment::where('user_id', auth()->id())
                      ->latest()
                      ->first();
    $data = [
        'start_date' => $subscription->start_date,
        'end_date'   => $subscription->end_date,
        'is_active'  => $subscription->is_active,
        'amount'     => $payment ? $payment->amount : null
        
    ];

    return $this->apiResponse($data, true, 'Subscription details loaded', 200);
}

}
