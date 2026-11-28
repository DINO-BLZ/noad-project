<?php

namespace App\Actions\Drops;

use App\Enums\WhitelistStatus;
use App\Models\Drop;
use App\Models\DropWhitelist;
use App\Models\User;
use Illuminate\Database\QueryException;

class RequestWhitelistAction
{
    /**
     * Submit or re-submit a whitelist request for a user on a drop.
     *
     * @return array{type: string, message: string, whitelist: DropWhitelist}
     */
    public function execute(User $user, Drop $drop, array $attributes = []): array
    {
        $whitelist = $user->dropWhitelists()->firstOrNew([
            'drop_id' => $drop->id,
            'user_id' => $user->id,
        ]);

        if ($whitelist->exists && $whitelist->status === WhitelistStatus::Approved->value) {
            return [
                'type' => 'success',
                'message' => 'Vous êtes déjà whitelisté pour ce drop.',
                'whitelist' => $whitelist,
            ];
        }

        if ($whitelist->exists && $whitelist->status === WhitelistStatus::Pending->value) {
            return [
                'type' => 'info',
                'message' => 'Votre demande est en attente de validation.',
                'whitelist' => $whitelist,
            ];
        }

        $wasRejected = $whitelist->exists && $whitelist->status === WhitelistStatus::Rejected->value;

        foreach (['full_name', 'email', 'phone', 'wilaya', 'preferred_size', 'motivation', 'terms_accepted'] as $field) {
            if (array_key_exists($field, $attributes)) {
                $whitelist->{$field} = $attributes[$field];
            }
        }

        $whitelist->status = WhitelistStatus::Pending->value;

        try {
            $whitelist->save();
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return [
                    'type' => 'info',
                    'message' => 'Votre demande est en attente de validation.',
                    'whitelist' => $whitelist,
                ];
            }

            throw $e;
        }

        return [
            'type' => 'success',
            'message' => $wasRejected
                ? 'Votre nouvelle demande a été envoyée.'
                : 'Votre demande de whitelist a bien été envoyée.',
            'whitelist' => $whitelist,
        ];
    }
}
