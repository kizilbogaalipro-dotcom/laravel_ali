<?php

namespace Database\Seeders;

use App\Models\Auteur;
use App\Models\Livre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class IllustrationsSeeder extends Seeder
{
    private const PALETTE = ['#173c35', '#24574c', '#496a72', '#785b45', '#685879', '#8a594b'];

    public function run(): void
    {
        foreach (Livre::with(['auteur', 'categorie'])->whereNull('couverture')->get() as $livre) {
            $path = "demo/livres/{$livre->id}.svg";
            Storage::disk('public')->put($path, $this->couverture($livre));
            $livre->update(['couverture' => $path]);
        }

        foreach (Auteur::whereNull('photo')->get() as $auteur) {
            $path = "demo/auteurs/{$auteur->id}.svg";
            Storage::disk('public')->put($path, $this->portrait($auteur));
            $auteur->update(['photo' => $path]);
        }
    }

    private function couverture(Livre $livre): string
    {
        $couleur = $livre->categorie?->couleur;
        if (! is_string($couleur) || ! preg_match('/^#[0-9a-fA-F]{6}$/', $couleur)) {
            $couleur = self::PALETTE[$livre->id % count(self::PALETTE)];
        }

        $lignesTitre = $this->lignes($livre->titre, 20);
        $titreSvg = implode('', array_map(
            fn (int $index, string $ligne): string => '<tspan x="210" dy="'.($index === 0 ? 0 : 48).'">'.$this->echapper($ligne).'</tspan>',
            array_keys($lignesTitre),
            $lignesTitre
        ));
        $auteur = $this->echapper($livre->auteur?->nom_complet ?? 'BiblioTech');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 420 600">
  <defs><linearGradient id="fond" x2="1" y2="1"><stop stop-color="{$couleur}"/><stop offset="1" stop-color="#152a26"/></linearGradient></defs>
  <rect width="420" height="600" fill="url(#fond)"/>
  <path d="M35 0v600" stroke="#fff" stroke-opacity=".22"/>
  <rect x="54" y="34" width="332" height="532" rx="8" fill="none" stroke="#fff" stroke-opacity=".28"/>
  <circle cx="345" cy="104" r="52" fill="#fff" fill-opacity=".08"/>
  <text x="210" y="250" fill="#f8f3e8" font-family="Georgia,serif" font-size="35" font-weight="700" text-anchor="middle">{$titreSvg}</text>
  <path d="M150 390h120" stroke="#e6b989" stroke-width="3"/>
  <text x="210" y="435" fill="#f8f3e8" fill-opacity=".85" font-family="sans-serif" font-size="18" text-anchor="middle">{$auteur}</text>
  <text x="210" y="520" fill="#f8f3e8" fill-opacity=".58" font-family="sans-serif" font-size="12" letter-spacing="4" text-anchor="middle">BIBLIOTECH</text>
</svg>
SVG;
    }

    private function portrait(Auteur $auteur): string
    {
        $couleur = self::PALETTE[abs(crc32((string) $auteur->id)) % count(self::PALETTE)];
        $initiale = mb_strtoupper(mb_substr($auteur->prenom ?: $auteur->nom, 0, 1));

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 320">
  <defs><linearGradient id="fond" x2="1" y2="1"><stop stop-color="{$couleur}"/><stop offset="1" stop-color="#dce8df"/></linearGradient></defs>
  <rect width="320" height="320" rx="160" fill="url(#fond)"/>
  <circle cx="160" cy="126" r="57" fill="#f6f5ef" fill-opacity=".92"/>
  <path d="M54 290c8-65 48-99 106-99s98 34 106 99" fill="#f6f5ef" fill-opacity=".92"/>
  <text x="160" y="143" fill="{$couleur}" font-family="Georgia,serif" font-size="48" font-weight="700" text-anchor="middle">{$initiale}</text>
</svg>
SVG;
    }

    /**
     * @return list<string>
     */
    private function lignes(string $texte, int $largeur): array
    {
        return array_slice(explode("\n", wordwrap($texte, $largeur, "\n", true)), 0, 4);
    }

    private function echapper(string $texte): string
    {
        return htmlspecialchars($texte, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
