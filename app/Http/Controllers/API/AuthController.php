<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ReferralCode;
use App\Models\ReferralRedemption;
use App\Models\Transaction;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // register with optional referral_code
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6|confirmed',
            'referral_code' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            // ensure wallet exists
            $user->wallet()->firstOrCreate([]);

            // handle referral
            if (!empty($data['referral_code'])) {
                $code = ReferralCode::where('code', $data['referral_code'])->first();

                if ($code && $code->isUsable()) {
                    // منع الـ self-referral
                    if ($code->generated_by_type === User::class && $code->generated_by_id === $user->id) {
                        // تجاهل أو ممكن تعمل throw Exception حسب المطلوب
                    } else {
                        // increment use count
                        $code->increment('uses_count');

                        // سجل الاسترداد
                        ReferralRedemption::create([
                            'referral_code_id' => $code->id,
                            'user_id'          => $user->id,
                            'bonus_to_user'    => $code->reward_amount,
                            'bonus_to_owner'   => $code->reward_amount,
                        ]);

                        $reward = $code->reward_amount ?? 10;

                        // credit new user wallet
                        $this->creditWallet($user->wallet, $reward, [
                            'reason' => 'referral',
                            'code'   => $code->code,
                        ]);

                        // credit generator wallet (user/admin)
                        $generator = $code->generated_by_type::find($code->generated_by_id);
                        if ($generator && $generator->wallet) {
                            $this->creditWallet($generator->wallet, $reward, [
                                'reason'    => 'referral_reward',
                                'to_user_id'=> $user->id,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            $token = $user->createToken('api-token')->plainTextToken;

            return response()->json([
                'user'  => $user,
                'token' => $token,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email'=> ['The provided credentials are incorrect.']
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token) {
            $token->delete();
        }

        return response()->json(['message' => 'Logged out.']);
    }

    // helper to credit wallet safely
    protected function creditWallet($wallet, $amount, $meta = [])
    {
        return DB::transaction(function() use ($wallet, $amount, $meta) {
            $wallet->increment('balance_available', $amount);
            return Transaction::create([
                'wallet_id' => $wallet->id,
                'type'      => 'credit',
                'amount'    => $amount,
                'status'    => 'completed',
                'meta'      => $meta,
            ]);
        });
    }
}
