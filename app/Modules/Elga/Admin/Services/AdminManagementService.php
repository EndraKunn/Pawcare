<?php

namespace App\Modules\Elga\Admin\Services;

use App\Models\Business;
use App\Models\User;
use App\Modules\Elga\Shared\AuditTrail;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminManagementService
{
    public function __construct(private readonly AuditTrail $audit) {}

    public function toggleUser(User $actor, User $target): User
    {
        abort_unless($actor->isAdmin(), 403);

        if ($target->is($actor)) {
            throw ValidationException::withMessages([
                'user' => 'Admin tidak boleh menonaktifkan akun sendiri.',
            ]);
        }

        return DB::transaction(function () use ($actor, $target) {
            $target = User::whereKey($target->id)->lockForUpdate()->firstOrFail();

            if (
                $target->isAdmin()
                && $target->status
                && User::where('role', User::ROLE_ADMIN)
                    ->where('status', true)->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'user' => 'Admin aktif terakhir tidak boleh dinonaktifkan.',
                ]);
            }

            $oldStatus = $target->status;
            $target->update(['status' => ! $oldStatus]);

            $this->audit->record(
                'admin.user.status',
                $target,
                ['status' => $oldStatus],
                ['status' => $target->status],
                $actor->id
            );

            if ($target->isOwner() && ! $target->status) {
                foreach ($target->businesses()->where('status', true)->get() as $business) {
                    $business->update(['status' => false]);

                    $this->audit->record(
                        'admin.business.suspend-owner',
                        $business,
                        ['status' => true],
                        ['status' => false],
                        $actor->id
                    );
                }
            }

            return $target->refresh();
        });
    }

    public function updateBusiness(User $actor, Business $business, array $data): Business
    {
        abort_unless($actor->isAdmin(), 403);

        return DB::transaction(function () use ($actor, $business, $data) {
            $allowed = array_intersect_key(
                $data,
                array_flip(['business_name', 'address', 'description'])
            );

            $before = $business->only(array_keys($allowed));
            $business->update($allowed);

            $this->audit->record(
                'admin.business.update',
                $business,
                $before,
                $business->only(array_keys($allowed)),
                $actor->id
            );

            return $business->refresh();
        });
    }

    public function toggleBusiness(User $actor, Business $business): Business
    {
        abort_unless($actor->isAdmin(), 403);

        return DB::transaction(function () use ($actor, $business) {
            $business = Business::whereKey($business->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $business->status && ! $business->owner->status) {
                throw ValidationException::withMessages([
                    'business' => 'Aktifkan akun pemilik dahulu sebelum mengaktifkan bisnis.',
                ]);
            }

            $old = $business->status;
            $business->update(['status' => ! $old]);

            $this->audit->record(
                'admin.business.status',
                $business,
                ['status' => $old],
                ['status' => $business->status],
                $actor->id
            );

            return $business->refresh();
        });
    }

    public function deleteBusiness(User $actor, Business $business): void
    {
        abort_unless($actor->isAdmin(), 403);

        DB::transaction(function () use ($actor, $business) {
            $business = Business::whereKey($business->id)
                ->lockForUpdate()
                ->firstOrFail();

            $protectedRecords = [
                'layanan' => $business->services()->exists(),
                'booking' => $business->bookings()->exists(),
                'ulasan' => $business->reviews()->exists(),
                'percakapan' => $business->conversations()->exists(),

                'catatan perawatan' => DB::table('pet_care_notes')
                    ->where('business_id', $business->id)->exists(),

                'settlement pembayaran' => DB::table('payment_settlements')
                    ->where('business_id', $business->id)->exists(),

                'penarikan dana' => DB::table('withdrawals')
                    ->where('business_id', $business->id)->exists(),

                'catatan buku besar' => DB::table('ledger_entries')
                    ->where('business_id', $business->id)->exists(),

                'izin berbagi rekam medis' => DB::table('pet_health_sharing_permissions')
                    ->where('business_id', $business->id)->exists(),
            ];

            $blocked = array_keys(array_filter($protectedRecords));

            if (! empty($blocked)) {
                throw ValidationException::withMessages([
                    'business' => 'Bisnis tidak dapat dihapus karena masih memiliki: '
                        . implode(', ', $blocked)
                        . '. Gunakan fitur Suspend untuk bisnis ini.',
                ]);
            }

            $this->audit->record(
                'admin.business.delete',
                $business,
                $business->only([
                    'business_name',
                    'owner_id',
                    'status',
                ]),
                ['deleted' => true],
                $actor->id
            );

            $business->delete();
        });
    }
}