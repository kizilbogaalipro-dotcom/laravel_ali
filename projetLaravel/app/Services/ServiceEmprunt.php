<?php

namespace App\Services;

use App\Exceptions\EmpruntImpossible;
use App\Models\Emprunt;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ServiceEmprunt
{
    public const DUREE_JOURS = 21;

    public function emprunter(User $adherent, Livre $livre): Emprunt
    {
        return DB::transaction(function () use ($adherent, $livre): Emprunt {
            $adherent = User::query()->lockForUpdate()->findOrFail($adherent->id);
            $livre = Livre::query()->lockForUpdate()->findOrFail($livre->id);

            if (! $livre->disponible) {
                throw new EmpruntImpossible('Ce livre est déjà emprunté.');
            }

            if ($adherent->emprunts()->enCours()->count() >= 3) {
                throw new EmpruntImpossible('Vous avez déjà 3 emprunts en cours.');
            }

            $emprunt = $adherent->emprunts()->create([
                'livre_id' => $livre->id,
                'emprunte_le' => today(),
                'retour_prevu_le' => today()->addDays(self::DUREE_JOURS),
            ]);

            $livre->update(['disponible' => false]);

            return $emprunt;
        });
    }

    public function enregistrerRetour(Emprunt $emprunt): Emprunt
    {
        return DB::transaction(function () use ($emprunt): Emprunt {
            $emprunt = Emprunt::query()->lockForUpdate()->findOrFail($emprunt->id);

            if ($emprunt->rendu_le !== null) {
                throw new EmpruntImpossible('Ce retour a déjà été enregistré.');
            }

            $livre = Livre::query()->lockForUpdate()->findOrFail($emprunt->livre_id);
            $emprunt->update(['rendu_le' => today()]);
            $livre->update(['disponible' => true]);

            return $emprunt;
        });
    }
}
