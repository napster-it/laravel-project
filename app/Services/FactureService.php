<?php

namespace App\Services;

use App\Models\Vente;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class FactureService
{
    // Code aléatoire créé une seule fois, puis conservé
    public function code(Vente $vente): string
    {
        if (! $vente->code_verification) {
            $vente->forceFill(['code_verification' => Str::random(32)])->save();
        }

        return $vente->code_verification;
    }

    // QR code en image SVG intégrée
    public function qr(string $texte): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(140), new SvgImageBackEnd()));

        return 'data:image/svg+xml;base64,' . base64_encode($writer->writeString($texte));
    }

    public function pdf(Vente $vente)
    {
        $vente->load('lignes.medicament', 'client');
        $url = route('factures.verifier', $this->code($vente));

        return Pdf::loadView('factures.pdf', [
            'vente' => $vente,
            'url'   => $url,
            'qr'    => $this->qr($url),
        ]);
    }
}