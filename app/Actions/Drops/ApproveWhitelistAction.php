<?php

namespace App\Actions\Drops;

use App\Enums\WhitelistStatus;
use App\Models\Drop;
use App\Models\DropWhitelist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;

class ApproveWhitelistAction
{
    /**
     * Approve a pending whitelist request.
     *
     * The drop row is locked during the transaction so that
     * concurrent approvals cannot exceed max_whitelist_slots.
     *
     * @throws LogicException
     */
    public function execute(
        Drop $drop,
        DropWhitelist $whitelist
    ): DropWhitelist {
        return DB::transaction(function () use ($drop, $whitelist) {

            /*
             * Lock the drop row.
             *
             * This is important for concurrent approvals:
             * two requests cannot simultaneously validate the
             * available whitelist slots.
             */
            $lockedDrop = Drop::query()
                ->whereKey($drop->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Reload and lock the whitelist request as well.
             */
            $lockedWhitelist = DropWhitelist::query()
                ->whereKey($whitelist->id)
                ->where('drop_id', $lockedDrop->id)
                ->lockForUpdate()
                ->firstOrFail();

            /*
             * Only pending requests can be approved.
             */
            if ($lockedWhitelist->status !== WhitelistStatus::Pending->value) {
                throw new LogicException(
                    'Cette demande de whitelist ne peut plus être approuvée.'
                );
            }

            if (! $lockedDrop->hasWhitelistSlotsAvailable()) {
                throw new LogicException(
                    'Le nombre maximum de places whitelist a été atteint.'
                );
            }

            /*
             * Approve the request and generate access key/window if missing.
             */
            $accessKey = $lockedWhitelist->access_key
                ?: 'WL-'.str_pad((string) $lockedDrop->id, 2, '0', STR_PAD_LEFT).'-'.strtoupper(Str::random(8));

            $accessWindow = $lockedWhitelist->access_window ?: (
                $lockedDrop->start_date && $lockedDrop->start_date->isFuture()
                    ? $lockedDrop->start_date->copy()->subHours(2)->format('d.m.Y @ H:i').' (H-2)'
                    : 'ACCÈS ACTIF'
            );

            $lockedWhitelist->update([
                'status' => WhitelistStatus::Approved->value,
                'access_key' => $accessKey,
                'access_window' => $accessWindow,
            ]);

            /*
             * Make sure the returned model has the user
             * relationship required by the Controller/Mailable.
             */
            $lockedWhitelist->load('user');

            return $lockedWhitelist;
        });
    }
}
