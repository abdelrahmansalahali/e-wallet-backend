<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * WalletService
 *
 * ملاحظة مهمة: جميع الميثودز التي تستخدم lockForUpdate يجب استدعاؤها داخل
 * DB::transaction(...) لنجاح قفل الصفوف.
 */
class WalletService
{
    /**
     * احصل على كائن Wallet من user/admin أو من كائن Wallet نفسه
     * @param mixed $walletable (User|Admin|Wallet)
     * @return Wallet
     */
    public function getWallet($walletable): Wallet
    {
        if ($walletable instanceof Wallet) {
            return $walletable;
        }

        if (method_exists($walletable, 'wallet')) {
            $wallet = $walletable->wallet()->first();
            if (! $wallet) {
                // انشئ محفظة إذا مش موجودة
                $wallet = $walletable->wallet()->create([]);
            }
            return $wallet;
        }

        throw new InvalidArgumentException('Expected Wallet or model that has wallet() relation.');
    }

    /**
     * Hold: انقل مبلغ من available إلى held
     * !! يجب استدعاؤها داخل DB::transaction
     * @throws \Exception عند عدم كفاية الرصيد
     */
    public function hold($walletable, float $amount, array $meta = []): Transaction
    {
        $wallet = $this->getWallet($walletable);

        // قفل السطر قبل التعديل
        $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

        if ($wallet->balance_available < $amount) {
            throw new \Exception('Insufficient available balance.');
        }

        $wallet->balance_available = $wallet->balance_available - $amount;
        $wallet->balance_held = $wallet->balance_held + $amount;
        $wallet->save();

        return $this->createTransaction($wallet->id, 'hold', $amount, 'completed', $meta);
    }

    /**
     * Release: ارجع مبلغ من held إلى available (مثلاً عند رفض سحب)
     * !! يجب استدعاؤها داخل DB::transaction
     */
    public function release($walletable, float $amount, array $meta = []): Transaction
    {
        $wallet = $this->getWallet($walletable);
        $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

        if ($wallet->balance_held < $amount) {
            throw new \Exception('Insufficient held balance.');
        }

        $wallet->balance_held = $wallet->balance_held - $amount;
        $wallet->balance_available = $wallet->balance_available + $amount;
        $wallet->save();

        return $this->createTransaction($wallet->id, 'release', $amount, 'completed', $meta);
    }

    /**
     * Credit: زوّد الرصيد المتاح (مثلاً عند قبول Topup أو referral)
     * !! يجب استدعاؤها داخل DB::transaction
     */
    public function credit($walletable, float $amount, array $meta = []): Transaction
    {
        $wallet = $this->getWallet($walletable);
        $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

        $wallet->balance_available = $wallet->balance_available + $amount;
        $wallet->save();

        return $this->createTransaction($wallet->id, 'credit', $amount, 'completed', $meta);
    }

    /**
     * Debit from held: خصم المبلغ من held عند اعتماد السحب فعلياً
     * !! يجب استدعاؤها داخل DB::transaction
     */
    public function debitFromHeld($walletable, float $amount, array $meta = []): Transaction
    {
        $wallet = $this->getWallet($walletable);
        $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

        if ($wallet->balance_held < $amount) {
            throw new \Exception('Insufficient held balance for debit.');
        }

        $wallet->balance_held = $wallet->balance_held - $amount;
        // ملاحظة: لا نغير balance_available هنا لأن المبلغ كان محجوزاً بالفعل
        $wallet->save();

        return $this->createTransaction($wallet->id, 'debit', $amount, 'completed', $meta);
    }

    /**
     * Helper لإنشاء سجل Transaction
     */
    protected function createTransaction(int $walletId, string $type, float $amount, string $status = 'completed', array $meta = []): Transaction
    {
        return Transaction::create([
            'wallet_id' => $walletId,
            'type' => $type,
            'amount' => $amount,
            'status' => $status,
            'meta' => $meta ?: null,
        ]);
    }
}
