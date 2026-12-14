<?php

namespace App\DTOs;

use App\Http\Requests\Produit\StoreProduitRequest;

readonly class CreateProduitDTO
{
    public function __construct(
        public string $nom,
        public float $prix,
        public int $quantite
    ) {}

    public static function fromRequest(StoreProduitRequest $request): self
    {
        $validated = $request->validated();

        return new self(
            nom: $validated['nom'],
            prix: (float) $validated['prix'],
            quantite: (int) $validated['quantite']
        );
    }
}