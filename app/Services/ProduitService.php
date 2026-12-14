<?php

namespace App\Services;

use App\Models\Produit;

use App\DTOs\CreateProduitDTO;

use App\DTOs\Produit\UpdateProduitDTO;

class ProduitService
{
    public function getAll()
    {
        return Produit::all();
    }

    public function getById(int $id): Produit
{
    return Produit::findOrFail($id);
}

public function create(CreateProduitDTO $dto): Produit
{
    return Produit::create([
        'nom' => $dto->nom,
        'prix' => $dto->prix,
        'quantite' => $dto->quantite,
    ]);
}

public function update(int $id, UpdateProduitDTO $dto): Produit
{
    $produit = $this->getById($id);
    $produit->update($dto->toArray());

    return $produit->refresh();
}

public function delete(int $id): void
{
    $produit = $this->getById($id);
    $produit->delete();
}
}