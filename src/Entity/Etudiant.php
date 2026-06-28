<?php

namespace App\Entity;

use App\Repository\EtudiantRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EtudiantRepository::class)]
class Etudiant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenoms = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 80)]
    private ?string $filiere = null;

    #[ORM\Column(length: 255)]
    private ?string $themeMemoire = null;

    #[ORM\OneToOne(mappedBy: 'etudiant', cascade: ['persist', 'remove'])]
    private ?Soutenance $soutenance = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenoms(): ?string
    {
        return $this->prenoms;
    }

    public function setPrenoms(string $prenoms): static
    {
        $this->prenoms = $prenoms;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getFiliere(): ?string
    {
        return $this->filiere;
    }

    public function setFiliere(string $filiere): static
    {
        $this->filiere = $filiere;

        return $this;
    }

    public function getThemeMemoire(): ?string
    {
        return $this->themeMemoire;
    }

    public function setThemeMemoire(string $themeMemoire): static
    {
        $this->themeMemoire = $themeMemoire;

        return $this;
    }

    public function getSoutenance(): ?Soutenance
    {
        return $this->soutenance;
    }

    public function setSoutenance(Soutenance $soutenance): static
    {
        // set the owning side of the relation if necessary
        if ($soutenance->getEtudiant() !== $this) {
            $soutenance->setEtudiant($this);
        }

        $this->soutenance = $soutenance;

        return $this;
    }
    public function __toString(): string
    {
        // Affichera par exemple : "Amina KOFFI (Génie Logiciel)"
        return $this->firstName . ' ' . $this->lastName . ' (' . $this->filiere . ')';
    }
}
